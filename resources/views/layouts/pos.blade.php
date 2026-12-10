<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نقطة البيع') - مولانا ماركت</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        :root { --pos-green: #075b32; --pos-green-dark: #034326; --pos-gold: #e7b629; --pos-ink: #17231c; --pos-muted: #748078; --pos-line: #e4e9e4; --pos-surface: #fff; --pos-bg: #f4f6f2; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Tajawal', sans-serif; background: var(--pos-bg); color: var(--pos-ink); min-height: 100vh; }
        .pos-header { min-height: 76px; padding: 8px 20px; display: flex; align-items: center; justify-content: space-between; gap: 18px; color: #fff; background: linear-gradient(110deg, #023d24, #08713c 72%, #07502e); border-bottom: 4px solid var(--pos-gold); box-shadow: 0 3px 12px #163c2826; }
        .pos-brand { display: flex; align-items: center; gap: 10px; min-width: 200px; color: #fff; text-decoration: none; }
        .pos-brand-icon { color: var(--pos-gold); font-size: 38px; line-height: 1; }
        .pos-brand strong { display: block; font-size: 1.55rem; line-height: 1; font-weight: 700; }
        .pos-brand small { display: block; margin-top: 4px; color: #d7e8d9; font-size: .75rem; }
        .pos-header-center, .pos-header-nav, .pos-header-tools { display: flex; align-items: center; gap: 12px; }
        .pos-header-center { flex: 1; justify-content: center; }
        .pos-header a { color: inherit; text-decoration: none; }
        .pos-employee, .pos-clock, .pos-header-link { display: flex; align-items: center; gap: 7px; }
        .pos-employee { font-weight: 700; }
        .pos-clock { padding: 8px 13px; border: 1px solid #ffffff3b; border-radius: 24px; background: #003e2750; font-size: .85rem; white-space: nowrap; }
        .pos-header-nav { gap: 4px; }
        .pos-header-link { padding: 9px 10px; border-radius: 8px; color: #e7f2e9 !important; font-size: .86rem; white-space: nowrap; }
        .pos-header-link:hover, .pos-header-link.active { background: #ffffff1a; color: #ffe28a !important; }
        .pos-header-tools { gap: 8px; }
        .pos-header-tools .pos-header-link { border: 1px solid #ffffff33; }
        .pos-main { width: 100%; height: calc(100vh - 76px); margin: 0; padding: 10px 6px 12px; display: flex; flex-direction: column; gap: 10px; }
        .pos-layout { flex: 1; min-height: 0; display: grid; grid-template-columns: minmax(0, 1fr) clamp(480px, 48vw, 700px); direction: ltr; gap: 10px; }
        .catalog-pane, .checkout-pane { min-width: 0; direction: rtl; background: var(--pos-surface); border: 1px solid #e8ece7; border-radius: 14px; box-shadow: 0 3px 14px #253b2d0b; }
        .catalog-pane { padding: 14px; display: flex; flex-direction: column; overflow: hidden; }
        .checkout-pane { padding: 14px; display: flex; flex-direction: column; overflow: hidden; }
        .catalog-toolbar { display: flex; gap: 10px; margin-bottom: 13px; }
        .barcode-focus { flex: 0 0 66px; min-height: 48px; color: white; background: var(--pos-green); border: 0; border-radius: 11px; font-size: 1.5rem; cursor: pointer; }
        .search-wrap { position: relative; flex: 1; min-width: 0; }
        .search-wrap::after { content: '⌕'; position: absolute; left: 15px; top: 50%; transform: translateY(-53%); color: #69756c; font-size: 1.8rem; pointer-events: none; }
        .search-bar { width: 100%; min-height: 48px; padding: 10px 15px; border: 1px solid #dfe5df; border-radius: 24px; background: #f8faf8; font: inherit; font-size: .98rem; outline: 0; }
        .search-bar:focus { border-color: #52a16b; box-shadow: 0 0 0 3px #08713c15; background: white; }
        .catalog-heading { display: flex; align-items: center; justify-content: space-between; margin: 0 1px 10px; }
        .catalog-heading h2, .checkout-heading h2 { margin: 0; font-size: 1.22rem; font-weight: 700; }
        .catalog-count { color: var(--pos-muted); font-size: .92rem; }
        .catalog-filter { display: inline-flex; align-items: center; gap: 7px; margin-bottom: 11px; padding: 6px 12px; align-self: flex-start; color: var(--pos-green); background: #eaf5ec; border: 1px solid #cfe6d3; border-radius: 9px; font-size: .82rem; font-weight: 700; }
        .product-grid { flex: 1; min-height: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); align-content: start; gap: 9px; overflow-y: auto; padding: 1px 2px 6px; }
        .product-card { min-width: 0; min-height: 187px; display: flex; flex-direction: column; overflow: hidden; background: #fff; border: 1px solid #e3e8e2; border-radius: 12px; box-shadow: 0 2px 5px #1e352308; transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease; }
        .product-card:hover { transform: translateY(-2px); border-color: #b6d7bd; box-shadow: 0 6px 14px #1e352315; }
        .product-card[hidden] { display: none; }
        .product-image { width: 100%; height: 102px; object-fit: contain; padding: 8px; background: linear-gradient(#fff, #f8faf7); }
        .product-image-placeholder { height: 102px; display: grid; place-items: center; color: #8c9a8f; background: #f5f7f4; font-size: 2rem; }
        .product-card-info { flex: 1; padding: 5px 8px 8px; display: flex; flex-direction: column; }
        .product-card-name { display: -webkit-box; min-height: 2.2em; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 2; font-size: .9rem; line-height: 1.2; font-weight: 700; }
        .product-card-bottom { display: flex; align-items: center; justify-content: space-between; gap: 4px; margin-top: auto; padding-top: 5px; }
        .product-card-price { color: var(--pos-green); font-size: 1rem; font-weight: 700; white-space: nowrap; }
        .product-card-stock { color: var(--pos-muted); font-size: .76rem; }
        .catalog-add { width: 31px; height: 29px; flex: 0 0 31px; display: grid; place-items: center; color: white; background: var(--pos-green); border: 0; border-radius: 8px; font-size: 1.1rem; cursor: pointer; }
        .catalog-add:hover { background: var(--pos-green-dark); }
        .catalog-empty { grid-column: 1 / -1; padding: 25px 10px; color: var(--pos-muted); text-align: center; }
        .checkout-heading { min-height: 42px; display: flex; align-items: center; justify-content: space-between; padding: 0 4px 11px; color: white; background: var(--pos-green); border-radius: 9px 9px 0 0; margin: -14px -14px 12px; padding: 12px 15px; }
        .checkout-heading h2 { font-size: 1.3rem; }
        .cart-count { min-width: 28px; height: 28px; display: grid; place-items: center; padding: 0 8px; color: var(--pos-green-dark); background: #fff; border-radius: 15px; font-size: .84rem; font-weight: 700; }
        .customer-info { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px; }
        .customer-info label { display: block; margin: 0 0 4px; color: #68746c; font-size: .9rem; font-weight: 700; }
        .customer-info input { width: 100%; height: 44px; padding: 8px 11px; border: 1px solid #e1e6e1; border-radius: 8px; background: #fafbfa; font: inherit; font-size: 1rem; }
        .cart-table-head, .cart-row { display: grid; grid-template-columns: minmax(0, 1fr) 86px 62px 72px 28px; align-items: center; gap: 6px; }
        .cart-table-head { padding: 9px 7px; color: #657168; background: #f0f3ee; border-radius: 7px 7px 0 0; font-size: .84rem; font-weight: 700; }
        .products-list { flex: 1; min-height: 70px; overflow-y: auto; }
        .cart-row { min-height: 66px; padding: 8px 7px; border-bottom: 1px solid #edf0ec; font-size: 1rem; }
        .cart-row .cart-product-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 700; }
        .cart-row .cart-product-barcode { display: block; overflow: hidden; color: var(--pos-muted); font-size: .78rem; text-overflow: ellipsis; white-space: nowrap; }
        .cart-unit-price, .cart-line-total { direction: ltr; text-align: center; white-space: nowrap; }
        .cart-line-total { color: var(--pos-green); font-weight: 700; }
        .product-item .qty-controls { display: flex; align-items: center; justify-content: center; gap: 4px; direction: ltr; }
        .product-item .qty-controls button { width: 22px; height: 22px; padding: 0; color: white; background: var(--pos-green); border: 0; border-radius: 6px; font-size: .9rem; line-height: 1; cursor: pointer; }
        .product-item .qty-controls span { min-width: 17px; text-align: center; }
        .product-item .qty-controls .qty-total { display: none; }
        .product-item .remove-btn { width: 24px; height: 24px; padding: 0; color: #a63e39; background: #fcedeb; border: 0; border-radius: 6px; font-size: .78rem; cursor: pointer; }
        .cart-empty { padding: 28px 8px; color: #89938b; text-align: center; font-size: .88rem; }
        .grand-total { min-height: 80px; display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: 12px; padding: 12px 16px; color: white; background: linear-gradient(110deg, #eaf3e4 0%, #fff 39%, #078145 40%, #034a2b 100%); border: 1px solid #dbe5d2; border-radius: 12px; }
        .grand-total-label { color: var(--pos-green-dark); font-size: 1.08rem; font-weight: 700; }
        .grand-total-value { direction: ltr; color: var(--pos-green-dark); font-size: clamp(2rem, 2.8vw, 2.8rem); line-height: 1; font-weight: 700; }
        .grand-total-currency { color: #e9f1e7; font-weight: 700; }
        .footer-actions { min-height: 62px; display: flex; align-items: stretch; gap: 9px; }
        .footer-actions .btn { min-width: 0; flex: 1; display: flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 12px; border: 1px solid transparent; border-radius: 11px; box-shadow: 0 2px 5px #1e352310; font: inherit; font-size: 1.02rem; font-weight: 700; cursor: pointer; transition: filter .15s ease, transform .15s ease; }
        .footer-actions .btn:hover { filter: brightness(.96); transform: translateY(-1px); }
        .btn-cash { background: #078145; color: white; }
        .btn-credit { background: #14618b; color: white; }
        .btn-card { background: #f5c545; color: #342600; }
        .btn-print { background: #fff1bd; color: #5a4300; }
        .btn-logout { flex: 0 0 145px !important; background: #dc3545; color: white; }
        @media print {
            .no-print { display: none !important; }
            .product-item .qty-controls button, .product-item .remove-btn { display: none !important; }
        }
        @media (max-width: 1250px) {
            .pos-header { gap: 8px; padding-inline: 12px; }
            .pos-brand { min-width: 155px; }
            .pos-header-nav { gap: 0; }
            .pos-header-link { padding-inline: 7px; }
        }
        @media (max-width: 980px) {
            .pos-header { flex-wrap: wrap; }
            .pos-header-center { order: 3; flex-basis: 100%; justify-content: space-between; }
            .pos-main { height: auto; min-height: calc(100vh - 110px); }
        }
        @media (max-width: 900px) {
            .pos-layout { grid-template-columns: minmax(0, 1fr); }
            .catalog-pane { min-height: 410px; }
            .checkout-pane { min-height: 390px; }
            .footer-actions { flex-wrap: wrap; }
            .footer-actions .btn { min-height: 52px; }
        }
        @media (max-width: 600px) {
            .pos-header { padding: 9px 12px; }
            .pos-brand { min-width: 0; }
            .pos-brand strong { font-size: 1.2rem; }
            .pos-brand-icon { font-size: 30px; }
            .pos-header-nav { flex: 1; justify-content: flex-end; }
            .pos-header-link { padding: 7px; font-size: .76rem; }
            .pos-header-tools { gap: 4px; }
            .pos-header-center { flex-wrap: wrap; gap: 8px; }
            .pos-main { padding: 8px 4px; }
            .catalog-pane, .checkout-pane { padding: 10px; }
            .product-card { min-height: 170px; }
            .product-image, .product-image-placeholder { height: 88px; }
            .checkout-heading { margin: -10px -10px 10px; }
            .cart-table-head, .cart-row { grid-template-columns: minmax(0, 1fr) 72px 45px 54px 23px; gap: 3px; }
            .footer-actions { gap: 6px; }
            .footer-actions .btn { flex: 1 1 44%; font-size: .92rem; }
            .btn-logout { flex-basis: 44% !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="pos-header no-print">
        <a class="pos-brand" href="{{ route('pos.index') }}">
            <span class="pos-brand-icon" aria-hidden="true">🛒</span>
            <span><strong>Mawlana</strong><small>مولانا ماركت</small></span>
        </a>
        <div class="pos-header-center">
            <span class="pos-employee">👤 {{ auth()->user()->name }}</span>
            <span class="pos-clock">◷ <span id="posClock"></span></span>
            @if(auth()->user()->isAdmin())
                <nav class="pos-header-nav" aria-label="روابط الإدارة">
                    <a class="pos-header-link" href="{{ route('admin.dashboard') }}">⌂ الرئيسية</a>
                    <a class="pos-header-link" href="{{ route('admin.products.index') }}">▦ المخزون</a>
                    <a class="pos-header-link" href="{{ route('admin.reports.index') }}">▤ التقارير</a>
                </nav>
            @endif
        </div>
        <div class="pos-header-tools">
            <a class="pos-header-link" href="#" id="openSettingsLink">⚙ الإعدادات</a>
            <a class="pos-header-link" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">⇥ خروج</a>
        </div>
    </header>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    @yield('content')
    
    <!-- Settings Modal -->
    <div class="modal fade" id="settingsModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h5 class="modal-title">إعدادات النظام</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label class="fw-bold">أصوات نقطة البيع</label>
              <div>
                <input type="checkbox" id="setting_sound_enabled" />
                <label for="setting_sound_enabled">تشغيل أصوات الإضافة والنجاح</label>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" id="saveSettingsBtn" class="btn btn-primary">حفظ</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
          </div>
        </div>
      </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- POS Sale Functions -->
    <script>
    const posClock = document.getElementById('posClock');
    function updatePosClock() {
      if (posClock) {
        posClock.textContent = new Intl.DateTimeFormat('ar-EG', {
          weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'
        }).format(new Date());
      }
    }
    updatePosClock();
    setInterval(updatePosClock, 60000);

    // Essential sale.js functions for POS
    function $(sel){return document.querySelector(sel);} 
    function $all(sel){return Array.from(document.querySelectorAll(sel));}

    function buildPaymentPayload() {
      const type = document.querySelector('input[name="payment_type"]:checked')?.value || 'cash';
      const customerName = $('#customerName')?.value?.trim() || '';
      const customerPhone = $('#customerPhone')?.value?.trim() || '';
      const paidAmount = parseFloat($('#payment_paid')?.value || '0') || 0;
      const total = parseFloat($('#payment_total')?.textContent || '0') || 0;
      if (type === 'credit' && !customerName) throw new Error('أدخل اسم العميل أولاً');
      if (type === 'cash' && paidAmount < total) throw new Error('المبلغ المدفوع أقل من الإجمالي');
      if (!window.posCart || window.posCart.length === 0) throw new Error('لا يوجد منتجات');
      return {
        customer_name: customerName || null,
        customer_phone: customerPhone || null,
        payment_method: type,
        paid_amount: type === 'cash' ? paidAmount : null,
        items: window.posCart.map(i => ({
          product_id: i.id,
          quantity: i.quantity,
          unit_price: i.sale_price
        }))
      };
    }

    function printReceipt(saleId) {
      return new Promise((resolve) => {
        let iframe = document.getElementById('pos_print_frame');
        if (!iframe) {
          iframe = document.createElement('iframe');
          iframe.id = 'pos_print_frame';
          iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
          document.body.appendChild(iframe);
        }

        let finished = false;
        const finish = (opened) => {
          if (finished) return;
          finished = true;
          iframe.onload = null;
          iframe.onerror = null;
          if (iframe.contentWindow) {
            iframe.contentWindow.removeEventListener('afterprint', afterPrint);
          }
          resolve(opened);
        };
        const afterPrint = () => finish(true);

        iframe.onload = () => {
          const printWindow = iframe.contentWindow;
          if (!printWindow) {
            finish(false);
            return;
          }

          printWindow.addEventListener('afterprint', afterPrint, { once: true });
          try {
            printWindow.focus();
            printWindow.print();
          } catch (e) {
            console.error('Receipt print error:', e);
            finish(false);
          }
        };
        iframe.onerror = () => finish(false);
        iframe.src = `/pos/receipt/${saleId}`;
      });
    }

    async function confirmPayment(payload, options = {}) {
      if (window.posPaymentInProgress) return;
      window.posPaymentInProgress = true;
      const shouldPrint = options.print === true;
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch('/pos/complete', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': token
          },
          body: JSON.stringify(payload)
        });
        if (!res.ok) {
          const err = await res.json().catch(() => ({}));
          if (err.errors) {
            const errorList = Object.entries(err.errors)
              .map(([key, msgs]) => `${key}: ${msgs.join(', ')}`)
              .join('\n');
            throw new Error(errorList);
          }
          throw new Error(err.message || 'Request failed: ' + res.status);
        }
        const data = await res.json();
        if (!data.success || !data.sale_id) {
          throw new Error('فشل تسجيل الفاتورة');
        }

        window.posLastSaleId = data.sale_id;
        closePaymentModal();

        clearCart();
        focusSearch();
        try { playBeep('success'); } catch (e) {}

        let printOpened = true;
        if (shouldPrint) {
          printOpened = await printReceipt(data.sale_id);
        }

        showToast('تم تسجيل الفاتورة #' + data.sale_id + (shouldPrint && !printOpened ? ' — تعذر فتح نافذة الطباعة' : ''));

        return data;
      } catch (err) {
        console.error('Payment error:', err);
        showToast('خطأ: ' + err.message, 'danger');
        throw err;
      } finally {
        window.posPaymentInProgress = false;
      }
    }

    function openCashModal(total){
      const cashType = $('#type_cash');
      if(cashType) cashType.checked = true;
      const paidInput = $('#payment_paid');
      const totalEl = $('#payment_total');
      if(totalEl) totalEl.textContent = total.toFixed(2);
      if(paidInput) { paidInput.value = total; paidInput.focus(); }
      const bal = $('#payment_change'); if(bal) bal.textContent = '0.00';
      const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
      modal.show();
    }

    function openCardModal(){
      const cardType = $('#type_card');
      if(cardType) cardType.checked = true;
      const status = $('#card_status'); if(status) status.textContent = 'أتمم الدفع على جهاز البطاقة قبل تسجيل البيع.';
      const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
      modal.show();
    }

    function closePaymentModal(){
      const modalEl = document.getElementById('paymentModal');
      if(modalEl){ const m = bootstrap.Modal.getInstance(modalEl); if(m) m.hide(); }
    }

    function clearCart(){
      document.dispatchEvent(new CustomEvent('pos:clearCart'));
    }

    function focusSearch(){
      const s = $('#pos_search'); if(s){ s.focus(); s.select(); }
    }

    function showToast(text, type='success'){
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

    const audioCtx = (typeof window !== 'undefined' && (window.AudioContext || window.webkitAudioContext)) ? new (window.AudioContext || window.webkitAudioContext)() : null;
    function playBeep(kind='default'){
      try{
        if(!audioCtx) return;
        const o = audioCtx.createOscillator();
        const g = audioCtx.createGain();
        o.connect(g); g.connect(audioCtx.destination);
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

    document.addEventListener('keydown',(e)=>{
      if(e.key === 'F2'){ e.preventDefault(); focusSearch(); }
      if(e.key === 'F4'){ e.preventDefault(); const total = window.posCurrentTotal || 0; if(total > 0) openCashModal(total); }
      if(e.key === 'F6'){ e.preventDefault(); const total = window.posCurrentTotal || 0; if(total > 0) openCardModal(); }
      if(e.key === 'Escape'){ closePaymentModal(); }
      if(e.key === 'Delete'){ document.dispatchEvent(new CustomEvent('pos:deleteSelected')); }
    });

    function submitPaymentFromModal(printReceipt) {
      try {
        confirmPayment(buildPaymentPayload(), { print: printReceipt }).catch(() => {});
      } catch (err) {
        showToast(err.message, 'danger');
      }
    }

    document.addEventListener('click', (e) => {
      if (e.target?.matches('#confirm_payment_no_print')) {
        submitPaymentFromModal(false);
      }
      if (e.target?.matches('#confirm_payment_with_print')) {
        submitPaymentFromModal(true);
      }
    });

    document.addEventListener('input',(e)=>{
      if(e.target && e.target.id === 'payment_paid'){
        const paid = parseFloat(e.target.value||'0')||0;
        const total = parseFloat($('#payment_total')?.textContent||'0')||0;
        const changeEl = $('#payment_change'); if(changeEl) changeEl.textContent = (paid - total).toFixed(2);
      }
    });

    // Expose to window
    window.openCashModal = openCashModal;
    window.openCardModal = openCardModal;
    window.confirmPayment = confirmPayment;
    window.printReceipt = printReceipt;
    window.clearCart = clearCart;
    window.focusSearch = focusSearch;
    window.playBeep = playBeep;
    
    // Settings modal
    document.addEventListener('DOMContentLoaded', ()=>{
      // Load settings on page load
      const chk = document.getElementById('setting_sound_enabled');
      if(chk) chk.checked = localStorage.getItem('pos_sound_enabled') !== '0';
      
      // Open settings modal
      const settingsLink = document.getElementById('openSettingsLink');
      if(settingsLink){
        settingsLink.addEventListener('click', (e)=>{
          e.preventDefault();
          const modal = new bootstrap.Modal(document.getElementById('settingsModal'));
          modal.show();
        });
      }
      
      // Save settings
      const saveBtn = document.getElementById('saveSettingsBtn');
      if(saveBtn){
        saveBtn.addEventListener('click', ()=>{
          const enabled = document.getElementById('setting_sound_enabled').checked;
          localStorage.setItem('pos_sound_enabled', enabled ? '1' : '0');
          const modalEl = document.getElementById('settingsModal');
          const m = bootstrap.Modal.getInstance(modalEl);
          if(m) m.hide();
          showToast('تم حفظ الإعدادات', 'success');
        });
      }
    });
    </script>
    @stack('scripts')
</body>
</html>
