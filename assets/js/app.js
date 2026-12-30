/* assets/js/app.js */
function startClock(){
  const el=document.getElementById('clock');
  if(!el)return;
  const tick=()=>el.textContent=new Date().toLocaleTimeString('es-BO',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
  tick();setInterval(tick,1000);
}
// Escapa texto antes de insertarlo con innerHTML
function esc(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));}
function fmt(d){if(!d)return'—';return new Date(d).toLocaleTimeString('es-BO',{hour:'2-digit',minute:'2-digit'});}
function fmtFull(d){if(!d)return'—';return new Date(d).toLocaleDateString('es-BO',{day:'2-digit',month:'2-digit',year:'numeric'})+' '+fmt(d);}
function hintOtro(sel,prefix){
  const obs=document.getElementById(prefix+'-observaciones');
  if(!obs)return;
  if(sel.value==='otro'){obs.placeholder='Ej: ELFEC ingresa a realizar instalación en casa #1';obs.focus();}
  else obs.placeholder='Opcional';
}
function motLabel(m,t){if(t==='taxi'){const map={dejar_pasajero:'Dejar pasajero',recoger_pasajero:'Recoger pasajero',moto_delivery:'Moto delivery',auto_delivery:'Auto delivery',repartidor_pedido:'Repartidor de pedido',entrega_encomienda:'Entrega de encomienda',otro:'Otro'};return map[m]||m||'—';}return m||'—';}
function tipoBadge(t){return t==='taxi'?'<span class="badge ba"><span class="bdot"></span>Taxi</span>':'<span class="badge bb"><span class="bdot"></span>A pie</span>';}
function estadoBadge(a){return(a==1||a===true)?'<span class="badge bg"><span class="bdot"></span>Dentro</span>':'<span class="badge bgr">Salió</span>';}
async function apiFetch(url,method='GET',body=null){
  const opts={method,headers:{'Content-Type':'application/json'},credentials:'include'};
  if(body)opts.body=JSON.stringify(body);
  const r=await fetch(url,opts);return r.json();
}
function showSpinner(tbodyId,cols){const tb=document.getElementById(tbodyId);if(tb)tb.innerHTML=`<tr class="loading-row"><td colspan="${cols}"><div class="spin"></div></td></tr>`;}
// Primera letra de cada palabra en mayúscula, respetando tildes y ñ
function capitalizar(input){
  input.value=input.value.toLowerCase().replace(/(^|[^\p{L}\p{N}])(\p{L})/gu,(_,a,b)=>a+b.toUpperCase());
}
function openModal(id){document.getElementById(id).style.display='flex';}
function closeModal(id){document.getElementById(id).style.display='none';}
function applyThemeIcon(){
  const btn=document.getElementById('themeToggle');
  if(!btn)return;
  const isLight=document.documentElement.getAttribute('data-theme')==='light';
  btn.textContent=isLight?'☀️':'🌙';
}
function toggleTheme(){
  const html=document.documentElement;
  const isLight=html.getAttribute('data-theme')==='light';
  if(isLight){html.removeAttribute('data-theme');localStorage.setItem('uc_theme','dark');}
  else{html.setAttribute('data-theme','light');localStorage.setItem('uc_theme','light');}
  applyThemeIcon();
}
function applyTableLabels(){
  document.querySelectorAll('.tw table').forEach(table=>{
    const ths=[...table.querySelectorAll('thead th')].map(th=>{
      const clone=th.cloneNode(true);
      clone.querySelectorAll('.sort-arrow').forEach(a=>a.remove());
      return clone.textContent.trim();
    });
    if(!ths.length)return;
    table.querySelectorAll('tbody tr').forEach(tr=>{
      [...tr.children].forEach((td,i)=>{if(ths[i]!==undefined)td.setAttribute('data-label',ths[i]);});
    });
  });
}
let tlTimer=null;
const tlObserver=new MutationObserver(cambios=>{
  if(cambios.every(c=>c.target.id==='clock'))return; // el reloj cambia cada segundo: no reprocesar las tablas
  clearTimeout(tlTimer);tlTimer=setTimeout(applyTableLabels,50);
});
document.addEventListener('click',e=>{if(e.target.classList.contains('modal-overlay'))e.target.style.display='none';});
document.addEventListener('DOMContentLoaded',()=>{
  startClock();applyThemeIcon();applyTableLabels();
  tlObserver.observe(document.body,{childList:true,subtree:true});
});
