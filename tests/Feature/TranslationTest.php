<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Pharaonic\Laravel\Localization\Exceptions\LocalizedRouteNotFoundException;
use Pharaonic\Laravel\Localization\Exceptions\UnsupportedLocaleException;
use Pharaonic\Laravel\Localization\Support\LocaleCatalog;
use Pharaonic\Laravel\Localization\Support\MessageTranslator;

/**
 * The exception a callback throws.
 */
function thrownBy(callable $callback): Throwable
{
    try {
        $callback();
    } catch (Throwable $exception) {
        return $exception;
    }

    throw new RuntimeException('Nothing was thrown.');
}

/**
 * The package's bundled messages for a locale, flattened to dot keys.
 *
 * @return array<string, string>
 */
function packageMessages(string $locale): array
{
    /** @var array<string, mixed> $messages */
    $messages = require __DIR__.'/../../resources/lang/'.$locale.'/messages.php';

    /** @var array<string, string> */
    return Arr::dot($messages);
}

test('it ships the same messages in english and arabic', function () {
    $english = packageMessages('en');
    $arabic = packageMessages('ar');

    expect(array_keys($arabic))->toBe(array_keys($english));

    foreach ($english as $key => $line) {
        preg_match_all('/:[a-z_]+/', $line, $placeholders);
        preg_match_all('/:[a-z_]+/', $arabic[$key], $translated);
        sort($placeholders[0]);
        sort($translated[0]);

        expect($translated[0])->toBe($placeholders[0], $key);
    }
});

test('it translates exceptions in the current locale', function () {
    $english = thrownBy(fn () => locale()->route('missing'));
    expect($english)->toBeInstanceOf(LocalizedRouteNotFoundException::class)
        ->and($english->getMessage())->toBe('Route [missing] not defined.');

    $this->app->setLocale('ar');

    $arabic = thrownBy(fn () => locale()->route('missing'));
    expect($arabic)->toBeInstanceOf(LocalizedRouteNotFoundException::class)
        ->and($arabic->getMessage())->toBe('المسار [missing] غير معرّف.');

    $unsupported = thrownBy(fn () => locale()->route('missing', [], 'de'));
    expect($unsupported)->toBeInstanceOf(UnsupportedLocaleException::class)
        ->and($unsupported->getMessage())->toBe('اللغة [de] غير مدعومة؛ اللغات المدعومة: en, ar, fr.');

    $this->app->setLocale('en');

    expect(thrownBy(fn () => locale()->route('missing'))->getMessage())->toBe('Route [missing] not defined.');
});

test('it translates configuration errors', function () {
    $this->app->setLocale('ar');
    config(['pharaonic.localization.cookie.minutes' => 0]);

    expect(thrownBy(fn () => LocaleCatalog::fromConfig($this->app['config']))->getMessage())
        ->toBe('يجب أن تكون قيمة localization.cookie.minutes عددًا صحيحًا موجبًا.');
});

test('it translates the doctor output', function () {
    // Only the translator: App::setLocale() would also change app.locale, which the doctor reports.
    $this->app['translator']->setLocale('ar');

    expect(Artisan::call('localization:doctor'))->toBe(0);

    $output = Artisan::output();
    expect($output)->toContain('[OK] اللغة الافتراضية [en] (app.locale)، اللغات المدعومة: en, ar, fr.')
        ->and($output)->toContain('الأخطاء: 0، التحذيرات: 0.');
});

test('it lets the application override a message', function () {
    $this->app->instance('translation.loader', $this->translations('override-lang'));
    $this->app->forgetInstance('translator');
    $this->app->setLocale('ar');

    expect(thrownBy(fn () => locale()->route('missing'))->getMessage())->toBe('لا يوجد مسار باسم [missing] في هذا التطبيق.')
        ->and(thrownBy(fn () => locale()->route('missing', [], 'de'))->getMessage())->toBe('اللغة [de] غير مدعومة؛ اللغات المدعومة: en, ar, fr.');
});

test('it falls back to english when no translator is bound', function () {
    $this->app->setLocale('ar');
    unset($this->app['translator']);

    expect(MessageTranslator::get('route_not_defined', ['route' => 'missing']))->toBe('Route [missing] not defined.');
});

test('it registers the namespace in a real application', function () {
    $this->refreshApplication();

    expect(trans('localization::messages.route_not_defined', ['route' => 'x'], 'ar'))->toBe('المسار [x] غير معرّف.')
        ->and(trans('localization::messages.route_not_defined', ['route' => 'x'], 'en'))->toBe('Route [x] not defined.');
});
