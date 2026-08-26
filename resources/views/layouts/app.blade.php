<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="robots"
        content="@yield('robots', 'index, follow')"
    >

    <meta
        name="description"
        content="@yield(
            'description',
            'Aquashoes.uz — аквашузы для моря, бассейна, пляжа и спорта. Удобная нескользящая обувь для взрослых и детей.'
        )"
    >

    <meta name="author" content="Aquashoes.uz">

    <meta name="theme-color" content="#ffffff">

    {{-- Canonical --}}
    <link
        rel="canonical"
        href="@yield('canonical', url()->current())"
    >

    {{-- Favicon --}}
    <link
        rel="icon"
        href="{{ asset('favicon.ico') }}"
        type="image/x-icon"
    >

    {{-- Page title --}}
    <title>
        @yield('title', 'Aquashoes.uz — аквашузы для моря, бассейна и спорта')
    </title>

    {{-- Open Graph --}}
    <meta
        property="og:type"
        content="@yield('og_type', 'website')"
    >

    <meta
        property="og:title"
        content="@yield(
            'og_title',
            'Aquashoes.uz — аквашузы для моря, бассейна и спорта'
        )"
    >

    <meta
        property="og:description"
        content="@yield(
            'og_description',
            'Аквашузы для моря, бассейна, пляжа и спорта. Удобная нескользящая обувь для взрослых и детей.'
        )"
    >

    <meta
        property="og:url"
        content="@yield('og_url', url()->current())"
    >

    <meta
        property="og:site_name"
        content="Aquashoes.uz"
    >

    <meta
        property="og:locale"
        content="ru_RU"
    >

    @hasSection('og_image')
        <meta
            property="og:image"
            content="@yield('og_image')"
        >
    @endif

    {{-- Twitter / X --}}
    <meta
        name="twitter:card"
        content="summary_large_image"
    >

    <meta
        name="twitter:title"
        content="@yield(
            'twitter_title',
            'Aquashoes.uz — аквашузы для моря, бассейна и спорта'
        )"
    >

    <meta name="twitter:description" content="@yield('twitter_description', 'Аквашузы для моря, бассейна, пляжа и спорта.')">

    @hasSection('twitter_image')
        <meta name="twitter:image" content="@yield('twitter_image')">
    @endif

    {{-- JSON-LD --}}
    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Aquashoes.uz',
            'url' => config('app.url'),
            'description' => 'Интернет-магазин аквашузов для моря, бассейна, пляжа и спорта.',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => url('/products') . '?search={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp

    <script type="application/ld+json">
        @json($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    </script>

    {{-- Styles / Scripts --}}
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    @stack('head')
</head>

<body>

    {{-- Skip link для accessibility --}}
    <a href="#main-content" class="visually-hidden-focusable">
        Перейти к содержимому
    </a>

    <x-header />

    <main id="main-content">
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')

</body>
</html>