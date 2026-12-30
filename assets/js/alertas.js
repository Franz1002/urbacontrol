/* assets/js/alertas.js — aviso rojo si la placa o cédula está alertada
   prefix: 't' (registro taxi), 'p' (registro a pie), 'et' (modal completar taxi) */
let alertaTimer={},alertaTurno={};
function alertaRevisar(prefix,espera=300){
  clearTimeout(alertaTimer[prefix]);
  const turno=alertaTurno[prefix]=(alertaTurno[prefix]||0)+1;
  const caja=document.getElementById(prefix+'-alerta');if(!caja)return;
  const val=id=>(document.getElementById(prefix+id)?.value||'').trim();
  const placa=val('-placa'),ci=val('-cedula');
  if(placa.length<4&&ci.length<4){caja.style.display='none';return;}
  alertaTimer[prefix]=setTimeout(async()=>{
    let aviso='';
    try{aviso=(await apiFetch(APP_URL+'/alertas/verificar?'+new URLSearchParams({placa,ci}))).aviso||'';}
    catch(e){return;} // el servidor vuelve a revisar al guardar
    if(turno!==alertaTurno[prefix])return; // llegó tarde: el guardia ya siguió escribiendo
    caja.textContent='⚠ '+aviso;
    caja.style.display=aviso?'flex':'none';
  },espera);
}
['t','p','et'].forEach(prefix=>['-placa','-cedula'].forEach(id=>{
  const el=document.getElementById(prefix+id);if(!el)return;
  el.addEventListener('input',()=>alertaRevisar(prefix));
  el.addEventListener('ac-fill',()=>alertaRevisar(prefix,0));
}));
