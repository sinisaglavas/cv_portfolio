<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('portfolio.cv_preview') }} — Siniša Glavaš</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v=2">
</head>
<body>
<main class="container cv-page">
    <a class="text-link" href="{{ route('portfolio', ['locale' => $locale]) }}#projects">← {{ __('portfolio.back') }}</a>
    <div class="cv-toolbar">
        <div>
            <p class="eyebrow">SINIŠA GLAVAŠ / CV</p>
            <h1>{{ __('portfolio.cv_preview') }}</h1>
        </div>
        <a class="button button-dark" href="{{ route('cv.download', ['v' => $cvVersion]) }}">{{ __('portfolio.download_cv') }} <span aria-hidden="true">↓</span></a>
    </div>
    <p class="cv-fallback">{{ __('portfolio.pdf_fallback') }} <a href="{{ route('cv.preview', ['v' => $cvVersion]) }}">{{ __('portfolio.open_pdf') }} ↗</a></p>
    <object class="cv-document" data="{{ route('cv.preview', ['v' => $cvVersion]) }}" type="application/pdf" aria-label="{{ __('portfolio.cv_preview') }}">
        <p>{{ __('portfolio.pdf_fallback') }} <a href="{{ route('cv.preview', ['v' => $cvVersion]) }}">{{ __('portfolio.open_pdf') }}</a></p>
    </object>
</main>
</body>
</html>
