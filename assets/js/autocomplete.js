/* assets/js/autocomplete.js */
let acTaxiTimer=null,acTaxiData=[],acTaxiIdx=-1;
function acPlacaInput(val){
  clearTimeout(acTaxiTimer);val=val.toUpperCase();
  if(val.length<2){acClose('ac-taxi');return;}
  acTaxiTimer=setTimeout(async()=>{
    const r=await apiFetch(APP_URL+'/autocomplete/placa?placa='+encodeURIComponent(val));
    if(!r.success||!r.data.length){acClose('ac-taxi');return;}
    acTaxiData=r.data;acTaxiIdx=-1;
    const dd=document.getElementById('ac-taxi');
    dd.innerHTML=acTaxiData.map((d,i)=>`<div class="ac-item" id="act${i}" onclick="fillTaxi(${i})" onmouseover="acTaxiIdx=${i};acHl('ac-taxi',${i})"><span class="ac-main">${d.placa}</span><span class="ac-sub">${d.nombre_conductor} · CI: ${d.cedula} · ${d.color}</span></div>`).join('');
    dd.classList.add('open');
  },280);
}
function fillTaxi(i){
  const d=acTaxiData[i];
  setAcField('t-placa',d.placa);setAcField('t-color',d.color);
  setAcField('t-nombre-conductor',d.nombre_conductor);setAcField('t-cedula',d.cedula);
  const b=document.getElementById('t-ac-badge');if(b)b.style.display='inline-flex';
  acClose('ac-taxi');const c=document.getElementById('t-casa');if(c)c.focus();
}
function acTaxiKeydown(e){
  const items=document.querySelectorAll('#ac-taxi .ac-item');if(!items.length)return;
  if(e.key==='ArrowDown'){acTaxiIdx=Math.min(acTaxiIdx+1,items.length-1);acHl('ac-taxi',acTaxiIdx);e.preventDefault();}
  else if(e.key==='ArrowUp'){acTaxiIdx=Math.max(acTaxiIdx-1,0);acHl('ac-taxi',acTaxiIdx);e.preventDefault();}
  else if(e.key==='Enter'&&acTaxiIdx>=0){fillTaxi(acTaxiIdx);e.preventDefault();}
  else if(e.key==='Escape')acClose('ac-taxi');
}
let acPieTimers={nombre:null,ci:null},acPieData={nombre:[],ci:[]},acPieIdx={nombre:-1,ci:-1};
function acPieInput(tipo,val){
  clearTimeout(acPieTimers[tipo]);
  const dropId=tipo==='nombre'?'ac-pie-nom':'ac-pie-ci';
  if(val.length<2){acClose(dropId);return;}
  acPieTimers[tipo]=setTimeout(async()=>{
    const r=await apiFetch(APP_URL+`/autocomplete/ci?q=${encodeURIComponent(val)}&tipo=${tipo==='ci'?'ci':'nombre'}`);
    if(!r.success||!r.data.length){acClose(dropId);return;}
    acPieData[tipo]=r.data;acPieIdx[tipo]=-1;
    const dd=document.getElementById(dropId);
    dd.innerHTML=acPieData[tipo].map((d,i)=>`<div class="ac-item" onclick="fillPie(${i},'${tipo}')" onmouseover="acPieIdx['${tipo}']=${i};acHl('${dropId}',${i})"><span class="ac-main">${d.nombre}</span><span class="ac-sub">CI: ${d.cedula||'—'} · ${d.motivo_visita||''}</span></div>`).join('');
    dd.classList.add('open');
  },280);
}
function fillPie(i,tipo){
  const d=acPieData[tipo][i];
  setAcField('p-nombre-visitante',d.nombre);setAcField('p-cedula',d.cedula||'');
  setAcField('p-autorizado-por',d.autorizado_por||'');
  const sel=document.getElementById('p-motivo');
  if(sel&&d.motivo_visita)for(let o of sel.options)if(o.value===d.motivo_visita){sel.value=d.motivo_visita;break;}
  const b=document.getElementById('p-ac-badge');if(b)b.style.display='inline-flex';
  acClose('ac-pie-nom');acClose('ac-pie-ci');
  const c=document.getElementById('p-casa');if(c)c.focus();
}
function acPieKeydown(e,tipo){
  const dropId=tipo==='nombre'?'ac-pie-nom':'ac-pie-ci';
  const items=document.querySelectorAll(`#${dropId} .ac-item`);if(!items.length)return;
  if(e.key==='ArrowDown'){acPieIdx[tipo]=Math.min(acPieIdx[tipo]+1,items.length-1);acHl(dropId,acPieIdx[tipo]);e.preventDefault();}
  else if(e.key==='ArrowUp'){acPieIdx[tipo]=Math.max(acPieIdx[tipo]-1,0);acHl(dropId,acPieIdx[tipo]);e.preventDefault();}
  else if(e.key==='Enter'&&acPieIdx[tipo]>=0){fillPie(acPieIdx[tipo],tipo);e.preventDefault();}
  else if(e.key==='Escape')acClose(dropId);
}
function setAcField(id,val){const el=document.getElementById(id);if(!el)return;el.value=val;el.classList.add('ac-filled');el.classList.remove('ac-edited');el.addEventListener('input',function o(){el.classList.remove('ac-filled');el.classList.add('ac-edited');el.removeEventListener('input',o);});}
function acClose(id){const dd=document.getElementById(id);if(dd)dd.classList.remove('open');}
function acHl(dropId,idx){document.querySelectorAll(`#${dropId} .ac-item`).forEach((el,i)=>el.classList.toggle('ac-sel',i===idx));}
function markEdited(id){const el=document.getElementById(id);if(el&&el.classList.contains('ac-filled')){el.classList.remove('ac-filled');el.classList.add('ac-edited');}}
document.addEventListener('click',e=>{if(!e.target.closest('.ac-wrap'))['ac-taxi','ac-pie-nom','ac-pie-ci'].forEach(acClose);});
