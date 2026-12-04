## Laravel Localization (pharaonic/laravel-localization)

Localized routing for Laravel in two modes: path mode (`Route::localized()` registers static, cacheable routes per locale: `/products`, `/ar/products`, `/fr/produits`) and negotiated mode (the `localization` middleware picks the locale from an ordered resolver profile without changing the URL, for APIs). The `localization-development` skill holds the full API, the configuration and the diagnostics; it is a Boost 2 addition, and Boost 1, the release for Laravel 10, installs this guideline only.

### Conventions

- Configuration is `config/pharaonic/localization.php` (`pharaonic.localization.*`). The default locale is Laravel's `app.locale` and must be in `supported`; translation fallback stays with `app.fallback_locale`. Never add a `default` or `fallback` key.
- Build localized URLs with `locale()->route($name, $parameters, $locale)`, never with the reserved `localized.{locale}.{name}` route names. Laravel's `route('products.index')` returns the default-locale URL.
- A locale in the URL always wins: `/ar/products` is Arabic whatever the user, session, cookie or browser prefers, and `/products` is always the default locale.
- Nothing is automatic: no redirect from a preference, no write to the session, a cookie or the user. Store a choice with `locale()->remember($locale, 'session'|'cookie')` from your own route.
- Localized routes use controller actions, so `route:cache` works; run it again after changing `supported`, `path.prefixes` or `lang/{locale}/routes.php`.
- Translate URL segments in `lang/{locale}/routes.php`; give a model a per-locale slug with the `HasLocalizedRouteKey` contract.

### Main features

@verbatim
<code-snippet name="Path mode: one static route per locale" lang="php">
// config/pharaonic/localization.php: 'supported' => ['en', 'ar', 'fr'], app.locale = 'en'
Route::localized(function (): void {
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
});
// /products/5 (en), /ar/products/5, /fr/products/5; /en/products/5 redirects (301) to /products/5

locale()->route('products.show', ['product' => 5], 'ar'); // "https://example.com/ar/products/5"
locale()->switchUrl('fr');                                 // current page in French, or null
locale()->hreflangs();                                     // ['en' => ..., 'ar' => ..., 'fr' => ..., 'x-default' => ...]
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Negotiated mode for APIs" lang="php">
// 'resolvers' => ['api' => ['user', 'header'], 'web' => ['user', 'session', 'cookie', 'header']]
Route::middleware(['auth:sanctum', 'localization'])->get('/api/me', MeController::class);       // profile "api"
Route::middleware(['web', 'localization:web'])->get('/dashboard', DashboardController::class); // profile "web"

locale()->current(); // "ar"
locale()->source();  // "path", "user", "session", "cookie", "header", a resolver class, "default"
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Language attributes and switcher in Blade" lang="blade">
<html lang="{{ locale()->normalize(locale()->current()) }}" dir="{{ locale()->direction() }}">

@foreach (locale()->supported() as $code)
    @if ($url = locale()->switchUrl($code))
        <a href="{{ $url }}" hreflang="{{ locale()->normalize($code) }}">{{ locale()->nativeName($code) }}</a>
    @endif
@endforeach
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Check the setup" lang="bash">
php artisan localization:doctor   # exits 1 on configuration, resolver or stale route-cache errors
</code-snippet>
@endverbatim
