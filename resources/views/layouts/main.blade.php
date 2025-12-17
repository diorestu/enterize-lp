<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $seo = $seo ?? \App\Helpers\SeoHelper::render('home');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- 1. Standard SEO --}}
    <title>{{ $seo->title }}</title>
    <meta name="description" content="{{ $seo->description }}">
    <meta name="keywords" content="{{ $seo->keywords }}">
    <link rel="canonical" href="{{ $seo->url }}">

    {{-- 2. Open Graph (Untuk WhatsApp, LinkedIn, FB) --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $seo->url }}">
    <meta property="og:title" content="{{ $seo->title }}">
    <meta property="og:description" content="{{ $seo->description }}">
    <meta property="og:image" content="{{ $seo->image }}">

    {{-- 3. Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo->title }}">
    <meta name="twitter:description" content="{{ $seo->description }}">
    <meta name="twitter:image" content="{{ $seo->image }}">

    @include('layouts.style')
</head>

<body>
    @yield('content')

    <!-- ======= Back to Top =======-->
    <button id="back-to-top"><i class="bi bi-arrow-up-short"></i></button>
    <!-- End Back to top-->
    @include('layouts.script')
</body>

</html>
