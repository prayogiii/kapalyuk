</div> <!-- /container -->

<footer class="bg-dark text-white mt-5 py-4 no-print">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="bi bi-ship me-2"></i>FerryTicket</h5>
                <p class="text-muted small">Pesan tiket kapal ferry mudah, aman dan cepat.</p>
            </div>
            <div class="col-md-3">
                <h6>Menu</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= $base_url ?>/" class="text-muted text-decoration-none footer-link">Beranda</a></li>
                    <li><a href="<?= $base_url ?>/index.php#jadwal" class="text-muted text-decoration-none footer-link">Jadwal</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Bantuan</h6>
                <ul class="list-unstyled small">
                    <li><a href="#" class="text-muted text-decoration-none footer-link">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="text-muted text-decoration-none footer-link">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
        <hr class="bg-secondary">
        <p class="text-center text-muted small mb-0">&copy; <?= date('Y') ?> FerryTicket. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Efek hover untuk link footer -->
<style>
    .footer-link {
        transition: color 0.2s ease;
    }
    .footer-link:hover {
        color: #ffffff !important;
        text-decoration: underline !important;
    }
</style>

</body>
</html>