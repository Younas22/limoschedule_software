@php
    // Web font for the current language's script, loaded only for that
    // language. Latin text keeps Plus Jakarta Sans (loaded in app.css); the
    // font-family stacks per language live in resources/css/locale-fonts.css.
    $localeFonts = [
        'ar' => 'IBM+Plex+Sans+Arabic:wght@400;500;600;700',
        'ur' => 'Noto+Nastaliq+Urdu:wght@400..700',
        'fa' => 'Vazirmatn:wght@400..800',
        'he' => 'Heebo:wght@400..800',
        'hi' => 'Noto+Sans+Devanagari:wght@400..800',
        'bn' => 'Hind+Siliguri:wght@400;500;600;700',
        'th' => 'Noto+Sans+Thai:wght@400..800',
        'zh' => 'Noto+Sans+SC:wght@400..800',
        'ja' => 'Noto+Sans+JP:wght@400..800',
        'ko' => 'Noto+Sans+KR:wght@400..800',
        'ru' => 'Manrope:wght@400..800',
        'uk' => 'Manrope:wght@400..800',
        'bg' => 'Manrope:wght@400..800',
        'el' => 'Manrope:wght@400..800',
    ];
    $localeFont = $localeFonts[strtolower(substr(app()->getLocale(), 0, 2))] ?? null;
@endphp

@if ($localeFont)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ $localeFont }}&display=swap">
@endif
