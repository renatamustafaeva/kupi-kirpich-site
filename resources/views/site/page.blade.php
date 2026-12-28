<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
@production
<link rel="canonical" href="{{ url()->current() }}">
@else
<meta name="robots" content="noindex, nofollow">
@endproduction
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU"><meta property="og:site_name" content="СевБрик">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ asset('img/ob-kamen.jpg') }}">
<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<script type="application/ld+json">{!! json_encode($organization + ['url' => url('/'), 'logo' => asset('img/logo.png')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@foreach ($schemas as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endforeach
<link href="/css/fonts.css?v={{ filemtime(public_path('css/fonts.css')) }}" rel="stylesheet">
<link href="/css/site.css?v={{ filemtime(public_path('css/site.css')) }}" rel="stylesheet">
@if ($content->edit)
<link href="/css/editor.css?v={{ filemtime(public_path('css/editor.css')) }}" rel="stylesheet">
@endif
</head>
<body>
{{ $content->common('header') }}
{{ $content->common('mnav') }}
<main>
{{ $body }}
@if ($hasForm)
{{ $content->common('final') }}
@endif
</main>
{{ $content->common('footer') }}
{{ $content->common('cookie') }}
{{ $content->common('req') }}
<dialog id="docv" aria-label="Документ"><div class="in"><button class="x" type="button" aria-label="Закрыть" data-close>×</button><img id="docimg" src="" alt=""></div></dialog>

<script>window.SB={{ Js::from($js) }}</script>
@if ($content->edit)
<script src="/js/editor.js?v={{ filemtime(public_path('js/editor.js')) }}"></script>
@elseif (auth()->user()?->is_admin)
<a href="?edit=1" style="position:fixed;right:16px;bottom:16px;z-index:60;padding:12px 18px;background:#B0502F;color:#fff;text-decoration:none">Редактировать страницу</a>
@endif
<script src="/js/site.js?v={{ filemtime(public_path('js/site.js')) }}"></script>
</body>
</html>
