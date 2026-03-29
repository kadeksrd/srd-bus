<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Dynamic Title via Inertia --}}
    <title inertia>{{ config('sipetik.seo.site_name') }}</title>

    {{-- Preconnect for performance --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Indonesian-optimized Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@700;800&display=swap" rel="stylesheet">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <meta name="theme-color" content="#e51919">

    {{-- SEO Meta (overridden per-page via InertiaHead) --}}
    <meta name="description" content="{{ config('sipetik.seo.description') }}">
    <meta name="keywords" content="{{ config('sipetik.seo.keywords') }}">
    <meta property="og:site_name" content="{{ config('sipetik.seo.site_name') }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="{{ config('sipetik.seo.twitter') }}">

    {{-- Structured Data: Organization --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "{{ config('sipetik.seo.site_name') }}",
        "url": "{{ config('app.url') }}",
        "description": "{{ config('sipetik.seo.description') }}"
    }
    </script>

    {{-- Tracking pixels (GA4 / Meta / TikTok) --}}
    @if(app(\App\Services\TrackingService::class)->any())
        {!! app(\App\Services\TrackingService::class)->headScripts() !!}
    @endif

    @routes
    @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>
<body class="font-sans antialiased bg-surface-light text-gray-900">

    {{-- Tracking noscript tags --}}
    @if(app(\App\Services\TrackingService::class)->any())
        {!! app(\App\Services\TrackingService::class)->bodyNoscript() !!}
    @endif

    @inertia

</body>
</html>
