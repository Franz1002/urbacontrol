/* assets/js/reportes.js */
let rData = [], rFiltered = [], rPage = 1, rPerPage = 25, rSortCol = 'hora_ingreso', rSortAsc = false, rTimer = null;
function rInit() { rFetch(); }
async function rFetch() {
  const p = new URLSearchParams({
    casa: document.getElementById('r-casa')?.value || '',
    nombre: document.getElementById('r-nombre')?.value || '',
    placa: document.getElementById('r-placa')?.value || '',
    ci: document.getElementById('r-ci')?.value || '',
    tipo: document.getElementById('r-tipo')?.value || '',
    activo: document.getElementById('r-estado')?.value || '',
    desde: document.getElementById('r-desde')?.value || '',
    hasta: document.getElementById('r-hasta')?.value || '',
  });
  showSpinner('tb-rep-dt', 10);
  document.getElementById('r-pag-wrap').style.display = 'none';
  const res = await apiFetch(APP_URL + '/reportes/datos?' + p);
  rData = res.success ? res.data : [];
  const q = document.getElementById('r-dt-q')?.value || '';
  rFiltered = q ? rFilter(rData, q) : [...rData];
  rPage = 1; rRender();
  document.getElementById('r-pag-wrap').style.display = 'flex';
}
function rBuscar() { rFetch(); }
function rBuscarDelay() { clearTimeout(rTimer); rTimer = setTimeout(rFetch, 350); }
function rLimpiar() {
  ['r-casa', 'r-tipo', 'r-estado'].forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
  ['r-nombre', 'r-placa', 'r-ci', 'r-desde', 'r-hasta', 'r-dt-q'].forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
  rFetch();
}
function rFilter(data, q) { const lq = q.toLowerCase(); return data.filter(r => (r.casa || '').toLowerCase().includes(lq) || (r.nombre || '').toLowerCase().includes(lq) || (r.ci || '').toLowerCase().includes(lq) || (r.placa || '').toLowerCase().includes(lq) || (r.color || '').toLowerCase().includes(lq) || motLabel(r.motivo, r.tipo).toLowerCase().includes(lq)); }
function rDtFilter(q) { rFiltered = q ? rFilter(rData, q) : [...rData]; rPage = 1; rRender(); }
function rSort(col) {
  if (rSortCol === col) rSortAsc = !rSortAsc; else { rSortCol = col; rSortAsc = true; }
  document.querySelectorAll('th[data-col]').forEach(th => { const a = th.querySelector('.sort-arrow'); if (a) a.textContent = th.dataset.col === col ? (rSortAsc ? ' ↑' : ' ↓') : ' '; });
  rFiltered.sort((a, b) => {
    let va = a[col] || '', vb = b[col] || '';
    if (col === 'hora_ingreso' || col === 'hora_salida') { va = new Date(va || 0); vb = new Date(vb || 0); }
    if (col === 'activo') { va = +va; vb = +vb; }
    if (va < vb) return rSortAsc ? -1 : 1; if (va > vb) return rSortAsc ? 1 : -1; return 0;
  });
  rPage = 1; rRender();
}
function rSetPerPage(v) { rPerPage = parseInt(v); rPage = 1; rRender(); }
function rRender() {
  const total = rFiltered.length, perPage = rPerPage >= 999999 ? total : rPerPage;
  const pages = perPage > 0 ? Math.ceil(total / perPage) : 1;
  if (rPage > pages) rPage = pages || 1;
  const start = (rPage - 1) * perPage, slice = rFiltered.slice(start, start + perPage);
  const cnt = document.getElementById('r-cnt'); if (cnt) cnt.textContent = total + ' registro' + (total !== 1 ? 's' : '');
  const tb = document.getElementById('tb-rep-dt');
  if (!slice.length) { tb.innerHTML = `<tr><td colspan="10"><div class="empty"><div class="empty-i">🔍</div><div class="empty-t">Sin resultados</div></div></td></tr>`; return; }
  tb.innerHTML = slice.map((r, i) => `<tr>
    <td class="mono muted tsm">${start + i + 1}</td>
    <td class="mono tsm">${fmtFull(r.hora_ingreso)}</td>
    <td>${tipoBadge(r.tipo)}</td>
    <td><strong>${esc(r.casa)}</strong></td>
    <td>${esc(r.nombre||'—')}</td>
    <td class="mono tsm">${esc(r.ci || '—')}</td>
    <td class="mono tsm">${esc(r.placa || '—')}</td>
    <td class="tsm">${esc(motLabel(r.motivo, r.tipo))}</td>
    <td class="mono tsm">${r.hora_salida ? fmtFull(r.hora_salida) : '<span style="color:var(--green)">Dentro</span>'}</td>
    <td>${estadoBadge(r.activo)}</td>
  </tr>`).join('');
  const info = document.getElementById('r-pag-info');
  if (info) info.textContent = perPage >= 999999 ? `Mostrando todos (${total})` : `${total ? start + 1 : 0}–${Math.min(start + perPage, total)} de ${total}`;
  const btnsEl = document.getElementById('r-pag-btns');
  if (!btnsEl || perPage >= 999999 || pages <= 1) { if (btnsEl) btnsEl.innerHTML = ''; return; }
  const range = new Set([1, pages]);
  for (let i = Math.max(2, rPage - 2); i <= Math.min(pages - 1, rPage + 2); i++)range.add(i);
  const sorted = [...range].sort((a, b) => a - b); let btns = [], prev = 0;
  sorted.forEach(p => { if (prev && p - prev > 1) btns.push('...'); btns.push(p); prev = p; });
  btnsEl.innerHTML = [
    `<button onclick="rGoPage(${rPage - 1})" ${rPage <= 1 ? 'disabled' : ''}>‹</button>`,
    ...btns.map(b => b === '...' ? `<span style="padding:0 4px;color:var(--text2);align-self:center">…</span>` : `<button class="${b === rPage ? 'active' : ''}" onclick="rGoPage(${b})">${b}</button>`),
    `<button onclick="rGoPage(${rPage + 1})" ${rPage >= pages ? 'disabled' : ''}>›</button>`,
  ].join('');
}
function rGoPage(p) { const perPage = rPerPage >= 999999 ? rFiltered.length : rPerPage; const pages = Math.ceil(rFiltered.length / perPage) || 1; rPage = Math.max(1, Math.min(p, pages)); rRender(); }

/* ── EXCEL ── */
function rExportExcel() {
  if (!rFiltered.length) { alert('No hay datos para exportar.'); return; }
  const headers = ['N°', 'Fecha/Hora Ingreso', 'Tipo', 'Casa', 'Nombre/Conductor', 'C.I.', 'Placa', 'Color', 'Motivo', 'Hora Salida', 'Estado', 'Guardia'];
  const rows = rFiltered.map((r, i) => [i + 1, fmtFull(r.hora_ingreso), r.tipo === 'taxi' ? 'Taxi' : 'A pie', r.casa, r.nombre, r.ci || '', r.placa || '', r.color || '', motLabel(r.motivo, r.tipo), r.hora_salida ? fmtFull(r.hora_salida) : '', r.activo == 1 ? 'Dentro' : 'Finalizado', r.guardia || '']);
  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.aoa_to_sheet([headers, ...rows]);
  ws['!cols'] = [{ wch: 5 }, { wch: 20 }, { wch: 9 }, { wch: 8 }, { wch: 26 }, { wch: 13 }, { wch: 13 }, { wch: 11 }, { wch: 20 }, { wch: 20 }, { wch: 12 }, { wch: 20 }];
  XLSX.utils.book_append_sheet(wb, ws, 'Accesos');
  const nT = rFiltered.filter(r => r.tipo === 'taxi').length, nP = rFiltered.filter(r => r.tipo === 'pie').length, nA = rFiltered.filter(r => r.activo == 1).length;
  const wsR = XLSX.utils.aoa_to_sheet([['OTB SIDUMSS NORTE PLAN A'], ['Cochabamba — Zona Puntiti, Bolivia'], [''], ['Generado:', fmtFull(new Date())], ['Total:', rFiltered.length], ['Taxi:', nT], ['A pie:', nP], ['Activos:', nA], ['Finalizados:', rFiltered.length - nA]]);
  wsR['!cols'] = [{ wch: 22 }, { wch: 25 }];
  XLSX.utils.book_append_sheet(wb, wsR, 'Resumen');
  XLSX.writeFile(wb, `OTB_SIDUMSS_Accesos_${new Date().toISOString().slice(0, 10)}.xlsx`);
}

/* ── PDF ── */
function rExportPDF() {
  if (!rFiltered.length) { alert('No hay datos para exportar.'); return; }
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
  const PW = 297, PH = 210, ML = 12, MR = 12;
  const ahora = new Date();
  const C = { negro: [25, 28, 34], grisOsc: [90, 98, 110], grisMedio: [210, 213, 218], grisClaro: [248, 248, 249], blanco: [255, 255, 255] };
  /* Cabecera minimalista — solo texto y una línea fina */
  doc.setTextColor(...C.negro);
  doc.setFontSize(15); doc.setFont('helvetica', 'bold');
  doc.text('Reporte', ML, 12);
  doc.setFontSize(8); doc.setFont('helvetica', 'normal'); doc.setTextColor(...C.grisOsc);
  doc.text('Sistema de Control de Acceso — OTB SIDUMSS NORTE PLAN A', ML, 17);
  doc.text('Cochabamba — Zona Puntiti, Bolivia', ML, 21.5);
  doc.setFontSize(7.5);
  doc.text(`Generado: ${ahora.toLocaleDateString('es-BO')} ${ahora.toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit' })}`, PW - MR, 12, { align: 'right' });
  doc.text(`Elaborado por: ${typeof CU_NOMBRE !== 'undefined' ? CU_NOMBRE : 'Sistema'}`, PW - MR, 17, { align: 'right' });
  doc.setDrawColor(...C.negro); doc.setLineWidth(.4); doc.line(ML, 25, PW - MR, 25);
  /* Tarjetas */
  const nT = rFiltered.filter(r => r.tipo === 'taxi').length, nP = rFiltered.filter(r => r.tipo === 'pie').length, nA = rFiltered.filter(r => r.activo == 1).length;
  const cards = [{ label: 'Total registros', valor: rFiltered.length }, { label: 'En taxi', valor: nT }, { label: 'A pie', valor: nP }, { label: 'Activos (dentro)', valor: nA }];
  const cW = (PW - ML * 2 - 9) / 4;
  cards.forEach((c, i) => {
    const cx = ML + i * (cW + 3), cy = 29;
    doc.setFillColor(...C.grisClaro); doc.setDrawColor(...C.grisMedio); doc.setLineWidth(.25);
    doc.roundedRect(cx, cy, cW, 16, 1.2, 1.2, 'FD');
    doc.setFontSize(15); doc.setFont('helvetica', 'bold'); doc.setTextColor(...C.negro);
    doc.text(String(c.valor), cx + cW / 2, cy + 9.5, { align: 'center' });
    doc.setFontSize(6.5); doc.setFont('helvetica', 'normal'); doc.setTextColor(...C.grisOsc);
    doc.text(c.label, cx + cW / 2, cy + 13.5, { align: 'center' });
  });
  doc.setDrawColor(...C.grisMedio); doc.setLineWidth(.3); doc.line(ML, 48, PW - MR, 48);

  /* Filtros */
  doc.setFontSize(6.5); doc.setFont('helvetica', 'italic'); doc.setTextColor(...C.grisOsc);
  const fts = [];
  const desde = document.getElementById('r-desde')?.value, hasta = document.getElementById('r-hasta')?.value;
  const casa = document.getElementById('r-casa')?.value, tipo = document.getElementById('r-tipo')?.value;
  const estado = document.getElementById('r-estado')?.value;
  if (desde) fts.push(`Desde: ${desde}`); if (hasta) fts.push(`Hasta: ${hasta}`);
  if (casa) fts.push(`Casa: ${casa}`); if (tipo) fts.push(`Tipo: ${tipo}`);
  if (estado === '1') fts.push('Estado: Dentro'); if (estado === '0') fts.push('Estado: Finalizado');
  doc.text('Filtros: ' + (fts.length ? fts.join('   |   ') : 'Sin filtros — todos los registros'), ML, 47);
  /* Tabla */
  const head = [['N°', 'Fecha / Hora Ingreso', 'Tipo', 'Casa', 'Nombre / Conductor', 'C.I.', 'Placa', 'Motivo', 'Hora Salida', 'Estado']];
  const body = rFiltered.map((r, i) => [i + 1, fmtFull(r.hora_ingreso), r.tipo === 'taxi' ? 'Taxi' : 'A pie', r.casa, r.nombre, r.ci || '—', r.placa || '—', motLabel(r.motivo, r.tipo), r.hora_salida ? fmtFull(r.hora_salida) : '(dentro)', r.activo == 1 ? 'Dentro' : 'Salió']);
  doc.autoTable({
    head, body, startY: 51, theme: 'plain', tableLineColor: C.grisMedio, tableLineWidth: .2,
    styles: { fontSize: 7.5, cellPadding: { top: 2.6, right: 3, bottom: 2.6, left: 3 }, textColor: C.negro, font: 'helvetica', lineColor: C.grisMedio, lineWidth: .2, overflow: 'ellipsize', valign: 'middle' },
    headStyles: { fillColor: C.negro, textColor: C.blanco, fontStyle: 'bold', fontSize: 7.5, cellPadding: { top: 3.2, right: 3, bottom: 3.2, left: 3 } },
    alternateRowStyles: { fillColor: C.grisClaro }, bodyStyles: { fillColor: C.blanco },
    columnStyles: { 0: { cellWidth: 9, halign: 'center', textColor: C.grisOsc, fontSize: 6.5 }, 1: { cellWidth: 36 }, 2: { cellWidth: 16, halign: 'center', fontStyle: 'bold' }, 3: { cellWidth: 14, halign: 'center', fontStyle: 'bold' }, 4: { cellWidth: 50 }, 5: { cellWidth: 23 }, 6: { cellWidth: 23 }, 7: { cellWidth: 35 }, 8: { cellWidth: 40 }, 9: { cellWidth: 21, halign: 'center', fontStyle: 'bold' } }, didDrawPage(d) {
      if (d.pageNumber === 1) return;
      doc.setFontSize(7.5); doc.setFont('helvetica', 'bold'); doc.setTextColor(...C.negro);
      doc.text('UrbaControl — OTB SIDUMSS NORTE PLAN A — Reporte de Accesos', ML, 8);
      doc.setFont('helvetica', 'normal'); doc.setTextColor(...C.grisOsc);
      doc.text(ahora.toLocaleDateString('es-BO'), PW - MR, 8, { align: 'right' });
      doc.setDrawColor(...C.grisMedio); doc.setLineWidth(.3); doc.line(ML, 10, PW - MR, 10);
    }
  });
  /* Pie de página */
  const tot = doc.internal.getNumberOfPages();
  for (let i = 1; i <= tot; i++) {
    doc.setPage(i); const y = PH - 6;
    doc.setDrawColor(...C.grisMedio); doc.setLineWidth(.3); doc.line(ML, y - 2, PW - MR, y - 2);
    doc.setFontSize(6.5); doc.setFont('helvetica', 'normal'); doc.setTextColor(...C.grisOsc);
    doc.text('OTB SIDUMSS NORTE PLAN A  |  Cochabamba — Zona Puntiti, Bolivia  |  Generado automáticamente por UrbaControl', ML, y + 1);
    doc.text(`Página ${i} de ${tot}`, PW - MR, y + 1, { align: 'right' });
  }
  doc.save(`OTB_SIDUMSS_Reporte_${new Date().toISOString().slice(0, 10)}.pdf`);
}

/* ── CSV ── */
function rExportCSV() {
  if (!rFiltered.length) { alert('No hay datos para exportar.'); return; }
  const h = ['N°', 'Tipo', 'Casa', 'Nombre', 'CI', 'Placa', 'Color', 'Motivo', 'Hora Ingreso', 'Hora Salida', 'Estado', 'Guardia'];
  const rows = rFiltered.map((r, i) => [i + 1, r.tipo, r.casa, r.nombre, r.ci || '', r.placa || '', r.color || '', motLabel(r.motivo, r.tipo), fmtFull(r.hora_ingreso), r.hora_salida ? fmtFull(r.hora_salida) : '', r.activo == 1 ? 'Dentro' : 'Finalizado', r.guardia || '']);
  const csv = [h, ...rows].map(row => row.map(c => '"' + String(c).replace(/"/g, '""') + '"').join(',')).join('\n');
  const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8' });
  const a = document.createElement('a'); a.href = URL.createObjectURL(blob);
  a.download = `OTB_SIDUMSS_Accesos_${new Date().toISOString().slice(0, 10)}.csv`; a.click();
}
