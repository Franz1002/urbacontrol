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
  if(d.empresa){setAcField('t-empresa',d.empresa);acClose('ac-empresa');}
  const b=document.getElementById('t-ac-badge');if(b)b.style.display='inline-flex';
  acClose('ac-taxi');const c=document.getElementById('t-casa-buscar');if(c)c.focus();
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
  const c=document.getElementById('p-casa-buscar');if(c)c.focus();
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
let acCasaData=[],acCasaIdx={};
function acCasaInput(prefix,val){
  const dropId='ac-casa-'+prefix;
  const hidden=document.getElementById(prefix+'-casa');
  if(hidden)hidden.value='';
  const q=val.trim().toLowerCase();
  if(!q||typeof CASAS==='undefined'){acClose(dropId);return;}
  const matches=CASAS.filter(c=>c.numero.toLowerCase().includes(q)||(c.propietario||'').toLowerCase().includes(q)).slice(0,8);
  if(!matches.length){acClose(dropId);return;}
  acCasaData=matches;acCasaIdx[prefix]=-1;
  const dd=document.getElementById(dropId);
  dd.innerHTML=matches.map((c,i)=>`<div class="ac-item" onclick="selCasa('${prefix}',${i})" onmouseover="acCasaIdx['${prefix}']=${i};acHl('${dropId}',${i})"><span class="ac-main">${c.numero}</span><span class="ac-sub">${c.propietario||'Sin propietario asignado'}</span></div>`).join('');
  dd.classList.add('open');
}
function selCasa(prefix,i){
  const c=acCasaData[i];
  const hidden=document.getElementById(prefix+'-casa');
  const visible=document.getElementById(prefix+'-casa-buscar');
  if(hidden)hidden.value=c.numero;
  if(visible){visible.value=c.numero+(c.propietario?' — '+c.propietario:'');visible.classList.add('ac-filled');visible.classList.remove('ac-edited');}
  acClose('ac-casa-'+prefix);
}
function acCasaKeydown(e,prefix){
  const dropId='ac-casa-'+prefix;
  const items=document.querySelectorAll(`#${dropId} .ac-item`);if(!items.length)return;
  if(e.key==='ArrowDown'){acCasaIdx[prefix]=Math.min((acCasaIdx[prefix]??-1)+1,items.length-1);acHl(dropId,acCasaIdx[prefix]);e.preventDefault();}
  else if(e.key==='ArrowUp'){acCasaIdx[prefix]=Math.max((acCasaIdx[prefix]??0)-1,0);acHl(dropId,acCasaIdx[prefix]);e.preventDefault();}
  else if(e.key==='Enter'&&acCasaIdx[prefix]>=0){selCasa(prefix,acCasaIdx[prefix]);e.preventDefault();}
  else if(e.key==='Escape')acClose(dropId);
}
let acEmpTimer=null,acEmpData=[],acEmpIdx=-1;
function acEmpresaInput(val){
  clearTimeout(acEmpTimer);
  if(val.trim().length<1){acClose('ac-empresa');return;}
  acEmpTimer=setTimeout(async()=>{
    const r=await apiFetch(APP_URL+'/autocomplete/empresa?q='+encodeURIComponent(val));
    if(!r.success||!r.data.length){acClose('ac-empresa');return;}
    acEmpData=r.data;acEmpIdx=-1;
    const dd=document.getElementById('ac-empresa');
    dd.innerHTML=acEmpData.map((d,i)=>`<div class="ac-item" id="ace${i}" onclick="fillEmpresa(${i})" onmouseover="acEmpIdx=${i};acHl('ac-empresa',${i})"><span class="ac-main">${d.empresa}</span></div>`).join('');
    dd.classList.add('open');
  },250);
}
function fillEmpresa(i){
  const d=acEmpData[i];
  setAcField('t-empresa',d.empresa);
  acClose('ac-empresa');
}
function acEmpresaKeydown(e){
  const items=document.querySelectorAll('#ac-empresa .ac-item');if(!items.length)return;
  if(e.key==='ArrowDown'){acEmpIdx=Math.min(acEmpIdx+1,items.length-1);acHl('ac-empresa',acEmpIdx);e.preventDefault();}
  else if(e.key==='ArrowUp'){acEmpIdx=Math.max(acEmpIdx-1,0);acHl('ac-empresa',acEmpIdx);e.preventDefault();}
  else if(e.key==='Enter'&&acEmpIdx>=0){fillEmpresa(acEmpIdx);e.preventDefault();}
  else if(e.key==='Escape')acClose('ac-empresa');
}
function validarCasa(prefix){
  const hidden=document.getElementById(prefix+'-casa');
  if(!hidden||!hidden.value){
    alert('Selecciona una casa válida de la lista (escribe el número y elige una opción).');
    const input=document.getElementById(prefix+'-casa-buscar');
    if(input)input.focus();
    return false;
  }
  return true;
}
document.addEventListener('click',e=>{if(!e.target.closest('.ac-wrap'))document.querySelectorAll('.ac-dropdown').forEach(dd=>dd.classList.remove('open'));});
