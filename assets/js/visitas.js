/* assets/js/visitas.js — visitas autorizadas de hoy, en Registrar
   prefix: 't' (taxi) o 'p' (a pie) */
let visitaTimer={},visitaTurno={},visitaData={};
const visitaVal=id=>(document.getElementById(id)?.value||'').trim();
function visitasRevisar(prefix,espera=300){
  clearTimeout(visitaTimer[prefix]);
  const turno=visitaTurno[prefix]=(visitaTurno[prefix]||0)+1;
  const caja=document.getElementById(prefix+'-visitas');if(!caja)return;
  const q={casa:visitaVal(prefix+'-casa'),nombre:visitaVal(prefix+'-nombre-visitante'),ci:visitaVal(prefix+'-cedula'),placa:visitaVal(prefix+'-placa')};
  if(!q.casa&&q.nombre.length<3&&q.ci.length<4&&q.placa.length<4){caja.style.display='none';return;}
  visitaTimer[prefix]=setTimeout(async()=>{
    let r;try{r=await apiFetch(APP_URL+'/visitas/vigentes?'+new URLSearchParams(q));}catch(e){return;}
    if(turno===visitaTurno[prefix])visitasMostrar(prefix,r.data||[]);
  },espera);
}
function visitasMostrar(prefix,lista){
  const caja=document.getElementById(prefix+'-visitas');visitaData[prefix]=lista;
  if(!lista.length){caja.style.display='none';return;}
  const enUso=visitaVal(prefix+'-visita');
  caja.innerHTML='<div class="visitas-t">✓ Visitas autorizadas para hoy</div>'+lista.map((v,i)=>`<div class="visita">
    <span><strong>${esc(v.nombre)}</strong> → casa <strong>${esc(v.casa)}</strong> · autorizó ${esc(v.autorizado_por)}${v.nota?' · '+esc(v.nota):''}
    ${v.ingreso_hoy?`<span class="badge ba">Ya ingresó ${esc(v.ingreso_hoy)}</span>`:''}${v.alerta?`<span class="badge br">⚠ ${esc(v.alerta)}</span>`:''}</span>
    ${String(v.id)===enUso?'<span class="badge bg">✓ Datos usados</span>':`<button type="button" class="btn btn-sm btn-green" onclick="visitaUsar('${prefix}',${i})">Usar datos</button>`}
  </div>`).join('');
  caja.style.display='block';
}
function visitaUsar(prefix,i){
  const v=visitaData[prefix][i];
  acCasaData=CASAS.filter(c=>c.numero===v.casa);if(acCasaData.length)selCasa(prefix,0);
  if(prefix==='p'){
    setAcField('p-nombre-visitante',v.nombre);setAcField('p-autorizado-por',v.autorizado_por);
    if(v.cedula)setAcField('p-cedula',v.cedula);
  }else{
    // En taxi, nombre y cédula son del conductor: la visita va en observaciones
    if(v.placa)setAcField('t-placa',v.placa);
    const o=document.getElementById('t-observaciones');
    if(!o.value||o.value.startsWith('Visita autorizada:'))o.value=`Visita autorizada: ${v.nombre} (por ${v.autorizado_por})`;
  }
  ['ac-taxi-t','ac-pie-nom','ac-pie-ci'].forEach(acClose);
  document.getElementById(prefix+'-visita').value=v.id;
  visitasRevisar(prefix,0);
}
['t','p'].forEach(prefix=>{
  const hid=document.getElementById(prefix+'-visita');if(!hid)return;
  ['-casa','-nombre-visitante','-cedula','-placa'].forEach(id=>{
    const el=document.getElementById(prefix+id);if(!el)return;
    el.addEventListener('ac-fill',()=>visitasRevisar(prefix,0));
    if(id!=='-casa')el.addEventListener('input',()=>visitasRevisar(prefix));
  });
  // Si cambia la persona o la casa, ya no es la misma autorización
  ['-casa-buscar','-nombre-visitante'].forEach(id=>document.getElementById(prefix+id)?.addEventListener('input',()=>{hid.value='';}));
  // Desde el botón "Registrar ingreso" de la pantalla Visitas
  const id=new URLSearchParams(location.search).get('visita');
  if(id)apiFetch(APP_URL+'/visitas/vigentes?'+new URLSearchParams({id})).then(r=>{if(r.data&&r.data.length){visitaData[prefix]=r.data;visitaUsar(prefix,0);}}).catch(()=>{});
});
