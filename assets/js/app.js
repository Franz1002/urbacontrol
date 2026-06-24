/* assets/js/app.js */
function startClock(){
  const el=document.getElementById('clock');
  if(!el)return;
  const tick=()=>el.textContent=new Date().toLocaleTimeString('es-BO',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
  tick();setInterval(tick,1000);
}
function fmt(d){if(!d)return'—';return new Date(d).toLocaleTimeString('es-BO',{hour:'2-digit',minute:'2-digit'});}
function fmtFull(d){if(!d)return'—';return new Date(d).toLocaleDateString('es-BO',{day:'2-digit',month:'2-digit',year:'numeric'})+' '+fmt(d);}
function motLabel(m,t){if(t==='taxi')return m==='dejar_pasajero'?'Dejar pasajero':'Recoger pasajero';return m||'—';}
function tipoBadge(t){return t==='taxi'?'<span class="badge ba"><span class="bdot"></span>Taxi</span>':'<span class="badge bb"><span class="bdot"></span>A pie</span>';}
function estadoBadge(a){return(a==1||a===true)?'<span class="badge bg"><span class="bdot"></span>Dentro</span>':'<span class="badge bgr">Salió</span>';}
async function apiFetch(url,method='GET',body=null){
  const opts={method,headers:{'Content-Type':'application/json'},credentials:'include'};
  if(body)opts.body=JSON.stringify(body);
  const r=await fetch(url,opts);return r.json();
}
function showSpinner(tbodyId,cols){const tb=document.getElementById(tbodyId);if(tb)tb.innerHTML=`<tr class="loading-row"><td colspan="${cols}"><div class="spin"></div></td></tr>`;}
function openModal(id){document.getElementById(id).style.display='flex';}
function closeModal(id){document.getElementById(id).style.display='none';}
document.addEventListener('click',e=>{if(e.target.classList.contains('modal-overlay'))e.target.style.display='none';});
document.addEventListener('DOMContentLoaded',()=>startClock());
