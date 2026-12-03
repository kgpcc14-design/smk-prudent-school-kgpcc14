    <!-- Footer -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <span>© 2026 SMK Prudent School. All Rights Reserved.</span>
            <span>Discover Your Potential, Create Your Future.</span>
        </div>
    </footer>

    <!-- Modal Detail Galeri -->
    <div class="modal-backdrop" id="galleryModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-box glass-card">
            <button class="modal-close" id="modalClose" type="button" aria-label="Tutup jendela">&times;</button>
            <img class="modal-image" id="modalImage" src="" alt="" hidden />
            <div class="modal-icon" id="modalIcon" aria-hidden="true">🎨</div>
            <span class="modal-tag" id="modalTag">DKV</span>
            <h3 id="modalTitle">Judul Karya</h3>
            <p id="modalDesc">Deskripsi karya dan kegiatan praktik.</p>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" type="button" aria-label="Kembali ke atas" title="Kembali ke atas">
        ↑
    </button>

    <script src="{{ asset('js/kgpcc14.js') }}"></script>
