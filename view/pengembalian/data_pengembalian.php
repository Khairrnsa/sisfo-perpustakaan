<?php include('./view/layout/header.php'); ?>

<style>
.page-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 1.25rem 1.75rem;
    margin-bottom: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
}

.card-header {
    background-color: #f8f9fa;
    font-weight: 600;
    font-size: 1.1rem;
    border-bottom: 1px solid #dee2e6;
}

.table th {
    background-color: #f1f1f1;
    font-weight: 600;
}

.table td,
.table th {
    vertical-align: middle;
    text-align: center;
    font-size: 0.95rem;
}

.btn-sm {
    font-size: 0.85rem;
    padding: 0.3rem 0.75rem;
    border-radius: 6px;
}

.alert {
    font-size: 0.95rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.container {
    margin-bottom: 3rem;
}
</style>

<div class="container">
    <div class="page-header">
        <h4 class="mb-0">Pengembalian Buku</h4>
    </div>

    <div class="card">
        <div class="card-header">
            Daftar Peminjaman Belum Dikembalikan
        </div>
        <div class="card-body">
            <?php if (isset($_SESSION["ERROR_SISTEM"])): ?>
            <div class="alert alert-danger"><?= $_SESSION["ERROR_SISTEM"]; unset($_SESSION["ERROR_SISTEM"]); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION["SUCCESS_SISTEM"])): ?>
            <div class="alert alert-success"><?= $_SESSION["SUCCESS_SISTEM"]; unset($_SESSION["SUCCESS_SISTEM"]); ?>
            </div>
            <?php endif; ?>

            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Peminjaman</th>
                        <th>Nama Anggota</th>
                        <th>Tgl. Peminjaman</th>
                        <th>Tgl. Kembali</th>
                        <th>Daftar Buku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; ?>
                    <?php if (!empty($data_pengembalian)): ?>
                    <?php foreach($data_pengembalian as $peminjaman): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $peminjaman['no_peminjaman'] ?></td>
                        <td><?= $peminjaman['nama_anggota'] ?></td>
                        <td><?= $peminjaman['tgl_peminjaman'] ?></td>
                        <td><?= $peminjaman['tgl_kembali'] ?></td>
                        <td>
                            <?php 
                                    
                                    $daftar_buku = read_detail_buku_peminjaman($peminjaman['no_peminjaman']);
                                    $judul_buku = array_filter($daftar_buku, function($buku) {
                                        return $buku['status'] == 'dipinjam'; 
                                    });
                                    echo implode(", ", array_column($judul_buku, 'judul')); 
                                    ?>
                        </td>
                        <td>
                            <a href="index.php?modul=pengembalian&proses=detail&no_peminjaman=<?= $peminjaman['no_peminjaman'] ?>"
                                class="btn btn-sm btn-primary">
                                Proses
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7">Tidak ada peminjaman yang perlu dikembalikan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php include('./view/layout/footer.php'); ?>