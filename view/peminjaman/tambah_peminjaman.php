<?php include('./view/layout/header.php'); ?>

<style>
    .container {
        max-width: 1000px; /* Set a maximum width for the container */
        margin: 0 auto; /* Center the container */
        padding-bottom: 10px; /* Add padding to the bottom of the container */
    }

    .page-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 1.25rem 1.75rem;
        margin-bottom: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .card-custom {
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        margin-bottom: 40px; /* Add margin to the bottom of the card */
    }

    .card-header {
        background-color: #f8f9fa;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-control {
        border-radius: 6px;
        box-shadow: none;
        border: 1px solid #ced4da;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }

    .btn {
        font-size: 1rem;
        padding: 0.35rem 0.7rem;
        border-radius: 6px;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

    .alert {
        font-size: 0.95rem;
        border-radius: 6px;
        padding: 0.75rem 1rem;
    }
</style>

<div class="container">
    <div class="page-header">
        <h4 class="mb-0">Tambah Peminjaman Buku</h4>
    </div>

    <div class="card card-custom">
        <div class="card-header">Form Peminjaman</div>
        <div class="card-body">
            <?php if(isset($_SESSION["ERROR_SISTEM"])): ?>
                <div class="alert alert-danger" role="alert"><?= $_SESSION["ERROR_SISTEM"]; unset($_SESSION["ERROR_SISTEM"]); ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION["SUCCESS_SISTEM"])): ?>
                <div class="alert alert-success" role="alert"><?= $_SESSION["SUCCESS_SISTEM"]; unset($_SESSION["SUCCESS_SISTEM"]); ?></div>
            <?php endif; ?>

            <form name="f1" action="index.php?modul=peminjaman&proses=proses_tambah" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Data Transaksi</h5>
                        <div class="form-group">
                            <label>No Peminjaman:</label>
                            <input type="text" name="no_peminjaman" class="form-control" value="<?= generate_no_peminjaman() ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Tgl Peminjaman:</label>
                            <input type="date" name="tgl_peminjaman" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>ID Anggota:</label>
                            <div class="input-group">
                                <input type="text" name="id_anggota" id="id_anggota" class="form-control" placeholder="Contoh ID Anggota: AG001" required>
                                <button class="btn btn-outline-secondary" type="button" id="btn_cari_anggota"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Biodata:</label>
                            <textarea id="biodata_anggota" class="form-control" rows="3" readonly>* Belum Ada Hasil</textarea>
                        </div>
                        <div class="form-group">
                            <label>Lama Peminjaman (hari):</label>
                            <input type="number" name="lama_peminjaman" class="form-control" value="7" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Pinjam Buku</h5>
                        <div id="buku_section">
                            <div class="form-group buku-item">
                                <label>Kode Buku:</label>
                                <div class="input-group">
                                    <input type="text" name="kode_buku[]" class="form-control kode_buku_input" placeholder="Contoh ID Buku: BK001" required>
                                    <button class="btn btn-outline-secondary btn_cari_buku" type="button"><i class="fas fa-search"></i></button>
                                    <button class="btn btn-danger remove-buku-item" type="button" style="display:none;">-</button>
                                </div>
                                <textarea class="form-control data_buku_display" rows="2" readonly>* Belum Ada Hasil</textarea>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success mt-2" id="add_buku_item">+ Tambah Buku</button>
                    </div>
                </div>
                <hr>
                <input type="submit" value="Simpan Peminjaman" class="btn btn-primary">
            </form>
        </div>
    </div>
</div>

<?php include('./view/layout/footer.php'); ?>

<script>
$(document).ready(function() {
    $('#btn_cari_anggota').click(function() {
        var npm = $('#id_anggota').val();
        if (npm) {
            $.ajax({
                url: 'index.php?modul=peminjaman&proses=get_anggota_data',
                type: 'GET',
                data: { npm: npm },
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        $('#biodata_anggota').val(
                            'NPM: ' + data.npm + '\n' +
                            'Nama: ' + data.nama + '\n' +
                            'Jurusan: ' + data.jurusan + '\n' +
                            'No. Telp: ' + data.no_telp + '\n' +
                            'Email: ' + data.email
                        );
                    } else {
                        $('#biodata_anggota').val('* Anggota tidak ditemukan');
                    }
                },
                error: function() {
                    $('#biodata_anggota').val('* Error mencari data anggota');
                }
            });
        } else {
            $('#biodata_anggota').val('* Belum Ada Hasil');
        }
    });

    $('#buku_section').on('click', '.btn_cari_buku', function() {
        var $bukuItem = $(this).closest('.buku-item');
        var kodeBuku = $bukuItem.find('.kode_buku_input').val();
        var $dataBukuDisplay = $bukuItem.find('.data_buku_display');

        if (kodeBuku) {
            $.ajax({
                url: 'index.php?modul=peminjaman&proses=get_buku_data',
                type: 'GET',
                data: { kode_buku: kodeBuku },
                dataType: 'json',
                success: function(data) {
                    if (data && data.stok > 0 && data.status == 'tersedia') {
                        $dataBukuDisplay.val(
                            'Judul: ' + data.judul + '\n' +
                            'Pengarang: ' + data.pengarang + '\n' +
                            'Penerbit: ' + data.penerbit + '\n' +
                            'Stok: ' + data.stok + '\n' +
                            'Status: ' + data.status
                        );
                    } else if (data && data.stok == 0) {
                        $dataBukuDisplay.val('* Stok buku kosong.');
                    } else if (data && data.status == 'dipinjam') {
                        $dataBukuDisplay.val('* Buku sedang dipinjam.');
                    } else {
                        $dataBukuDisplay.val('* Buku tidak ditemukan atau tidak tersedia.');
                    }
                },
                error: function() {
                    $dataBukuDisplay.val('* Error mencari data buku');
                }
            });
        } else {
            $dataBukuDisplay.val('* Belum Ada Hasil');
        }
    });

    $('#add_buku_item').click(function() {
        var newItem = `
            <div class="form-group mb-2 buku-item">
                <label>Kode Buku:</label>
                <div class="input-group">
                    <input type="text" name="kode_buku[]" class="form-control kode_buku_input" placeholder="Contoh ID Buku: BK001" required>
                    <button class="btn btn-outline-secondary btn_cari_buku" type="button"><i class="fas fa-search"></i></button>
                    <button class="btn btn-danger remove-buku-item" type="button">-</button>
                </div>
                <textarea class="form-control data_buku_display" rows="2" readonly>* Belum Ada Hasil</textarea>
            </div>
        `;
        $('#buku_section').append(newItem);
    });

    $('#buku_section').on('click', '.remove-buku-item', function() {
        if ($('.buku-item').length > 1) { 
            $(this).closest('.buku-item').remove();
        } else {
            alert('Minimal harus ada satu buku yang dipinjam.');
        }
    });

    if ($('.buku-item').length === 1) {
        $('.remove-buku-item').hide();
    }
    
    $('#buku_section').on('change click', function() {
        if ($('.buku-item').length > 1) {
            $('.remove-buku-item').show();
        } else {
            $('.remove-buku-item').hide();
        }
    });
});
</script>

<?php include('./view/layout/footer.php'); ?>
