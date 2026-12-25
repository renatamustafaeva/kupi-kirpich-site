@extends('layouts.site')

@section('content')
<section class="dk hero">
  <div class="wrap hgrid">
   <div>
    <h1>Гибкий камень и кирпич <span>от производителя</span></h1>
    <p class="lead">Делаем гибкий камень и кирпич в Санкт-Петербурге. Продаем от 10 м² монтажникам, строителям, дизайнерам и магазинам. Частные заказы рассматриваем по заявке.</p>
    <div class="row"><a class="btn p" href="/partneram">Стать партнером</a><a class="btn g" href="/catalog">Каталог и цены</a></div>
    <div class="kpi">
     <div><b>1800 ₽</b><span>за м², ноябрь–апрель</span></div>
     <div><b>от 10 м²</b><span>минимальный заказ</span></div>
     <div><b>до 20%</b><span>скидка партнерам</span></div>
    </div>
   </div>
   <div class="cfg">
    <div class="wall" id="hwall" role="img" aria-label="Фрагмент стены из выбранного гибкого камня или кирпича">
     <div class="spec-card">
      <div class="nm"><b id="hname">Камень графит</b><span class="mono" style="color:var(--onm)" id="hart">ГКм-01</span></div>
      <svg viewBox="0 0 300 96" fill="none" stroke="currentColor" stroke-width="1" role="img" aria-label="Чертеж с размерами в миллиметрах">
       <defs><pattern id="hpat" patternUnits="userSpaceOnUse" x="22" y="18" width="236" height="118"><image class="hpimg" href="/img/s-graphite.jpg" width="236" height="118" preserveAspectRatio="xMidYMid slice"/></pattern></defs>
       <g id="hstone"><rect x="80" y="18" width="140" height="70" fill="url(#hpat)" stroke="rgba(255,255,255,.45)"/><rect x="238" y="18" width="3" height="70" fill="#EEEBE4" stroke="none"/>
        <g stroke="#A3A096"><path d="M80 14V6M220 14V6M80 10h48M172 10h48M68 18h8M68 88h8M72 18v24M72 64v24"/></g>
        <g fill="#EEEBE4" stroke="none" font-family="IBM Plex Mono,monospace" font-size="10"><text x="150" y="13" text-anchor="middle">980</text><text transform="translate(75 53) rotate(-90)" text-anchor="middle">490</text><text x="252" y="57">3</text></g></g>
       <g id="hbrick" hidden><rect x="22" y="26" width="236" height="40" fill="url(#hpat)" stroke="rgba(255,255,255,.45)"/><rect x="272" y="26" width="3" height="40" fill="#EEEBE4" stroke="none"/>
        <g stroke="#A3A096"><path d="M22 18V8M258 18V8M22 13h236M12 26h8M12 66h8M16 26v40M266 78h15M273.5 72v12"/></g>
        <g fill="#EEEBE4" stroke="none" font-family="IBM Plex Mono,monospace" font-size="10"><text x="140" y="9" text-anchor="middle">350</text><text transform="translate(9 46) rotate(-90)" text-anchor="middle">60</text><text x="273" y="95" text-anchor="middle">3</text></g></g>
      </svg>
     </div>
    </div>
    <div class="cbar">
     <div class="ctl"><div class="t">Камень и кирпич</div><div class="sw" id="hsw"></div></div>
     <div class="ctl" id="hjoint" hidden><div class="t">Шов</div><div class="jt" id="hjs"></div></div>
    </div>
    <p class="cnote">Стена собрана из фото наших образцов, оттенок на экране может отличаться. <a href="/catalog/kamen-grafit" id="hgo">Открыть цвет</a> · <a href="/palitra">Палитра из 24 цветов</a></p>
   </div>
  </div>
 </section>

 <section class="dk band" style="padding-top:clamp(24px,3vw,48px)">
  <div class="wrap">
   <div class="tf">
    <div><b>3<small>мм</small></b><span>толщина камня и кирпича</span></div>
    <div><b>90<small>°C</small></b><span>нагрев у печи и камина</span></div>
    <div><b>1–3<small>кг</small></b><span>плиточного клея на 1 м²</span></div>
    <div><b>500<small>м²</small></b><span>в месяц производим сейчас</span></div>
   </div>
   <div class="split" style="margin-top:clamp(56px,8vw,112px)">
    <div class="vid" style="aspect-ratio:16/9">
     <video src="/video/rolik.mp4" poster="/video/rolik-poster.jpg" muted loop playsinline autoplay preload="metadata" aria-label="Листы гибкого камня и кирпич гнут руками в цеху, в конце логотип СевБрик"></video>
     <span class="cap">Наш цех: гибкий камень и кирпич</span>
    </div>
    <div>
     <h2>Гнется, как кожа, выглядит как камень</h2>
     <p class="lead mute" style="margin-top:22px">Делаем из песка, жаростойкой глины, пигментов и полимерной дисперсии. После сушки материал остается эластичным: его клеят на закругленные стены, откосы и колонны, а лишнее обрезают ножом.</p>
     <div class="row" style="margin-top:32px"><a class="btn g" href="/montazh">Как клеить</a></div>
    </div>
   </div>
  </div>
 </section>

 <section class="band">
  <div class="wrap">
   <div class="sh">
    <div><h2>Гибкий камень</h2><p class="mute">Большие листы с фактурой природного камня. Закрывают стену почти без швов.</p></div>
    <div class="row"><a class="btn g" href="/catalog?format=Скол">Весь камень</a></div>
   </div>
   <div class="grid g4">@foreach ($products->where('is_stone', true) as $p)@include('site.partials.card')@endforeach</div>
  </div>
 </section>

 <section class="band" style="background:var(--bg2)">
  <div class="wrap">
   <div class="sh">
    <div><h2>Гибкий кирпич: шесть базовых цветов за 5 дней</h2><p class="mute">Любой из 24 цветов палитры сделаем под заказ от 10 м² за 5–7 дней.</p></div>
    <div class="row"><a class="btn g" href="/palitra">Палитра 24 цвета</a><a class="btn g" href="/catalog">Весь каталог</a></div>
   </div>
   <div class="grid" id="hgrid">@foreach ($products->where('is_stone', false)->where('is_base', true) as $p)@include('site.partials.card')@endforeach</div>
  </div>
 </section>

 <section class="band" id="hq">
  <div class="wrap split" style="align-items:start">
   <div><h2>Сколько будет стоить</h2><p class="lead mute" style="margin-top:18px">Укажите площадь, материал и сезон. Подробный расчет с клеем, количеством листов и доставкой в полном калькуляторе.</p><a class="btn g" href="/kalkulyator" style="margin-top:28px">Подробный расчет</a></div>
   <form class="qc" id="qf" onsubmit="return false">
    <div class="f"><label for="qa">Площадь, м²</label><input id="qa" type="number" inputmode="decimal" min="10" step="1" value="10"></div>
    <div class="f"><label>Материал</label><div class="seg" id="qm"></div></div>
    <div class="f"><label>Когда нужен</label><div class="seg" id="qs"></div></div>
    <div class="f"><label for="qw">Монтаж</label><select id="qw"><option value="0">Не нужен</option><option value="2000">Внутри помещения, от 2000 ₽/м²</option><option value="3000">Фасад, от 3000 ₽/м²</option></select></div>
    <div class="qres"><div><span class="mute small">Материал с запасом 10%</span><b id="qt">0 ₽</b><span class="mute small" id="qn"></span></div><button class="btn p" type="button" id="qsend">Запросить расчет</button></div>
   </form>
  </div>
 </section>
 <section class="dk band">
  <div class="wrap">
   <div class="sh"><div><h2>Скидка партнерам до&nbsp;20%</h2><p class="mute">Продаем напрямую с производства. Постоянным партнерам даем скидку, отсрочку платежа и ставим их заказы в работу первыми.</p></div><a class="btn p" href="/partneram">Условия для партнеров</a></div>
   <div class="who dkw">
    <div><h3>Монтажники</h3><p>Цена производителя, заказы без очереди и заявки на укладку от наших покупателей.</p></div>
    <div><h3>Строители</h3><p>Партия до 100 м² за 5 дней, оплата по счету, отсрочка для постоянных заказов.</p></div>
    <div><h3>Дизайнеры</h3><p>10% с заказа клиента, которого вы привели. Бесплатные образцы и цвет под проект.</p></div>
    <div><h3>Магазины</h3><p>Оптовая цена, каталог 24 цветов и стенд с образцами для зала.</p></div>
   </div>
  </div>
 </section>
 <section class="band" style="background:var(--bg2)">
  <div class="wrap">
   <div class="sh"><div><h2>Камень листами, кирпич на сетке и поштучно</h2></div></div>
   <div class="fm">
    <article>
     <svg viewBox="0 0 280 120" aria-hidden="true" fill="none" stroke="currentColor"><path d="M30 24h160v80H30z" fill="currentColor" fill-opacity=".08"/><path d="M42 44c30-8 50 10 90 2s40 14 50 10M40 74c40-10 60 6 100-4s34 10 44 6" opacity=".4"/><path d="M206 24h54v80h-54z" fill="currentColor" fill-opacity=".08"/><g fill="currentColor" stroke="none" font-family="IBM Plex Mono,monospace" font-size="11"><text x="110" y="16" text-anchor="middle">980 × 490</text><text x="233" y="16" text-anchor="middle">320 × 490</text></g></svg>
     <h3>Гибкий камень, скол</h3><p>Большие листы с фактурой природного камня. Закрывают стену почти без швов.</p>
     <dl><dt>Листы</dt><dd>980 × 490 / 320 × 490</dd><dt>Площадь</dt><dd>0,48 / 0,16 м²</dd><dt>Ноябрь–апрель</dt><dd>1800 ₽/м²</dd><dt>Май–октябрь</dt><dd>от 2500 ₽/м²</dd></dl>
    </article>
    <article>
     <svg viewBox="0 0 280 120" aria-hidden="true" fill="none" stroke="currentColor"><rect x="20" y="6" width="240" height="94" stroke-dasharray="3 3" opacity=".5"/><g fill="currentColor" fill-opacity=".1" stroke="none"><rect x="24" y="12" width="100" height="16"/><rect x="128" y="12" width="100" height="16"/><rect x="232" y="12" width="24" height="16"/><rect x="24" y="32" width="48" height="16"/><rect x="76" y="32" width="100" height="16"/><rect x="180" y="32" width="76" height="16"/><rect x="24" y="52" width="100" height="16"/><rect x="128" y="52" width="100" height="16"/><rect x="232" y="52" width="24" height="16"/><rect x="24" y="72" width="48" height="16"/><rect x="76" y="72" width="100" height="16"/><rect x="180" y="72" width="76" height="16"/></g><g fill="currentColor" stroke="none" font-family="IBM Plex Mono,monospace" font-size="11"><text x="140" y="116" text-anchor="middle">900 × 600 мм</text></g></svg>
     <h3>Кирпич на сетке</h3><p>Кирпичи уже разложены на армирующей сетке с ровным швом. Большую площадь клеить быстрее.</p>
     <dl><dt>Лист</dt><dd>900 × 600 мм</dd><dt>Площадь</dt><dd>0,54 м²</dd><dt>Ноябрь–апрель</dt><dd>1800 ₽/м²</dd><dt>Май–октябрь</dt><dd>от 2000 ₽/м²</dd></dl>
    </article>
    <article>
     <svg viewBox="0 0 280 120" aria-hidden="true" fill="none" stroke="currentColor"><rect x="20" y="40" width="240" height="41" fill="currentColor" fill-opacity=".08"/><g opacity=".5"><path d="M20 30V20M260 30V20M20 25h240M8 40h6M8 81h6M11 40v41"/></g><g fill="currentColor" stroke="none" font-family="IBM Plex Mono,monospace" font-size="11"><text x="140" y="16" text-anchor="middle">350 мм</text><text transform="translate(4 64) rotate(-90)" text-anchor="middle">60</text></g></svg>
     <h3>Кирпич поштучно</h3><p>Для стен с углами, нишами и колоннами. Ряды выкладываете сами, шов любой ширины.</p>
     <dl><dt>Размер</dt><dd>350 × 60 × 3 мм</dd><dt>На 1 м²</dt><dd>≈ 40 шт.</dd><dt>Ноябрь–апрель</dt><dd>1800 ₽/м²</dd><dt>Май–октябрь</dt><dd>от 2000 ₽/м²</dd></dl>
    </article>
   </div>
  </div>
 </section>

 <section class="band">
  <div class="wrap">
   <div class="sh"><div><h2>Примеры наших объектов</h2><p class="mute">Материал выдерживает влагу, мороз и нагрев до 90 °C, поэтому один и тот же камень или кирпич подходит для улицы и квартиры.</p></div></div>
   <div class="gl">
    <figure class="a"><img src="/img/ob-kamen.jpg" alt="Стена из светлого гибкого камня рядом с дверью" loading="lazy"><figcaption><b>Гибкий камень</b><span>светлый скол, почти без швов</span></figcaption></figure>
    <figure class="b"><img src="/img/ob-pech.jpg" alt="Угол у печи с камнями, отделанный гибким кирпичом трех цветов" loading="lazy"><figcaption><b>Стена у печи</b><span>кирпич трех цветов</span></figcaption></figure>
    <figure class="c"><img src="/img/ob-dver.jpg" alt="Стена вокруг двери из белого кирпича с графитовыми вставками" loading="lazy"><figcaption><b>Проем двери</b><span>белый и графит</span></figcaption></figure>
    <figure class="d"><img src="/img/ob-prihozhaya.jpg" alt="Прихожая с желтым и коричневым гибким кирпичом и белым швом" loading="lazy"><figcaption><b>Прихожая</b><span>желтый и коричневый</span></figcaption></figure>
    <figure class="e"><img src="/img/ob-ugol.jpg" alt="Угол стены с желтым и коричневым кирпичом вокруг электрощитка" loading="lazy"><figcaption><b>Угол и щиток</b><span>кирпич, белый шов</span></figcaption></figure>
    <figure class="f"><img src="/img/ob-montazh.jpg" alt="Стена из гибкого камня во время ремонта" loading="lazy"><figcaption><b>Во время ремонта</b><span>гибкий камень</span></figcaption></figure>
   </div>
  </div>
 </section>

 <section class="dk band">
  <div class="wrap">
   <div class="sh"><div><h2>Четыре шага до готовой стены</h2><p class="mute">Подойдет обычный плиточный клей. Монтаж можем организовать: внутри помещения от 2000 ₽/м², на фасаде от 3000 ₽/м², цена не зависит от сезона.</p></div><a class="btn g" href="/montazh">Монтаж и инструкция</a></div>
   <ol class="steps">
    <li><h3>Основание</h3><p>Ровная, сухая, прочная стена. Грунтовка.</p></li>
    <li><h3>Клей</h3><p>Плиточный клей, пеноклей или клеевая мастика. Нанесите на стену и выровняйте гребенчатым шпателем 3–6 мм.</p></li>
    <li><h3>Укладка</h3><p>Приклейте лист камня или сетку с кирпичом, выровняйте и прикатайте валиком.</p></li>
    <li><h3>Шов</h3><p>У кирпича швы формируют сразу специальным шпателем. Листы камня клеят встык.</p></li>
   </ol>
   <p class="small mute" style="margin-top:28px">Порядок монтажа сверим с технологом. Видеоинструкцию снимаем в цеху.</p>
  </div>
 </section>

 <section class="band">
  <div class="wrap sr">
   <div class="ims"><img src="/img/board.jpg" alt="Стенд с образцами гибкого кирпича тринадцати цветов" loading="lazy"><div><img src="/img/stacks.jpg" alt="Готовый кирпич разных цветов на стеллаже" loading="lazy"><img src="/img/white-stone.jpg" alt="Лист светлого гибкого камня" loading="lazy"></div></div>
   <div>
    <h2>Посмотрите цвета вживую</h2>
    <p class="lead mute" style="margin-top:20px">В Парголово у нас производство и стенд со всеми цветами. Можно потрогать материал, посмотреть, как его делают, и забрать образцы.</p>
    <div class="info">
     <div><b>Пн–Пт 10–18</b><span class="mute">по записи</span></div>
     <div><b>Парковка</b><span class="mute">у входа</span></div>
     <div><b>Метро</b><span class="mute">20 мин от «Проспекта Просвещения»</span></div>
    </div>
    <div class="row" style="margin-top:32px"><button class="btn p" type="button" data-open="req" data-topic="Визит в шоу-рум">Записаться</button><a class="btn g" href="/proizvodstvo">О производстве</a></div>
   </div>
  </div>
 </section>


 <section class="band" style="padding-bottom:0">
  <div class="wrap">
   <div class="sh"><div><h2>Сертифицированный материал</h2><p class="mute">Гибкий камень и кирпич выпускаются по ТУ 22.23.19-001-0188509402-2021 правообладателя технологии. Сертификаты действуют до 8 июня 2029 года.</p></div><a class="btn g" href="/proizvodstvo">Подробнее</a></div>
   @include('site.partials.docs')
  </div>
 </section>

 <section class="band">
  <div class="wrap cols2">
   <div><h2>Что спрашивают чаще всего</h2></div>
   <div class="faq">@foreach (config('site.faq') as $q => $a)<details @if ($loop->first) open @endif><summary>{{ $q }}</summary><p>{{ $a }}</p></details>@endforeach</div>
  </div>
 </section>
@endsection
