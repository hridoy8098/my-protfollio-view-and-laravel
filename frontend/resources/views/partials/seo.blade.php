{{--
    Server-rendered SEO head tags for crawlers and social unfurlers.

    Every element carries data-inertia="<key>" matching the Vue <Head> keys
    rendered by <SeoHead>. On hydration Inertia's head manager swaps these in
    place instead of appending duplicates. The <title> in the layout stays
    plain so Vue's managed title replaces it cleanly.
--}}
@if (! empty($seo))
    <meta data-inertia="description" name="description" content="{{ $seo['description'] }}">
    <meta data-inertia="robots" name="robots" content="{{ $seo['robots'] }}">
    <link data-inertia="canonical" rel="canonical" href="{{ $seo['canonical'] }}">

    <meta data-inertia="og:site_name" property="og:site_name" content="{{ $seo['site_name'] }}">
    <meta data-inertia="og:locale" property="og:locale" content="{{ $seo['locale'] }}">
    <meta data-inertia="og:type" property="og:type" content="{{ $seo['og']['type'] }}">
    <meta data-inertia="og:title" property="og:title" content="{{ $seo['og']['title'] }}">
    <meta data-inertia="og:description" property="og:description" content="{{ $seo['og']['description'] }}">
    <meta data-inertia="og:url" property="og:url" content="{{ $seo['og']['url'] }}">
    @if (! empty($seo['og']['image']))
        <meta data-inertia="og:image" property="og:image" content="{{ $seo['og']['image'] }}">
        @if (! empty($seo['og']['image_width']))
            <meta data-inertia="og:image:width" property="og:image:width" content="{{ $seo['og']['image_width'] }}">
        @endif
        @if (! empty($seo['og']['image_height']))
            <meta data-inertia="og:image:height" property="og:image:height" content="{{ $seo['og']['image_height'] }}">
        @endif
        @if (! empty($seo['og']['image_alt']))
            <meta data-inertia="og:image:alt" property="og:image:alt" content="{{ $seo['og']['image_alt'] }}">
        @endif
    @endif

    @if (! empty($seo['article']))
        @if (! empty($seo['article']['published_time']))
            <meta data-inertia="article:published_time" property="article:published_time" content="{{ $seo['article']['published_time'] }}">
        @endif
        @if (! empty($seo['article']['modified_time']))
            <meta data-inertia="article:modified_time" property="article:modified_time" content="{{ $seo['article']['modified_time'] }}">
        @endif
        @if (! empty($seo['article']['author']))
            <meta data-inertia="article:author" property="article:author" content="{{ $seo['article']['author'] }}">
        @endif
        @if (! empty($seo['article']['section']))
            <meta data-inertia="article:section" property="article:section" content="{{ $seo['article']['section'] }}">
        @endif
        @if (! empty($seo['article']['tags']))
            <meta data-inertia="article:tag" property="article:tag" content="{{ implode(', ', $seo['article']['tags']) }}">
        @endif
    @endif

    <meta data-inertia="twitter:card" name="twitter:card" content="{{ $seo['twitter']['card'] }}">
    <meta data-inertia="twitter:title" name="twitter:title" content="{{ $seo['twitter']['title'] }}">
    <meta data-inertia="twitter:description" name="twitter:description" content="{{ $seo['twitter']['description'] }}">
    @if (! empty($seo['twitter']['image']))
        <meta data-inertia="twitter:image" name="twitter:image" content="{{ $seo['twitter']['image'] }}">
        @if (! empty($seo['twitter']['image_alt']))
            <meta data-inertia="twitter:image:alt" name="twitter:image:alt" content="{{ $seo['twitter']['image_alt'] }}">
        @endif
    @endif

    @foreach ($seo['schemas'] ?? [] as $schema)
        <script data-inertia="{{ $schema['key'] }}" type="application/ld+json">{!! $schema['json'] !!}</script>
    @endforeach
@endif
