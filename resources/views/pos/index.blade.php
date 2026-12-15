@extends('layouts.pos')

@section('title', 'نقطة البيع')

@section('content')
<div class="pos-main">
    <div class="pos-layout">
        <section class="catalog-pane" aria-label="كتالوج المنتجات">
            <div class="catalog-toolbar no-print">
                <button type="button" class="barcode-focus" onclick="focusSearch()" aria-label="البحث بالباركود">▥</button>
                <div class="search-wrap">
                    <input type="text" id="pos_search" class="search-bar" placeholder="ابحث عن منتج بالاسم أو الباركود..." autofocus>
                </div>
            </div>
            <div class="catalog-heading">
                <h2>المنتجات</h2>
                <span class="catalog-count">{{ $products->count() }} منتج متاح</span>
            </div>
            <div class="catalog-filter">▦ <span>كل المنتجات</span></div>
            <div class="product-grid" id="catalogProducts">
                @forelse($products as $product)
                    <article class="product-card" data-search="{{ mb_strtolower($product->name . ' ' . $product->barcode) }}">
                        @if($product->image)
                            <img class="product-image" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <div class="product-image-placeholder" aria-hidden="true">▧</div>
                        @endif
                        <div class="product-card-info">
                            <span class="product-card-name">{{ $product->name }}</span>
                            <div class="product-card-bottom">
                                <span>
                                    <span class="product-card-price">{{ number_format($product->sale_price, 2) }}</span>
                                    <small class="product-card-stock"> · {{ $product->quantity }}</small>
                                </span>
                                <button
                                    type="button"
                                    class="catalog-add"
                                    aria-label="إضافة {{ $product->name }} إلى الفاتورة"
                                    data-product-id="{{ $product->id }}"
                                    data-product-name="{{ $product->name }}"
                                    data-product-barcode="{{ $product->barcode }}"
                                    data-sale-price="{{ $product->sale_price }}"
                                    data-purchase-price="{{ $product->purchase_price }}"
                                    data-quantity="{{ $product->quantity }}"
                                    data-image="{{ $product->image }}"
                                >+</button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="catalog-empty">لا توجد منتجات متاحة للبيع حالياً</div>
                @endforelse
            </div>
        </section>

        <section class="checkout-pane" aria-label="فاتورة المبيعات">
            <div class="checkout-heading">
                <h2>فاتورة المبيعات</h2>
                <span class="cart-count" id="cartItemCount">0</span>
            </div>
            <div class="customer-info">
                <div>
                    <label for="customerName">اسم العميل</label>
                    <input type="text" id="customerName" placeholder="اسم العميل">
                </div>
                <div>
                    <label for="customerPhone">رقم العميل</label>
                    <input type="text" id="customerPhone" placeholder="رقم العميل">
                </div>
            </div>
            <div class="cart-table-head">
                <span>الصنف</span><span style="text-align:center">الكمية</span><span style="text-align:center">السعر</span><span style="text-align:center">الإجمالي</span><span></span>
            </div>
            <div class="products-list" id="cartItems">
                <div class="cart-empty">أضف المنتجات إلى الفاتورة للبدء</div>
            </div>
            <div class="grand-total">
                <span class="grand-total-label">الإجمالي الكلي</span>
                <strong class="grand-total-value" id="grandTotal">0.00</strong>
                <span class="grand-total-currency">ر.ي</span>
            </div>
        </section>
    </div>

    <div class="footer-actions no-print">
        <button type="button" class="btn btn-cash" id="btnPayCash">➜ <span>دفع كاش</span></button>
        <button type="button" class="btn btn-card" id="btnPayCard">▰ <span>دفع بالبطاقة</span></button>
        <button type="button" class="btn btn-credit" id="btnPayCreditNoPrint">◷ <span>دفع آجل</span></button>
        <button type="button" class="btn btn-logout" id="btnCloseShift">قفل الشيفت</button>
    </div>
</div>
@include('admin.partials.payment_modal')

<!-- Open Shift Modal -->
<div class="modal fade" id="openShiftModal" tabindex="-1" role="dialog" aria-labelledby="openShiftModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" style="direction: rtl;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title" id="openShiftModalLabel">بدء شيفت جديد</h5>
            </div>
            <div class="modal-body" style="padding: 2rem;">
                <label for="openingBalanceInput" style="font-weight: 600;">الرصيد الافتتاحي في الدرج</label>
                <input type="number" id="openingBalanceInput" class="form-control form-control-lg"
                       step="0.01" min="0" value="0"
                       style="margin-top: 0.5rem;">
                <small id="openingBalanceHint" class="text-muted d-block mt-2"></small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-lg" id="btnConfirmOpenShift">بدء الشيفت</button>
            </div>
        </div>
    </div>
</div>

<!-- Close Shift Modal -->
<div class="modal fade" id="closeShiftModal" tabindex="-1" role="dialog" aria-labelledby="closeShiftModalLabel" aria-hidden="true" style="direction: rtl;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title" id="closeShiftModalLabel">إغلاق الشيفت</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="closeShiftModalBody" style="padding: 2rem;">
                <div class="alert alert-info" role="alert">
                    جاري تحميل تفاصيل الشيفت...
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger btn-lg" id="btnConfirmCloseShift" style="display: none;">
                    تأكيد الإغلاق
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const cart = [];
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
// expose cart and total to global for sale.js
window.posCart = cart;
window.posCashierId = {{ auth()->id() ?? 'null' }};

// barcode scanner / search handled on #pos_search below

function addToCart(product) {
    const exist = cart.find(x => x.id === product.id);
    if (exist) {
        if (exist.quantity < product.quantity) exist.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            barcode: product.barcode,
            sale_price: parseFloat(product.sale_price),
            purchase_price: parseFloat(product.purchase_price),
            quantity: 1,
            max_qty: product.quantity,
            image: product.image || null
        });
    }
    renderCart();
    try{ window.playBeep && window.playBeep('add'); }catch(e){}
}
// listen for clear request from sale.js
document.addEventListener('pos:clearCart', () => {
    cart.length = 0;
    renderCart();
    const nameEl = document.getElementById('customerName');
    const phoneEl = document.getElementById('customerPhone');
    const searchEl = document.getElementById('pos_search');
    if (nameEl) nameEl.value = '';
    if (phoneEl) phoneEl.value = '';
    if (searchEl) {
        searchEl.value = '';
        searchEl.focus();
    }
});
// simple delete selected fallback: remove last item
document.addEventListener('pos:deleteSelected', ()=>{ if(cart.length){ cart.pop(); renderCart(); } });
// Map old searchInput id events to new pos_search if needed
document.getElementById('pos_search').addEventListener('keydown', async (e) => {
    // reuse same handler: simulate Enter on original logic
    if (e.key === 'Enter') {
        e.preventDefault();
        const q = e.target.value.trim();
        if (!q) return;
        const looksLikeBarcode = q.length >= 6 && /^\d+$/.test(q);
        if (looksLikeBarcode) {
            const res = await fetch(`/pos/barcode/${encodeURIComponent(q)}`);
            if (res.ok) {
                const p = await res.json();
                addToCart(p);
            } else {
                const err = await res.json().catch(()=>({}));
                alert(err.error || 'المنتج غير موجود');
            }
        } else {
            const res = await fetch(`/pos/search?q=${encodeURIComponent(q)}`);
            const products = await res.json();
            if (products.length > 0) addToCart(products[0]);
            else if (products.length === 0 && q.length >= 2) alert('لم يتم العثور على منتج');
        }
        e.target.value = '';
        filterCatalog('');
    }
});

function filterCatalog(query) {
    const normalizedQuery = query.trim().toLocaleLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        card.hidden = normalizedQuery.length > 0 && !card.dataset.search.includes(normalizedQuery);
    });
}

document.getElementById('pos_search').addEventListener('input', (e) => filterCatalog(e.target.value));
document.getElementById('catalogProducts')?.addEventListener('click', (e) => {
    const button = e.target.closest('.catalog-add');
    if (!button) return;

    addToCart({
        id: Number(button.dataset.productId),
        name: button.dataset.productName,
        barcode: button.dataset.productBarcode,
        sale_price: button.dataset.salePrice,
        purchase_price: button.dataset.purchasePrice,
        quantity: Number(button.dataset.quantity),
        image: button.dataset.image || null
    });
});

function removeFromCart(id) {
    const i = cart.findIndex(x => x.id === id);
    if (i !== -1) cart.splice(i, 1);
    renderCart();
}

function updateQty(id, delta) {
    const item = cart.find(x => x.id === id);
    if (!item) return;
    const n = item.quantity + delta;
    if (n >= 1 && n <= item.max_qty) item.quantity = n;
    renderCart();
}

function renderCart() {
    const el = document.getElementById('cartItems');
    const total = cart.reduce((s, i) => s + i.quantity * i.sale_price, 0);
    document.getElementById('grandTotal').textContent = total.toFixed(2);
    document.getElementById('cartItemCount').textContent = cart.length;
    window.posCurrentTotal = total;

    if (cart.length === 0) {
        el.innerHTML = '<div class="cart-empty">أضف المنتجات إلى الفاتورة للبدء</div>';
        return;
    }

    el.innerHTML = cart.map(item => {
        const lineTotal = (item.quantity * item.sale_price).toFixed(2);
        return `
        <div class="product-item cart-row">
            <div>
                <span class="cart-product-name">${item.name}</span>
                <small class="cart-product-barcode">${item.barcode || ''}</small>
            </div>
            <div class="qty-controls">
                    <button type="button" onclick="updateQty(${item.id}, -1)">−</button>
                    <span>${item.quantity}</span>
                    <button type="button" onclick="updateQty(${item.id}, 1)">+</button>
            </div>
            <span class="cart-unit-price">${item.sale_price.toFixed(2)}</span>
            <span class="cart-line-total">${lineTotal}</span>
            <button type="button" class="remove-btn" aria-label="إزالة ${item.name}" onclick="removeFromCart(${item.id})">×</button>
        </div>`;
    }).join('');
}

async function completeSale(method) {
    const name = document.getElementById('customerName').value.trim();
    const phone = document.getElementById('customerPhone').value.trim();
    if (method === 'credit' && !name) { alert('اسم العميل مطلوب للبيع الآجل'); return; }
    if (cart.length === 0) { alert('أضف منتجات أولاً'); return; }

    const items = cart.map(i => ({
        product_id: i.id,
        quantity: i.quantity,
        unit_price: i.sale_price
    }));

    // Use modal flow: delegate to sale.js confirmPayment
    const payload = {
        customer_name: name || null,
        customer_phone: phone || null,
        payment_method: method,
        items
    };
    try{
        await window.confirmPayment(payload);
    }catch(e){ console.error(e); }
}

async function ensureShiftIsOpen() {
    try {
        const res = await fetch('/pos/shift/current', {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (data.shift) return;

        const input = document.getElementById('openingBalanceInput');
        input.value = parseFloat(data.suggested_opening_balance || 0).toFixed(2);
        const hint = document.getElementById('openingBalanceHint');
        hint.textContent = parseFloat(data.suggested_opening_balance || 0) > 0
            ? 'تم تعبئة الرصيد تلقائياً من آخر شيفت مغلق.'
            : 'أدخل الرصيد الموجود في الدرج عند بدء الشيفت.';

        const modal = new bootstrap.Modal(document.getElementById('openShiftModal'));
        modal.show();
    } catch (e) {
        alert('تعذر التحقق من حالة الشيفت: ' + e.message);
    }
}

async function confirmOpenShift() {
    const input = document.getElementById('openingBalanceInput');
    const openingBalance = parseFloat(input.value);
    if (!Number.isFinite(openingBalance) || openingBalance < 0) {
        alert('يرجى إدخال رصيد افتتاحي صحيح');
        input.focus();
        return;
    }

    const button = document.getElementById('btnConfirmOpenShift');
    button.disabled = true;
    button.textContent = 'جاري البدء...';

    try {
        const res = await fetch('/pos/shift/open', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ opening_balance: openingBalance })
        });
        const data = await res.json();
        if (!res.ok || data.error) throw new Error(data.error || data.message || 'تعذر بدء الشيفت');

        bootstrap.Modal.getInstance(document.getElementById('openShiftModal'))?.hide();
        document.getElementById('pos_search')?.focus();
    } catch (e) {
        alert(e.message);
    } finally {
        button.disabled = false;
        button.textContent = 'بدء الشيفت';
    }
}

async function closeShift() {
    try {
        const res = await fetch('/pos/shift/details', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });

        if (!res.ok) {
            const data = await res.json();
            alert(data.error || 'حدث خطأ في جلب تفاصيل الشيفت');
            return;
        }

        const data = await res.json();
        renderCloseShiftModal(data);
        const modal = new bootstrap.Modal(document.getElementById('closeShiftModal'));
        modal.show();
    } catch (e) {
        alert('خطأ: ' + e.message);
    }
}

function renderCloseShiftModal(shiftData) {
    const modalBody = document.getElementById('closeShiftModalBody');
    const startTime = new Date(shiftData.opened_at).toLocaleString('ar-SA');

    const html = `
        <div class="shift-details-container" style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="detail-item">
                        <label style="font-weight: 600; color: #666;">وقت بدء الشيفت</label>
                        <div style="font-size: 1.1rem; color: #333; margin-top: 0.5rem;">${startTime}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-item">
                        <label style="font-weight: 600; color: #666;">الرصيد الافتتاحي</label>
                        <div style="font-size: 1.1rem; color: #333; margin-top: 0.5rem;">
                            <strong>${parseFloat(shiftData.opening_balance).toFixed(2)}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <hr style="margin: 1.5rem 0; border: 1px solid #ddd;">

            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="detail-item">
                        <label style="font-weight: 600; color: #28a745;">إجمالي المبيعات</label>
                        <div style="font-size: 1.3rem; color: #28a745; margin-top: 0.5rem; font-weight: bold;">
                            +${parseFloat(shiftData.total_sales).toFixed(2)}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-item">
                        <label style="font-weight: 600; color: #dc3545;">إجمالي المرتجعات</label>
                        <div style="font-size: 1.3rem; color: #dc3545; margin-top: 0.5rem; font-weight: bold;">
                            -${parseFloat(shiftData.total_returns).toFixed(2)}
                        </div>
                    </div>
                </div>
            </div>

            <hr style="margin: 1.5rem 0; border: 1px solid #ddd;">

            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="detail-item">
                        <label style="font-weight: 600; color: #333;">المجموع الصافي</label>
                        <div style="font-size: 1.3rem; color: #1e40af; margin-top: 0.5rem; font-weight: bold;">
                            ${parseFloat(shiftData.net_total).toFixed(2)}
                        </div>
                    </div>
                </div>
            </div>

            <hr style="margin: 1.5rem 0; border: 2px solid #667eea;">

            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="detail-item">
                        <label style="font-weight: 600; color: #667eea; font-size: 1.1rem;">الرصيد المتوقع في الدرج</label>
                        <div style="font-size: 1.5rem; color: #667eea; margin-top: 0.5rem; font-weight: bold;">
                            ${parseFloat(shiftData.expected_cash).toFixed(2)} س.ي.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-top: 2rem;">
            <label for="actualCashInput" style="font-weight: 600; font-size: 1.1rem; color: #333;">
                الرصيد الفعلي في الدرج (الذي عددته)
            </label>
            <input type="number" id="actualCashInput" class="form-control form-control-lg" 
                   placeholder="أدخل الرصيد الفعلي" 
                   step="0.01" min="0" 
                   style="font-size: 1.1rem; padding: 0.75rem; border: 2px solid #667eea; border-radius: 6px; margin-top: 0.5rem;">
        </div>

        <div id="differenceDisplay" class="alert alert-info" style="margin-top: 1.5rem; display: none; font-size: 1.1rem; font-weight: 600; text-align: center; padding: 1rem;">
            <!-- Difference result will show here -->
        </div>
    `;

    modalBody.innerHTML = html;

    // Store shift data for later use
    window.currentShiftData = shiftData;

    // Add event listener for live calculation
    const actualCashInput = document.getElementById('actualCashInput');
    actualCashInput.addEventListener('input', calculateDifference);
    actualCashInput.focus();
}

function calculateDifference() {
    const actualCashInput = document.getElementById('actualCashInput');
    const differenceDisplay = document.getElementById('differenceDisplay');
    const btnConfirm = document.getElementById('btnConfirmCloseShift');
    
    const actualCash = parseFloat(actualCashInput.value) || 0;
    const expectedCash = parseFloat(window.currentShiftData.expected_cash);
    const difference = actualCash - expectedCash;

    differenceDisplay.style.display = 'block';

    let statusHtml = '';
    let statusClass = '';

    if (difference === 0) {
        statusHtml = '✅ الحساب تمام - لا توجد عجوزات أو زيادات';
        statusClass = 'alert-success';
    } else if (difference < 0) {
        const shortage = Math.abs(difference).toFixed(2);
        statusHtml = `🔴 عجز ${shortage} س.ي. - يوجد نقص في الرصيد`;
        statusClass = 'alert-danger';
    } else {
        const surplus = difference.toFixed(2);
        statusHtml = `🟢 زيادة ${surplus} س.ي. - يوجد فائض في الرصيد`;
        statusClass = 'alert-success';
    }

    differenceDisplay.innerHTML = statusHtml;
    differenceDisplay.className = `alert ${statusClass}`;
    differenceDisplay.style.marginTop = '1.5rem';
    differenceDisplay.style.fontSize = '1.1rem';
    differenceDisplay.style.fontWeight = '600';
    differenceDisplay.style.textAlign = 'center';
    differenceDisplay.style.padding = '1rem';

    // Store difference for submission
    window.currentDifference = difference;

    // Show confirm button
    btnConfirm.style.display = 'block';
}

async function confirmCloseShift() {
    const actualCashInput = document.getElementById('actualCashInput');
    const actualCash = parseFloat(actualCashInput.value);

    if (!actualCash && actualCash !== 0) {
        alert('يرجى إدخال الرصيد الفعلي');
        return;
    }

    if (actualCash < 0) {
        alert('الرصيد الفعلي لا يمكن أن يكون سالباً');
        return;
    }

    // Disable button to prevent double-click
    const btnConfirm = document.getElementById('btnConfirmCloseShift');
    const originalText = btnConfirm.textContent;
    btnConfirm.disabled = true;
    btnConfirm.textContent = 'جاري الإغلاق...';

    try {
        const res = await fetch('/pos/shift/close', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                actual_cash: actualCash
            })
        });

        const data = await res.json();

        if (data.success) {
            alert('تم إغلاق الشيفت بنجاح!');
            window.location.href = data.redirect;
        } else {
            alert(data.message || data.error || 'حدث خطأ');
            btnConfirm.disabled = false;
            btnConfirm.textContent = originalText;
        }
    } catch (e) {
        alert('خطأ: ' + e.message);
        btnConfirm.disabled = false;
        btnConfirm.textContent = originalText;
    }
}

// Initialize button event listeners
document.addEventListener('DOMContentLoaded', ()=>{
  ensureShiftIsOpen();
  document.getElementById('btnConfirmOpenShift')?.addEventListener('click', confirmOpenShift);
  async function completeCreditSale() {
    const name = document.getElementById('customerName').value.trim();
    const phone = document.getElementById('customerPhone').value.trim();
    if (!name) { alert('اسم العميل مطلوب للبيع الآجل'); return; }
    if (cart.length === 0) { alert('أضف منتجات أولاً'); return; }
    if (!confirm('تأكيد البيع الآجل؟ سيُسجَّل المبلغ كدين على العميل.')) return;
    const items = cart.map(i => ({ product_id: i.id, quantity: i.quantity, unit_price: i.sale_price }));
    try {
      await window.confirmPayment(
        { customer_name: name, customer_phone: phone || null, payment_method: 'credit', items }
      );
    } catch (e) { console.error(e); }
  }
  document.getElementById('btnPayCreditNoPrint')?.addEventListener('click', completeCreditSale);
  document.getElementById('btnPayCash')?.addEventListener('click', ()=>{
    if(window.posCurrentTotal && window.posCurrentTotal > 0) {
      if(typeof window.openCashModal === 'function') {
        window.openCashModal(window.posCurrentTotal);
      } else {
        alert('خطأ: لم يتم تحميل وحدة الدفع بعد');
      }
    } else {
      alert('أضف منتجات أولاً');
    }
  });
  document.getElementById('btnPayCard')?.addEventListener('click', ()=>{
    if(window.posCurrentTotal && window.posCurrentTotal > 0) {
      if(typeof window.openCardModal === 'function') {
        window.openCardModal();
      } else {
        alert('خطأ: لم يتم تحميل وحدة الدفع بعد');
      }
    } else {
      alert('أضف منتجات أولاً');
    }
  });
  document.getElementById('btnCloseShift')?.addEventListener('click', closeShift);
  document.getElementById('btnConfirmCloseShift')?.addEventListener('click', confirmCloseShift);
});
</script>
@endsection
