<?php include('./view/layout/header.php'); ?>

<div class="row">
    <div class="col-lg-12">
        <h4 class="mb-3">Detail Pengembalian Buku</h4>
        <div class="card shadow">
            <div class="card-header">
                Informasi Peminjaman dan Proses Pengembalian
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>No Peminjaman:</strong> <?= $data_peminjaman['no_peminjaman'] ?></p>
                        <p><strong>Tanggal Peminjaman:</strong> <?= $data_peminjaman['tgl_peminjaman'] ?></p>
                        <p><strong>Tanggal Kembali Seharusnya:</strong> <?= $data_peminjaman['tgl_kembali'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>ID Anggota:</strong> <?= $data_peminjaman['id_anggota'] ?></p>
                        <p><strong>Nama Anggota:</strong> <?= $data_peminjaman['nama_anggota'] ?></p>
                        <p><strong>Jurusan:</strong> <?= $data_peminjaman['jurusan_anggota'] ?></p>
                    </div>
                </div>

                <hr>
                <h5>Daftar Buku yang Dipinjam (Belum Kembali):</h5>
                <form action="index.php?modul=pengembalian&proses=proses_pengembalian" method="post">
                    <input type="hidden" name="no_peminjaman" value="<?= $data_peminjaman['no_peminjaman'] ?>">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <th>No.</th>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Tgl. Kembali Seharusnya</th>
                            <th>Tgl. Pengembalian Aktual</th>
                            <th>Denda (Rp.)</th>
                            <th>Aksi</th>
                        </thead>
                        <tbody>
                            <?php
                            $i=1;
                            if (!empty($detail_buku)):
                                foreach($detail_buku as $detail): ?>
                                <tr>
                                    <td><?=$i?></td>
                                    <td><?=$detail['kode_buku']?></td>
                                    <td><?=$detail['judul']?></td>
                                    <td><?=$detail['pengarang']?></td>
                                    <td><?=$detail['tgl_kembali_seharusnya']?></td>
                                    <td><?= date('Y-m-d') ?></td>
                                    <td>
                                        <?php
                                        $denda_hitung = 0;
                                        if (strtotime(date('Y-m-d')) > strtotime($detail['tgl_kembali_seharusnya'])) {
                                            $diff = date_diff(date_create($detail['tgl_kembali_seharusnya']), date_create(date('Y-m-d')));
                                            $denda_hitung = $diff->days * 1000; // Contoh denda 1000/hari
                                        }
                                        echo number_format($denda_hitung, 0, ',', '.');
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (is_null($detail['tgl_pengembalian'])): // Hanya tampilkan tombol jika belum dikembalikan ?>
                                            <button type="submit" name="id_detail_peminjaman" value="<?= $detail['id_detail_peminjaman'] ?>"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?');">
                                                Kembalikan
                                            </button>
                                            <input type="hidden" name="tgl_kembali_seharusnya" value="<?= $detail['tgl_kembali_seharusnya'] ?>">
                                            <input type="hidden" name="kode_buku" value="<?= $detail['kode_buku'] ?>">
                                        <?php else: ?>
                                            <span class="badge bg-success">Sudah Dikembalikan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                                $i+=1;
                                endforeach;
                            else: ?>
                                <tr><td colspan="8">Semua buku dalam peminjaman ini sudah dikembalikan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </form>
                <a href="index.php?modul=pengembalian" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<?php include('./view/layout/footer.php'); ?>