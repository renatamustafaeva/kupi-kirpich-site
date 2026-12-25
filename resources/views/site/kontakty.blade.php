@extends('layouts.site')

@section('content')
<div class="wrap ph">
  <div class="crumbs"><a href="/">Главная</a> / Контакты</div>
  <h1>Контакты</h1>
  <p class="lead mute">Быстрее всего ответим в Telegram. Звонки принимаем с понедельника по пятницу с 10 до 18.</p>
 </div>
 <section style="padding-bottom:clamp(64px,9vw,136px)">
  <div class="wrap">
   <div class="ct">
    <a class="ctc" href="https://t.me/gibkir88" target="_blank" rel="noopener"><span class="ic"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.4 3.6 2.9 10.7c-1.3.5-1.2 1.2-.2 1.5l4.7 1.5 1.8 5.6c.2.6.4.8.9.8.4 0 .6-.2.9-.5l2.3-2.2 4.7 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.3-.5-1.9-1.4-1.4ZM9 13.6l9.6-6-7.5 7.1-.3 3.1L9 13.6Z"/></svg></span><small>Telegram</small><b>@gibkir88</b><span class="go">Написать →</span></a>
    <a class="ctc" href="https://vk.ru/club237170300" target="_blank" rel="noopener"><span class="ic"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.8 18C6.4 18 2.8 13.6 2.6 6.3h3.2c.1 5.4 2.5 7.6 4.4 8.1V6.3h3v4.6c1.9-.2 3.8-2.3 4.5-4.6h3c-.5 2.8-2.6 4.9-4 5.8 1.5.7 3.9 2.5 4.8 5.9h-3.3c-.7-2.2-2.5-3.9-5-4.2V18h-.4Z"/></svg></span><small>ВКонтакте</small><b>Наша группа</b><span class="go">Открыть →</span></a>
    <div class="ctc"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/></svg></span><small>Телефоны</small><b><a href="tel:+79219712178">+7 921 971-21-78</a></b><b><a href="tel:+79211860382">+7 921 186-03-82</a></b></div>
    <a class="ctc" href="mailto:kupikirpi@yandex.ru"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14"/><path d="m3 6 9 7 9-7"/></svg></span><small>Почта</small><b>kupikirpi@yandex.ru</b><span class="go">Написать →</span></a>
   </div>
   <div class="ct2">
    <div class="ctc"><small>Производство и шоу-рум</small><b>п. Парголово, ул. Тихоокеанская, д. 1, к. 1, пом. 5Н</b><span class="mute small">20 минут от метро «Проспект Просвещения», парковка у входа</span><a class="go" href="https://yandex.ru/maps/?text=%D0%9F%D0%B0%D1%80%D0%B3%D0%BE%D0%BB%D0%BE%D0%B2%D0%BE%2C%20%D0%A2%D0%B8%D1%85%D0%BE%D0%BE%D0%BA%D0%B5%D0%B0%D0%BD%D1%81%D0%BA%D0%B0%D1%8F%201%20%D0%BA1" target="_blank" rel="noopener">Яндекс Карты →</a></div>
    <div class="ctc"><small>Режим работы</small><b>Пн–Пт 10:00–18:00</b><span class="mute small">Сб, Вс выходной. Визит в шоу-рум по записи</span></div>
   </div>
   <div class="rq" id="rekvizity">
    <h3>Реквизиты</h3>
    <dl>
     <div><dt>Индивидуальный предприниматель</dt><dd style="font-family:inherit;font-size:16px">Филатова Надежда Николаевна</dd></div>
     <div><dt>ОГРНИП</dt><dd>319784700121999 от 09.04.2019</dd></div>
     <div><dt>ИНН</dt><dd>352524827200</dd></div>
     <div><dt>Расчетный счет</dt><dd>40802810228720002079</dd></div>
     <div><dt>Банк</dt><dd style="font-family:inherit;font-size:15px">Филиал «Центральный» Банка ВТБ (ПАО)</dd></div>
     <div><dt>Корр. счет</dt><dd>30101810145250000411</dd></div>
     <div><dt>БИК</dt><dd>044525411</dd></div>
    </dl>
   </div>
   <div class="split" style="margin-top:clamp(48px,6vw,88px);align-items:start">
    <div><h2>Задать вопрос</h2><p class="lead mute" style="margin-top:18px">Про цвета, объемы, сроки или условия для партнеров. Ответим в рабочее время.</p></div>
    <form id="kf" novalidate><input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp">
     <div class="f"><label for="kn">Имя</label><input id="kn" name="name" autocomplete="name" required><span class="err">Напишите, как к вам обращаться</span></div>
     <div class="f"><label for="kp">Телефон или почта</label><input id="kp" name="contact" autocomplete="tel" required><span class="err">Оставьте телефон или почту</span></div>
     <div class="f"><label for="kc">Вопрос</label><textarea id="kc" name="message" rows="3"></textarea></div>
     <div class="f"><label class="chk"><input id="ka" type="checkbox" name="agree" value="1" required> <span>Согласен с <a href="/politika">политикой обработки персональных данных</a></span></label></div>
     <button class="btn p" type="submit">Отправить</button>
     <div class="ok" style="margin-top:16px"><h3>Сообщение принято</h3><p class="mute" style="margin-top:6px">Ответим в рабочее время.</p></div>
    </form>
   </div>
  </div>
 </section>
@endsection
