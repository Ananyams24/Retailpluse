</div>
<!-- /.content-wrapper -->
<footer class="main-footer text-center py-3 bg-light mt-4">
    <strong style="font-size: 1.1rem;">RetailPulse</strong>
    <p class="mb-1">Providing quality services with dedication and integrity.</p>
    <div>
        <span style="font-weight: bold; font-size: 1.5rem;">
            <i class="fas fa-medal text-warning medal-animate"></i> 2025 RetailPulse [KAUSHIK]
        </span>
    </div>
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<script>
    // Resolve conflict in jQuery UI tooltip with Bootstrap tooltip
    $.widget.bridge('uibutton', $.ui.button);
</script>

<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>

<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>

<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>

<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>

<!-- Daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>

<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>

<!-- OverlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- Admin App -->
<script src="dist/js/adminlte.js"></script>

<!-- Admin for demo purposes -->
<script src="dist/js/demo.js"></script>

<!-- Admin dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>

<!-- DataTables JS + Bootstrap 5 integration -->
<!-- Grid.js CSS -->
<link href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" />

<!-- Grid.js Script -->
<script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>

<!-- Custom CSS for medal animation -->
<style>
.medal-animate {
    animation: medalPulse 1.5s infinite;
}

@keyframes medalPulse {
    0% {
        transform: scale(1);
        opacity: 0.9;
    }
    50% {
        transform: scale(1.1);
        opacity: 1;
        text-shadow: 0 0 8px #ffd700, 0 0 12px #ffcc00;
    }
    100% {
        transform: scale(1);
        opacity: 0.9;
    }
}
</style>

</body>
</html>
