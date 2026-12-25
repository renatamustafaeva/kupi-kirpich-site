@extends('layouts.site')

@section('content')
<div class="wrap ph">
  <div class="crumbs"><a href="/">Главная</a> / Каталог</div>
  <h1>Каталог гибкого камня и кирпича</h1>
  <p class="lead mute">Гибкий камень листами, кирпич 350 × 60 × 3 мм на сетке и поштучно. Базовые цвета делаем за 5 дней, остальные под заказ. Минимальный заказ 10 м².</p>
  <div class="row" style="margin-top:24px"><a class="btn p" href="/kalkulyator">Калькулятор</a><a class="btn g" href="/palitra">Палитра из 24 цветов</a><a class="btn g" href="/ceny">Цены</a></div>
 </div>
 <div class="wrap" style="padding-bottom:112px">
  <div class="fbar" id="fbar" aria-label="Фильтры"></div>
  <div class="fmeta"><span id="fcount" class="mute small" aria-live="polite"></span><button class="lnk" type="button" id="creset" hidden>Сбросить фильтры</button></div>
  <div class="grid" id="cgrid">@foreach ($products as $p)@include('site.partials.card')@endforeach</div>
  <div class="qc-strip"><div><h3>Сколько нужно камня, кирпича и клея?</h3><p class="mute">Калькулятор посчитает количество с запасом, клей, доставку и монтаж.</p></div><a class="btn p" href="/kalkulyator">Открыть калькулятор</a></div>
  <div class="empty" id="cempty" hidden><h3>Ничего не нашлось</h3><p class="mute" style="margin:8px 0 18px">Такой цвет можем сделать под заказ от 10 м².</p><a class="btn g" href="/palitra">Палитра 24 цвета</a></div>
 </div>
@endsection
