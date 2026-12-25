@extends('layouts.site')

@section('content')
<div class="wrap ph">
  <div class="crumbs"><a href="/">Главная</a> / Партнерам</div>
  <h1>Гибкий камень и кирпич для партнеров напрямую с&nbsp;производства</h1>
  <p class="lead mute">Работаем с монтажниками, строителями, дизайнерами и магазинами. Цена производителя, скидка до 20%, заказы партнеров запускаем в работу первыми.</p>
  <div class="row" style="margin-top:28px"><button class="btn p" type="button" data-to="pform">Стать партнером</button><button class="btn g na" type="button" data-open="req" data-topic="Прайс для партнеров">Получить прайс</button></div>
 </div>
 <section style="padding-bottom:clamp(64px,9vw,136px)">
  <div class="wrap">
   <div class="ben">
    <div><b>Завод</b><h3>Цена производителя</h3><p>Покупаете у цеха, без дилерской наценки. Камень и кирпич от 1800 ₽/м² с ноября по апрель.</p></div>
    <div><b>до 20%</b><h3>Партнерская скидка</h3><p>Размер зависит от объема и регулярности заказов. Шкалу пришлем вместе с прайсом. <span class="todo">шкала уточняется</span></p></div>
    <div><b>Без очереди</b><h3>Приоритет в производстве</h3><p>Заказы партнеров ставим в работу первыми, в том числе с мая по октябрь. Базовый цвет до 100 м² делаем за 5 дней.</p></div>
    <div><b>Отсрочка</b><h3>Оплата по счету</h3><p>Счет от ИП без НДС. Постоянным партнерам даем отсрочку платежа.</p></div>
    <div><b>10%</b><h3>Дизайнерам с заказа</h3><p>Приведите клиента, и получите 10% от суммы его заказа.</p></div>
    <div><b>0 ₽</b><h3>Образцы и каталог</h3><p>Образцы для ваших клиентов, каталог 24 цветов и стенд для торгового зала.</p></div>
   </div>
  </div>
 </section>
 <section class="band" style="background:var(--bg2)">
  <div class="wrap">
   <div class="sh"><div><h2>Условия для каждого</h2></div></div>
   <div class="who">
    <div><h3>Монтажники и отделочники</h3><p>Партнерская цена, материал без очереди в сезон, заявки на укладку от наших покупателей.</p></div>
    <div><h3>Строительные компании</h3><p>Заказ от 10 м², до 500 м² в месяц, оплата по счету и отсрочка. Доставка по СПб и ЛО бесплатно от 50000 ₽.</p></div>
    <div><h3>Дизайнеры и архитекторы</h3><p>10% с заказа клиента, которого вы привели. Образцы для проектов и любой цвет из палитры.</p></div>
    <div><h3>Магазины</h3><p>Оптовая цена, стенд с образцами и каталоги для зала.</p></div>
   </div>
   <div class="scroll" style="margin-top:clamp(40px,5vw,72px)"><table class="ptable">
    <thead><tr><th>Розничная цена до скидки</th><th>Ноябрь–апрель</th><th>Май–октябрь</th></tr></thead>
    <tbody>
     <tr><td>Гибкий камень, скол</td><td>1800 ₽/м²</td><td>от 2500 ₽/м²</td></tr>
     <tr><td>Кирпич поштучно и на сетке</td><td>1800 ₽/м²</td><td>от 2000 ₽/м²</td></tr>
     <tr><td>Монтаж внутри / на фасаде</td><td>от 2000 / 3000 ₽/м²</td><td>от 2000 / 3000 ₽/м²</td></tr>
    </tbody></table></div>
  </div>
 </section>
 <section class="dk band" id="pform">
  <div class="wrap split" style="align-items:start">
   <div>
    <h2>Как начать работать</h2>
    <ol class="steps v" style="margin-top:28px">
     <li><h3>Заявка</h3><p>Оставьте телефон и расскажите, чем занимаетесь.</p></li>
     <li><h3>Прайс и условия</h3><p>Перезвоним, пришлем прайс и шкалу скидок.</p></li>
     <li><h3>Образцы</h3><p>Заберите в шоу-руме в Парголово или получите с первой партией.</p></li>
     <li><h3>Первый заказ</h3><p>От 10 м². Базовый цвет до 100 м² будет готов за 5 дней.</p></li>
    </ol>
   </div>
   <form id="pf" novalidate><input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp">
    <h3 style="margin-bottom:24px;font-size:24px;font-weight:500">Заявка на сотрудничество</h3>
    <div class="two">
     <div class="f"><label for="pn">Имя</label><input id="pn" name="name" autocomplete="name" required><span class="err">Напишите, как к вам обращаться</span></div>
     <div class="f"><label for="pp">Телефон</label><input id="pp" name="contact" type="tel" autocomplete="tel" required placeholder="+7"><span class="err">Нужен телефон, чтобы перезвонить</span></div>
    </div>
    <div class="f"><label for="pt">Кто вы</label><select id="pt" name="who"><option>Монтажник, отделочник</option><option>Строительная компания</option><option>Дизайнер, архитектор</option><option>Магазин</option></select></div>
    <div class="f"><label for="pc">Комментарий</label><textarea id="pc" name="message" rows="2" placeholder="Город, объемы в месяц, какие цвета интересны"></textarea></div>
    <div class="f"><label class="chk"><input id="pa" type="checkbox" name="agree" value="1" required> <span>Согласен с <a href="/politika">политикой обработки персональных данных</a></span></label></div>
    <button class="btn p" type="submit">Отправить заявку</button>
    <div class="ok" style="margin-top:16px"><h3>Заявка принята</h3><p class="mute" style="margin-top:6px">Ответим в рабочее время.</p></div>
   </form>
  </div>
 </section>
@endsection
