<?php
require_once("db.php"); 

/**
 * @return array
 */
function read_all_buku() {
    $koneksi = open_koneksi();
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_buku");
    $data_buku = mysqli_fetch_all($query, MYSQLI_ASSOC);
    return $data_buku;
}


function read_all_available_buku() {
    $koneksi = open_koneksi();
    
    $query = mysqli_query($koneksi, "select * from tbl_buku where status = 'tersedia'");
    $data_buku = mysqli_fetch_all($query,MYSQLI_ASSOC);
    return $data_buku;
}

function read_single_buku($kode_buku){
    $koneksi = open_koneksi();
    $kode_buku = mysqli_real_escape_string($koneksi, $kode_buku);
    $query = mysqli_query($koneksi, "select * from tbl_buku where kode_buku='$kode_buku'");
    $data = mysqli_fetch_array($query, MYSQLI_ASSOC); 
    return $data;
}

function save_new_buku($kode_buku, $isbn, $judul, $pengarang, $tahun, $penerbit)
{
    $koneksi = open_koneksi();
    
    $kode_buku = mysqli_real_escape_string($koneksi, $kode_buku);
    $isbn = mysqli_real_escape_string($koneksi, $isbn);
    $judul = mysqli_real_escape_string($koneksi, $judul);
    $pengarang = mysqli_real_escape_string($koneksi, $pengarang);
    $tahun = mysqli_real_escape_string($koneksi, $tahun);
    $penerbit = mysqli_real_escape_string($koneksi, $penerbit);    
    $query = mysqli_query($koneksi, "insert into tbl_buku(kode_buku, isbn, judul, pengarang, tahun, penerbit, status) values(
    '$kode_buku','$isbn','$judul','$pengarang','$tahun','$penerbit', 'tersedia')"); 
    if($query){
        return true;
    }else{
        return false;
    }
}

function save_edit_buku($kode_buku, $isbn, $judul, $pengarang, $tahun, $penerbit, $kode_lama){
    $koneksi = open_koneksi();
    
    $kode_buku = mysqli_real_escape_string($koneksi, $kode_buku);
    $isbn = mysqli_real_escape_string($koneksi, $isbn);
    $judul = mysqli_real_escape_string($koneksi, $judul);
    $pengarang = mysqli_real_escape_string($koneksi, $pengarang);
    $tahun = mysqli_real_escape_string($koneksi, $tahun);
    $penerbit = mysqli_real_escape_string($koneksi, $penerbit);
    $kode_lama = mysqli_real_escape_string($koneksi, $kode_lama);

    $query = mysqli_query($koneksi, "
        UPDATE tbl_buku SET 
            kode_buku='$kode_buku',
            isbn='$isbn',
            judul='$judul',
            pengarang='$pengarang',
            tahun='$tahun',
            penerbit='$penerbit'
        WHERE kode_buku='$kode_lama'
    ");

    return $query ? true : false;
}


function update_buku_status($kode_buku, $new_status) {
    $koneksi = open_koneksi();
    $kode_buku = mysqli_real_escape_string($koneksi, $kode_buku); 
    $new_status = mysqli_real_escape_string($koneksi, $new_status); 

    $query = mysqli_query($koneksi, "
        UPDATE tbl_buku
        SET status = '$new_status'
        WHERE kode_buku = '$kode_buku'
    ");
    return $query;
}

function delete_buku($kode_buku){
    $koneksi = open_koneksi();
    $kode_buku = mysqli_real_escape_string($koneksi, $kode_buku); 

    $query = mysqli_query($koneksi, "delete from tbl_buku where kode_buku='$kode_buku'");
    if($query){
        return true;
    }else{
        return false;
    }
}
?>