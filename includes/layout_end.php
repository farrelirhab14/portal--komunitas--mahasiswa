        </main>

        <footer class="siakad-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; <?= date('Y') ?> <strong>Portal Komunitas Mahasiswa</strong> — Universitas Esa Unggul</span>
            <span>Sistem Informasi Kemahasiswaan</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const sidebar = document.getElementById('siakadSidebar');
    const backdrop = document.getElementById('siakadBackdrop');
    const toggleBtn = document.getElementById('siakadSidebarToggle');

    function closeSidebar() {
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }
})();
</script>
</body>
</html>
