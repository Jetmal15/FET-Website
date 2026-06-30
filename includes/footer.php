<?php
// includes/footer.php
// $depth — '' for root, '../' for subdirectory
$depth = $depth ?? '';
?>

<!-- ═══════════════════════════ FOOTER ═══════════════════════════ -->
<footer class="footer">
    <p>
        &copy; <?= date('Y') ?> FUUAST Faculty Management System &nbsp;|&nbsp;
        Built with Core PHP &amp; MySQL &nbsp;|&nbsp;
        <a href="<?= $depth ?>pages/login.php">Admin Login</a>
    </p>
</footer>

<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Main JS -->
<script src="<?= $depth ?>assets/js/main.js"></script>
</body>
</html>
