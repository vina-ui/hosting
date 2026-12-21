<!-- MODAL KONFIRMASI HAPUS (dipakai bersama) -->
<div id="modalHapus" class="hidden" style="position: fixed; inset: 0; z-index: 9999; align-items: center; justify-content: center; background: rgba(0,0,0,0.5); padding: 16px;">
    <div style="background: #fff; border-radius: 12px; max-width: 420px; width: 100%; padding: 28px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; margin: 0 auto 16px; background: rgba(220,38,38,0.1); border-radius: 50%;">
            <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#dc2626" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <h3 id="judulHapus" style="font-size: 1.15rem; font-weight: 700; color: #0f1712; text-align: center; margin-bottom: 8px;">Hapus Data?</h3>
        <p id="teksHapus" style="font-size: 0.9rem; color: #4b5563; text-align: center; margin-bottom: 24px; line-height: 1.5;">Data ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
        <div style="display: flex; gap: 12px;">
            <button type="button" onclick="tutupModalHapus()" style="flex: 1; padding: 10px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.15); background: #fff; color: #4b5563; font-weight: 600; cursor: pointer;">Batal</button>
            <form id="formHapus" method="POST" style="flex: 1; margin: 0;">
                <?php if ($this->security->get_csrf_token_name()): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <button type="submit" style="width: 100%; padding: 10px; border-radius: 8px; border: none; background: #dc2626; color: #fff; font-weight: 600; cursor: pointer;">Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
function bukaModalHapus(url, judul, teks) {
    document.getElementById('formHapus').action = url;
    document.getElementById('judulHapus').textContent = judul || 'Hapus Data?';
    document.getElementById('teksHapus').textContent = teks || 'Data ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.';
    var modal = document.getElementById('modalHapus');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function tutupModalHapus() {
    var modal = document.getElementById('modalHapus');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') tutupModalHapus();
});
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('modalHapus');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) tutupModalHapus();
        });
    }
});
</script>