{
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
const rub=n=>Math.round(n)+'\u00A0₽';
const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
const MESH=0.54,STONE=0.48;

const P=SB.products;
const byId=Object.fromEntries(P.map(p=>[p.id,p]));
const isBrick=p=>!p.stone;
const JOINTS=[['Светлый','#dcd6cb'],['Серый','#8f8b84'],['Графит','#262825']];
let redraw=null;

/* wall */
function wall(el,imgs,joint,stone){
 el.style.setProperty('--joint',joint);
 el.querySelectorAll('.r').forEach(r=>r.remove());
 const W=el.clientWidth,H=el.clientHeight;if(!W)return;
 const bw=stone?Math.max(220,W/1.9):Math.max(110,W/3.4),bh=bw*(stone?490/980:60/350),g=stone?2:Math.max(4,bw*10/350);
 let seed=11;const rnd=()=>(seed=(seed*9301+49297)%233280)/233280;
 const frag=document.createDocumentFragment();
 for(let y=-bh*.4,i=0;y<H;y+=bh+g,i++){
  const r=document.createElement('div');r.className='r';r.style.top=y+'px';r.style.gap=g+'px';
  r.style.left=(i%2?-(bw/2):-(bw*.12))+'px';
  const n=Math.ceil(W/(bw+g))+2;
  r.innerHTML=Array.from({length:n},()=>`<i style="width:${bw}px;height:${bh}px;background-image:url(/img/${imgs[Math.floor(rnd()*imgs.length)]}.jpg);${stone?'background-size:150%;':''}background-position:${Math.round(rnd()*100)}% ${stone?Math.round(rnd()*100):50}%;filter:brightness(${(0.92+rnd()*.14).toFixed(2)})"></i>`).join('');
  frag.appendChild(r);
 }
 el.prepend(frag);
}
const press=(box,b)=>box.querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',x===b));
function swatches(box,list,cur,on){
 box.innerHTML=list.map(p=>`<button type="button" aria-pressed="${p.id===cur}" aria-label="${p.n}" title="${p.n}" data-id="${p.id}" style="background-image:url(/img/${p.img}.jpg)"></button>`).join('');
 box.onclick=e=>{const b=e.target.closest('button');if(!b)return;press(box,b);on(b.dataset.id)};
}
function joints(box,cur,on){
 box.innerHTML=JOINTS.map(([n,c],i)=>`<button type="button" aria-pressed="${i===cur}" data-i="${i}"><span style="background:${c}"></span>${n}</button>`).join('');
 box.onclick=e=>{const b=e.target.closest('button');if(!b)return;press(box,b);on(+b.dataset.i)};
}
if($('#hwall')){
 const hs={c:(P.find(p=>p.stone)||P[0]).id,j:0};
 const draw=()=>{const p=byId[hs.c];wall($('#hwall'),[p.img],p.stone?'#1b1c1a':JOINTS[hs.j][1],p.stone);
  $('#hname').textContent=p.n;$('#hart').textContent=p.art;$('.hpimg').setAttribute('href','/img/'+p.img+'.jpg');
  $('#hstone').toggleAttribute('hidden',!p.stone);$('#hbrick').toggleAttribute('hidden',p.stone);$('#hjoint').hidden=p.stone;$('#hgo').href='/catalog/'+p.id};
 /* светлый камень: фото листа с рукой в кадре, для стены не годится */
 swatches($('#hsw'),P.filter(p=>p.base||!p.stone).filter(p=>p.img!=='white-stone'),hs.c,id=>{hs.c=id;draw()});
 joints($('#hjs'),0,i=>{hs.j=i;draw()});
 redraw=draw;draw();
}

/* docs */
document.addEventListener('click',e=>{const b=e.target.closest('[data-doc]');if(!b)return;$('#docimg').src='/img/'+b.dataset.doc+'.jpg';$('#docimg').alt=b.getAttribute('aria-label');$('#docv').showModal()});
$('#docv').addEventListener('click',e=>{if(e.target.closest('[data-close]')||e.target.id==='docv')$('#docv').close()});

/* palette */
if($('#kpal')){
const KN=Array.from({length:24},(_,i)=>i+1);
const ks={n:1,j:0};
const kimg=n=>'k-'+String(n).padStart(2,'0');
function drawPal(){wall($('#kwall'),[kimg(ks.n)],JOINTS[ks.j][1]);$('#klbl').textContent='Цвет № '+ks.n}
$('#kpal').innerHTML=KN.map(n=>`<button type="button" aria-pressed="${n===1}" data-n="${n}"><i style="background-image:url(/img/${kimg(n)}.jpg)"></i><span>Цвет № ${n}</span></button>`).join('');
$('#kpal').onclick=e=>{const b=e.target.closest('button');if(!b)return;press($('#kpal'),b);ks.n=+b.dataset.n;drawPal();if(innerWidth<900)$('#kwall').scrollIntoView({behavior:reduce?'auto':'smooth',block:'center'})};
joints($('#kjs'),0,i=>{ks.j=i;drawPal()});
$('#kreq').onclick=()=>openReq('Цвет № '+ks.n+' из палитры');
redraw=drawPal;drawPal();
}

/* catalog */
if($('#cgrid')){
 const F={fmt:['Скол','На сетке','Поштучно'],c:['Белый','Бежевый','Серый','Красный','Коричневый','Черный'],use:['Квартира','Фасад','Ванная и кухня','Печи и камины'],base:['Базовый цвет','Под заказ']};
 const FN={fmt:'Формат',c:'Цвет',use:'Где',base:'Срок'};
 const CDOT={'Белый':'#ECE7DD','Бежевый':'#CDB89A','Серый':'#9C9A94','Красный':'#9C4A34','Коричневый':'#5E3B2C','Черный':'#2A2B29'};
 const q=new URLSearchParams(location.search).get('format');
 const fs={fmt:F.fmt.includes(q)?q:'',c:'',use:'',base:''};
 $('#fbar').innerHTML=Object.entries(F).map(([k,v])=>`<div class="fg"><span>${FN[k]}</span><div class="seg" data-k="${k}"><button type="button" aria-pressed="${!fs[k]}" data-v="">Все</button>${v.map(o=>`<button type="button" aria-pressed="${fs[k]===o}" data-v="${o}">${k==='c'?`<i style="background:${CDOT[o]}"></i>`:''}${o==='Скол'?'Камень':o}</button>`).join('')}</div></div>`).join('');
 const cards=$$('#cgrid .pc');
 const filt=()=>{let n=0;
  cards.forEach(c=>{const on=Object.entries(fs).every(([k,v])=>!v||c.dataset[k].split('|').includes(v));c.hidden=!on;n+=on});
  $('#cempty').hidden=!!n;$('#fcount').textContent='Найдено: '+n;$('#creset').hidden=!Object.values(fs).some(Boolean)};
 $('#fbar').onclick=e=>{const b=e.target.closest('button');if(!b)return;const box=b.parentElement;press(box,b);fs[box.dataset.k]=b.dataset.v;filt()};
 $('#creset').onclick=()=>{Object.keys(fs).forEach(k=>fs[k]='');$$('#fbar .seg').forEach(b=>press(b,b.firstElementChild));filt()};
 filt();
}

/* product */
if($('#item')){
 const p=byId[$('#item').dataset.id];let fmt=p.fmt[0],jt=0;
 $('.th').onclick=e=>{const b=e.target.closest('button');if(!b)return;press($('.th'),b);$('#gm').src='/img/'+b.dataset.s+'.jpg'};
 const sum=()=>{const a=parseFloat($('#pa2').value)||0;$('#psum').textContent=p.pr[0]?rub(a*p.pr[0]*(a>=100?.9:1)):'по запросу';
  const per=p.stone?Math.ceil(a/STONE)+' листов 980 × 490':fmt==='На сетке'?Math.ceil(a/MESH)+' листов на сетке':'≈ '+Math.ceil(a*40)+' кирпичей';
  $('#pcnt').textContent=a?(a<10?'Минимальный заказ 10 м²':per+(p.pr[0]?', ноябрь–апрель':'')):''};
 $('#pa2').oninput=sum;
 if(!p.stone){
  redraw=()=>wall($('#pwall'),[p.img],JOINTS[jt][1]);redraw();
  joints($('#pjs'),jt,i=>{jt=i;redraw()});
  $('#pfmt').onclick=e=>{const b=e.target.closest('button');if(!b)return;press($('#pfmt'),b);fmt=b.textContent;sum()};
 }
 sum();
}

/* calculator */
function seg(box,opts,cur,on){box.innerHTML=opts.map(o=>`<button type="button" aria-pressed="${o===cur}">${o}</button>`).join('');box.onclick=e=>{const b=e.target.closest('button');if(!b)return;press(box,b);on(b.textContent)}}
const num=id=>Math.max(0,parseFloat($(id).value)||0);
const f1=x=>x.toFixed(1).replace('.',',');
const mo=new Date().getMonth(),season=mo>=4&&mo<=9?1:0;
if($('#cf')){
const cs={fmt:'Скол',c:'',mode:0,s:season};
function ccols(){
 const list=P.filter(p=>cs.fmt==='Скол'?!isBrick(p):isBrick(p)&&p.fmt.includes(cs.fmt));
 if(!list.find(p=>p.id===cs.c))cs.c=list[0].id;
 $('#ccol').innerHTML=list.map(p=>`<button type="button" aria-pressed="${p.id===cs.c}" data-id="${p.id}"><i style="background-image:url(/img/${p.img}.jpg)"></i>${p.n}</button>`).join('');
}
$('#ccol').onclick=e=>{const b=e.target.closest('button');if(!b)return;cs.c=b.dataset.id;press($('#ccol'),b);calc()};
const FM=['Скол','На сетке','Поштучно'].filter(f=>P.some(p=>p.fmt.includes(f)));cs.fmt=FM[0];
seg($('#cfmt'),FM,cs.fmt,v=>{cs.fmt=v;ccols();calc()});
seg($('#cses'),['Ноябрь–апрель','Май–октябрь'],cs.s?'Май–октябрь':'Ноябрь–апрель',v=>{cs.s=v==='Май–октябрь'?1:0;calc()});
seg($('#cmode'),['По размерам стены','Знаю площадь'],'По размерам стены',v=>{cs.mode=v==='Знаю площадь'?1:0;$('#cmA').hidden=!!cs.mode;$('#cmB').hidden=!cs.mode;calc()});
let last='';
function calc(){
 const p=byId[cs.c],price=p.pr[cs.s];
 const area=cs.mode?num('#ca'):Math.max(0,num('#cw')*num('#ch')-num('#co'))*Math.max(1,Math.round(num('#cn'))||1);
 const r=+$('#cr').value,need=area*(1+r),rows=[];
 rows.push(['Площадь облицовки',f1(area)+' м²']);
 rows.push(['С запасом '+Math.round(r*100)+'%',f1(need)+' м²']);
 if(cs.fmt==='Поштучно')rows.push(['Кирпичей при шве 10 мм','≈ '+Math.ceil(need*40)+' шт.']);
 if(cs.fmt==='На сетке')rows.push(['Листов 900 × 600 мм',Math.ceil(need/MESH)+' шт.']);
 if(cs.fmt==='Скол')rows.push(['Листов 980 × 490 мм','≈ '+Math.ceil(need/STONE)+' шт.']);
 const mat=price?need*price:0,disc=need>=100?mat*.1:0,tot=mat-disc;
 if(price)rows.push([p.n+', '+(cs.s?'от ':'')+price+' ₽/м²',rub(mat)]);
 if(disc)rows.push(['<span class="disc">Скидка 10% от 100 м²</span>','<span class="disc">−'+rub(disc)+'</span>']);
 if($('#cg').checked){const g1=Math.ceil(area),g2=Math.ceil(area*3),b1=Math.ceil(g1/25),b2=Math.ceil(g2/25);rows.push(['Плиточный клей',g1+'–'+g2+' кг · '+(b1===b2?b1:b1+'–'+b2)+' меш.'])}
 const d=$('#cd').value;
 rows.push(['Доставка',d==='pick'?'0 ₽':d==='far'?'отдельно':(tot>=50000?'бесплатно':'отдельно')]);
 const mv=+$('#cm').value;if(mv)rows.push([mv>2000?'Монтаж на фасаде':'Монтаж внутри','от '+rub(area*mv)]);
 $('#otb').innerHTML=rows.map(r=>`<tr><td>${r[0]}</td><td>${r[1]}</td></tr>`).join('');
 $('#ot').textContent=price?rub(tot):'По запросу';
 const left=50000-tot;
 $('#osub').textContent=!price?'Цену уточнит менеджер':need&&need<10?'Минимальный заказ 10 м². Меньший объем рассмотрим по заявке':d==='spb'&&left>0?'До бесплатной доставки не хватает '+rub(left):d==='spb'?'Доставка по СПб и ЛО бесплатно':(p.base?'Изготовим за 5 дней':'Под заказ, 5–7 дней');
 last=p.n+', '+cs.fmt.toLowerCase()+', '+f1(need)+' м²';
}
ccols();calc();
$('#cf').oninput=calc;$('#cf').onchange=calc;
$('#osend').onclick=()=>openReq('Расчет: '+last);
}
if($('#qf')){
const qs={m:'Камень',s:season};
seg($('#qm'),['Камень','Кирпич'],'Камень',v=>{qs.m=v;qcalc()});
seg($('#qs'),['Ноябрь–апрель','Май–октябрь'],qs.s?'Май–октябрь':'Ноябрь–апрель',v=>{qs.s=v==='Май–октябрь'?1:0;qcalc()});
function qcalc(){const a=num('#qa'),need=a*1.1,pr=qs.m==='Кирпич'?[1800,2000]:[1800,2500],price=pr[qs.s],mat=need*price*(need>=100?.9:1),mv=+$('#qw').value;
 $('#qt').textContent=(qs.s?'от ':'')+rub(mat);
 $('#qn').textContent=a&&a<10?'Минимальный заказ 10 м²':(f1(need)+' м² по '+price+' ₽'+(need>=100?', скидка 10%':'')+(mv?' · монтаж от '+rub(a*mv):''))}
$('#qf').oninput=qcalc;$('#qf').onchange=qcalc;qcalc();
$('#qsend').onclick=()=>openReq('Расчет: '+qs.m.toLowerCase()+', '+num('#qa')+' м²');
}

/* forms */
function bindForm(f){
 f.querySelector('.ok').insertAdjacentHTML('beforebegin','<p class="fail" role="alert" hidden>Не получилось отправить. Позвоните нам: +7 921 971-21-78.</p>');
 f.addEventListener('submit',e=>{
  e.preventDefault();let ok=true;
  f.querySelectorAll('input[required]').forEach(i=>{const bad=i.type==='checkbox'?!i.checked:!i.value.trim()||(i.type==='tel'&&i.value.replace(/\D/g,'').length<10);
   if(i.type!=='checkbox')i.setAttribute('aria-invalid',bad);else i.closest('label').style.color=bad?'#E06048':'';if(bad&&ok){i.focus();ok=false}});
  if(!ok)return;
  const btn=f.querySelector('[type=submit]'),bad=f.querySelector('.fail'),body=new FormData(f);
  body.append('page',location.pathname);btn.disabled=true;bad.hidden=true;
  fetch('/zayavka',{method:'POST',headers:{'X-CSRF-TOKEN':$('meta[name=csrf-token]').content,Accept:'application/json'},body})
   .then(r=>{if(!r.ok)throw Error(r.status);f.querySelector('.ok').classList.add('show');f.reset()})
   .catch(()=>{bad.hidden=false})
   .finally(()=>{btn.disabled=false});
 });
 f.addEventListener('input',e=>{if(e.target.getAttribute('aria-invalid')==='true')e.target.setAttribute('aria-invalid','false')});
}
['#rf','#ff','#pf','#kf'].forEach(s=>$(s)&&bindForm($(s)));
const dlg=$('#req');
function openReq(topic){$('#rf .ok').classList.remove('show');$('#rqt').textContent=topic?topic+'. Перезвоним в рабочее время.':'Перезвоним в рабочее время, уточним цвет и площадь.';$('#rc').value=topic||'';dlg.showModal()}
document.addEventListener('click',e=>{const o=e.target.closest('[data-open]');if(o){e.preventDefault();openReq(o.dataset.topic);menu(false)}if(e.target.closest('[data-close]')||e.target===dlg)dlg.close()});

/* menu */
const bg=$('.burger');
function menu(on){if(on)$('#mnav').style.top=Math.max(0,$('header').getBoundingClientRect().bottom)+'px';$('#mnav').classList.toggle('open',on);bg.setAttribute('aria-expanded',on);bg.setAttribute('aria-label',on?'Закрыть меню':'Меню');bg.innerHTML=on?'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6l12 12M18 6 6 18"/></svg>':'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h18M3 16h18"/></svg>';document.body.style.overflow=on?'hidden':''}
bg.onclick=()=>menu(bg.getAttribute('aria-expanded')!=='true');
$('#mnav').addEventListener('click',e=>{if(e.target.closest('a'))menu(false)});
document.addEventListener('keydown',e=>{if(e.key==='Escape')menu(false)});
addEventListener('resize',()=>{if(innerWidth>1060)menu(false)});
document.addEventListener('click',e=>{const t=e.target.closest('[data-to]');if(t)document.getElementById(t.dataset.to).scrollIntoView({behavior:reduce?'auto':'smooth',block:'start'})});
/* cookie */
let ckd=false;try{ckd=localStorage.getItem('ck')==='1'}catch(e){}
$('#ck').hidden=ckd;$('#ckok').onclick=()=>{$('#ck').hidden=true;try{localStorage.setItem('ck','1')}catch(e){}};
/* typograf: неразрывные пробелы */
const SW='в|во|с|со|к|ко|у|о|об|и|а|но|на|до|от|по|за|из|не|ни|без|для|под|при|про|или|что|как|ее|их|ул|д|к|п|г|№';
const RE1=new RegExp('(^|[\\s(«])('+SW+')\\.?\\s(?=\\S)','gi'),RE2=/(\d)\s(?=(₽|м²|мм|кг|°C|%|дн|шт|мин|км|м\b|лист|кирп|цвет))/g,RE3=/\s(–)/g;
function typo(root){
 const w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT,{acceptNode:n=>n.parentElement&&n.parentElement.closest('script,style,textarea,option')?2:1});
 let n;while(n=w.nextNode()){const t=n.nodeValue;let u=t.replace(RE1,(m,a,b)=>a+m.slice(a.length,-1)+'\u00A0');u=u.replace(RE1,(m,a,b)=>a+m.slice(a.length,-1)+'\u00A0').replace(RE2,'$1\u00A0').replace(RE3,'\u00A0$1');if(u!==t)n.nodeValue=u}
}
typo(document.body);
new MutationObserver(ms=>ms.forEach(m=>m.addedNodes.forEach(x=>{if(x.nodeType===1)typo(x);else if(x.nodeType===3&&x.parentElement)typo(x.parentElement)}))).observe(document.body,{childList:true,subtree:true});
$$('nav.main a').forEach(a=>a.toggleAttribute('aria-current',location.pathname.startsWith(a.getAttribute('href'))));
let tmo,lw=innerWidth;
addEventListener('resize',()=>{if(innerWidth===lw)return;lw=innerWidth;clearTimeout(tmo);tmo=setTimeout(()=>redraw&&redraw(),150)});
if(reduce)$$('video').forEach(v=>{v.removeAttribute('autoplay');v.pause();v.controls=true});
}
