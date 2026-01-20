<?php include('./view/layout/header.php'); ?>

<style>
    .page-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-radius: 10px;
        text-align: left;
    }

    .card-custom {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        background: #fff;
    }

    .card-header-custom {
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        padding: 1rem 1.25rem;
        font-weight: 600;
        text-align: left;
    }

    .btn-primary {
        background-color: #667eea;
        border: none;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-primary:hover {
        background-color: #556cd6;
    }

    .btn-edit,
    .btn-delete {
        border: none;
        border-radius: 6px;
        padding: 0.3rem 0.6rem;
        font-size: 0.85rem;
        transition: background-color 0.2s ease;
        color: white;
        white-space: nowrap;
    }

    .btn-edit { background-color: #28a745; }
    .btn-edit:hover { background-color: #218838; }

    .btn-delete { background-color: #dc3545; }
    .btn-delete:hover { background-color: #c82333; }

    .table thead {
        background: #667eea;
        color: white;
    }

    .table-responsive {
        overflow-x: auto;
        width: 100%;
    }

    #anggotaTable {
        width: 100%;
        table-layout: auto;
    }

    .table th, .table td {
        vertical-align: middle;
        text-align: left;
        padding: 0.6rem;
        white-space: nowrap;
        overflow: hidden;
    }

  
    .table td:nth-child(6) {
        white-space: normal;
        word-wrap: break-word;
        max-width: 250px; 
        min-width: 150px;
    }

    .alert {
        border-radius: 8px;
        font-size: 0.95rem;
        text-align: left;
    }

    .search-box {
        margin-bottom: 1rem;
    }

    .search-box input {
        border-radius: 20px;
        padding-left: 2.5rem;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 10px;
        color: #6c757d;
    }
</style>

<div class="container" style="max-width: 1050px;"> 
    <div class="page-header">
        <h4 class="mb-0">Manajemen Anggota</h4>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card-custom">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <span>Daftar Anggota (<?= count($data_anggota) ?>)</span>
                    <a href="index.php?modul=anggota&proses=tambah" class="btn btn-primary btn-sm">
                        + Tambah Anggota
                    </a>
                </div>
                <div class="card-body p-3">

                    <?php if(isset($_SESSION["ERROR_SISTEM"])): ?>
                        <div class="alert alert-danger"><?= $_SESSION["ERROR_SISTEM"]; unset($_SESSION["ERROR_SISTEM"]); ?></div>
                    <?php endif; ?>

                    <?php if(isset($_SESSION["SUCCESS_SISTEM"])): ?>
                        <div class="alert alert-success"><?= $_SESSION["SUCCESS_SISTEM"]; unset($_SESSION["SUCCESS_SISTEM"]); ?></div>
                    <?php endif; ?>

                    <div class="search-box position-relative mb-3">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="form-control ps-5" id="searchInput" placeholder="Cari berdasarkan nama, NPM, jurusan...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0" id="anggotaTable">
                            <colgroup>
                                <col style="width: 5%">   
                                <col style="width: 10%">  
                                <col style="width: 20%">  
                                <col style="width: 15%">   
                                <col style="width: 12%">  
                                <col style="width: 28%">  
                                <col style="width: 10%">  
                            </colgroup>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NPM</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>No. Telp</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data_anggota)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada data anggota</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $i=1; foreach($data_anggota as $anggota): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= $anggota['npm'] ?></td>
                                            <td><?= $anggota['nama'] ?></td>
                                            <td><?= $anggota['jurusan'] ?></td>
                                            <td><?= $anggota['no_telp'] ?></td>
                                            <td><?= $anggota['email'] ?></td>
                                            <td>
                                                <a href="index.php?modul=anggota&proses=ubah&npm=<?= $anggota['npm'] ?>" class="btn btn-edit">Edit</a>
                                                <a href="index.php?modul=anggota&proses=proses_hapus&npm=<?= $anggota['npm'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#anggotaTable tbody tr');

    searchInput.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            const match = [...cells].slice(1, 4).some(cell => cell.textContent.toLowerCase().includes(query));
            row.style.display = match ? '' : 'none';
        });
    });
    
    
    function autoFitColumns() {
        const table = document.getElementById('anggotaTable');
        const cols = table.querySelectorAll('col');
        const rows = table.querySelectorAll('tbody tr');
        
        
        cols.forEach(col => {
            col.style.width = 'auto';
        });
        
        
        if (rows.length > 0) {
            
            const emailCol = document.querySelector('colgroup col:nth-child(6)');
            emailCol.style.minWidth = '200px';
            emailCol.style.maxWidth = '400px';
        }
        
        
        table.style.display = 'none';
        table.offsetHeight; 
        table.style.display = '';
    }
    
    
    autoFitColumns();
    window.addEventListener('resize', autoFitColumns);
});
</script>

<?php include('./view/layout/footer.php'); ?>