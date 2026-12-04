<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Localization\Console;

use Illuminate\Console\Command;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Pharaonic\Laravel\Localization\Contracts\LocaleResolver;
use Pharaonic\Laravel\Localization\Exceptions\InvalidLocalizationConfigurationException;
use Pharaonic\Laravel\Localization\Middleware\SetNegotiatedLocale;
use Pharaonic\Laravel\Localization\Routing\LocalizedRouteRegistrar;
use Pharaonic\Laravel\Localization\Support\LocaleCatalog;
use Pharaonic\Laravel\Localization\Support\MessageTranslator;
use Throwable;

/**
 * Validates the localization configuration, resolvers and localized routes.
 * Exits with 1 when something is broken; warnings alone exit with 0.
 */
final class DoctorCommand extends Command
{
    /** @var string */
    protected $signature = 'localization:doctor';

    /** @var string */
    protected $description = 'Check the localization configuration, resolvers and localized routes';

    private int $errors = 0;

    private int $warnings = 0;

    public function __construct()
    {
        parent::__construct();

        $this->setDescription(MessageTranslator::get('doctor.description'));
    }

    public function handle(Repository $config, Router $router): int
    {
        $this->errors = 0;
        $this->warnings = 0;

        try {
            $catalog = LocaleCatalog::fromConfig($config);
        } catch (InvalidLocalizationConfigurationException $exception) {
            $this->reportError($exception->getMessage());

            return $this->summary();
        }

        $this->reportOk(MessageTranslator::get('doctor.default', ['locale' => $catalog->default(), 'supported' => implode(', ', $catalog->supported())]));

        // The HTTP kernel gives the router its middleware groups; artisan does not build it.
        if ($this->laravel->bound('Illuminate\Contracts\Http\Kernel')) {
            $this->laravel->make('Illuminate\Contracts\Http\Kernel');
        }

        if (! self::cacheable($config->get('pharaonic.localization'))) {
            $this->reportError(MessageTranslator::get('doctor.not_cacheable'));
        }

        $this->checkResolvers($catalog);
        $this->checkMiddleware($router);
        $this->checkRoutes($catalog, $router);

        return $this->summary();
    }

    private function checkResolvers(LocaleCatalog $catalog): void
    {
        foreach ($catalog->profiles() as $profile => $resolvers) {
            foreach ($resolvers as $resolver) {
                if (in_array($resolver, LocaleCatalog::BUILT_IN_RESOLVERS, true)) {
                    continue;
                }

                try {
                    $instance = $this->laravel->make($resolver);
                } catch (Throwable $exception) {
                    $this->reportError(MessageTranslator::get('doctor.resolver_unbuildable', ['resolver' => $resolver, 'profile' => $profile, 'error' => $exception->getMessage()]));

                    continue;
                }

                if (! $instance instanceof LocaleResolver) {
                    $this->reportError(MessageTranslator::get('doctor.resolver_invalid', ['resolver' => $resolver, 'profile' => $profile, 'contract' => LocaleResolver::class]));
                }
            }
        }

        $this->reportOk(MessageTranslator::get('doctor.profiles', ['profiles' => implode(', ', array_keys($catalog->profiles())) ?: MessageTranslator::get('none')]));
    }

    private function checkMiddleware(Router $router): void
    {
        if (($router->getMiddleware()['localization'] ?? null) !== SetNegotiatedLocale::class) {
            $this->reportWarning(MessageTranslator::get('doctor.alias_overridden', ['middleware' => SetNegotiatedLocale::class]));
        }
    }

    private function checkRoutes(LocaleCatalog $catalog, Router $router): void
    {
        $routes = $router->getRoutes();
        $variants = [];
        $localized = 0;

        foreach ($routes->getRoutes() as $route) {
            if (! $route instanceof Route) {
                continue;
            }

            $data = $route->getAction('localization');

            if (is_array($data) && is_string($data['name'] ?? null) && is_string($data['locale'] ?? null)
                && ! is_string($route->getAction('localization_redirect'))) {
                $localized++;
                $variants[$data['name']][$data['locale']] = $route;
                $concrete = LocalizedRouteRegistrar::nameFor($data['name'], $data['locale'], (bool) ($data['named'] ?? false), $catalog->default());

                if ($routes->getByName($concrete) !== $route) {
                    $this->reportError(MessageTranslator::get('doctor.name_conflict', ['route' => $concrete]));
                }
            }

            $this->checkNegotiatedRoute($catalog, $router, $route);
        }

        foreach ($variants as $name => $locales) {
            $missing = array_diff($catalog->supported(), array_keys($locales));
            $unknown = array_diff(array_keys($locales), $catalog->supported());

            if ($missing !== [] || $unknown !== []) {
                $this->reportError(MessageTranslator::get('doctor.locales_mismatch', [
                    'route' => (string) $name,
                    'missing' => implode(', ', $missing) ?: MessageTranslator::get('none'),
                    'unknown' => implode(', ', $unknown) ?: MessageTranslator::get('none'),
                ]));
            }
        }

        $this->reportOk(MessageTranslator::get('doctor.routes_checked', ['count' => $localized, 'logical' => count($variants)]));
    }

    private function checkNegotiatedRoute(LocaleCatalog $catalog, Router $router, Route $route): void
    {
        $middleware = $router->gatherRouteMiddleware($route);

        foreach ($middleware as $entry) {
            if (! is_string($entry) || explode(':', $entry)[0] !== SetNegotiatedLocale::class) {
                continue;
            }

            $profile = explode(',', explode(':', $entry, 2)[1] ?? '')[0] ?: 'api';

            try {
                $resolvers = $catalog->profile($profile);
            } catch (InvalidLocalizationConfigurationException $exception) {
                $this->reportError(MessageTranslator::get('doctor.route_error', ['uri' => $route->uri(), 'error' => $exception->getMessage()]));

                return;
            }

            if (in_array('session', $resolvers, true) && ! self::has($middleware, 'Illuminate\Session\Middleware\StartSession')) {
                $this->reportWarning(MessageTranslator::get('doctor.session_without_middleware', ['uri' => $route->uri()]));
            }

            if (in_array('cookie', $resolvers, true) && ! self::has($middleware, 'Illuminate\Cookie\Middleware\EncryptCookies')) {
                $this->reportWarning(MessageTranslator::get('doctor.cookie_without_middleware', ['uri' => $route->uri()]));
            }
        }
    }

    /**
     * @param  array<array-key, mixed>  $middleware
     */
    private static function has(array $middleware, string $class): bool
    {
        foreach ($middleware as $entry) {
            if (is_string($entry) && (($name = explode(':', $entry)[0]) === $class || is_subclass_of($name, $class))) {
                return true;
            }
        }

        return false;
    }

    private static function cacheable(mixed $value): bool
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if (! self::cacheable($item)) {
                    return false;
                }
            }

            return true;
        }

        return $value === null || is_scalar($value);
    }

    private function reportOk(string $message): void
    {
        $this->line('<info>[OK]</info> '.$message);
    }

    private function reportWarning(string $message): void
    {
        $this->warnings++;
        $this->line('<comment>[WARN]</comment> '.$message);
    }

    private function reportError(string $message): void
    {
        $this->errors++;
        $this->line('<error>[ERROR]</error> '.$message);
    }

    private function summary(): int
    {
        $this->line('');
        $this->line(MessageTranslator::get('doctor.summary', ['errors' => $this->errors, 'warnings' => $this->warnings]));

        return $this->errors > 0 ? 1 : 0;
    }
}
