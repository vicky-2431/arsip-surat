<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
  const key = "theme";
  const root = document.documentElement;

  // apply saved theme
  const saved = localStorage.getItem(key);
  if (saved === "dark") root.classList.add("dark");

  // toggle
  const btn = document.getElementById("themeToggle");
  if (btn){
    const setIcon = () => {
      const isDark = root.classList.contains("dark");
      const icon = btn.querySelector("i");
      if (icon) icon.className = isDark ? "bi bi-sun" : "bi bi-moon-stars";
    };
    setIcon();

    btn.addEventListener("click", () => {
      root.classList.toggle("dark");
      localStorage.setItem(key, root.classList.contains("dark") ? "dark" : "light");
      setIcon();
    });
  }
})();
</script>
<div class="watermark">
  <img src="/arsip-surat/assets/img/logo-batanghari.png" alt="">
</div>
<!-- Modal Konfirmasi Hapus (GLOBAL) -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content confirm-modal">
      <div class="modal-header">
        <div class="d-flex align-items-center gap-2">
          <div class="confirm-icon">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <div>
            <div class="confirm-title" id="confirmDeleteTitle">Konfirmasi Hapus</div>
            <div class="confirm-sub" id="confirmDeleteSub">Tindakan ini tidak dapat dibatalkan.</div>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="confirm-text" id="confirmDeleteText">
          Yakin ingin menghapus data ini?
        </div>

        <div class="confirm-hint">
          <i class="bi bi-info-circle"></i>
          Setelah dihapus, data akan hilang permanen dari arsip.
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          Batal
        </button>

        <a href="#" class="btn btn-danger" id="confirmDeleteBtn">
          <i class="bi bi-trash"></i> Hapus
        </a>
      </div>
    </div>
  </div>
</div>

<script>
  // Panggil ini untuk ganti confirm() bawaan browser
  function confirmDelete(url, label = 'data', detail = '') {
    const modalEl = document.getElementById('confirmDeleteModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    const titleEl = document.getElementById('confirmDeleteTitle');
    const textEl  = document.getElementById('confirmDeleteText');
    const btnEl   = document.getElementById('confirmDeleteBtn');

    titleEl.textContent = `Hapus ${label}?`;

    if (detail && detail.trim() !== '') {
      textEl.innerHTML = `
        Anda akan menghapus <strong>${label}</strong> berikut:
        <div class="confirm-detail">${escapeHtml(detail)}</div>
      `;
    } else {
      textEl.innerHTML = `Anda yakin ingin menghapus <strong>${label}</strong>?`;
    }

    btnEl.setAttribute('href', url);
    modal.show();
    return false; // penting: supaya link tidak jalan langsung
  }

  function escapeHtml(str){
    return String(str).replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[s]));
  }
</script>
</body>
</html>
