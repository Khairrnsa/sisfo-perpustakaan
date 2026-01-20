<?php
require_once("./model/modelpeminjaman.php");
require_once("./model/modelanggota.php");
require_once("./model/modelbuku.php");

function index() {
    $data_peminjaman = read_all_peminjaman();
    include("./view/peminjaman/data_peminjaman.php");
}

function tambah() {
    $data_anggota = read_all_anggota();
    $data_buku = read_all_available_buku();
    include("./view/peminjaman/tambah_peminjaman.php");
}

function proses_tambah() {
    $no_peminjaman = $_POST['no_peminjaman'];
    $id_anggota = $_POST['id_anggota'];
    $tgl_peminjaman = $_POST['tgl_peminjaman'];
    $lama_peminjaman = $_POST['lama_peminjaman'];
    $kode_buku_array = $_POST['kode_buku'];

    $tgl_kembali = date('Y-m-d', strtotime($tgl_peminjaman . ' + ' . $lama_peminjaman . ' days'));

    if (empty($no_peminjaman) || empty($id_anggota) || empty($tgl_peminjaman) || empty($kode_buku_array)) {
        $_SESSION["ERROR_SISTEM"] = "Semua field wajib diisi!";
        tambah();
        return;
    }

    $koneksi = open_koneksi();
    mysqli_begin_transaction($koneksi);

    try {
        
        foreach ($kode_buku_array as $kode_buku) {
            $buku = read_single_buku($kode_buku);
            if ($buku['status'] != 'tersedia') {
                throw new Exception("Buku " . htmlspecialchars($buku['judul']) . " tidak tersedia untuk dipinjam.");
            }
        }

        if (!save_new_peminjaman($no_peminjaman, $id_anggota, $tgl_peminjaman, $tgl_kembali)) {
            throw new Exception("Gagal menyimpan peminjaman utama!");
        }

        foreach ($kode_buku_array as $kode_buku) {
            if (!save_new_detail_peminjaman($no_peminjaman, $kode_buku)) {
                throw new Exception("Gagal menyimpan detail buku untuk " . htmlspecialchars($kode_buku) . "!");
            }
            if (!update_buku_status($kode_buku, 'dipinjam')) {
                throw new Exception("Gagal mengubah status buku " . htmlspecialchars($kode_buku) . "!");
            }
        }

        mysqli_commit($koneksi);
        $_SESSION["SUCCESS_SISTEM"] = "Peminjaman berhasil ditambah!";
        index();
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION["ERROR_SISTEM"] = "Proses gagal: " . $e->getMessage();
        tambah();
    }
}


function detail() {
    $no_peminjaman = $_GET['no_peminjaman'];
    $data_peminjaman = read_single_peminjaman($no_peminjaman);
    $detail_buku = read_detail_buku_peminjaman($no_peminjaman);
    include("./view/peminjaman/detail_peminjaman.php");
}

function edit() {
    $no_peminjaman = $_GET['no_peminjaman'];
    $data_peminjaman = read_single_peminjaman($no_peminjaman);
    $data_anggota = read_all_anggota();
    $detail_buku_terpilih = read_detail_buku_peminjaman($no_peminjaman);
    $data_buku_available = read_all_available_buku(); 
    
    $selected_books = [];
    foreach ($detail_buku_terpilih as $detail) {
        $selected_books[] = $detail['kode_buku'];
    }

    include("./view/peminjaman/ubah_peminjaman.php");
}

function proses_edit() {
    $no_peminjaman = $_POST['no_peminjaman'];
    $id_anggota = $_POST['id_anggota'];
    $tgl_peminjaman = $_POST['tgl_peminjaman'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $status_peminjaman = $_POST['status_peminjaman'];
    $kode_buku_array_baru = $_POST['kode_buku'] ?? [];

    $koneksi = open_koneksi();
    mysqli_begin_transaction($koneksi);

    try {
        $current_peminjaman = read_single_peminjaman($no_peminjaman);
        if (!$current_peminjaman) {
            throw new Exception("Data peminjaman tidak ditemukan.");
        }

        $current_detail_buku = read_detail_buku_peminjaman($no_peminjaman);
        $current_kode_buku = array_column($current_detail_buku, 'kode_buku');

        $books_to_add = array_diff($kode_buku_array_baru, $current_kode_buku);
        $books_to_remove = array_diff($current_kode_buku, $kode_buku_array_baru);

        
        foreach ($books_to_remove as $kode_buku) {
            if (!delete_detail_peminjaman($no_peminjaman, $kode_buku)) {
                throw new Exception("Gagal menghapus detail buku: " . htmlspecialchars($kode_buku));
            }
            if (!update_buku_status($kode_buku, 'tersedia')) {
                throw new Exception("Gagal mengubah status buku: " . htmlspecialchars($kode_buku));
            }
        }

        
        foreach ($books_to_add as $kode_buku) {
            if (!save_new_detail_peminjaman($no_peminjaman, $kode_buku)) {
                throw new Exception("Gagal menambahkan detail buku: " . htmlspecialchars($kode_buku));
            }
            if (!update_buku_status($kode_buku, 'dipinjam')) {
                throw new Exception("Gagal mengubah status buku: " . htmlspecialchars($kode_buku));
            }
        }

        
        if ($current_peminjaman['status_peminjaman'] != $status_peminjaman) {
            if ($status_peminjaman == 'dikembalikan') {
                
                foreach ($kode_buku_array_baru as $kode_buku) {
                    if (!update_buku_status($kode_buku, 'tersedia')) {
                        throw new Exception("Gagal mengubah status buku: " . htmlspecialchars($kode_buku));
                    }
                }
            } elseif ($status_peminjaman == 'dipinjam') {
                
                foreach ($kode_buku_array_baru as $kode_buku) {
                    if (!update_buku_status($kode_buku, 'dipinjam')) {
                        throw new Exception("Gagal mengubah status buku: " . htmlspecialchars($kode_buku));
                    }
                }
            }
        } else {
            
            sync_book_status_with_peminjaman($no_peminjaman);
        }

        if (!update_peminjaman($no_peminjaman, $id_anggota, $tgl_peminjaman, $tgl_kembali, $status_peminjaman)) {
            throw new Exception("Gagal mengupdate data peminjaman utama.");
        }

        mysqli_commit($koneksi);
        $_SESSION["SUCCESS_SISTEM"] = "Peminjaman berhasil diupdate!";
        index();

    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION["ERROR_SISTEM"] = "Proses gagal: " . $e->getMessage();
        edit();
    }
}

function hapus() {
    $no_peminjaman = $_GET['no_peminjaman'];

    $koneksi = open_koneksi();
    mysqli_begin_transaction($koneksi);

    try {
        $peminjaman_data = read_single_peminjaman($no_peminjaman);
        if (!$peminjaman_data) {
            throw new Exception("Data peminjaman tidak ditemukan.");
        }

        
        $detail_buku = read_detail_buku_peminjaman($no_peminjaman);
        foreach ($detail_buku as $detail) {
            if (!update_buku_status($detail['kode_buku'], 'tersedia')) {
                throw new Exception("Gagal mengubah status buku: " . htmlspecialchars($detail['kode_buku']));
            }
        }
        
        if (!delete_all_detail_peminjaman($no_peminjaman)) {
            throw new Exception("Gagal menghapus detail peminjaman.");
        }

        if (!delete_peminjaman($no_peminjaman)) {
            throw new Exception("Gagal menghapus peminjaman utama.");
        }

        mysqli_commit($koneksi);
        $_SESSION["SUCCESS_SISTEM"] = "Peminjaman berhasil dihapus dan status buku dikembalikan.";
        index();
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION["ERROR_SISTEM"] = "Proses gagal menghapus peminjaman: " . $e->getMessage();
        index();
    }
}


function kembali() {
    $no_peminjaman = $_GET['no_peminjaman'];
    $data_peminjaman = read_single_peminjaman($no_peminjaman);
    $detail_buku = read_detail_buku_peminjaman_untuk_kembali($no_peminjaman);
    include("./view/peminjaman/kembali_peminjaman.php");
}

function proses_kembali() {
    $id_detail_peminjaman = $_POST['id_detail_peminjaman'];
    $tgl_pengembalian = $_POST['tgl_pengembalian'];
    $denda = $_POST['denda'] ?? 0;
    $no_peminjaman = $_POST['no_peminjaman'];
    
    $koneksi = open_koneksi();
    mysqli_begin_transaction($koneksi);

    try {
        
        if (!update_detail_pengembalian($id_detail_peminjaman, $tgl_pengembalian, $denda)) {
            throw new Exception("Gagal mengupdate detail pengembalian!");
        }

        
        if (all_books_returned($no_peminjaman)) {
            
            if (!update_peminjaman_status($no_peminjaman, 'dikembalikan')) {
                throw new Exception("Gagal mengupdate status peminjaman!");
            }
        }

        mysqli_commit($koneksi);
        $_SESSION["SUCCESS_SISTEM"] = "Buku berhasil dikembalikan!";
        
        
        if (!all_books_returned($no_peminjaman)) {
            header("Location: index.php?modul=peminjaman&proses=kembali&no_peminjaman=" . $no_peminjaman);
        } else {
            index();
        }
        
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION["ERROR_SISTEM"] = "Proses gagal: " . $e->getMessage();
        kembali();
    }
}

function get_anggota_data() {
    $npm = $_GET['npm'];
    $data_anggota = read_single_anggota($npm);
    echo json_encode($data_anggota);
    exit();
}

function get_buku_data() {
    $kode_buku = $_GET['kode_buku'];
    $data_buku = read_single_buku($kode_buku);
    echo json_encode($data_buku);
    exit();
}

function get_list_anggota() {
    $term = $_GET['term'] ?? '';
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT npm, nama FROM tbl_anggota WHERE npm LIKE '%$term%' OR nama LIKE '%$term%' LIMIT 10");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = [
            'label' => $row['npm'] . ' - ' . $row['nama'],
            'value' => $row['npm']
        ];
    }
    echo json_encode($data);
    exit();
}

function get_list_buku() {
    $term = $_GET['term'] ?? '';
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT kode_buku, judul FROM tbl_buku WHERE (kode_buku LIKE '%$term%' OR judul LIKE '%$term%') AND status = 'tersedia' LIMIT 10");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = [
            'label' => $row['kode_buku'] . ' - ' . $row['judul'],
            'value' => $row['kode_buku']
        ];
    }
    echo json_encode($data);
    exit();
}

function generate_no_peminjaman() {
    $prefix = "PJ";
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT MAX(CAST(SUBSTRING(no_peminjaman, 3) AS UNSIGNED)) AS max_id FROM tbl_peminjaman");
    $result = mysqli_fetch_assoc($query);
    $max_id = $result['max_id'];
    $next_id = $max_id + 1;
    $no_peminjaman = $prefix . sprintf("%04d", $next_id);
    return $no_peminjaman;
}
?>