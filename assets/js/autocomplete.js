/* assets/js/autocomplete.js */
let acTaxiTimer={},acTaxiData={},acTaxiIdx={};
function acPlacaInput(prefix,val){
  clearTimeout(acTaxiTimer[prefix]);val=val.toUpperCase();
  const dropId='ac-taxi-'+prefix;
  if(val.length<2){acClose(dropId);return;}
  acTaxiTimer[prefix]=setTimeout(async()=>{
    const r=await apiFetch(APP_URL+'/autocomplete/placa?placa='+encodeURIComponent(val));
    if(!r.success||!r.data.length){acClose(dropId);return;}
    acTaxiData[prefix]=r.data;acTaxiIdx[prefix]=-1;
    const dd=document.getElementById(dropId);
    dd.innerHTML=r.data.map((d,i)=>`<div class="ac-item" onclick="fillTaxi('${prefix}',${i})" onmouseover="acTaxiIdx['${prefix}']=${i};acHl('${dropId}',${i})"><span class="ac-main">${esc(d.placa)}</span><span class="ac-sub">${esc(d.nombre_conductor)} · CI: ${esc(d.cedula)} · ${esc(d.color)}</span></div>`).join('');
    dd.classList.add('open');
  },280);
}
function fillTaxi(prefix,i){
  const d=acTaxiData[prefix][i];
  setAcField(prefix+'-placa',d.placa);setAcField(prefix+'-color',d.color);
  setAcField(prefix+'-nombre-conductor',d.nombre_conductor);setAcField(prefix+'-cedula',d.cedula);
  if(d.empresa){setAcField(prefix+'-empresa',d.empresa);acClose('ac-empresa-'+prefix);}
  const b=document.getElementById(prefix+'-ac-badge');if(b)b.style.display='inline-flex';
  acClose('ac-taxi-'+prefix);const c=document.getElementById(prefix+'-casa-buscar');if(c)c.focus();
}
function acTaxiKeydown(e,prefix){
  const dropId='ac-taxi-'+prefix;
  const items=document.querySelectorAll(`#${dropId} .ac-item`);if(!items.length)return;
  if(e.key==='ArrowDown'){acTaxiIdx[prefix]=Math.min((acTaxiIdx[prefix]??-1)+1,items.length-1);acHl(dropId,acTaxiIdx[prefix]);e.preventDefault();}
  else if(e.key==='ArrowUp'){acTaxiIdx[prefix]=Math.max((acTaxiIdx[prefix]??0)-1,0);acHl(dropId,acTaxiIdx[prefix]);e.preventDefault();}
  else if(e.key==='Enter'&&acTaxiIdx[prefix]>=0){fillTaxi(prefix,acTaxiIdx[prefix]);e.preventDefault();}
  else if(e.key==='Escape')acClose(dropId);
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
    dd.innerHTML=acPieData[tipo].map((d,i)=>`<div class="ac-item" onclick="fillPie(${i},'${tipo}')" onmouseover="acPieIdx['${tipo}']=${i};acHl('${dropId}',${i})"><span class="ac-main">${esc(d.nombre)}</span><span class="ac-sub">CI: ${esc(d.cedula||'—')} · ${esc(d.motivo_visita)}</span></div>`).join('');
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
function setAcField(id,val){const el=document.getElementById(id);if(!el)return;el.value=val;el.classList.add('ac-filled');el.classList.remove('ac-edited');el.addEventListener('input',function o(){el.classList.remove('ac-filled');el.classList.add('ac-edited');el.removeEventListener('input',o);});el.dispatchEvent(new Event('ac-fill'));}
function acClose(id){const dd=document.getElementById(id);if(dd)dd.classList.remove('open');}
function acHl(dropId,idx){document.querySelectorAll(`#${dropId} .ac-item`).forEach((el,i)=>el.classList.toggle('ac-sel',i===idx));}
function markEdited(id){const el=document.getElementById(id);if(el&&el.classList.contains('ac-filled')){el.classList.remove('ac-filled');el.classList.add('ac-edited');}}
let acCasaData=[],acCasaIdx={};
function acCasaInput(prefix,val){
  const dropId='ac-casa-'+prefix;
  const hidden=document.getElementById(prefix+'-casa');
  if(hidden){hidden.value='';hidden.dispatchEvent(new Event('ac-fill'));}
  const cont=document.getElementById(prefix+'-contacto');if(cont)cont.style.display='none';
  const q=val.trim().toLowerCase();
  if(!q||typeof CASAS==='undefined'){acClose(dropId);return;}
  const matches=CASAS.filter(c=>c.numero.toLowerCase().includes(q)||(c.propietario||'').toLowerCase().includes(q)).slice(0,8);
  if(!matches.length){acClose(dropId);return;}
  acCasaData=matches;acCasaIdx[prefix]=-1;
  const dd=document.getElementById(dropId);
  dd.innerHTML=matches.map((c,i)=>`<div class="ac-item" onclick="selCasa('${prefix}',${i})" onmouseover="acCasaIdx['${prefix}']=${i};acHl('${dropId}',${i})"><span class="ac-main">${esc(c.numero)}</span><span class="ac-sub">${esc(c.propietario||'Sin propietario asignado')}</span></div>`).join('');
  dd.classList.add('open');
}
function selCasa(prefix,i){
  const c=acCasaData[i];
  const hidden=document.getElementById(prefix+'-casa');
  const visible=document.getElementById(prefix+'-casa-buscar');
  if(hidden)hidden.value=c.numero;
  if(visible){visible.value=c.numero+(c.propietario?' — '+c.propietario:'');visible.classList.add('ac-filled');visible.classList.remove('ac-edited');}
  acClose('ac-casa-'+prefix);
  mostrarContacto(prefix,c);
  if(hidden)hidden.dispatchEvent(new Event('ac-fill'));
}
/* Contacto del propietario: llamar o pedir autorización por WhatsApp */
function numeroWhatsApp(tel){
  const n=String(tel||'').replace(/\D/g,'').replace(/^00/,'');
  if(/^[67]\d{7}$/.test(n))return '591'+n; // celular boliviano
  return /^\d{10,15}$/.test(n)?n:'';       // ya trae código de país; los fijos no tienen WhatsApp
}
function mensajeVisita(prefix,c){
  const val=id=>(document.getElementById(prefix+id)?.value||'').trim();
  let quien=val('-nombre-visitante')||'Una visita';
  if(prefix==='t'){
    const m=document.getElementById('t-motivo');
    quien='Un vehículo'+(val('-placa')?' con placa '+val('-placa'):'')+(m&&m.value&&m.value!=='otro'?' ('+m.selectedOptions[0].text.trim()+')':'');
  }
  return `Hola${c.propietario?' '+c.propietario:''}, le escribimos de la portería de ${URB_NOMBRE}. ${quien} está en la entrada y se dirige a su casa ${c.numero}. ¿Autoriza el ingreso?`;
}
function mostrarContacto(prefix,c){
  const caja=document.getElementById(prefix+'-contacto');if(!caja)return;
  const tel=String(c.telefono||'').trim(),wa=numeroWhatsApp(tel);
  caja.innerHTML=`<span>🏠 <strong>${esc(c.propietario||'Sin propietario asignado')}</strong></span>`+(tel
    ?`<strong class="mono contacto-tel">${esc(tel)}</strong><a class="btn btn-sm" href="tel:${esc(wa?'+'+wa:tel.replace(/[^\d+]/g,''))}">📞 Llamar</a>`
    :'<span class="muted">Sin teléfono registrado</span>');
  if(wa){
    const a=document.createElement('a');a.className='btn btn-sm btn-green';a.target='_blank';a.rel='noopener noreferrer';a.textContent='💬 WhatsApp';
    // El mensaje se arma al hacer clic, con lo que el guardia ya haya escrito
    const armar=()=>{a.href='https://wa.me/'+wa+'?text='+encodeURIComponent(mensajeVisita(prefix,c));};
    armar();a.addEventListener('click',armar);caja.appendChild(a);
  }
  caja.style.display='flex';
}
function acCasaKeydown(e,prefix){
  const dropId='ac-casa-'+prefix;
  const items=document.querySelectorAll(`#${dropId} .ac-item`);if(!items.length)return;
  if(e.key==='ArrowDown'){acCasaIdx[prefix]=Math.min((acCasaIdx[prefix]??-1)+1,items.length-1);acHl(dropId,acCasaIdx[prefix]);e.preventDefault();}
  else if(e.key==='ArrowUp'){acCasaIdx[prefix]=Math.max((acCasaIdx[prefix]??0)-1,0);acHl(dropId,acCasaIdx[prefix]);e.preventDefault();}
  else if(e.key==='Enter'&&acCasaIdx[prefix]>=0){selCasa(prefix,acCasaIdx[prefix]);e.preventDefault();}
  else if(e.key==='Escape')acClose(dropId);
}
let acEmpTimer={},acEmpData={},acEmpIdx={};
function acEmpresaInput(prefix,val){
  clearTimeout(acEmpTimer[prefix]);
  const dropId='ac-empresa-'+prefix;
  if(val.trim().length<1){acClose(dropId);return;}
  acEmpTimer[prefix]=setTimeout(async()=>{
    const r=await apiFetch(APP_URL+'/autocomplete/empresa?q='+encodeURIComponent(val));
    if(!r.success||!r.data.length){acClose(dropId);return;}
    acEmpData[prefix]=r.data;acEmpIdx[prefix]=-1;
    const dd=document.getElementById(dropId);
    dd.innerHTML=r.data.map((d,i)=>`<div class="ac-item" onclick="fillEmpresa('${prefix}',${i})" onmouseover="acEmpIdx['${prefix}']=${i};acHl('${dropId}',${i})"><span class="ac-main">${esc(d.empresa)}</span></div>`).join('');
    dd.classList.add('open');
  },250);
}
function fillEmpresa(prefix,i){
  const d=acEmpData[prefix][i];
  setAcField(prefix+'-empresa',d.empresa);
  acClose('ac-empresa-'+prefix);
}
function acEmpresaKeydown(e,prefix){
  const dropId='ac-empresa-'+prefix;
  const items=document.querySelectorAll(`#${dropId} .ac-item`);if(!items.length)return;
  if(e.key==='ArrowDown'){acEmpIdx[prefix]=Math.min((acEmpIdx[prefix]??-1)+1,items.length-1);acHl(dropId,acEmpIdx[prefix]);e.preventDefault();}
  else if(e.key==='ArrowUp'){acEmpIdx[prefix]=Math.max((acEmpIdx[prefix]??0)-1,0);acHl(dropId,acEmpIdx[prefix]);e.preventDefault();}
  else if(e.key==='Enter'&&acEmpIdx[prefix]>=0){fillEmpresa(prefix,acEmpIdx[prefix]);e.preventDefault();}
  else if(e.key==='Escape')acClose(dropId);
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
