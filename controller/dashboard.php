<?php
require_once("./model/modelbuku.php");
require_once("./model/modelpeminjaman.php");
require_once("./model/modelanggota.php");

function index() {
    $total_buku = count_all_buku();
    $total_buku_tersedia = count_available_buku();
    $total_buku_dipinjam = count_buku_dipinjam();
    $total_anggota = count_all_anggota();

    include('./view/dashboard.php');
}

function count_all_buku() {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tbl_buku");
    $result = mysqli_fetch_assoc($query);
    return $result['total'];
}

function count_available_buku() {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tbl_buku WHERE status = 'tersedia'");
    $result = mysqli_fetch_assoc($query);
    return $result['total'];
}

function count_buku_dipinjam() {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tbl_detail_peminjaman WHERE tgl_pengembalian IS NULL");
    $result = mysqli_fetch_assoc($query);
    return $result['total'];
}

function count_all_anggota() {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tbl_anggota");
    $result = mysqli_fetch_assoc($query);
    return $result['total'];
}

?>
