@php
    $seoBase = rtrim(config('seo.url'), '/');
    $seoPath = trim(request()->path(), '/');
    $seoCanonical = $seoPath === '' ? $seoBase . '/' : $seoBase . '/' . $seoPath;

    $seoTitle = trim($__env->yieldContent('title')) ?: config('seo.title');
    $seoDescription = trim($__env->yieldContent('meta_description')) ?: config('seo.description');

    $seoImagePath = trim($__env->yieldContent('meta_image')) ?: config('seo.image');
    $seoImage = \Illuminate\Support\Str::startsWith($seoImagePath, ['http://', 'https://'])
        ? $seoImagePath
        : $seoBase . '/' . ltrim($seoImagePath, '/');

    $seoIsPublic = request()->is('/');
    $seoRobots = trim($__env->yieldContent('robots'))
        ?: ($seoIsPublic
            ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'
            : 'noindex, nofollow, noarchive');

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'GovernmentOrganization',
                '@id' => $seoBase . '/#organizacao',
                'name' => 'Cerinter SC – Central de Transporte e Transferência de Pacientes',
                'alternateName' => [
                    'Cerinter SC',
                    'CerinterSC',
                    'CERINTER',
                    'Central de Transporte da Secretaria de Estado da Saúde de Santa Catarina',
                ],
                'url' => $seoBase . '/',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $seoBase . '/img/logo_menor.png',
                ],
                'image' => $seoImage,
                'description' => config('seo.description'),
                'areaServed' => [
                    '@type' => 'State',
                    'name' => 'Santa Catarina',
                    'containedInPlace' => [
                        '@type' => 'Country',
                        'name' => 'Brasil',
                    ],
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressRegion' => 'SC',
                    'addressCountry' => 'BR',
                ],
                'parentOrganization' => [
                    '@type' => 'GovernmentOrganization',
                    'name' => 'Secretaria de Estado da Saúde de Santa Catarina',
                    'url' => 'https://www.saude.sc.gov.br/',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $seoBase . '/#website',
                'url' => $seoBase . '/',
                'name' => config('seo.site_name'),
                'description' => config('seo.description'),
                'inLanguage' => 'pt-BR',
                'publisher' => ['@id' => $seoBase . '/#organizacao'],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $seoCanonical . '#webpage',
                'url' => $seoCanonical,
                'name' => $seoTitle,
                'description' => $seoDescription,
                'isPartOf' => ['@id' => $seoBase . '/#website'],
                'about' => ['@id' => $seoBase . '/#organizacao'],
                'inLanguage' => 'pt-BR',
                'primaryImageOfPage' => [
                    '@type' => 'ImageObject',
                    'url' => $seoImage,
                ],
            ],
        ],
    ];
@endphp
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<meta name="keywords" content="{{ config('seo.keywords') }}">
<meta name="author" content="{{ config('seo.author') }}">
<meta name="robots" content="{{ $seoRobots }}">
<meta name="googlebot" content="{{ $seoRobots }}">
<meta name="language" content="pt-BR">
<meta name="theme-color" content="{{ config('seo.theme_color') }}">
<meta name="format-detection" content="telephone=no">

@if (config('seo.google_verification'))
<meta name="google-site-verification" content="{{ config('seo.google_verification') }}">
@endif
@if (config('seo.bing_verification'))
<meta name="msvalidate.01" content="{{ config('seo.bing_verification') }}">
@endif

<link rel="canonical" href="{{ $seoCanonical }}">
<link rel="alternate" hreflang="pt-BR" href="{{ $seoCanonical }}">
<link rel="alternate" hreflang="x-default" href="{{ $seoBase }}/">

{{-- Open Graph (Facebook, WhatsApp, LinkedIn) --}}
<meta property="og:locale" content="{{ config('seo.locale') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('seo.site_name') }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="{{ config('seo.image_width') }}">
<meta property="og:image:height" content="{{ config('seo.image_height') }}">
<meta property="og:image:alt" content="{{ config('seo.image_alt') }}">

{{-- Twitter / X --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{{ config('seo.image_alt') }}">

{{-- Dados estruturados para o Google (rich results) --}}
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
