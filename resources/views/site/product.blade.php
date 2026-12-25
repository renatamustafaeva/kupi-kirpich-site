@extends('layouts.site')

@php
    $p = $product;
    $gallery = [[$p->cover(), $p->is_stone ? 'Фактура листа' : 'Кладка'], [$p->photo, 'Фото образца']];
    if (! $p->is_stone) {
        $gallery[] = ['wall', 'Кирпич на стене'];
    }
    $clip = $p->is_stone ? 'kamen' : 'kirpich';
    $schema = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p->fullName(), 'sku' => $p->sku, 'description' => $p->description, 'image' => url("img/{$p->cover()}.jpg"), 'brand' => ['@type' => 'Brand', 'name' => 'СевБрик']]
        + ($p->price_low ? ['offers' => ['@type' => 'Offer', 'price' => $p->price_low, 'priceCurrency' => 'RUB', 'availability' => 'https://schema.org/InStock']] : []);
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<div class="wrap" id="item" data-id="{{ $p->slug }}" style="padding-top:28px">
 <div class="crumbs"><a href="/">Главная</a> / <a href="/catalog">Каталог</a> / {{ $p->name }}</div>
 <div class="pp">
  <div class="gal">
   <div class="main"><img id="gm" src="/img/{{ $gallery[0][0] }}.jpg" alt="{{ $p->fullName() }}"></div>
   <div class="th">@foreach ($gallery as [$img, $label])<button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-s="{{ $img }}" aria-label="{{ $label }}"><img src="/img/{{ $img }}.jpg" alt=""></button>@endforeach</div>
   @unless ($p->is_stone)
   <div class="cfg light" style="margin-top:36px"><div class="wall" id="pwall" style="height:clamp(220px,26vw,340px)" role="img" aria-label="Кладка выбранного цвета"></div>
    <div class="cbar"><div class="ctl"><div class="t">Примерить шов</div><div class="jt" id="pjs"></div></div></div>
    <p class="cnote">Кладка собрана по фото образца. Точный оттенок покажет образец.</p></div>
   @endunless
   <div class="vid" style="aspect-ratio:16/9;margin-top:36px">
    <video src="/video/{{ $clip }}.mp4" poster="/video/{{ $clip }}-poster.jpg" muted loop playsinline autoplay preload="metadata" aria-label="{{ $p->is_stone ? 'Листы гибкого камня сгибают руками' : 'Гибкий кирпич сгибают руками' }}"></video>
    <span class="cap">{{ $p->is_stone ? 'Лист гнется, цвета в ролике разные' : 'Кирпич гнется, цвета в ролике разные' }}</span>
   </div>
  </div>
  <div class="buy">
   <h1>{{ $p->fullName() }}</h1>
   <div class="small" style="margin-top:12px;color:var(--acc)">{{ $p->is_base ? 'Базовый цвет, делаем за 5 дней' : 'Под заказ, 5–7 дней' }} · заказ от 10 м²</div>
   <p class="mute" style="margin-top:14px">{{ $p->description }}</p>
   <div class="prices"><div><b>{{ $p::rub($p->price_low) }}</b><span>за м², ноябрь–апрель</span></div><div><b>{{ $p->price_high ? 'от ' : '' }}{{ $p::rub($p->price_high) }}</b><span>за м², май–октябрь</span></div></div>
   <div class="small mute" style="margin-top:10px">Артикул <span class="mono">{{ $p->sku }}</span> · от 100 м² скидка 10%, партнерам до 20%</div>
   @unless ($p->is_stone)
   <div class="box"><div class="small mute" style="margin-bottom:8px">Формат</div><div class="seg" id="pfmt">@foreach ($p->formats as $f)<button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $f }}</button>@endforeach</div></div>
   @endunless
   <div class="box two"><div class="f" style="margin:0"><label for="pa2">Площадь, м²</label><input id="pa2" type="number" inputmode="decimal" min="10" value="10"></div><div style="align-self:end;padding-bottom:10px"><b id="psum" style="font-size:22px;font-weight:500"></b><div class="small mute" id="pcnt"></div></div></div>
   <div class="row" style="margin-top:24px"><button class="btn p" type="button" data-open="req" data-topic="Расчет: {{ $p->fullName() }}">Запросить расчет</button><button class="btn g na" type="button" data-open="req" data-topic="Образец: {{ $p->fullName() }}">Заказать образец</button></div>
   <h2 style="margin:44px 0 10px;font-size:21px">Характеристики</h2>
   <table class="spec"><tbody>
    @if ($p->is_stone)
    <tr><th>Размер листа</th><td class="mono">980 × 490 × 3 мм (0,48 м²)<br>320 × 490 × 3 мм (0,16 м²)</td></tr>
    @else
    <tr><th>Размер кирпича</th><td class="mono">350 × 60 × 3 мм</td></tr>
    @if (in_array('На сетке', $p->formats))<tr><th>Лист на сетке</th><td class="mono">900 × 600 мм, 0,54 м²</td></tr>@endif
    @endif
    <tr><th>Фактура</th><td>{{ $p->texture }}</td></tr>
    <tr><th>Состав</th><td>песок, жаростойкая глина, пигменты, полимерная дисперсия</td></tr>
    <tr><th>Применение</th><td>{{ implode(', ', $p->uses) }}, колонны и арки</td></tr>
    <tr><th>Нагрев</th><td>до 90 °C</td></tr>
    <tr><th>Клей</th><td>плиточный клей, пеноклей или клеевая мастика, 1–3 кг/м²</td></tr>
    <tr><th>Пожарная безопасность</th><td class="mono">Г1, В1, Д1, Т1, РП1</td></tr>
    <tr><th>Морозостойкость</th><td><span class="todo">из протокола</span></td></tr>
    <tr><th>Монтаж</th><td>внутри от 2000 ₽/м², на фасаде от 3000 ₽/м²; зимой с морозостойкой добавкой в клей</td></tr>
    <tr><th>Документы</th><td>сертификат соответствия и пожарный сертификат, до 08.06.2029 <a href="/proizvodstvo">смотреть</a></td></tr>
   </tbody></table>
  </div>
 </div>
 <div style="padding-bottom:104px"><div class="sh"><div><h2>Похожие цвета</h2></div><a class="btn g" href="/catalog">Весь каталог</a></div><div class="grid">@foreach ($related as $p)@include('site.partials.card')@endforeach</div></div>
</div>
@endsection
