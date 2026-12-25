@extends('layouts.site')

@section('content')
<div class="wrap ph">
  <div class="crumbs"><a href="/">Главная</a> / Шоу-рум и производство</div>
  <h1>Производство в Парголово</h1>
  <p class="lead mute">Небольшой цех, где гибкий камень и кирпич делают по технологии, полученной по франшизе. Здесь же стенд с образцами: приезжайте выбрать цвет и посмотреть, как идет работа.</p>
 </div>
 <section style="padding-bottom:clamp(64px,9vw,136px)">
  <div class="wrap">
   <div class="gl" style="grid-auto-rows:clamp(150px,16vw,230px)">
    <figure class="a"><img src="/img/board2.jpg" alt="Стенд с образцами в цеху" loading="lazy"><figcaption><b>Стенд с цветами</b></figcaption></figure>
    <figure class="b"><img src="/img/shelves.jpg" alt="Стеллажи с листами на просушке" loading="lazy"><figcaption><b>Сушка листов</b></figcaption></figure>
    <figure class="c"><img src="/img/stacks.jpg" alt="Готовый кирпич на складе" loading="lazy"><figcaption><b>Готовая продукция</b></figcaption></figure>
   </div>
   <div class="split" style="margin-top:56px">
    <div class="vid" style="aspect-ratio:16/9">
     <video src="/video/listy.mp4" poster="/video/listy-poster.jpg" muted loop playsinline autoplay preload="metadata" aria-label="В цеху поднимают большие листы гибкого камня"></video>
     <span class="cap">Большой лист гибкого камня</span>
    </div>
    <div><h2>Лист гнется целиком</h2><p class="lead mute" style="margin-top:18px">Большие листы с фактурой природного камня. Закрывают стену почти без швов.</p></div>
   </div>
   <div class="tf lt" style="margin-top:56px">
    <div><b>500<small>м²</small></b><span>в месяц</span></div>
    <div><b>5<small>дней</small></b><span>до 100 м² ходового цвета</span></div>
    <div><b>5–7<small>дней</small></b><span>цвет под заказ от 10 м²</span></div>
    <div><b>13<small>цветов</small></b><span>на стенде образцов</span></div>
   </div>
   <div class="cols2" style="margin-top:clamp(48px,7vw,96px)">
    <div><h2>Из чего делаем</h2><p class="lead mute" style="margin-top:18px">Песок, жаростойкая глина (мертель), пигменты и полимерная дисперсия, по составу близкая к клею ПВА. Смесь формуют в листы и сушат на стеллажах.</p></div>
    <div><h2>Документы</h2><p class="mute" style="margin-top:14px">Сертификаты выданы правообладателю технологии, по которой мы производим камень и кирпич. <span class="todo">свои испытания планируем</span></p>@include('site.partials.docs', ['style' => 'grid-template-columns:minmax(0,1fr);margin-top:8px'])</div>
   </div>
  </div>
 </section>
 <section class="dk band">
  <div class="wrap split">
   <div><h2>Как приехать</h2><p class="lead mute" style="margin-top:18px">п. Парголово, ул. Тихоокеанская, д. 1, к. 1, пом. 5Н. С понедельника по пятницу с 10 до 18, о визите договоримся заранее.</p>
   <div class="row" style="margin-top:32px"><button class="btn p" type="button" data-open="req" data-topic="Визит в шоу-рум">Записаться на визит</button><a class="btn g" href="https://yandex.ru/maps/?text=%D0%9F%D0%B0%D1%80%D0%B3%D0%BE%D0%BB%D0%BE%D0%B2%D0%BE%2C%20%D0%A2%D0%B8%D1%85%D0%BE%D0%BE%D0%BA%D0%B5%D0%B0%D0%BD%D1%81%D0%BA%D0%B0%D1%8F%201%20%D0%BA1" target="_blank" rel="noopener">Яндекс Карты</a></div></div>
   <ul class="list">
    <li><b>На машине.</b> <span class="mute">Парковка у входа.</span></li>
    <li><b>На метро.</b> <span class="mute">Около 20 минут от станции «Проспект Просвещения».</span></li>
    <li><b>Вход.</b> <span class="mute">Схему с отметкой двери сделаем по фото фасада.</span> <span class="todo">нужны фото</span></li>
   </ul>
  </div>
 </section>
@endsection
