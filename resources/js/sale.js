// Sale frontend behaviors: modal payment, auto-print, shortcuts, toasts, sounds
function $(sel){return document.querySelector(sel);} 
function $all(sel){return Array.from(document.querySelectorAll(sel));}

export async function confirmPayment(payload, options = {}){
  if (typeof window.confirmPayment === 'function' && window.confirmPayment !== confirmPayment) {
    return window.confirmPayment(payload, options);
  }
  try{
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const res = await fetch('/pos/complete',{method:'POST',headers:{'Content-Type':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN': token},body:JSON.stringify(payload)});
    if(!res.ok) {
      const err = await res.json().catch(()=>({}));
      throw new Error(err.message || 'Request failed');
    }
    const data = await res.json();
    if (!data.success || !data.sale_id) throw new Error('فشل تسجيل الفاتورة');
    closePaymentModal();
    if (options.print && typeof window.printReceipt === 'function') {
      await window.printReceipt(data.sale_id);
    }
    clearCart();
    focusSearch();
    try{ playBeep('success'); }catch(e){}
    showToast(`تمت الفاتورة #${data.sale_id}`);
    return data;
  }catch(err){
    showToast('حدث خطأ اثناء تسجيل الفاتورة','danger');
    console.error(err);
    throw err;
  }
}

export function openCashModal(total){
  const paidInput = $('#payment_paid');
  const totalEl = $('#payment_total');
  if(totalEl) totalEl.textContent = total.toFixed(2);
  if(paidInput) { paidInput.value = total; paidInput.focus(); }
  const bal = $('#payment_change'); if(bal) bal.textContent = '0.00';
  const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
  modal.show();
}

export function openCardModal(){
  const status = $('#card_status'); if(status) status.textContent = 'جاري انتظار تأكيد الجهاز...';
  const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
  modal.show();
}

export function closePaymentModal(){
  const modalEl = document.getElementById('paymentModal');
  if(modalEl){ const m = bootstrap.Modal.getInstance(modalEl); if(m) m.hide(); }
}

export function clearCart(){
  // Trigger an event so page-specific code can clear its cart array
  document.dispatchEvent(new CustomEvent('pos:clearCart'));
}

export function focusSearch(){
  const s = $('#pos_search'); if(s){ s.focus(); s.select(); }
}

export function showToast(text, type='success'){
  const containerId = 'pos_toast_container';
  let c = $(`#${containerId}`);
  if(!c){ c = document.createElement('div'); c.id = containerId; c.style.position='fixed'; c.style.right='20px'; c.style.top='20px'; c.style.zIndex=99999; document.body.appendChild(c); }
  const t = document.createElement('div');
  t.className = `toast align-items-center text-bg-${type} border-0 show`; t.role='alert'; t.ariaLive='assertive'; t.ariaAtomic='true';
  t.style.marginBottom='8px';
  t.innerHTML = `<div class="d-flex"><div class="toast-body">${text}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>`;
  c.appendChild(t);
  setTimeout(()=>{ t.classList.remove('show'); if(t.parentNode) t.parentNode.removeChild(t); },3000);
}

// Keyboard shortcuts
document.addEventListener('keydown',(e)=>{
  if(e.key === 'F2'){ e.preventDefault(); focusSearch(); }
  if(e.key === 'F4'){ e.preventDefault(); const total = window.posCurrentTotal || 0; openCashModal(total); }
  if(e.key === 'F6'){ e.preventDefault(); openCardModal(); }
  if(e.key === 'Escape'){ closePaymentModal(); }
  if(e.key === 'Delete'){ document.dispatchEvent(new CustomEvent('pos:deleteSelected')); }
});

// WebAudio beeps (no external files needed)
const audioCtx = (typeof window !== 'undefined' && (window.AudioContext || window.webkitAudioContext)) ? new (window.AudioContext || window.webkitAudioContext)() : null;
export function playBeep(kind='default'){
  try{
    if(!audioCtx) return;
    const o = audioCtx.createOscillator();
    const g = audioCtx.createGain();
    o.connect(g); g.connect(audioCtx.destination);
    // respect user setting in localStorage
    const enabled = localStorage.getItem('pos_sound_enabled');
    if(enabled === '0') return;
    if(kind === 'success'){
      o.frequency.value = 880;
      g.gain.value = 0.05;
      o.start();
      setTimeout(()=>{ o.stop(); },120);
    } else if(kind === 'add'){
      o.frequency.value = 660;
      g.gain.value = 0.04;
      o.start();
      setTimeout(()=>{ o.stop(); },80);
    } else {
      o.frequency.value = 440;
      g.gain.value = 0.03;
      o.start();
      setTimeout(()=>{ o.stop(); },60);
    }
  }catch(e){ /* ignore audio errors */ }
}

// expose beep to window
window.playBeep = playBeep;

// Payment modal — handled in layouts/pos.blade.php (#confirm_payment_no_print / #confirm_payment_with_print)

// Update change when paid changes
document.addEventListener('input',(e)=>{
  if(e.target && e.target.id === 'payment_paid'){
    const paid = parseFloat(e.target.value||'0')||0;
    const total = parseFloat($('#payment_total')?.textContent||'0')||0;
    const changeEl = $('#payment_change'); if(changeEl) changeEl.textContent = (paid - total).toFixed(2);
  }
});

// Small helper to play sounds if provided
export function playSound(id){ const el = document.getElementById(id); if(el && el.play) el.play().catch(()=>{}); }

// expose some to window for inline usage
window.openCashModal = openCashModal;
window.openCardModal = openCardModal;
if (!window.confirmPayment) window.confirmPayment = confirmPayment;
window.clearCart = clearCart;
window.focusSearch = focusSearch;
