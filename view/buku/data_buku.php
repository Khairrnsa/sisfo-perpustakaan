<?php include('./view/layout/header.php'); ?>

<style>
    .page-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        border-radius: 10px;
    }

    .card-custom {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        background: #fff;
    }

    .card-header-custom {
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .btn-primary {
        background-color: #667eea;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .btn-primary:hover {
        background-color: #556cd6;
    }

    .btn-edit,
    .btn-delete {
        border: none;
        border-radius: 6px;
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        transition: background-color 0.2s ease;
        color: white;
    }

    .btn-edit { background-color: #28a745; }
    .btn-edit:hover { background-color: #218838; color: white; }

    .btn-delete { background-color: #dc3545; }
    .btn-delete:hover { 
        background-color: #c82333;
        color: white;
    }

    .table thead {
        background: #667eea;
        color: white;
    }

    .btn-edit:focus,
    .btn-edit:active,
    .btn-edit:focus:active,
    .btn-delete:focus,
    .btn-delete:active,
    .btn-delete:focus:active {
        background-color: inherit;
        color: white;
        box-shadow: none;
        outline: none;
    }

    .btn-edit:focus,
    .btn-edit:active,
    .btn-edit:focus:active {
        background-color: #28a745 !important;
        color: white !important;
    }

    .btn-delete:focus,
    .btn-delete:active,
    .btn-delete:focus:active {
        background-color: #dc3545 !important;
        color: white !important;
    }


    .table th, .table td {
    font-size: 0.9rem;
    padding: 0.45rem 0.75rem;
    vertical-align: middle;
    text-align: left;
    white-space: normal;
}

.table td.text-start {
    text-align: left !important;
    white-space: normal;
}

.table-responsive {
    overflow-x: auto;
}



    .alert {
        border-radius: 8px;
        font-size: 1rem;
        padding: 0.75rem;
    }

    .container {
        max-width: 1200px;
        margin: auto;
        padding-bottom: 2rem;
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

    td.wide {
    max-width: 300px;
}

</style>

<div class="container">
    <div class="page-header">
        <h4 class="mb-0">Manajemen Buku</h4>
    </div>

    <div class="card-custom mb-4">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <span>Daftar Buku (<?= count($data_buku) ?>)</span>
            <a href="index.php?modul=buku&proses=tambah" class="btn btn-primary">+ Tambah Buku</a>
        </div>
        <div class="card-body p-4"> <!-- Increased padding -->

            <?php if(isset($_SESSION["ERROR_SISTEM"])): ?>
                <div class="alert alert-danger"><?= $_SESSION["ERROR_SISTEM"]; unset($_SESSION["ERROR_SISTEM"]); ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION["SUCCESS_SISTEM"])): ?>
                <div class="alert alert-success"><?= $_SESSION["SUCCESS_SISTEM"]; unset($_SESSION["SUCCESS_SISTEM"]); ?></div>
            <?php endif; ?>

            <div class="search-box position-relative mb-3">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="form-control ps-5" id="searchInput" placeholder="Cari berdasarkan judul, pengarang, atau ISBN...">
            </div>
            <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>ISBN</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Tahun</th>
                        <th>Penerbit</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="bookTableBody">
                    <?php if (empty($data_buku)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data buku</td>
                        </tr>
                    <?php else: ?>
                        <?php $i = 1; foreach($data_buku as $buku): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $buku['kode_buku'] ?></td>
                                <td><?= $buku['isbn'] ?></td>
                                <td class="text-start wide"><?= $buku['judul'] ?></td>
                                <td><?= $buku['pengarang'] ?></td>
                                <td><?= $buku['tahun'] ?></td>
                                <td><?= $buku['penerbit'] ?></td>
                                <td><?= $buku['status'] ?></td>
                                <td>
                                    <a href="index.php?modul=buku&proses=ubah&kode=<?= $buku['kode_buku'] ?>" class="btn btn-edit">Edit</a>
                                    <a href="index.php?modul=buku&proses=proses_hapus&kode_buku=<?= $buku['kode_buku'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#bookTableBody tr');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        rows.forEach(row => {
            const title = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
            const author = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
            const isbn = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            
            
            row.style.display = (title.includes(query) || author.includes(query) || isbn.includes(query)) ? '' : 'none';
        });
    });
});
</script>

<?php include('./view/layout/footer.php'); ?>
