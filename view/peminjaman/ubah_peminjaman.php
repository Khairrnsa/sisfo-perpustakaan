<?php include('./view/layout/header.php'); ?>

<div class="row">
    <div class="col-lg-12">
        <h4 class="mb-3">Edit Peminjaman Buku</h4>
        <div class="card shadow">
            <div class="card-header">
                Form Edit Peminjaman
            </div>
            <div class="card-body">
                <?php
                if(isset($_SESSION["ERROR_SISTEM"])){
                    echo '<div class="alert alert-danger" role="alert">'.$_SESSION["ERROR_SISTEM"].'</div>';
                    unset($_SESSION["ERROR_SISTEM"]);
                }

                if(isset($_SESSION["SUCCESS_SISTEM"])){
                    echo '<div class="alert alert-success" role="alert">'.$_SESSION["SUCCESS_SISTEM"].'</div>';
                    unset($_SESSION["SUCCESS_SISTEM"]);
                }

                if (!isset($data_peminjaman) || empty($data_peminjaman)) {
                    echo '<div class="alert alert-warning" role="alert">Data peminjaman tidak ditemukan!</div>';
                } else {
                    $no_peminjaman_val = htmlspecialchars($data_peminjaman['no_peminjaman']);
                    $id_anggota_val = htmlspecialchars($data_peminjaman['id_anggota']);
                    $tgl_peminjaman_val = date('Y-m-d', strtotime($data_peminjaman['tgl_peminjaman']));
                    $tgl_kembali_val = date('Y-m-d', strtotime($data_peminjaman['tgl_kembali']));
                    $status_peminjaman_val = htmlspecialchars($data_peminjaman['status_peminjaman']);

                    $anggota_detail = read_single_anggota($id_anggota_val);
                    $biodata_anggota_text = "* Belum Ada Hasil";
                    if ($anggota_detail) {
                        $biodata_anggota_text = 
                            'NPM: ' . htmlspecialchars($anggota_detail['npm']) . "\n" .
                            'Nama: ' . htmlspecialchars($anggota_detail['nama']) . "\n" .
                            'Jurusan: ' . htmlspecialchars($anggota_detail['jurusan']) . "\n" .
                            'No. Telp: ' . htmlspecialchars($anggota_detail['no_telp']) . "\n" .
                            'Email: ' . htmlspecialchars($anggota_detail['email']);
                    }
                ?>
                <form name="f1" action="index.php?modul=peminjaman&proses=proses_edit" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Data Transaksi</h5>
                            <div class="form-group mb-2">
                                <label>No Peminjaman :</label>
                                <input type="text" name="no_peminjaman" class="form-control" value="<?= $no_peminjaman_val ?>" readonly>
                            </div>
                            <div class="form-group mb-2">
                                <label>Tgl Peminjaman :</label>
                                <input type="date" name="tgl_peminjaman" class="form-control" value="<?= $tgl_peminjaman_val ?>" required>
                            </div>
                            <div class="form-group mb-2">
                                <label>Tgl Kembali :</label>
                                <input type="date" name="tgl_kembali" class="form-control" value="<?= $tgl_kembali_val ?>" required>
                            </div>
                            <div class="form-group mb-2">
                                <label>ID Anggota :</label>
                                <div class="input-group">
                                    <input type="text" name="id_anggota" id="id_anggota" class="form-control" placeholder="Contoh ID Anggota: AG001" value="<?= $id_anggota_val ?>" required>
                                    <button class="btn btn-outline-secondary" type="button" id="btn_cari_anggota"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                            <div class="form-group mb-2">
                                <label>Biodata :</label>
                                <textarea id="biodata_anggota" class="form-control" rows="3" readonly><?= $biodata_anggota_text ?></textarea>
                            </div>
                            <div class="form-group mb-2">
                                <label>Status Peminjaman :</label>
                                <select name="status_peminjaman" class="form-control" required>
                                    <option value="dipinjam" <?= ($status_peminjaman_val == 'dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                                    <option value="dikembalikan" <?= ($status_peminjaman_val == 'dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Daftar Buku Dipinjam</h5>
                            <div id="buku_section">
                                <?php 
                                if (!empty($detail_buku_terpilih)) {
                                    foreach ($detail_buku_terpilih as $detail) {
                                        $buku_info = read_single_buku($detail['kode_buku']);
                                        $buku_display_text = "* Buku tidak ditemukan";
                                        if ($buku_info) {
                                            $buku_display_text = 
                                                'Judul: ' . htmlspecialchars($buku_info['judul']) . "\n" .
                                                'Pengarang: ' . htmlspecialchars($buku_info['pengarang']) . "\n" .
                                                'Penerbit: ' . htmlspecialchars($buku_info['penerbit']) . "\n" .
                                                'Stok: ' . htmlspecialchars($buku_info['stok']) . "\n" .
                                                'Status: ' . htmlspecialchars($buku_info['status']); 
                                        }
                                ?>
                                <div class="form-group mb-2 buku-item">
                                    <label>Kode Buku :</label>
                                    <div class="input-group">
                                        <input type="text" name="kode_buku[]" class="form-control kode_buku_input" value="<?= htmlspecialchars($detail['kode_buku']) ?>" placeholder="Contoh ID Buku: BK001" required>
                                        <button class="btn btn-outline-secondary btn_cari_buku" type="button"><i class="fas fa-search"></i></button>
                                        <button class="btn btn-danger remove-buku-item" type="button">-</button>
                                    </div>
                                    <textarea class="form-control data_buku_display" rows="2" readonly><?= $buku_display_text ?></textarea>
                                </div>
                                <?php
                                    }
                                } else {
                                ?>
                                <div class="form-group mb-2 buku-item">
                                    <label>Kode Buku :</label>
                                    <div class="input-group">
                                        <input type="text" name="kode_buku[]" class="form-control kode_buku_input" placeholder="Contoh ID Buku: BK001" required>
                                        <button class="btn btn-outline-secondary btn_cari_buku" type="button"><i class="fas fa-search"></i></button>
                                        <button class="btn btn-danger remove-buku-item" type="button" style="display:none;">-</button>
                                    </div>
                                    <textarea class="form-control data_buku_display" rows="2" readonly>* Belum Ada Hasil</textarea>
                                </div>
                                <?php
                                }
                                ?>
                            </div>
                            <button type="button" class="btn btn-success mt-2" id="add_buku_item">+ Tambah Buku</button>
                        </div>
                    </div>
                    <hr>
                    <input type="submit" value="Update Peminjaman" class="btn btn-primary">
                    <a href="index.php?modul=peminjaman" class="btn btn-secondary">Batal</a>
                </form>
                <?php } ?>
            </div>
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
                    if (data) { 
                        $dataBukuDisplay.val(
                            'Judul: ' + data.judul + '\n' +
                            'Pengarang: ' + data.pengarang + '\n' +
                            'Penerbit: ' + data.penerbit + '\n' +
                            'Stok: ' + data.stok + '\n' +
                            'Status: ' + data.status 
                        );
                    } else {
                        $dataBukuDisplay.val('* Buku tidak ditemukan.');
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
                <label>Kode Buku :</label>
                <div class="input-group">
                    <input type="text" name="kode_buku[]" class="form-control kode_buku_input" placeholder="Contoh ID Buku: BK001" required>
                    <button class="btn btn-outline-secondary btn_cari_buku" type="button"><i class="fas fa-search"></i></button>
                    <button class="btn btn-danger remove-buku-item" type="button">-</button>
                </div>
                <textarea class="form-control data_buku_display" rows="2" readonly>* Belum Ada Hasil</textarea>
            </div>
        `;
        $('#buku_section').append(newItem);
        updateRemoveButtonVisibility();
    });

    $('#buku_section').on('click', '.remove-buku-item', function() {
        if ($('.buku-item').length > 1) {
            $(this).closest('.buku-item').remove();
            updateRemoveButtonVisibility();
        } else {
            alert('Minimal harus ada satu buku yang dipinjam.');
        }
    });

    function updateRemoveButtonVisibility() {
        if ($('.buku-item').length > 1) {
            $('.remove-buku-item').show();
        } else {
            $('.remove-buku-item').hide();
        }
    }

    updateRemoveButtonVisibility();

    var initialAnggotaId = $('#id_anggota').val();
    if (initialAnggotaId) {
        $('#btn_cari_anggota').trigger('click');
    }

    $('.buku-item').each(function() {
        var $bukuItem = $(this);
        var initialKodeBuku = $bukuItem.find('.kode_buku_input').val();
        if (initialKodeBuku) {
            $.ajax({
                url: 'index.php?modul=peminjaman&proses=get_buku_data',
                type: 'GET',
                data: { kode_buku: initialKodeBuku },
                dataType: 'json',
                success: function(data) {
                    var $dataBukuDisplay = $bukuItem.find('.data_buku_display');
                    if (data) { 
                        $dataBukuDisplay.val(
                            'Judul: ' + data.judul + '\n' +
                            'Pengarang: ' + data.pengarang + '\n' +
                            'Penerbit: ' + data.penerbit + '\n' +
                            'Stok: ' + data.stok + '\n' +
                            'Status: ' + data.status 
                        );
                    } else {
                        $dataBukuDisplay.val('* Buku tidak ditemukan.');
                    }
                },
                error: function() {
                    $dataBukuDisplay.val('* Error mencari data buku');
                }
            });
        }
    });
});
</script>