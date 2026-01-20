<?php
require_once("db.php");
require_once("modelbuku.php");

function read_all_peminjaman() {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        SELECT
            p.no_peminjaman,
            p.tgl_peminjaman,
            p.tgl_kembali,
            p.status_peminjaman,
            a.nama AS nama_anggota,
            COUNT(dp.id_detail_peminjaman) AS jumlah_buku
        FROM
            tbl_peminjaman p
        JOIN
            tbl_anggota a ON p.id_anggota = a.npm
        LEFT JOIN
            tbl_detail_peminjaman dp ON p.no_peminjaman = dp.no_peminjaman
        GROUP BY
            p.no_peminjaman
        ORDER BY
            p.tgl_peminjaman DESC
    ");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    return $data;
}

function read_single_peminjaman($no_peminjaman) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        SELECT
            p.*,
            a.nama AS nama_anggota,
            a.jurusan AS jurusan_anggota,
            a.no_telp AS no_telp_anggota,
            a.email AS email_anggota
        FROM
            tbl_peminjaman p
        JOIN
            tbl_anggota a ON p.id_anggota = a.npm
        WHERE
            p.no_peminjaman = '$no_peminjaman'
    ");
    $data = mysqli_fetch_array($query, MYSQLI_ASSOC);
    return $data;
}

function save_new_peminjaman($no_peminjaman, $id_anggota, $tgl_peminjaman, $tgl_kembali) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        INSERT INTO tbl_peminjaman (no_peminjaman, id_anggota, tgl_peminjaman, tgl_kembali)
        VALUES ('$no_peminjaman', '$id_anggota', '$tgl_peminjaman', '$tgl_kembali')
    ");
    if ($query) {
        return true;
    } else {
        return false;
    }
}

function save_new_detail_peminjaman($no_peminjaman, $kode_buku) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        INSERT INTO tbl_detail_peminjaman (no_peminjaman, kode_buku)
        VALUES ('$no_peminjaman', '$kode_buku')
    ");
    return $query ? true : false;
}

function read_detail_buku_peminjaman($no_peminjaman) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        SELECT
            dp.id_detail_peminjaman,
            dp.kode_buku,
            b.judul,
            b.pengarang,
            b.penerbit,
            dp.tgl_pengembalian,
            dp.denda,
            CASE
                WHEN dp.tgl_pengembalian IS NULL THEN 'dipinjam'
                ELSE 'dikembalikan'
            END AS status
        FROM
            tbl_detail_peminjaman dp
        JOIN
            tbl_buku b ON dp.kode_buku = b.kode_buku
        WHERE
            dp.no_peminjaman = '$no_peminjaman'
    ");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    return $data;
}


function delete_peminjaman($no_peminjaman) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "DELETE FROM tbl_peminjaman WHERE no_peminjaman='$no_peminjaman'");
    if ($query) {
        return true;
    } else {
        return false;
    }
}

function read_all_peminjaman_belum_kembali() {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        SELECT
            p.no_peminjaman,
            p.tgl_peminjaman,
            p.tgl_kembali,
            a.nama AS nama_anggota,
            GROUP_CONCAT(b.judul SEPARATOR '; ') AS daftar_buku,
            p.status_peminjaman
        FROM
            tbl_peminjaman p
        JOIN
            tbl_anggota a ON p.id_anggota = a.npm
        JOIN
            tbl_detail_peminjaman dp ON p.no_peminjaman = dp.no_peminjaman
        JOIN
            tbl_buku b ON dp.kode_buku = b.kode_buku
        WHERE
            p.status_peminjaman = 'dipinjam'
        GROUP BY
            p.no_peminjaman, p.tgl_peminjaman, p.tgl_kembali, a.nama, p.status_peminjaman
        ORDER BY
            p.tgl_peminjaman ASC
    ");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    return $data;
}

function read_detail_buku_peminjaman_untuk_kembali($no_peminjaman) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        SELECT
            dp.id_detail_peminjaman,
            dp.no_peminjaman,
            dp.kode_buku,
            b.judul,
            b.pengarang,
            p.tgl_kembali AS tgl_kembali_seharusnya,
            dp.tgl_pengembalian,
            dp.denda
        FROM
            tbl_detail_peminjaman dp
        JOIN
            tbl_buku b ON dp.kode_buku = b.kode_buku
        JOIN
            tbl_peminjaman p ON dp.no_peminjaman = p.no_peminjaman
        WHERE
            dp.no_peminjaman = '$no_peminjaman'
        AND
            dp.tgl_pengembalian IS NULL
    ");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    return $data;
}


function update_detail_pengembalian($id_detail_peminjaman, $tgl_pengembalian, $denda) {
    $koneksi = open_koneksi();

    
    $query_kode = mysqli_query($koneksi, "SELECT kode_buku FROM tbl_detail_peminjaman WHERE id_detail_peminjaman = '$id_detail_peminjaman'");
    $result = mysqli_fetch_assoc($query_kode);
    $kode_buku = $result['kode_buku'];

    
    $query = mysqli_query($koneksi, "
        UPDATE tbl_detail_peminjaman
        SET tgl_pengembalian = '$tgl_pengembalian', denda = '$denda'
        WHERE id_detail_peminjaman = '$id_detail_peminjaman'
    ");
    
    if ($query) {
        
        update_buku_status($kode_buku, 'tersedia');
        return true;
    } else {
        return false;
    }
}


function all_books_returned($no_peminjaman) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        SELECT COUNT(*) AS total_belum_kembali
        FROM tbl_detail_peminjaman
        WHERE no_peminjaman = '$no_peminjaman' AND tgl_pengembalian IS NULL
    ");
    $result = mysqli_fetch_assoc($query);
    return $result['total_belum_kembali'] == 0;
}

function update_peminjaman_status($no_peminjaman, $status) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        UPDATE tbl_peminjaman
        SET status_peminjaman = '$status'
        WHERE no_peminjaman = '$no_peminjaman'
    ");
    if ($query) {
        return true;
    } else {
        return false;
    }
}

function update_peminjaman($no_peminjaman, $id_anggota, $tgl_peminjaman, $tgl_kembali, $status_peminjaman) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        UPDATE tbl_peminjaman
        SET 
            id_anggota = '$id_anggota', 
            tgl_peminjaman = '$tgl_peminjaman', 
            tgl_kembali = '$tgl_kembali',
            status_peminjaman = '$status_peminjaman'
        WHERE no_peminjaman = '$no_peminjaman'
    ");
    if ($query) {
        return true;
    } else {
        return false;
    }
}

function delete_detail_peminjaman($no_peminjaman, $kode_buku) {
    $koneksi = open_koneksi();
    $no_peminjaman = mysqli_real_escape_string($koneksi, $no_peminjaman);
    $kode_buku = mysqli_real_escape_string($koneksi, $kode_buku);
    $query = "DELETE FROM tbl_detail_peminjaman WHERE no_peminjaman = '$no_peminjaman' AND kode_buku = '$kode_buku'";
    return mysqli_query($koneksi, $query);
}

function delete_all_detail_peminjaman($no_peminjaman) {
    $koneksi = open_koneksi();
    $no_peminjaman = mysqli_real_escape_string($koneksi, $no_peminjaman);
    $query = "DELETE FROM tbl_detail_peminjaman WHERE no_peminjaman = '$no_peminjaman'";
    return mysqli_query($koneksi, $query);
}


function get_books_still_borrowed($no_peminjaman) {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "
        SELECT kode_buku
        FROM tbl_detail_peminjaman
        WHERE no_peminjaman = '$no_peminjaman' AND tgl_pengembalian IS NULL
    ");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    return array_column($data, 'kode_buku');
}


function update_all_books_status_in_peminjaman($no_peminjaman, $new_status) {
    $koneksi = open_koneksi();
    
    
    $books = read_detail_buku_peminjaman($no_peminjaman);
    
    foreach ($books as $book) {
        if (!update_buku_status($book['kode_buku'], $new_status)) {
            return false;
        }
    }
    return true;
}


function sync_book_status_with_peminjaman($no_peminjaman) {
    $koneksi = open_koneksi();
    
    
    $detail_books = read_detail_buku_peminjaman($no_peminjaman);
    
    foreach ($detail_books as $detail) {
        if ($detail['tgl_pengembalian'] != null) {
            
            update_buku_status($detail['kode_buku'], 'tersedia');
        } else {
            
            update_buku_status($detail['kode_buku'], 'dipinjam');
        }
    }
    
    return true;
}

?>