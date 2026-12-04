---
name: localization-development
description: Build multilingual Laravel routing with pharaonic/laravel-localization, covering locale-prefixed and translated routes (Route::localized), localized URLs and slugs, language switchers and hreflang, negotiated locales for APIs (resolver profiles and custom resolvers), stored preferences, signed URLs, configuration and the localization:doctor command. Use when adding languages or localized routes, generating URLs in another locale, choosing the locale of API responses, or debugging locale selection.
---

# Laravel Localization Development

## When to use this skill

Use this skill when routes or responses depend on a language: registering routes per locale, translating URL segments or model slugs, building links to another locale, rendering a language switcher or hreflang tags, negotiating the locale of an API from the user or `Accept-Language`, remembering a user's choice, or diagnosing why a locale was (not) picked.

## Setup

- `composer require pharaonic/laravel-localization` (requires `ext-intl`). The provider is auto-discovered.
- `php artisan vendor:publish --tag=localization-config` creates `config/pharaonic/localization.php`. It holds only strings, booleans and arrays, so `config:cache` works.
- The default locale is `app.locale`; the translation fallback is `app.fallback_locale`. The package reads both from Laravel and has no key for them.

| Key | Default | Meaning |
| --- | --- | --- |
| `supported` | `null` | Locale codes, e.g. `['en', 'ar', 'pt_BR']`. Must contain `app.locale` spelled exactly as there. `null` supports only `app.locale`. |
| `path.hide_default` | `true` | The default locale lives at unprefixed URLs (`/products`). With `false` every locale has a prefix and `/products` is a 404. |
| `path.canonical_redirect` | `true` | With `hide_default`, `GET`/`HEAD` `/{default}/...` redirects (301) to the unprefixed URL; otherwise a 404. |
| `path.prefixes` | `[]` | Prefix overrides, e.g. `['pt_BR' => 'br']`. The default prefix is the lowercase BCP 47 tag (`pt-br`). |
| `resolvers` | `web`: user, session, cookie, header; `api`: user, header | Named profiles: ordered lists of `user`, `session`, `cookie`, `header` or a resolver class name. |
| `session.key` | `locale` | Session key read by `session` and written by `remember()`. |
| `cookie.key`, `cookie.minutes`, `cookie.same_site`, `cookie.secure` | `locale`, one year, `lax`, `null` (follows `session.secure`) | Cookie read by `cookie` and written by `remember()`. |
| `header.name` | `Accept-Language` | Header read by `header`. |
| `locales` | `[]` | Metadata overrides per locale: `name`, `native`, `direction`, and any custom key such as `flag`. Without them, names come from ICU. |

Codes are matched regardless of case and `-`/`_`, but the package always returns the code as configured. Listing two spellings of one locale, or two locales with the same prefix, is an error.

## Path mode

```php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::localized(function (): void {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
});
```

With `supported` = `['en', 'ar', 'fr']` and `app.locale` = `en`: `/products` (`products.index`, en), `/ar/products` (`localized.ar.products.index`), `/fr/products` (`localized.fr.products.index`), and `/en/products` redirecting (301, GET/HEAD) to `/products` (`localized.redirect.products.index`). Unsupported prefixes such as `/de/products` are plain 404s, never redirected or guessed.

- Each route runs `SetPathLocale`: it applies the locale with `App::setLocale()`, sets `Content-Language`, and restores the previous locale when the request ends.
- Groups, prefixes, name prefixes, middleware, domains, `where`, optional parameters and resources keep working; outer prefixes come before the locale prefix (`/shop/ar/products`).
- Unnamed routes get `localized.{locale}.uri.{hash}`. A name starting with `localized.` inside `Route::localized()` is rejected; colliding URIs or names throw `InvalidLocalizationConfigurationException` at registration.
- Routes are static: `php artisan route:cache` works with controller actions (not closures). Rebuild the cache after changing `supported`, `path.prefixes` or route translations.

### Translated segments

```php
// lang/ar/routes.php (or resources/lang/ar/routes.php)
return ['products' => 'المنتجات', 'about' => 'من-نحن'];
// /ar/المنتجات/{product}, /ar/من-نحن
```

Only static segments inside `Route::localized()` are translated; placeholders never change. A missing translation keeps the original segment (no translator fallback). A translation must be one segment: no `/`, `{`, `}`, `?`, `#`, `%` or spaces.

### Localized route keys (slugs)

```php
use Pharaonic\Laravel\Localization\Contracts\HasLocalizedRouteKey;

class Post extends Model implements HasLocalizedRouteKey
{
    protected $casts = ['slugs' => 'array'];

    public function getLocalizedRouteKey(string $locale): ?string
    {
        return $this->slugs[$locale] ?? null;
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('slugs->'.app()->getLocale(), $value)->first();
    }
}
```

URL generation calls `getLocalizedRouteKey($locale)` for every parameter implementing the contract. The package sets the locale before `SubstituteBindings`, so `resolveRouteBinding()` reads the URL's locale from `app()->getLocale()`.

## The `locale()` manager

`locale()` returns the `Pharaonic\Laravel\Localization\LocalizationManager` singleton (also injectable). It keeps no request state.

```php
locale()->current();            // active App::getLocale()
locale()->default();            // app.locale
locale()->source();             // "path", "user", "session", "cookie", "header", a class name, "default", or null
locale()->mode();               // "path", "negotiated", or null outside a localized request
locale()->supported();          // ["en", "ar", "fr"]
locale()->isSupported('AR');    // true; 'ar-EG' is false (no fallback)
locale()->match('ar-EG');       // "ar" (exact, parent, then first configured variant), or null
locale()->normalize('pt_br');   // "pt-BR"; throws InvalidArgumentException when malformed

locale()->name('ar');           // "Arabic"
locale()->nativeName('ar');     // "العربية"
locale()->direction();          // "ltr" or "rtl" for the current locale
locale()->isRTL('ar');          // true
locale()->meta('flag', null, 'ar'); // custom metadata key, dot notation
locale()->metadata('ar');       // name, native, direction and custom keys

locale()->route('products.show', ['product' => 5], 'fr');        // absolute URL in French
locale()->route('products.show', 5, 'fr', false);                // "/fr/products/5"
locale()->signedRoute('invites.accept', ['invite' => $invite], locale: 'ar');
locale()->temporarySignedRoute('invites.accept', now()->addMinutes(30), ['invite' => $invite], locale: 'fr');

locale()->switchUrl('ar');      // current page in Arabic with its query string, or null
locale()->alternates();         // locale => absolute URL of the current page
locale()->hreflangs();          // BCP 47 tag => URL, plus x-default

locale()->preferred();          // the "web" profile's preference, without applying it
locale()->preferred('api');
locale()->remember('ar', 'session');  // or 'cookie'
locale()->forget('cookie');
```

- `route()` and the signed methods build only routes registered inside `Route::localized()`; use Laravel's `route()` for others. They throw `LocalizedRouteNotFoundException` (missing or not localized route), `UnsupportedLocaleException` (unsupported locale) or `MissingLocalizedRouteKeyException` (a model has no key in that locale), all in `Pharaonic\Laravel\Localization\Exceptions`.
- `switchUrl()`, `alternates()` and `hreflangs()` work on path-localized pages only; they return `null` / `[]` elsewhere, on signed URLs, and leave out locales where a model has no key. Nothing is added to views automatically.
- Deprecated 1.x aliases still work: `getName()`, `getNativeName()`, `getDirection()`, `isSupportedLocale()`, `getLanguage()`, `getRegion()`, `URL::LocalizedSignedRoute()`, `URL::temporaryLocalizedSignedRoute()`. Do not use them in new code. `locale('ar')` with an argument is removed and throws.

## Negotiated mode

```php
Route::middleware('localization')->get('/api/products', [ApiProductController::class, 'index']);        // profile "api"
Route::middleware(['web', 'localization:web'])->get('/account', AccountController::class);              // profile "web"
```

- Resolvers run in order; the first supported value wins, matched like `match()`. `null`, malformed or unsupported values fall through. Without a match the locale is `app.locale` and the source `default`.
- `user` reads `$request->user()->preferredLocale()` when the user implements Laravel's `HasLocalePreference`. `session` needs a started session (the `web` group) and never starts one. `cookie` reads the cookie as decrypted by `EncryptCookies` and never writes one. `header` parses `Accept-Language` with quality values.
- The middleware runs after authentication and before `SubstituteBindings` whatever order the route lists them in.
- Responses get `Content-Language` (unless already set); `Vary: Accept-Language` when `header` ran; and a `public` or `s-maxage` response becomes `private` when `user`, `session` or `cookie` decided.
- On a `Route::localized()` route the middleware does nothing: the path locale is authoritative.

### Custom resolvers

```php
use Illuminate\Http\Request;
use Pharaonic\Laravel\Localization\Contracts\LocaleResolver;

final class TenantLocaleResolver implements LocaleResolver
{
    public function __construct(private TenantRepository $tenants) {}

    public function resolve(Request $request): ?string
    {
        return $this->tenants->forHost($request->getHost())?->locale;
    }
}

// 'resolvers' => ['api' => [TenantLocaleResolver::class, 'user', 'header']]
```

The class is built from the container on each request; keep no request state in properties. Exceptions it throws are not caught. `source()` reports the class name when it wins. Closures are not accepted.

## Preferences

`remember($locale, 'session'|'cookie')` validates the locale (`UnsupportedLocaleException` otherwise) and stores the configured spelling. `session` needs a started session (otherwise a `RuntimeException`); `cookie` queues an HTTP-only cookie sent by Laravel's cookie middleware. The current request keeps its locale: redirect to `locale()->route(..., locale: $locale)` to switch now. Nothing writes to the user model. The package registers no route; put yours in the `web` group (CSRF).

## Diagnostics and messages

`php artisan localization:doctor` checks configuration, `config:cache` compatibility, custom resolvers, stale route caches, route-name conflicts, unknown profiles and missing session or cookie middleware, and exits with `1` on errors. Exception messages and doctor output are translated (English and Arabic) under the `localization` namespace; override them with `php artisan vendor:publish --tag=localization-translations`.

## Pitfalls

- `app.locale` missing from `supported`, or spelled differently (`en_US` vs `en-US`), is a configuration error.
- A new locale returns 404 until `route:cache` is rebuilt; `localization:doctor` reports the stale cache.
- Do not call `Route::localized()` from a package provider or at runtime while routes are cached; register localized routes in routes files.
- A cookie or session preference never changes a path-localized page; link to the localized URL or use `preferred()` to suggest one.
- `session` / `cookie` resolvers on routes without the `web` group never match.
- A signed URL is bound to its locale's path; sign a new one per locale instead of switching it.

## Testing

Configure the locales in the test (`config(['app.locale' => 'en', 'pharaonic.localization.supported' => ['en', 'ar']])`) before routes are registered, request localized URLs directly (`$this->get('/ar/products')`), send `withHeader('Accept-Language', 'ar')` or `actingAs($user)` for negotiated routes, and assert `App::getLocale()`, `locale()->source()` and the `Content-Language` header. Assert on exception classes, not their messages.
