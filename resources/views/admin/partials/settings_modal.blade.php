<!-- Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">إعدادات النظام</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>أصوات نقطة البيع</label>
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

@push('scripts')
<script>
// Settings modal logic: localStorage key 'pos_sound_enabled'
function isSoundEnabled(){ return localStorage.getItem('pos_sound_enabled') !== '0'; }
document.addEventListener('DOMContentLoaded', () => {
  const chk = document.getElementById('setting_sound_enabled');
  if(chk) chk.checked = isSoundEnabled();
  document.getElementById('saveSettingsBtn').addEventListener('click', ()=>{
    const enabled = !!document.getElementById('setting_sound_enabled').checked;
    localStorage.setItem('pos_sound_enabled', enabled ? '1' : '0');
    const modalEl = document.getElementById('settingsModal');
    const m = bootstrap.Modal.getInstance(modalEl);
    if(m) m.hide();
    // small feedback
    const containerId = 'pos_toast_container';
    const c = document.getElementById(containerId);
    const t = document.createElement('div'); t.className='toast align-items-center text-bg-success border-0 show'; t.style.marginBottom='8px'; t.innerHTML = `<div class="d-flex"><div class="toast-body">تم حفظ الإعدادات</div></div>`; if(c) c.appendChild(t); setTimeout(()=>{ t.remove(); },2000);
  });
});
</script>
@endpush
