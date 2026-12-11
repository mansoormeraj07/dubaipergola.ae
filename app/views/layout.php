<?php
$meta = ($meta ?? []) + ['title' => site('brand'), 'description' => '', 'image' => null, 'type' => 'website', 'noindex' => false, 'canonical' => null];
$canonical = url($meta['canonical'] ?? current_path());
$ogImage = ($meta['image'] ? image_url($meta['image']) : null) ?? image_url('pergola-louvered-villa') ?? url('/assets/img/site/og-default.png');
$crumbs = $crumbs ?? null;
$noindex = $meta['noindex'] || config('env') !== 'production';
?><!doctype html>
<html lang="en-AE">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($noindex): ?><meta name="robots" content="noindex, follow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large"><?php endif ?>

<meta property="og:type" content="<?= e($meta['type']) ?>">
<meta property="og:site_name" content="<?= e(site('brand')) ?>">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:locale" content="en_AE">
<meta name="twitter:card" content="summary_large_image">
<meta name="geo.region" content="AE-DU">
<meta name="geo.placename" content="Dubai">
<meta name="theme-color" content="#15171a">
<?php if ($v = config('analytics.gsc_verification')): ?><meta name="google-site-verification" content="<?= e($v) ?>"><?php endif ?>
<?php if ($v = config('analytics.bing_verification')): ?><meta name="msvalidate.01" content="<?= e($v) ?>"><?php endif ?>

<link rel="preload" href="/assets/fonts/inter-var.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/instrument-serif-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<link rel="icon" href="/assets/img/site/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/site/logo-mark.png">
<link rel="manifest" href="/site.webmanifest">
<?= Seo::jsonld($schema ?? []) ?>
<?php if ($ga = config('analytics.ga4_id')): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= e($ga) ?>');</script>
<?php endif ?>
</head>
<body class="<?= current_path() === '/' ? 'is-home' : 'is-inner' ?>">
<a class="skip" href="#main">Skip to content</a>
<?= view('partials/header') ?>
<main id="main">
<?php if ($crumbs): ?>
<nav class="crumbs wrap" aria-label="Breadcrumb"><ol>
<?php foreach ($crumbs as $i => [$name, $path]): ?>
<li><?php if ($i < count($crumbs) - 1): ?><a href="<?= e($path) ?>"><?= e($name) ?></a><?php else: ?><span aria-current="page"><?= e($name) ?></span><?php endif ?></li>
<?php endforeach ?>
</ol></nav>
<?php endif ?>
<?= $content ?>
</main>
<?= view('partials/footer') ?>
<a class="wa-float" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" data-track="whatsapp_float">
<svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.2.6 4.4 1.7 6.3L3.2 28.8l7.1-1.8c1.8 1 3.8 1.5 5.8 1.5 7 0 12.7-5.7 12.7-12.6S23 3 16 3zm0 23.1c-1.9 0-3.7-.5-5.3-1.4l-.4-.2-4.2 1.1 1.1-4.1-.3-.4c-1-1.6-1.6-3.5-1.6-5.4C5.3 9.9 10.1 5.2 16 5.2s10.6 4.7 10.6 10.5S21.9 26.1 16 26.1zm5.8-7.8c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.2-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.5c.2.2 2.4 3.6 5.7 5 .8.3 1.4.5 1.9.7.8.3 1.5.2 2.1.1.6-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.3-.7-.4z"/></svg>
<span>WhatsApp</span>
</a>
<script src="<?= asset('js/site.js') ?>" defer></script>
</body>
</html>
