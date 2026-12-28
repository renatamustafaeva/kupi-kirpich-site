/* Визуальный редактор. Грузится до site.js: так видно, какие тексты лежат в блоке, а какие рисует скрипт. */
{
const INLINE=['A','B','STRONG','I','EM','SPAN','SMALL','SUP','SUB','BR'];
const BYJS=['hname','hart','klbl','psum','pcnt','fcount','ot','osub','qt','qn'];
const ITEMS='li,tr,figure,details,.doc,.ben>div,.who>div,.tf>div,.ctc,nav>a,.mnav>a,.cols a,.cls>span,dl>div,option';
const all=(s,r=document)=>[...r.querySelectorAll(s)];
const make=(tag,cls,html='')=>{const e=document.createElement(tag);e.className=cls;e.innerHTML=html;return e};
const own=e=>[...e.childNodes].some(n=>n.nodeType===3&&n.data.trim());
const textual=e=>!INLINE.includes(e.tagName)||e.tagName!=='BR'?e.textContent.trim()&&!e.closest('svg,select')&&!BYJS.includes(e.id)&&all('*',e).every(x=>INLINE.includes(x.tagName)):false;

document.body.classList.add('ed');
all('[data-i]').forEach(e=>{
 if(e.tagName==='IMG'||e.tagName==='VIDEO'||e.tagName==='SELECT'||(e.tagName==='text'&&e.closest('svg')))return e.setAttribute('data-m','');
 if(!textual(e))return;
 const p=e.parentElement;
 if(INLINE.includes(e.tagName)&&p.dataset.i&&textual(p)&&own(p))return; /* правится вместе с абзацем */
 if(own(e)||e.querySelector(':scope>.ed-t')||!e.querySelector('[data-i]'))e.setAttribute('data-e','');
});
all('[data-b]').forEach(e=>{if(!info(e).visible)e.classList.add('ed-off')});

function info(e){return JSON.parse(e.dataset.block)}
const root=e=>e.closest('[data-b]');
let timer;
function say(text,bad){const old=document.querySelector('.ed-msg');old&&old.remove();const m=make('div','ed-msg'+(bad?' bad':''));m.setAttribute('role','status');m.textContent=text;(document.querySelector('dialog[open]')||document.body).append(m);clearTimeout(timer);timer=setTimeout(()=>m.remove(),bad?7000:1800)}
async function post(url,body){
 const file=body instanceof FormData;
 let r,j;
 try{r=await fetch('/redaktor/'+url,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,Accept:'application/json',...(file?{}:{'Content-Type':'application/json'})},body:file?body:JSON.stringify(body||{})});j=await r.json()}
 catch(e){say('Нет связи с сайтом, правка не сохранена',true);throw e}
 if(!r.ok){const t=r.status===419?'Вход устарел. Обновите страницу.':j.errors?Object.values(j.errors)[0][0]:j.message||'Не сохранено';say(t,true);throw Error(t)}
 return j;
}
const reload=()=>{sessionStorage.setItem('edY',scrollY);location.reload()};
const y=sessionStorage.getItem('edY');if(y){sessionStorage.removeItem('edY');addEventListener('load',()=>scrollTo({top:+y,behavior:'instant'}))}

/* правки идут по очереди: у следующей должен быть свежий отпечаток блока */
let queue=Promise.resolve(),busy=0;
function save(el,change,op){
 busy++;
 const run=async()=>{
  const b=root(el),i=+el.dataset.i,parts=all(`[data-b="${b.dataset.b}"]`);
  const j=await post(b.dataset.b,{hash:info(b).hash,change:change?{i,...change}:null,op:op?{do:op,i}:null});
  if(op)return reload();
  parts.forEach(p=>{p.dataset.block=JSON.stringify({...info(p),hash:j.hash,undo:j.undo})});
  if(j.html!==null){
   parts.flatMap(p=>[p,...all('[data-i]',p)]).forEach(x=>{if(+x.dataset.i>i&&!el.contains(x))x.dataset.i=+x.dataset.i+j.delta});
   el.innerHTML=j.html;
  }
  say('Сохранено');
 };
 const p=queue.then(run);queue=p.catch(()=>{});return p.finally(()=>busy--);
}
addEventListener('beforeunload',e=>{if(busy||editing)e.preventDefault()});

/* окно ввода вместо системного */
function ask(title,fields){return new Promise(done=>{
 const d=make('dialog','ed-dlg');const f=make('form','');f.method='dialog';
 fields.forEach((x,n)=>{const l=make('label','');l.textContent=x.label;l.htmlFor='edf'+n;const i=document.createElement(x.lines?'textarea':'input');i.id='edf'+n;i.value=x.value||'';if(x.lines)i.rows=x.lines;f.append(l,i);x.el=i});
 const h=make('p','');h.textContent=title;h.style.cssText='font-size:18px;margin-bottom:16px';
 const r=make('div','row','<button class="go" value="ok">Сохранить</button><button value="" formnovalidate>Отмена</button>');
 f.prepend(h);f.append(r);d.append(f);document.body.append(d);d.showModal();
 d.onclose=()=>{done(d.returnValue==='ok'?fields.map(x=>x.el.value):null);d.remove()};
})}
const back=s=>s.replace(/[{}]/g,c=>c==='{'?'[':']');
const plain=e=>[...e.childNodes].map(n=>n.nodeType===3?n.data:n.dataset&&n.dataset.t?`[${n.dataset.t}]`:plain(n)).join('');
const esc=s=>s.replace(/&/g,'&amp;').replace(/</g,'&lt;');

/* файлы */
function pick(accept){return new Promise(done=>{const i=document.createElement('input');i.type='file';i.accept=accept;i.onchange=()=>done(i.files[0]);i.click()})}
async function upload(accept){const f=await pick(accept);if(!f)return null;say('Загружаю файл…');const b=new FormData();b.append('file',f);return (await post('fajl',b)).path}

/* панели */
let itemBar,blockBar,cur;
const drop=()=>{itemBar&&itemBar.remove();itemBar=null};
function bar(cls,buttons,at,above){
 const b=make('div',cls);
 buttons.filter(Boolean).forEach(([t,fn,hint])=>{if(!fn){const s=document.createElement('b');s.textContent=t;return b.append(s)}const x=document.createElement('button');x.type='button';x.innerHTML=t;if(hint){x.title=hint;x.setAttribute('aria-label',hint)}x.onmousedown=e=>e.preventDefault();x.onclick=e=>{e.stopPropagation();fn()};b.append(x)});
 const host=at.closest('dialog[open]')||document.body;host.append(b);
 const r=at.getBoundingClientRect(),o=host===document.body?{x:scrollX,y:scrollY}:{x:host.scrollLeft-host.getBoundingClientRect().left,y:host.scrollTop-host.getBoundingClientRect().top};
 b.style.left=Math.max(8,Math.min(r.left,innerWidth-b.offsetWidth-8))+o.x+'px';
 let top=above?r.top-b.offsetHeight-8:r.top+8;if(above&&top<(host===document.body?4:host.getBoundingClientRect().top+4))top=r.bottom+8;
 b.style.top=top+o.y+'px';return b;
}
function itemButtons(el){
 let it=el.closest(ITEMS);
 if(!it||!it.dataset.i||!root(it)||it.closest('form'))return [];
 const same=[...it.parentElement.children].filter(x=>x.tagName===it.tagName).length>1;
 return [['Элемент:'],same&&['←',()=>save(it,null,'up'),'Передвинуть раньше'],same&&['→',()=>save(it,null,'down'),'Передвинуть дальше'],['Копия',()=>save(it,null,'dup'),'Добавить такой же элемент'],same&&['Удалить',()=>confirm('Удалить этот элемент? Вернуть можно кнопкой «Отменить» на блоке.')&&save(it,null,'del'),'Удалить элемент']];
}
async function linkOf(a){const v=await ask('Куда ведет ссылка',[{label:'Адрес: /ceny, https://…, tel:+7…, mailto:…',value:back(a.dataset.h||a.getAttribute('href')||'')}]);return v&&v[0].trim()}

/* текст */
let editing=null,before='';
function start(el){
 finish();editing=el;before=el.innerHTML;el.contentEditable='true';el.focus();
 const link=async()=>{
  const s=getSelection(),n=s.anchorNode,a=n&&(n.nodeType===1?n:n.parentElement).closest('a');
  const range=s.rangeCount?s.getRangeAt(0).cloneRange():null;hold=true;
  if(a&&el.contains(a)&&a!==el){const h=await linkOf(a);if(h){a.setAttribute('href',h);a.removeAttribute('data-h')}}
  else if(range&&!range.collapsed){const h=await linkOf(document.createElement('a'));if(h){const x=document.createElement('a');x.setAttribute('href',h);x.append(range.extractContents());range.insertNode(x)}}
  else say('Сначала выделите слова, которые станут ссылкой',true);
  hold=false;el.focus();
 };
 const cmd=c=>()=>{document.execCommand('styleWithCSS',false,false);document.execCommand(c)};
 drop();itemBar=bar('ed-item',[['Готово',finish],['<b>Ж</b>',cmd('bold'),'Жирный'],['<i>К</i>',cmd('italic'),'Курсив'],el.tagName!=='A'&&['Ссылка',link],el.tagName==='A'&&['Куда ведет',async()=>{finish();const h=await linkOf(el);if(h&&await save(el,{attrs:{href:h}}))0;if(h){el.dataset.h=h}}],...itemButtons(el)],el,true);
}
let hold=false;
function finish(){
 const el=editing;if(!el)return;editing=null;el.removeAttribute('contenteditable');drop();
 if(el.innerHTML===before)return;
 const old=before;
 if(!el.textContent.trim()){el.innerHTML=old;return say('Пустой текст не сохраняется. Элемент можно удалить, блок скрыть.',true)}
 save(el,{html:el.innerHTML}).catch(()=>{});
}
document.addEventListener('focusout',e=>{if(editing&&e.target===editing)setTimeout(()=>{if(!hold&&editing===e.target&&document.activeElement!==editing&&document.hasFocus())finish()},150)});
document.addEventListener('keydown',e=>{
 if(!editing)return;
 if(e.key==='Enter'){e.preventDefault();document.execCommand('insertLineBreak')}
 if(e.key==='Escape'){e.stopPropagation();e.preventDefault();editing.innerHTML=before;finish()}
},true);
document.addEventListener('paste',e=>{if(!editing)return;e.preventDefault();document.execCommand('insertText',false,e.clipboardData.getData('text/plain').replace(/\s*\n\s*/g,' '))});
document.addEventListener('drop',e=>editing&&e.preventDefault());

/* фото, видео, списки */
async function media(el){
 drop();const t=el.tagName;
 if(t==='text'){const v=await ask('Подпись на чертеже',[{label:'Текст',value:el.textContent}]);if(v&&v[0].trim())await save(el,{html:esc(v[0])}),el.textContent=v[0];return}
 if(t==='SELECT'){const v=await ask('Варианты в списке',[{label:'По одному в строке',value:back(el.dataset.opts),lines:6}]);if(v){await save(el,{options:v[0].split('\n').map(x=>x.trim()).filter(Boolean)});reload()}return}
 const put=async(name,accept)=>{const p=await upload(accept);if(!p)return;await save(el,{attrs:{[name]:p}});el.setAttribute(name,p);if(t==='VIDEO'&&name==='src')el.load();drop()};
 const a=el.parentElement.closest('a[data-i]');
 itemBar=bar('ed-item',[
  t==='IMG'?['Заменить фото',()=>put('src','image/jpeg,image/png,image/webp')]:['Заменить видео',()=>put('src','video/mp4')],
  t==='VIDEO'&&['Заставка видео',()=>put('poster','image/jpeg,image/png,image/webp')],
  t==='IMG'&&['Описание фото',async()=>{const v=await ask('Что на фото',[{label:'Для поиска и незрячих посетителей',value:el.alt}]);if(v){await save(el,{attrs:{alt:v[0]}});el.alt=v[0]}}],
  a&&['Куда ведет',async()=>{const h=await linkOf(a);if(h){await save(a,{attrs:{href:h}});a.dataset.h=h}}],
  ...itemButtons(el),['×',drop,'Закрыть']],el,true);
}
async function button(el){ /* в кнопке и вопросе курсор ведет себя плохо, поэтому окно */
 drop();
 const edit=async()=>{const v=await ask('Текст',[{label:'Надпись',value:plain(el).trim(),lines:2}]);if(v&&v[0].trim())await save(el,{html:esc(v[0].trim())})};
 const extra=itemButtons(el);
 if(!extra.length)return edit();
 itemBar=bar('ed-item',[['Изменить текст',edit],el.tagName==='SUMMARY'&&['Открыть ответ',()=>{el.parentElement.open=!el.parentElement.open;drop()}],...extra,['×',drop,'Закрыть']],el,true);
}

document.addEventListener('click',e=>{
 const t=e.target;
 if(t.closest('.ed-bar,.ed-block,.ed-item,.ed-dlg'))return;
 if(editing&&editing.contains(t)){e.preventDefault();return e.stopPropagation()}
 let el=t.closest('[data-e],[data-m]');
 if(!el&&t.closest('.vid')&&root(t))el=t.closest('.vid').querySelector('[data-m]'); /* подпись поверх видео */
 if(el&&root(el)){
  e.preventDefault();e.stopPropagation();finish();
  return el.hasAttribute('data-m')?media(el):['BUTTON','SUMMARY'].includes(el.tagName)?button(el):start(el);
 }
 finish();drop();
 const a=t.closest('a');
 if(a){e.preventDefault();e.stopPropagation();say(a.matches('.pc')?'Товар меняется в админке, раздел «Товары и цены»':'Ссылки в режиме правки не открываются')}
},true);
document.addEventListener('submit',e=>{if(!e.target.closest('.ed-dlg')){e.preventDefault();e.stopPropagation();say('В режиме правки форма не отправляется')}},true);
document.addEventListener('mousedown',e=>{if(e.target.closest('select[data-m]'))e.preventDefault()},true);

/* блоки */
const NEW=[['text','Текст'],['photo','Текст и фото'],['cards','Карточки'],['gallery','Фотогалерея'],['faq','Вопросы и ответы'],['cta','Темный блок с кнопкой']];
function over(b){
 if(cur===b||editing)return;cur=b;blockBar&&blockBar.remove();
 const n=info(b),id=b.dataset.b,go=(u,d)=>()=>post(id+'/'+u,d).then(reload,()=>{});
 blockBar=bar('ed-block',[[n.common?n.name+' · общий для страниц':n.visible?'Блок':'Блок скрыт'],
  n.undo&&['Отменить',go('otmena'),'Отменить последнюю правку в этом блоке'],
  !n.common&&['↑',go('mesto',{do:'up'}),'Поднять блок'],!n.common&&['↓',go('mesto',{do:'down'}),'Опустить блок'],
  !n.common&&[n.visible?'Скрыть':'Показать',go('mesto',{do:'toggle'})],
  n.custom&&['Копия',go('mesto',{do:'dup'})],n.custom&&['Удалить',()=>confirm('Удалить блок совсем? Вернуть его не получится.')&&go('mesto',{do:'del'})()],
  !n.common&&['+ Блок ниже',()=>{drop();itemBar=bar('ed-item',[...NEW.map(([k,t])=>[t,go('novyj',{key:k})]),['×',drop,'Закрыть']],b,false);itemBar.style.top=Math.max(scrollY+90,blockBar.offsetTop+blockBar.offsetHeight+6)+'px'}]],b,false);
 const r=b.getBoundingClientRect();if(r.top<80&&!b.closest('header,dialog'))blockBar.style.top=scrollY+84+'px';
}
document.addEventListener('mouseover',e=>{const b=e.target.closest&&root(e.target);if(b)over(b)});
document.addEventListener('touchstart',e=>{const b=root(e.target);if(b)over(b)},{passive:true});
addEventListener('scroll',()=>{if(blockBar&&cur&&!cur.closest('header')){const r=cur.getBoundingClientRect();blockBar.style.top=Math.min(Math.max(r.top+8,84),Math.max(r.top+8,r.bottom-50))+scrollY+'px'}},{passive:true});

/* нижняя панель */
const b=make('div','ed-bar','<span>Режим правки: нажмите на текст или фото. Правки сразу видны на сайте.</span>');
const add=(t,fn)=>{const x=document.createElement('button');x.type='button';x.textContent=t;x.onclick=fn;b.append(x)};
add('Окно заявки',()=>{finish();document.querySelector('#req').showModal()});
add('Меню телефона',()=>{finish();document.body.classList.toggle('ed-common');document.querySelector('#mnav').scrollIntoView({block:'center'})});
add('Cookie',()=>{document.querySelector('#ck').hidden=false});
b.insertAdjacentHTML('beforeend','<a href="/admin/stranicy">Все страницы</a>');
const quit=document.createElement('a');quit.href=location.pathname;quit.textContent='Закончить';quit.onclick=e=>{e.preventDefault();finish();queue.then(()=>{location.href=location.pathname})};b.append(quit);
document.body.append(b);
}
