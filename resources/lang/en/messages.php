<?php

declare(strict_types=1);

return [

    'none' => 'none',

    'canonical_redirect' => 'canonical redirect',

    'locale_helper_removed' => 'locale($code) was removed after 1.x; pass the locale to the method instead, e.g. locale()->route($name, $parameters, $code).',

    'locale_code_invalid' => '[:locale] is not a valid locale code.',

    'locale_unsupported' => 'Locale [:locale] is not supported; supported locales: :supported.',

    'store_unknown' => 'Unknown preference store [:store]; use session or cookie.',

    'session_not_started' => 'Remembering a locale in the session needs a started session; add the StartSession middleware (the web group has it) to this route.',

    'route_not_defined' => 'Route [:route] not defined.',

    'route_not_localized' => 'Route [:route] is not registered inside Route::localized().',

    'route_variant_missing' => 'Route [:route] has no [:locale] variant; clear the route cache after changing the supported locales.',

    'route_key_missing' => 'Route parameter [:parameter] (:class) has no route key in [:locale].',

    'routes_cached' => 'Route::localized() cannot register routes while the route cache is loaded.',

    'routes_nested' => 'Route::localized() cannot be nested inside another Route::localized().',

    'route_outside_prefix' => 'Localized route [:uri] is outside its locale prefix [:prefix].',

    'route_name_reserved' => 'Route name [:route] uses the reserved ":prefix" prefix.',

    'route_translations_invalid' => 'Route translations for [:locale] (routes.php) must map URI segments to non-empty segments without "/", "{", "}", "?", "#", "%" or spaces; got [:segment].',

    'route_name_taken' => 'Localized route name [:route] is already registered.',

    'route_collision' => 'Localized route [:methods :uri] (:route) collides with the already registered route [:existing].',

    'resolver_invalid' => 'Resolver [:resolver] must implement :contract.',

    'profile_unknown' => 'Unknown resolver profile [:profile]; configured profiles: :profiles.',

    'config' => [
        'legacy' => 'config/Pharaonic/localization.php is the 1.x configuration, which this version no longer reads. Delete it, publish the new file with `php artisan vendor:publish --tag=localization-config`, and follow UPGRADING.md.',
        'app_locale_invalid' => 'app.locale must be a valid locale code, e.g. "en".',
        'supported_invalid' => 'localization.supported must be a non-empty list of locale codes, or null.',
        'supported_code_invalid' => 'localization.supported contains [:code], which is not a valid locale code.',
        'supported_duplicate' => 'localization.supported lists [:first] and [:second], which are the same locale.',
        'default_unsupported' => 'app.locale [:locale] is not in localization.supported [:supported]. Add it exactly as written in app.locale.',
        'prefixes_invalid' => 'localization.path.prefixes must be an array of locale => prefix.',
        'prefix_unsupported' => 'localization.path.prefixes has a prefix for [:locale], which is not a supported locale.',
        'prefix_malformed' => 'localization.path.prefixes.:locale must be lowercase letters, digits and single hyphens, e.g. "pt-br".',
        'prefix_shared' => 'Locales [:first] and [:second] share the URL prefix [:prefix].',
        'resolvers_invalid' => 'localization.resolvers must be an array of profile => resolver list.',
        'resolvers_entry_invalid' => 'Each localization.resolvers entry must be a named list of resolvers.',
        'resolver_unknown' => 'localization.resolvers.:profile has [:resolver]; use :built_in or a class implementing :contract.',
        'resolver_duplicate' => 'localization.resolvers.:profile lists a resolver twice.',
        'locales_invalid' => 'localization.locales must be an array of locale => metadata.',
        'locales_entry_invalid' => 'localization.locales must map locale codes to metadata arrays.',
        'locales_duplicate' => 'localization.locales lists [:first] and [:second], which are the same locale.',
        'locales_keys_invalid' => 'localization.locales.:locale must use non-empty string keys.',
        'locales_direction_invalid' => 'localization.locales.:locale.direction must be ltr or rtl.',
        'locales_value_invalid' => 'localization.locales.:locale.:key must be a non-empty string.',
        'section_invalid' => 'localization.:option must be an array.',
        'boolean_invalid' => 'localization.:option must be true or false.',
        'nullable_boolean_invalid' => 'localization.:option must be true, false or null.',
        'string_invalid' => 'localization.:option must be a non-empty string.',
        'cookie_minutes_invalid' => 'localization.cookie.minutes must be a positive integer.',
        'cookie_same_site_invalid' => 'localization.cookie.same_site must be lax, strict, none or null.',
        'header_name_invalid' => 'localization.header.name must be a valid HTTP header name.',
    ],

    'doctor' => [
        'description' => 'Check the localization configuration, resolvers and localized routes',
        'default' => 'Default locale [:locale] (app.locale), supported: :supported.',
        'not_cacheable' => 'pharaonic.localization holds objects or closures, so config:cache cannot store it.',
        'resolver_unbuildable' => 'Resolver [:resolver] of profile [:profile] cannot be built: :error',
        'resolver_invalid' => 'Resolver [:resolver] of profile [:profile] does not implement :contract.',
        'profiles' => 'Resolver profiles: :profiles.',
        'alias_overridden' => 'The "localization" middleware alias points elsewhere; negotiated routes need :middleware.',
        'name_conflict' => 'Route name [:route] resolves to another route; rename the duplicate.',
        'locales_mismatch' => 'Localized route [:route] does not match the supported locales (missing: :missing; unknown: :unknown); run route:clear or route:cache again.',
        'routes_checked' => ':count localized routes (:logical logical) checked.',
        'route_error' => 'Route [:uri]: :error',
        'session_without_middleware' => 'Route [:uri] uses the session resolver without StartSession; it will never match.',
        'cookie_without_middleware' => 'Route [:uri] reads the locale cookie without EncryptCookies; it reads the raw value.',
        'summary' => ':errors error(s), :warnings warning(s).',
    ],

];
