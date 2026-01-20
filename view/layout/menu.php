<style>
.navbar-custom {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    padding: 0.8rem 1rem;
    transition: all 0.3s ease;
    z-index: 9999;
    margin-bottom: 1.5rem;
    position: relative;
}

.navbar-custom:hover {
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
}

.navbar-brand-custom {
    font-weight: 700;
    font-size: 1.5rem;
    color: white !important;
    letter-spacing: 1px;
    transition: all 0.3s ease;
}


.nav-link-custom {
    color: rgba(255, 255, 255, 0.85) !important;
    font-weight: 500;
    margin: 0 0.3rem;
    padding: 0.5rem 1rem !important;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link-custom:hover,
.nav-link-custom.active {
    color: white !important;
    background-color: rgba(255, 255, 255, 0.15);
    transform: translateY(-2px);
}

.nav-link-custom::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: white;
    transition: all 0.3s ease;
}

.nav-link-custom:hover::after,
.nav-link-custom.active::after {
    width: 70%;
    left: 15%;
}

.dropdown-menu-custom {
    background-color: white;
    border: none;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    margin-top: 0.8rem !important;
    padding: 0.5rem 0;
    z-index: 10000;
}

.dropdown-item-custom {
    padding: 0.5rem 1.5rem;
    transition: all 0.2s ease;
    color: #333;
}

.dropdown-item-custom:hover {
    background-color: #f8f9fa;
    color: #2575fc;
    transform: translateX(5px);
}

.navbar-toggler-custom {
    border: none;
    padding: 0.5rem;
}

.navbar-toggler-custom:focus {
    box-shadow: none;
}

.navbar-toggler-icon-custom {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.85%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

.nav-item.dropdown .nav-link-custom::after {
    display: none;
}

</style>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand navbar-brand-custom" href="index.php">
            <i class="fas fa-book-open me-2"></i>Sistem Perpustakaan
        </a>
        <button class="navbar-toggler navbar-toggler-custom" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon navbar-toggler-icon-custom"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($_GET['modul'] ?? '') == '' ? 'active' : '' ?>" href="index.php">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($_GET['modul'] ?? '') == 'anggota' ? 'active' : '' ?>" href="index.php?modul=anggota">
                        <i class="fas fa-users me-1"></i>Anggota
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($_GET['modul'] ?? '') == 'buku' ? 'active' : '' ?>" href="index.php?modul=buku">
                        <i class="fas fa-book me-1"></i>Buku
                    </a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link nav-link-custom d-flex align-items-center gap-1" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-exchange-alt"></i><span>Transaksi</span><i class="fas fa-chevron-down small ms-1"></i>
                </a>
                    <ul class="dropdown-menu dropdown-menu-custom">
                        <li><a class="dropdown-item dropdown-item-custom" href="index.php?modul=peminjaman"><i class="fas fa-arrow-right me-2"></i>Peminjaman</a></li>
                        <li><a class="dropdown-item dropdown-item-custom" href="index.php?modul=pengembalian"><i class="fas fa-arrow-left me-2"></i>Pengembalian</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="index.php?modul=auth&proses=logout">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link-custom');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });

    const navbar = document.querySelector('.navbar-custom');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.style.padding = '0.5rem 1rem';
            navbar.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        } else {
            navbar.style.padding = '0.8rem 1rem';
            navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
        }
    });
});
</script>
