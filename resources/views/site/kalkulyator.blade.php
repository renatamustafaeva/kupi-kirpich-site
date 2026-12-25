@extends('layouts.site')

@section('content')
<div class="wrap ph">
  <div class="crumbs"><a href="/">Главная</a> / Калькулятор</div>
  <h1>Сколько камня, кирпича и клея нужно</h1>
  <p class="lead mute">Укажите размер стены, формат и цвет. Посчитаем количество с запасом, клей и стоимость с учетом сезона, скидки и доставки.</p>
 </div>
 <div class="wrap calc" style="padding-bottom:112px">
  <form class="in" id="cf" onsubmit="return false">
   <div class="f"><label>Формат</label><div class="seg" id="cfmt"></div></div>
   <div class="f"><label>Цвет</label><div class="cswatch" id="ccol"></div></div>
   <div class="f"><label>Когда нужен материал</label><div class="seg" id="cses"></div></div>
   <div class="f"><label>Площадь</label><div class="seg" id="cmode"></div></div>
   <div id="cmA" class="two">
    <div class="f"><label for="cw">Ширина стены, м</label><input id="cw" type="number" inputmode="decimal" min="0" step="0.1" value="4"></div>
    <div class="f"><label for="ch">Высота стены, м</label><input id="ch" type="number" inputmode="decimal" min="0" step="0.1" value="2.5"></div>
    <div class="f"><label for="co">Окна и двери, м²</label><input id="co" type="number" inputmode="decimal" min="0" step="0.1" value="0"></div>
    <div class="f"><label for="cn">Таких стен</label><input id="cn" type="number" inputmode="numeric" min="1" step="1" value="1"></div>
   </div>
   <div id="cmB" class="f" hidden><label for="ca">Площадь облицовки, м²</label><input id="ca" type="number" inputmode="decimal" min="10" step="0.5" value="10"></div>
   <div class="two">
    <div class="f"><label for="cr">Запас на подрезку</label><select id="cr"><option value="0.05">5%, прямая стена</option><option value="0.1" selected>10%, углы и проемы</option><option value="0.15">15%, колонны и арки</option></select></div>
    <div class="f"><label for="cd">Получение</label><select id="cd"><option value="pick">Самовывоз из Парголово</option><option value="spb" selected>Доставка по СПб и ЛО до 20 км</option><option value="far">Дальше 20 км от СПб</option></select></div>
   </div>
   <div class="f"><label class="chk"><input id="cg" type="checkbox" checked> Посчитать плиточный клей</label></div>
   <div class="f"><label for="cm">Монтаж</label><select id="cm"><option value="0">Не нужен, клеим сами</option><option value="2000">Внутри помещения, от 2000 ₽/м²</option><option value="3000">Фасад, от 3000 ₽/м²</option></select></div>
  </form>
  <aside class="out" aria-live="polite">
   <div class="hint">Итого за материал</div>
   <div class="total" id="ot">0 ₽</div>
   <div class="hint" id="osub"></div>
   <table><tbody id="otb"></tbody></table>
   <button class="btn p" type="button" id="osend" style="width:100%">Отправить расчет менеджеру</button>
   <p class="hint" style="margin-top:16px">Итог подтвердит менеджер. Минимальный заказ 10 м². Предоплата 50%: наличные, перевод или счет от ИП без НДС. Партнерам скидка до 20%.</p>
  </aside>
 </div>
@endsection
