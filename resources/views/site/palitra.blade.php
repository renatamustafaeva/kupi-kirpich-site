@extends('layouts.site')

@section('content')
<div class="wrap ph">
  <div class="crumbs"><a href="/">Главная</a> / <a href="/catalog">Каталог</a> / Палитра</div>
  <h1>Палитра из 24 цветов</h1>
  <p class="lead mute">Цвета из каталога правообладателя технологии. Любой из них делаем под заказ от 10 м² за 5–7 дней, по цене базовых цветов. Выберите номер, чтобы примерить его на стене.</p>
 </div>
 <section style="padding-bottom:clamp(64px,9vw,136px)">
  <div class="wrap split" style="align-items:start">
   <div class="cfg light" style="position:sticky;top:96px">
    <div class="wall" id="kwall" style="height:clamp(260px,30vw,420px)" role="img" aria-label="Кладка выбранного цвета из палитры"></div>
    <div class="cbar"><div><div style="font-size:22px;font-weight:500;letter-spacing:-.02em" id="klbl">Цвет № 1</div><div class="small mute">под заказ от 10 м² · 1800 ₽/м² с ноября по апрель, от 2000 ₽/м² с мая по октябрь</div></div><div class="ctl"><div class="t">Шов</div><div class="jt" id="kjs"></div></div></div>
    <p class="cnote">Оттенок примерный: мы перенесли цвет из каталога на фактуру нашего кирпича. Точный цвет покажет образец в шоу-руме.</p>
    <div class="row" style="margin-top:20px"><button class="btn p" type="button" id="kreq">Заказать этот цвет</button></div>
   </div>
   <div class="pal" id="kpal"></div>
  </div>
 </section>
@endsection
