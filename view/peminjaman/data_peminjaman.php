<?php include('./view/layout/header.php'); ?>

<style>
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
    }

    .table th, .table td {
        vertical-align: middle;
        white-space: nowrap;
        text-align: center;
        font-size: 0.95rem;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.4em 0.65em;
        border-radius: 8px;
    }

    .btn {
        font-size: 16px;
        padding: 0.38rem 0.7rem;
        border-radius: 6px;
    }

    .btn-info {
        background-color: #17a2b8;
        border: none;
    }

    .btn-warning {
        background-color: #f0ad4e;
        border: none;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
    }

    .alert {
        font-size: 0.95rem;
        border-radius: 6px;
        padding: 0.75rem 1rem;
    }

    .search-box {
        margin-bottom: 1rem;
    }

    .search-box input {
        border-radius: 20px;
        padding-left: 2.5rem;
        height: 38px;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 10px;
        color: #6c757d;
        font-size: 0.9rem;
    }
</style>

<div class="container">
    <div class="page-header">
        <h4 class="mb-0">Manajemen Peminjaman</h4>
    </div>

    <div class="card card-custom">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
            <strong>Daftar Peminjaman (<?= count($data_peminjaman) ?>)</strong>
            <a href="index.php?modul=peminjaman&proses=tambah" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Tambah Peminjaman
            </a>
        </div>
        <div class="card-body">
            <?php if(isset($_SESSION["ERROR_SISTEM"])): ?>
                <div class="alert alert-danger"><?= $_SESSION["ERROR_SISTEM"]; unset($_SESSION["ERROR_SISTEM"]); ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION["SUCCESS_SISTEM"])): ?>
                <div class="alert alert-success"><?= $_SESSION["SUCCESS_SISTEM"]; unset($_SESSION["SUCCESS_SISTEM"]); ?></div>
            <?php endif; ?>

            <div class="search-box position-relative mb-3">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="form-control ps-5" id="searchInput" placeholder="Cari berdasarkan nama anggota, no. peminjaman...">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>No. Peminjaman</th>
                            <th>Nama Anggota</th>
                            <th>Tgl. Peminjaman</th>
                            <th>Tgl. Kembali</th>
                            <th>Jumlah Buku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="peminjamanTableBody">
                        <?php if (!empty($data_peminjaman)): ?>
                            <?php $i=1; foreach($data_peminjaman as $peminjaman): 
                                $confirm_message = ($peminjaman['status_peminjaman'] == 'dipinjam') 
                                    ? 'Apakah Anda yakin ingin MEMBATALKAN peminjaman ini? Stok buku akan dikembalikan.' 
                                    : 'Apakah Anda yakin ingin MENGHAPUS riwayat peminjaman ini? Tindakan ini tidak dapat dibatalkan.';
                            ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $peminjaman['no_peminjaman'] ?></td>
                                <td class="text-start"><?= htmlspecialchars($peminjaman['nama_anggota']) ?></td>
                                <td><?= date('d-m-Y', strtotime($peminjaman['tgl_peminjaman'])) ?></td>
                                <td><?= ($peminjaman['tgl_kembali'] != '0000-00-00 00:00:00' && !empty($peminjaman['tgl_kembali'])) ? date('d-m-Y', strtotime($peminjaman['tgl_kembali'])) : '<span class="text-muted">Belum Kembali</span>' ?></td>
                                <td><?= $peminjaman['jumlah_buku'] ?></td>
                                <td>
                                    <?php if ($peminjaman['status_peminjaman'] == 'dipinjam'): ?>
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="index.php?modul=peminjaman&proses=detail&no_peminjaman=<?= $peminjaman['no_peminjaman'] ?>" class="btn btn-info text-white me-1">Detail</i></a>
                                    <a href="index.php?modul=peminjaman&proses=edit&no_peminjaman=<?= $peminjaman['no_peminjaman'] ?>" class="btn btn-warning text-white me-1">Edit</i></a>
                                    <a href="index.php?modul=peminjaman&proses=hapus&no_peminjaman=<?= $peminjaman['no_peminjaman'] ?>" class="btn btn-danger" onclick="return confirm('<?= $confirm_message ?>')">Hapus</i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Tidak ada data peminjaman.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#peminjamanTableBody tr');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        rows.forEach(row => {
            const noPeminjaman = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const namaAnggota = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            
            
            row.style.display = (noPeminjaman.includes(query) || namaAnggota.includes(query)) ? '' : 'none';
        });
    });
});
</script>

<script>
$(function() {
    
    $("#id_anggota").autocomplete({
        source: "ajax_autocomplete_anggota.php",
        minLength: 1
    });

    
    $(document).on('focus', '.kode_buku_input', function() {
        if (!$(this).data("ui-autocomplete")) {
            $(this).autocomplete({
                source: "ajax_autocomplete_buku.php",
                minLength: 1
            });
        }
    });
});
</script>


<?php include('./view/layout/footer.php'); ?>
