<?php include('./view/layout/header.php'); ?>

<div class="row">
    <div class="col-lg-12">
        <h4 class="mb-3">Detail Peminjaman</h4>
        <div class="card shadow">
            <div class="card-header">
                Informasi Peminjaman
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>No Peminjaman:</strong> <?= $data_peminjaman['no_peminjaman'] ?></p>
                        <p><strong>Tanggal Peminjaman:</strong> <?= $data_peminjaman['tgl_peminjaman'] ?></p>
                        <p><strong>Tanggal Kembali Seharusnya:</strong> <?= $data_peminjaman['tgl_kembali'] ?></p>
                        <p><strong>Status Peminjaman:</strong>
                            <?php if ($data_peminjaman['status_peminjaman'] == 'dipinjam'): ?>
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            <?php else: ?>
                                <span class="badge bg-success">Dikembalikan</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>ID Anggota:</strong> <?= $data_peminjaman['id_anggota'] ?></p>
                        <p><strong>Nama Anggota:</strong> <?= $data_peminjaman['nama_anggota'] ?></p>
                        <p><strong>Jurusan:</strong> <?= $data_peminjaman['jurusan_anggota'] ?></p>
                        <p><strong>No. Telp:</strong> <?= $data_peminjaman['no_telp_anggota'] ?></p>
                        <p><strong>Email:</strong> <?= $data_peminjaman['email_anggota'] ?></p>
                    </div>
                </div>

                <hr>
                <h5>Buku yang Dipinjam:</h5>
                <table class="table table-bordered table-sm">
                    <thead>
                        <th>No.</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tgl. Pengembalian Aktual</th>
                        <th>Denda (Rp.)</th>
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
                                <td><?=$detail['penerbit']?></td>
                                <td><?= $detail['tgl_pengembalian'] ? $detail['tgl_pengembalian'] : '-' ?></td>
                                <td><?= number_format($detail['denda'], 0, ',', '.') ?></td>
                            </tr>
                            <?php
                            $i+=1;
                            endforeach;
                        else: ?>
                            <tr><td colspan="7">Tidak ada buku dalam peminjaman ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <a href="index.php?modul=peminjaman" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<?php include('./view/layout/footer.php'); ?>