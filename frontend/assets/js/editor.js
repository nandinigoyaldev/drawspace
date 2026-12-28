(function () {
  if (!api.token()) { location.href = 'login.html'; return; }

  const canvas = document.querySelector('#drawing-canvas');
  const ctx = canvas.getContext('2d');
  const properties = document.querySelector('#properties');
  const propertiesToggle = document.querySelector('#toggle-properties');
  const WIDTH = 1200, HEIGHT = 800;
  const state = { width: WIDTH, height: HEIGHT, background: '#ffffff', elements: [] };
  let tool = 'pencil', drawing = false, activeElement = null, start = null;
  let history = [], historyIndex = -1, drawingId = new URLSearchParams(location.search).get('id');
  let saveBusy = false;

  function syncPropertiesPanel() {
    const mobile = window.matchMedia('(max-width: 800px)').matches;
    const open = properties.classList.contains('open');
    properties.inert = mobile && !open;
    propertiesToggle.setAttribute('aria-expanded', String(open));
    propertiesToggle.setAttribute('aria-label', open ? 'Close drawing settings' : 'Open drawing settings');
  }
  propertiesToggle.addEventListener('click', () => {
    properties.classList.toggle('open');
    syncPropertiesPanel();
  });
  window.addEventListener('resize', syncPropertiesPanel);
  syncPropertiesPanel();

  function cloneState() { return JSON.parse(JSON.stringify(state)); }
  function snapshot() {
    history = history.slice(0, historyIndex + 1);
    history.push(cloneState());
    if (history.length > 80) history.shift();
    historyIndex = history.length - 1;
    updateHistoryButtons();
  }
  function restore(snapshotState) {
    state.background = snapshotState.background;
    state.elements = JSON.parse(JSON.stringify(snapshotState.elements));
    render();
  }
  function updateHistoryButtons() {
    document.querySelector('#undo').disabled = historyIndex <= 0;
    document.querySelector('#redo').disabled = historyIndex >= history.length - 1;
  }
  function settings() {
    return {
      color: document.querySelector('#color').value,
      size: Number(document.querySelector('#size').value),
      opacity: Number(document.querySelector('#opacity').value) / 100,
    };
  }
  function setCanvasDpr() {
    const dpr = Math.max(1, window.devicePixelRatio || 1);
    canvas.width = WIDTH * dpr;
    canvas.height = HEIGHT * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.imageSmoothingEnabled = true;
    render();
  }
  function position(event) {
    const rect = canvas.getBoundingClientRect();
    return { x: (event.clientX - rect.left) * WIDTH / rect.width, y: (event.clientY - rect.top) * HEIGHT / rect.height };
  }
  function drawElement(context, element) {
    context.save();
    context.globalAlpha = element.opacity ?? 1;
    context.lineCap = 'round'; context.lineJoin = 'round';
    context.strokeStyle = element.eraser ? state.background : (element.color || '#191b22');
    context.fillStyle = element.eraser ? state.background : (element.color || '#191b22');
    context.lineWidth = element.size || 4;

    if (element.type === 'freehand' && element.points?.length) {
      context.beginPath();
      context.moveTo(element.points[0].x, element.points[0].y);
      element.points.slice(1).forEach(p => context.lineTo(p.x, p.y));
      context.stroke();
    } else if (element.type === 'line') {
      context.beginPath(); context.moveTo(element.x1, element.y1); context.lineTo(element.x2, element.y2); context.stroke();
    } else if (element.type === 'rect') {
      context.strokeRect(element.x, element.y, element.width, element.height);
    } else if (element.type === 'circle') {
      context.beginPath(); context.ellipse(element.cx, element.cy, Math.abs(element.rx), Math.abs(element.ry), 0, 0, Math.PI * 2); context.stroke();
    } else if (element.type === 'text') {
      context.font = `${element.size || 28}px Georgia, serif`;
      context.fillText(element.text, element.x, element.y);
    }
    context.restore();
  }
  function render(previewElement) {
    ctx.save();
    ctx.setTransform(window.devicePixelRatio || 1, 0, 0, window.devicePixelRatio || 1, 0, 0);
    ctx.clearRect(0, 0, WIDTH, HEIGHT);
    ctx.fillStyle = state.background; ctx.fillRect(0, 0, WIDTH, HEIGHT);
    state.elements.forEach(element => drawElement(ctx, element));
    if (previewElement) drawElement(ctx, previewElement);
    ctx.restore();
  }

  canvas.addEventListener('pointerdown', event => {
    event.preventEvent?.();
    event.preventDefault();
    canvas.setPointerCapture(event.pointerId);
    const p = position(event);
    if (tool === 'text') {
      const text = prompt('Enter text');
      if (text?.trim()) {
        const s = settings();
        state.elements.push({ type:'text', text:text.trim(), x:p.x, y:p.y, color:s.color, size:Math.max(18, s.size * 4), opacity:s.opacity });
        snapshot(); render();
      }
      return;
    }
    if (tool === 'fill') {
      state.background = document.querySelector('#background').value;
      snapshot(); render(); return;
    }
    drawing = true; start = p;
    const s = settings();
    if (tool === 'pencil' || tool === 'eraser') {
      activeElement = { type:'freehand', eraser:tool === 'eraser', points:[p], color:tool === 'eraser' ? '#000000' : s.color, size:s.size, opacity:tool === 'eraser' ? 1 : s.opacity };
    } else if (tool === 'line') {
      activeElement = { type:'line', x1:p.x, y1:p.y, x2:p.x, y2:p.y, color:s.color, size:s.size, opacity:s.opacity };
    } else if (tool === 'rect') {
      activeElement = { type:'rect', x:p.x, y:p.y, width:0, height:0, color:s.color, size:s.size, opacity:s.opacity };
    } else if (tool === 'circle') {
      activeElement = { type:'circle', cx:p.x, cy:p.y, rx:0, ry:0, color:s.color, size:s.size, opacity:s.opacity };
    }
  });
  canvas.addEventListener('pointermove', event => {
    if (!drawing || !activeElement) return;
    event.preventDefault();
    const p = position(event);
    if (activeElement.type === 'freehand') activeElement.points.push(p);
    else if (activeElement.type === 'line') { activeElement.x2 = p.x; activeElement.y2 = p.y; }
    else if (activeElement.type === 'rect') { activeElement.width = p.x-start.x; activeElement.height = p.y-start.y; }
    else if (activeElement.type === 'circle') { activeElement.rx=(p.x-start.x)/2; activeElement.ry=(p.y-start.y)/2; activeElement.cx=start.x+(p.x-start.x)/2; activeElement.cy=start.y+(p.y-start.y)/2; }
    render(activeElement);
  });
  function finishDrawing(event) {
    if (!drawing) return;
    event?.preventDefault();
    drawing = false;
    if (activeElement) {
      if (activeElement.type !== 'freehand' || activeElement.points.length > 1) state.elements.push(activeElement);
      activeElement = null;
      snapshot(); render();
    }
  }
  canvas.addEventListener('pointerup', finishDrawing);
  canvas.addEventListener('pointercancel', finishDrawing);

  document.querySelectorAll('[data-tool]').forEach(button => button.addEventListener('click', () => {
    document.querySelectorAll('[data-tool]').forEach(b => b.classList.remove('active'));
    button.classList.add('active'); tool = button.dataset.tool;
  }));
  document.querySelector('#undo').addEventListener('click', () => {
    if (historyIndex > 0) { historyIndex--; restore(history[historyIndex]); updateHistoryButtons(); }
  });
  document.querySelector('#redo').addEventListener('click', () => {
    if (historyIndex < history.length - 1) { historyIndex++; restore(history[historyIndex]); updateHistoryButtons(); }
  });
  document.querySelector('#clear').addEventListener('click', () => {
    if (!confirm('Clear the entire canvas?')) return;
    state.elements = []; snapshot(); render();
  });
  document.querySelector('#size').addEventListener('input', e => document.querySelector('#size-value').textContent = e.target.value + ' px');
  document.querySelector('#opacity').addEventListener('input', e => document.querySelector('#opacity-value').textContent = e.target.value + '%');
  document.querySelector('#background').addEventListener('input', e => {
    document.querySelector('#drawing-canvas').style.background = e.target.value;
    state.background = e.target.value;
    render();
  });
  document.querySelector('#background').addEventListener('change', () => {
    snapshot();
  });
  document.querySelector('#drawing-title').addEventListener('keydown', e => { if (e.key === 'Enter') e.target.blur(); });
  document.querySelector('#export').addEventListener('click', () => {
    const exportCanvas = document.createElement('canvas'); exportCanvas.width=WIDTH; exportCanvas.height=HEIGHT;
    const exportCtx = exportCanvas.getContext('2d');
    exportCtx.fillStyle=state.background; exportCtx.fillRect(0,0,WIDTH,HEIGHT);
    state.elements.forEach(element => drawElement(exportCtx, element));
    const link=document.createElement('a');
    link.download=(document.querySelector('#drawing-title').value.trim() || 'draw-space')+'.png';
    link.href=exportCanvas.toDataURL('image/png'); link.click();
  });
  document.querySelector('#save').addEventListener('click', async () => {
    if (saveBusy) return;
    saveBusy=true;
    const button=document.querySelector('#save'); DrawSpace.setBusy(button,true,'Saving...');
    try {
      const body={ title:document.querySelector('#drawing-title').value.trim() || 'Untitled drawing', drawingData:state };
      const payload=drawingId
        ? await api.request('/api/drawings/'+drawingId,{method:'PUT',body:JSON.stringify(body)})
        : await api.request('/api/drawings',{method:'POST',body:JSON.stringify(body)});
      drawingId=String(payload.drawing.drawing_id);
      window.history.replaceState(null,'','editor.html?id='+drawingId);
      DrawSpace.toast('Drawing saved');
    } catch(error){ DrawSpace.toast(error.message,'error'); }
    finally { saveBusy=false; DrawSpace.setBusy(button,false); }
  });

  async function load() {
    if (!drawingId) { snapshot(); setCanvasDpr(); return; }
    try {
      const payload=await api.request('/api/drawings/'+drawingId);
      const data=payload.drawing.drawing_data || {};
      state.background=data.background || '#ffffff';
      state.elements=Array.isArray(data.elements) ? data.elements : [];
      document.querySelector('#drawing-title').value=payload.drawing.title;
      document.querySelector('#background').value=state.background;
      snapshot(); setCanvasDpr();
    } catch(error){ DrawSpace.toast(error.message,'error'); snapshot(); setCanvasDpr(); }
  }
  window.addEventListener('resize', () => render());
  setCanvasDpr();
  load();
})();
