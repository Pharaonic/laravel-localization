<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Localization\Tests\Feature;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Pharaonic\Laravel\Localization\Exceptions\LocalizedRouteNotFoundException;
use Pharaonic\Laravel\Localization\Exceptions\UnsupportedLocaleException;
use Pharaonic\Laravel\Localization\Support\LocaleCatalog;
use Pharaonic\Laravel\Localization\Support\MessageTranslator;
use Pharaonic\Laravel\Localization\Tests\TestCase;
use Throwable;

final class TranslationTest extends TestCase
{
    private function thrown(callable $callback): Throwable
    {
        try {
            $callback();
        } catch (Throwable $exception) {
            return $exception;
        }

        $this->fail('Nothing was thrown.');
    }

    /**
     * @return array<string, string>
     */
    private static function keys(string $locale): array
    {
        /** @var array<string, mixed> $messages */
        $messages = require __DIR__.'/../../resources/lang/'.$locale.'/messages.php';

        return Arr::dot($messages);
    }

    public function test_it_ships_the_same_messages_in_english_and_arabic(): void
    {
        $english = self::keys('en');
        $arabic = self::keys('ar');

        $this->assertSame(array_keys($english), array_keys($arabic));

        foreach ($english as $key => $line) {
            preg_match_all('/:[a-z_]+/', $line, $placeholders);
            preg_match_all('/:[a-z_]+/', $arabic[$key], $translated);
            sort($placeholders[0]);
            sort($translated[0]);

            $this->assertSame($placeholders[0], $translated[0], $key);
        }
    }

    public function test_it_translates_exceptions_in_the_current_locale(): void
    {
        $english = $this->thrown(fn () => locale()->route('missing'));
        $this->assertInstanceOf(LocalizedRouteNotFoundException::class, $english);
        $this->assertSame('Route [missing] not defined.', $english->getMessage());

        $this->app->setLocale('ar');

        $arabic = $this->thrown(fn () => locale()->route('missing'));
        $this->assertInstanceOf(LocalizedRouteNotFoundException::class, $arabic);
        $this->assertSame('المسار [missing] غير معرّف.', $arabic->getMessage());

        $unsupported = $this->thrown(fn () => locale()->route('missing', [], 'de'));
        $this->assertInstanceOf(UnsupportedLocaleException::class, $unsupported);
        $this->assertSame('اللغة [de] غير مدعومة؛ اللغات المدعومة: en, ar, fr.', $unsupported->getMessage());

        $this->app->setLocale('en');

        $this->assertSame('Route [missing] not defined.', $this->thrown(fn () => locale()->route('missing'))->getMessage());
    }

    public function test_it_translates_configuration_errors(): void
    {
        $this->app->setLocale('ar');
        config(['pharaonic.localization.cookie.minutes' => 0]);

        $this->assertSame(
            'يجب أن تكون قيمة localization.cookie.minutes عددًا صحيحًا موجبًا.',
            $this->thrown(fn () => LocaleCatalog::fromConfig($this->app['config']))->getMessage()
        );
    }

    public function test_it_translates_the_doctor_output(): void
    {
        // Only the translator: App::setLocale() would also change app.locale, which the doctor reports.
        $this->app['translator']->setLocale('ar');

        $this->assertSame(0, Artisan::call('localization:doctor'));

        $output = Artisan::output();
        $this->assertStringContainsString('[OK] اللغة الافتراضية [en] (app.locale)، اللغات المدعومة: en, ar, fr.', $output);
        $this->assertStringContainsString('الأخطاء: 0، التحذيرات: 0.', $output);
    }

    public function test_it_lets_the_application_override_a_message(): void
    {
        $this->app->instance('translation.loader', self::translations('override-lang'));
        $this->app->forgetInstance('translator');
        $this->app->setLocale('ar');

        $this->assertSame('لا يوجد مسار باسم [missing] في هذا التطبيق.', $this->thrown(fn () => locale()->route('missing'))->getMessage());
        $this->assertSame('اللغة [de] غير مدعومة؛ اللغات المدعومة: en, ar, fr.', $this->thrown(fn () => locale()->route('missing', [], 'de'))->getMessage());
    }

    public function test_it_falls_back_to_english_when_no_translator_is_bound(): void
    {
        $this->app->setLocale('ar');
        unset($this->app['translator']);

        $this->assertSame('Route [missing] not defined.', MessageTranslator::get('route_not_defined', ['route' => 'missing']));
    }

    public function test_it_registers_the_namespace_in_a_real_application(): void
    {
        $this->refreshApplication();

        $this->assertSame('المسار [x] غير معرّف.', trans('localization::messages.route_not_defined', ['route' => 'x'], 'ar'));
        $this->assertSame('Route [x] not defined.', trans('localization::messages.route_not_defined', ['route' => 'x'], 'en'));
    }
}
