<footer class="main-footer">
    <button id="btn-up"><i class="fas fa-chevron-circle-up logo"></i></button>
    <div class="text-muted">
        <!-- Modul Penyusutan Aset &mdash; PDAM Bondowoso <?= date('Y') ?> -->
        <!-- Built With <span class="text-danger">&hearts;</span> by DIE Art'S Production <?= date('Y'); ?> -->
        Built With <span class="text-danger">&hearts;</span> by DIE Art'S Production 2026
    </div>
</footer>

<aside class="control-sidebar control-sidebar-dark"></aside>

</div><!-- /.wrapper -->

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white" id="logoutLabel">Yakin Mau Logout.?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">Pilih "Logout" jika anda yakin mau keluar</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="<?= base_url('auth/logout'); ?>">Logout</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets') ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url('assets/dist/js/') ?>sweetalert2.all.min.js"></script>
<script src="<?= base_url('assets') ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets') ?>/dist/js/adminlte.min.js?v=3.2.0"></script>
<script src="<?= base_url('assets') ?>/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets') ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>assets/select2/select2.min.js"></script>

<script>
    $(function() {
        $('.tabel-ab').DataTable({
            "responsive": false,
            "scrollX": true,
            "deferRender": true,
            "pageLength": 25,
            "order": [],
            "lengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "Semua"]
            ],
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ s.d. _END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data",
                "zeroRecords": "Data tidak ditemukan",
                "paginate": {
                    "first": "Awal",
                    "last": "Akhir",
                    "next": "Berikut",
                    "previous": "Sebelum"
                }
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });

        // Filter bertingkat: begitu golongan dipilih, daftar kelompok
        // dimuat ulang agar hanya berisi kelompok golongan tersebut.
        $(document).on('change', 'select.ab-golongan', function() {
            var form = $(this).closest('form');
            var kelompok = form.find('select.ab-kelompok');

            if (kelompok.length) {
                kelompok.val('').trigger('change.select2');
                form[0].submit();
            }
        });

        $(document).on('select2:open', function() {
            setTimeout(function() {
                var cari = $('.select2-container--open .select2-search__field');
                if (cari.length > 0) {
                    cari[0].focus();
                }
            }, 100);
        });
    });
</script>

<script>
    $(document).on('click', '.ab-hapus', function(e) {
        e.preventDefault();

        var href = $(this).attr('href');
        var pesan = $(this).data('pesan') || 'Data yang dihapus tidak bisa dikembalikan.';

        Swal.fire({
            title: 'Yakin mau dihapus?',
            text: pesan,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then(function(hasil) {
            if (hasil.isConfirmed) {
                window.location.href = href;
            }
        });
    });

    window.setTimeout(function() {
        $('.alert').animate({
            left: '0',
            width: '80%'
        }, 400).fadeTo(800, 0).slideUp(800, function() {
            $(this).remove();
        });
    }, 4000);

    $('#btn-up').on('click', function() {
        $('html,body').animate({
            scrollTop: 0
        }, 400);
    });
</script>

</body>

</html>