<?php

declare(strict_types=1);

return [

    'none' => 'لا يوجد',

    'canonical_redirect' => 'إعادة توجيه أساسية',

    'locale_helper_removed' => 'أُزيلت الصيغة locale($code) بعد الإصدار 1.x؛ مرّر اللغة إلى الدالة بدلًا من ذلك، مثل locale()->route($name, $parameters, $code).',

    'locale_code_invalid' => '[:locale] ليس رمز لغة صالحًا.',

    'locale_unsupported' => 'اللغة [:locale] غير مدعومة؛ اللغات المدعومة: :supported.',

    'store_unknown' => 'مخزن التفضيلات [:store] غير معروف؛ استخدم session أو cookie.',

    'session_not_started' => 'حفظ اللغة في الجلسة يتطلب جلسة بدأت بالفعل؛ أضف الوسيط StartSession (موجود في مجموعة web) إلى هذا المسار.',

    'route_not_defined' => 'المسار [:route] غير معرّف.',

    'route_not_localized' => 'المسار [:route] غير مسجّل داخل Route::localized().',

    'route_variant_missing' => 'المسار [:route] ليس له نسخة باللغة [:locale]؛ امسح ذاكرة المسارات المؤقتة بعد تغيير اللغات المدعومة.',

    'route_key_missing' => 'معامل المسار [:parameter] (:class) ليس له مفتاح مسار باللغة [:locale].',

    'routes_cached' => 'لا يمكن لـ Route::localized() تسجيل مسارات أثناء تحميل ذاكرة المسارات المؤقتة.',

    'routes_nested' => 'لا يمكن تضمين Route::localized() داخل Route::localized() آخر.',

    'route_outside_prefix' => 'المسار المترجم [:uri] خارج بادئة لغته [:prefix].',

    'route_name_reserved' => 'اسم المسار [:route] يستخدم البادئة المحجوزة ":prefix".',

    'route_translations_invalid' => 'ترجمات المسارات للغة [:locale] (routes.php) يجب أن تحوّل مقاطع الرابط إلى مقاطع غير فارغة بلا "/" أو "{" أو "}" أو "?" أو "#" أو "%" أو مسافات؛ القيمة الحالية [:segment].',

    'route_name_taken' => 'اسم المسار المترجم [:route] مسجّل بالفعل.',

    'route_collision' => 'المسار المترجم [:methods :uri] (:route) يتعارض مع المسار المسجّل بالفعل [:existing].',

    'resolver_invalid' => 'المُحدِّد [:resolver] يجب أن ينفّذ :contract.',

    'profile_unknown' => 'ملف المُحدِّدات [:profile] غير معروف؛ الملفات المهيّأة: :profiles.',

    'config' => [
        'legacy' => 'الملف config/Pharaonic/localization.php هو إعدادات الإصدار 1.x، ولم يعد هذا الإصدار يقرؤه. احذفه، وانشر الملف الجديد بالأمر `php artisan vendor:publish --tag=localization-config`، واتبع UPGRADING.md.',
        'app_locale_invalid' => 'يجب أن يكون app.locale رمز لغة صالحًا، مثل "en".',
        'supported_invalid' => 'يجب أن يكون localization.supported قائمة غير فارغة من رموز اللغات، أو null.',
        'supported_code_invalid' => 'يحتوي localization.supported على [:code]، وهو ليس رمز لغة صالحًا.',
        'supported_duplicate' => 'يذكر localization.supported كلًّا من [:first] و[:second]، وهما اللغة نفسها.',
        'default_unsupported' => 'اللغة app.locale [:locale] غير موجودة في localization.supported [:supported]. أضفها كما هي مكتوبة في app.locale.',
        'prefixes_invalid' => 'يجب أن يكون localization.path.prefixes مصفوفة من اللغة => البادئة.',
        'prefix_unsupported' => 'يحتوي localization.path.prefixes على بادئة للغة [:locale]، وهي ليست لغة مدعومة.',
        'prefix_malformed' => 'يجب أن يتكوّن localization.path.prefixes.:locale من حروف إنجليزية صغيرة وأرقام وشرطات مفردة، مثل "pt-br".',
        'prefix_shared' => 'اللغتان [:first] و[:second] تشتركان في بادئة الرابط [:prefix].',
        'resolvers_invalid' => 'يجب أن يكون localization.resolvers مصفوفة من الملف => قائمة المُحدِّدات.',
        'resolvers_entry_invalid' => 'يجب أن يكون كل عنصر في localization.resolvers قائمة مسمّاة من المُحدِّدات.',
        'resolver_unknown' => 'يحتوي localization.resolvers.:profile على [:resolver]؛ استخدم :built_in أو صنفًا ينفّذ :contract.',
        'resolver_duplicate' => 'يذكر localization.resolvers.:profile أحد المُحدِّدات مرتين.',
        'locales_invalid' => 'يجب أن يكون localization.locales مصفوفة من اللغة => البيانات الوصفية.',
        'locales_entry_invalid' => 'يجب أن يربط localization.locales رموز اللغات بمصفوفات بيانات وصفية.',
        'locales_duplicate' => 'يذكر localization.locales كلًّا من [:first] و[:second]، وهما اللغة نفسها.',
        'locales_keys_invalid' => 'يجب أن يستخدم localization.locales.:locale مفاتيح نصية غير فارغة.',
        'locales_direction_invalid' => 'يجب أن تكون قيمة localization.locales.:locale.direction هي ltr أو rtl.',
        'locales_value_invalid' => 'يجب أن تكون قيمة localization.locales.:locale.:key نصًّا غير فارغ.',
        'section_invalid' => 'يجب أن يكون localization.:option مصفوفة.',
        'boolean_invalid' => 'يجب أن تكون قيمة localization.:option هي true أو false.',
        'nullable_boolean_invalid' => 'يجب أن تكون قيمة localization.:option هي true أو false أو null.',
        'string_invalid' => 'يجب أن تكون قيمة localization.:option نصًّا غير فارغ.',
        'cookie_minutes_invalid' => 'يجب أن تكون قيمة localization.cookie.minutes عددًا صحيحًا موجبًا.',
        'cookie_same_site_invalid' => 'يجب أن تكون قيمة localization.cookie.same_site هي lax أو strict أو none أو null.',
        'header_name_invalid' => 'يجب أن يكون localization.header.name اسم ترويسة HTTP صالحًا.',
    ],

    'doctor' => [
        'description' => 'فحص إعدادات الترجمة والمُحدِّدات والمسارات المترجمة',
        'default' => 'اللغة الافتراضية [:locale] (app.locale)، اللغات المدعومة: :supported.',
        'not_cacheable' => 'يحتوي pharaonic.localization على كائنات أو دوال مجهولة، لذلك لا يستطيع config:cache تخزينه.',
        'resolver_unbuildable' => 'تعذّر إنشاء المُحدِّد [:resolver] في الملف [:profile]: :error',
        'resolver_invalid' => 'المُحدِّد [:resolver] في الملف [:profile] لا ينفّذ :contract.',
        'profiles' => 'ملفات المُحدِّدات: :profiles.',
        'alias_overridden' => 'الاسم المستعار للوسيط "localization" يشير إلى صنف آخر؛ المسارات التفاوضية تحتاج :middleware.',
        'name_conflict' => 'اسم المسار [:route] يشير إلى مسار آخر؛ أعد تسمية المسار المكرر.',
        'locales_mismatch' => 'المسار المترجم [:route] لا يطابق اللغات المدعومة (الناقصة: :missing؛ غير المعروفة: :unknown)؛ شغّل route:clear أو route:cache مرة أخرى.',
        'routes_checked' => 'تم فحص :count مسارًا مترجمًا (:logical منطقيًّا).',
        'route_error' => 'المسار [:uri]: :error',
        'session_without_middleware' => 'المسار [:uri] يستخدم مُحدِّد الجلسة بدون StartSession؛ لن يطابق أبدًا.',
        'cookie_without_middleware' => 'المسار [:uri] يقرأ ملف تعريف الارتباط للغة بدون EncryptCookies؛ سيقرأ القيمة الخام.',
        'summary' => 'الأخطاء: :errors، التحذيرات: :warnings.',
    ],

];
