<?php include('./view/layout/header.php'); ?>

<style>
body {
    background-color: #f1f5f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.container {
    display: flex;
    justify-content: center;
    padding: 2rem 1rem;
}

.form-wrapper {
    width: 100%;
    max-width: 900px; 
}

.card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
}

.card:hover {
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
}

.card-header {
    background: #f3f4f6;
    color: #1f2937;
    padding: 1.25rem 2rem;
    font-size: 1.2rem;
    font-weight: 600;
    text-align: left;
}

.card-body {
    padding: 2rem;
}

h4 {
    color: #1f2937;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    text-align: left;
    padding-left: 0.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    color: #4b5563;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-control {
    background: #f9fafb;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    color: #1f2937;
    padding: 0.75rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    width: 100%;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
    background: #ffffff;
}

.btn-primary {
    background: #3b82f6;
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);
    display: inline-block;
    margin-top: 1rem;
}

.btn-primary:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.alert {
    border-radius: 8px;
    padding: 1rem;
    font-size: 0.95rem;
    margin-bottom: 1.5rem;
    color: #fff;
    border: none;
    text-align: center;
}

.alert-danger {
    background: #ef4444;
}

.alert-success {
    background: #10b981;
}
</style>

<div class="container">
    <div class="form-wrapper">
        <h4>Ubah Buku</h4>
        <div class="card">
            <div class="card-header">
                Formulir Ubah Data Buku
            </div>
            <div class="card-body">
                <?php
                if (isset($_SESSION["ERROR_SISTEM"])) {
                    echo '<div class="alert alert-danger" role="alert">'.$_SESSION["ERROR_SISTEM"].'</div>';
                    unset($_SESSION["ERROR_SISTEM"]);
                }

                if (isset($_SESSION["SUCCESS_SISTEM"])) {
                    echo '<div class="alert alert-success" role="alert">'.$_SESSION["SUCCESS_SISTEM"].'</div>';
                    unset($_SESSION["SUCCESS_SISTEM"]);
                }
                ?>
                <form name="f1" action="index.php?modul=buku&proses=proses_ubah" method="post">
                    <input type="hidden" name="kode_lama" value="<?=$data_buku['kode_buku']?>">
                    <div class="form-group">
                        <label>Kode Buku</label>
                        <input type="text" name="kode_buku" class="form-control" required value="<?=$data_buku['kode_buku']?>">
                    </div>
                    <div class="form-group">
                        <label>ISBN</label>
                        <input type="text" name="isbn" class="form-control" required value="<?=$data_buku['isbn']?>">
                    </div>
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required value="<?=$data_buku['judul']?>">
                    </div>
                    <div class="form-group">
                        <label>Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" required value="<?=$data_buku['pengarang']?>">
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="text" name="tahun" class="form-control" required value="<?=$data_buku['tahun']?>">
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" required value="<?=$data_buku['penerbit']?>">
                    </div>
                    <input type="submit" value="Simpan" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('./view/layout/footer.php'); ?>
