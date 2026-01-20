<?php
require_once("./model/modelpeminjaman.php");
require_once("./model/modelbuku.php");

function index() {
    $data_pengembalian = read_all_peminjaman_belum_kembali();
    include("./view/pengembalian/data_pengembalian.php");
}

function proses_pengembalian() {
    $id_detail_peminjaman = $_POST['id_detail_peminjaman'];
    $tgl_kembali_aktual = date('Y-m-d');
    $tgl_kembali_seharusnya = $_POST['tgl_kembali_seharusnya'];
    $no_peminjaman = $_POST['no_peminjaman'];

    $denda = 0;
    if (strtotime($tgl_kembali_aktual) > strtotime($tgl_kembali_seharusnya)) {
        $diff = date_diff(date_create($tgl_kembali_seharusnya), date_create($tgl_kembali_aktual));
        $selisih_hari = $diff->days;
        $denda = $selisih_hari * 1000;
    }

    $koneksi = open_koneksi();
    mysqli_begin_transaction($koneksi);

    try {
        // Update detail pengembalian untuk buku ini
        if (!update_detail_pengembalian($id_detail_peminjaman, $tgl_kembali_aktual, $denda)) {
            throw new Exception("Gagal mengupdate detail pengembalian buku!");
        }

        // Cek apakah semua buku untuk peminjaman ini sudah dikembalikan
        if (all_books_returned($no_peminjaman)) {
            if (!update_peminjaman_status($no_peminjaman, 'dikembalikan')) {
                throw new Exception("Gagal mengupdate status peminjaman utama!");
            }
        } else {
            // Jika tidak semua buku dikembalikan, pastikan status peminjaman utama adalah 'dipinjam'
            update_peminjaman_status($no_peminjaman, 'dipinjam');
        }

        mysqli_commit($koneksi);
        $_SESSION["SUCCESS_SISTEM"] = "Buku berhasil dikembalikan!";
        index();
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION["ERROR_SISTEM"] = "Proses pengembalian buku gagal: " . $e->getMessage();
        header("Location: index.php?modul=pengembalian&proses=detail&no_peminjaman=" . $no_peminjaman);
    }
}


function detail() {
    $no_peminjaman = $_GET['no_peminjaman'];
    $data_peminjaman = read_single_peminjaman($no_peminjaman);
    $detail_buku = read_detail_buku_peminjaman_untuk_kembali($no_peminjaman);
    include("./view/pengembalian/detail_pengembalian.php");
}

?>