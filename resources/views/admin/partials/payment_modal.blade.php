<!-- Payment Modal Partial -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">الدفع</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3 d-flex justify-content-between align-items-center border-bottom pb-2">
          <div class="fw-bold">الإجمالي</div>
          <div id="payment_total" class="fs-5 text-success fw-bold">0.00</div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">نوع الدفع</label>
          <div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="payment_type" id="type_cash" value="cash" checked>
              <label class="form-check-label" for="type_cash">نقدي</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="payment_type" id="type_card" value="card">
              <label class="form-check-label" for="type_card">كارت</label>
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">المبلغ المدفوع</label>
          <input id="payment_paid" type="number" step="0.01" class="form-control" placeholder="0.00" />
        </div>
        <div class="mb-3 d-flex justify-content-between align-items-center border-top pt-2">
          <div class="fw-bold">الباقي</div>
          <div id="payment_change" class="fs-5 text-primary fw-bold">0.00</div>
        </div>
        <div id="card_status" class="text-muted small text-center mb-2"></div>
        <hr />
        <div id="invoiceModalBody" class="small" style="max-height:200px;overflow-y:auto;"></div>
      </div>
      <div class="modal-footer d-flex flex-wrap gap-2 justify-content-center">
        <button type="button" id="confirm_payment_no_print" class="btn btn-success">بيع بدون طباعة</button>
        <button type="button" id="confirm_payment_with_print" class="btn btn-primary">بيع مع طباعة</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
      </div>
    </div>
  </div>
</div>
