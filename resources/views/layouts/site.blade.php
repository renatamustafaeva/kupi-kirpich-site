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
<script type="application/ld+json">{!! json_encode(config('site.organization') + ['url' => url('/'), 'logo' => asset('img/logo.png')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@if ($page === 'home')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect(config('site.faq'))->map(fn ($a, $q) => ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]])->values()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
@stack('schema')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link href="/css/site.css?v={{ filemtime(public_path('css/site.css')) }}" rel="stylesheet">
</head>
<body>
@production
@else
<div class="proto"><b>Черновик сайта.</b> Цены и тексты на согласовании.</div>
@endproduction

<header>
 <div class="wrap hd">
  <a class="logo" href="/" aria-label="СевБрик, завод гибкого камня, на главную"><img src="/img/logo-dark.svg" alt="СевБрик, завод гибкого камня" width="176" height="38"></a>
  <nav class="main" aria-label="Основное меню">
   <a href="/catalog">Каталог</a><a href="/ceny">Цены</a><a href="/partneram">Партнерам</a><a href="/montazh">Монтаж</a><a href="/proizvodstvo">Производство</a><a href="/kontakty">Контакты</a>
  </nav>
  <a class="tel" href="tel:+79219712178">+7 921 971-21-78</a>
  <button class="btn p na" type="button" data-open="req" data-topic="Прайс для партнеров">Получить прайс</button>
  <button class="burger" type="button" aria-label="Меню" aria-expanded="false" aria-controls="mnav"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h18M3 16h18"/></svg></button>
 </div>
</header>
<div class="mnav" id="mnav">
 <a href="/catalog">Каталог</a><a href="/palitra">Палитра 24 цвета</a><a href="/ceny">Цены, доставка и оплата</a><a href="/partneram">Партнерам</a><a href="/montazh">Монтаж</a><a href="/kalkulyator">Калькулятор</a><a href="/proizvodstvo">Производство и шоу-рум</a><a href="/kontakty">Контакты</a>
 <button class="btn p" type="button" data-open="req" data-topic="Прайс для партнеров">Получить прайс</button>
 <div class="c"><a href="tel:+79219712178">+7 921 971-21-78</a><a href="https://t.me/gibkir88" target="_blank" rel="noopener">Telegram</a><span>Пн–Пт 10–18, Парголово</span></div>
</div>

<main>
@yield('content')

@unless (in_array($page, ['kontakty', 'partneram', 'politika', 'soglashenie', 'cookie']))
<section class="dk band" id="final">
 <div class="wrap split" style="align-items:start">
  <div>
   <h2>Пришлем прайс и образцы</h2>
   <p class="lead mute" style="margin-top:20px">Оставьте телефон, перезвоним в рабочее время. Работаем с заказами от 10 м². Частный заказ меньшего объема рассмотрим по заявке.</p>
   <div class="row" style="margin-top:28px;gap:28px"><a href="tel:+79219712178" style="text-decoration:none;font-size:22px;font-weight:500">+7 921 971-21-78</a><a href="https://t.me/gibkir88" target="_blank" rel="noopener">Telegram</a><a href="https://vk.ru/club237170300" target="_blank" rel="noopener">ВКонтакте</a></div>
  </div>
  <form id="ff" novalidate><input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp">
   <div class="two">
    <div class="f"><label for="fn">Имя</label><input id="fn" name="name" autocomplete="name" required><span class="err">Напишите, как к вам обращаться</span></div>
    <div class="f"><label for="fp">Телефон</label><input id="fp" name="contact" type="tel" autocomplete="tel" required placeholder="+7"><span class="err">Нужен телефон, чтобы перезвонить</span></div>
   </div>
   <div class="two">
    <div class="f"><label for="fo">Кто вы</label><select id="fo" name="who"><option>Монтажник, отделочник</option><option>Строительная компания</option><option>Дизайнер, архитектор</option><option>Магазин</option><option>Частный заказ</option></select></div>
    <div class="f"><label for="fa">Площадь, м² (необязательно)</label><input id="fa" name="area" type="number" inputmode="decimal" min="0"></div>
   </div>
   <div class="f"><label class="chk"><input id="fc" type="checkbox" name="agree" value="1" required> <span>Согласен с <a href="/politika">политикой обработки персональных данных</a></span></label></div>
   <button class="btn p" type="submit">Получить прайс</button>
   <div class="ok" style="margin-top:16px"><h3>Спасибо, заявка принята</h3><p class="mute" style="margin-top:6px">Ответим в рабочее время.</p></div>
  </form>
 </div>
</section>
@endunless
</main>

<footer>
 <div class="wrap">
  <div class="cols">
   <div><b>СевБрик</b><p>Завод гибкого камня. Производство гибкого камня и кирпича в Санкт-Петербурге. Продажа от 10 м² партнерам и по заявке частным клиентам.</p><p class="hrs">Пн–Пт 10:00–18:00<br><span style="color:var(--onm)">Сб, Вс выходной · шоу-рум по записи</span></p></div>
   <div><b>Каталог</b><a href="/catalog">Каталог</a><a href="/palitra">Палитра 24 цвета</a><a href="/ceny">Цены, доставка и оплата</a><a href="/kalkulyator">Калькулятор</a><a href="/montazh">Монтаж</a></div>
   <div><b>Компания</b><a href="/partneram">Партнерам</a><a href="/proizvodstvo">Производство и шоу-рум</a><a href="/kontakty">Контакты</a><a href="/kontakty#rekvizity">Реквизиты</a></div>
   <div><b>Связаться</b><a href="tel:+79219712178">+7 921 971-21-78</a><a href="tel:+79211860382">+7 921 186-03-82</a><a href="https://t.me/gibkir88" target="_blank" rel="noopener">Telegram @gibkir88</a><a href="https://vk.ru/club237170300" target="_blank" rel="noopener">ВКонтакте</a><a href="mailto:kupikirpi@yandex.ru">kupikirpi@yandex.ru</a><span>Парголово, Тихоокеанская, 1 к1, пом. 5Н</span></div>
  </div>
  <div class="bt"><span>© 2026 СевБрик · ИП Филатова Надежда Николаевна · ИНН 352524827200 · ОГРНИП 319784700121999</span><span style="display:flex;gap:20px;flex-wrap:wrap"><a href="/politika" style="display:inline">Политика обработки данных</a><a href="/soglashenie" style="display:inline">Пользовательское соглашение</a><a href="/cookie" style="display:inline">Cookie</a></span></div>
 </div>
</footer>

<div class="ck" id="ck" hidden><p>Сайт использует cookie, чтобы работали формы и статистика. <a href="/cookie">Подробнее</a></p><button class="btn p na" type="button" id="ckok">Понятно</button></div>

<dialog id="req" aria-labelledby="rqh">
 <div class="in">
  <button class="x" type="button" aria-label="Закрыть" data-close>×</button>
  <h2 id="rqh" style="font-size:32px">Образцы и расчет</h2>
  <p class="mute" id="rqt" style="margin:12px 0 24px">Перезвоним в рабочее время, уточним цвет и площадь.</p>
  <form id="rf" novalidate><input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp">
   <div class="f"><label for="rn">Имя</label><input id="rn" name="name" autocomplete="name" required><span class="err">Напишите, как к вам обращаться</span></div>
   <div class="f"><label for="rp">Телефон</label><input id="rp" name="contact" type="tel" autocomplete="tel" required placeholder="+7"><span class="err">Нужен телефон, чтобы перезвонить</span></div>
   <div class="f"><label for="rc">Комментарий</label><textarea id="rc" name="message" rows="2"></textarea></div>
   <div class="f"><label class="chk"><input id="ra" type="checkbox" name="agree" value="1" required> <span>Согласен с <a href="/politika">политикой обработки персональных данных</a></span></label></div>
   <button class="btn p" type="submit" style="width:100%">Отправить</button>
   <div class="ok" style="margin-top:16px"><h3>Заявка принята</h3><p class="mute" style="margin-top:6px">Ответим в рабочее время.</p></div>
  </form>
 </div>
</dialog>

<dialog id="docv" aria-label="Документ"><div class="in"><button class="x" type="button" aria-label="Закрыть" data-close>×</button><img id="docimg" src="" alt=""></div></dialog>

<script>window.SB={products:{{ Js::from($products->map->forJs()->values()) }},page:'{{ $page }}'}</script>
<script src="/js/site.js?v={{ filemtime(public_path('js/site.js')) }}"></script>
</body>
</html>
