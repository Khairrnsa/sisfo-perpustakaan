<?php include('./view/layout/header.php'); ?>

<style>
.dashboard-welcome {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    transform: translateY(0);
    transition: all 0.3s ease;
}
.dashboard-welcome:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}
.dashboard-welcome h4 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
}
.dashboard-welcome p {
    font-size: 1.1rem;
    opacity: 0.9;
}
.stat-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.4s ease;
    height: 100%;
    position: relative;
}
.stat-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}
.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
}
.stat-card .card-header {
    background-color: rgba(0,0,0,0.1);
    border-bottom: none;
    font-weight: 600;
    letter-spacing: 1px;
    padding: 1rem;
}
.stat-card .card-body {
    padding: 1.5rem;
    position: relative;
    z-index: 1;
}
.stat-card .card-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0;
}
.stat-card .card-icon {
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 3.5rem;
    opacity: 0.2;
    transition: all 0.3s ease;
}
.stat-card:hover .card-icon {
    transform: scale(1.2);
    opacity: 0.4;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}
.animate-card:nth-child(1) { animation-delay: 0.1s; }
.animate-card:nth-child(2) { animation-delay: 0.2s; }
.animate-card:nth-child(3) { animation-delay: 0.3s; }
.animate-card:nth-child(4) { animation-delay: 0.4s; }
.bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; }
.bg-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%) !important; }
.bg-warning { background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%) !important; }
.bg-info { background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%) !important; }
.card-link { text-decoration: none !important; color: inherit; }
.card-link:hover { color: inherit; }
@media (max-width: 768px) {
    .stat-card { margin-bottom: 20px; }
    .dashboard-welcome h4 { font-size: 1.5rem; }
    .stat-card .card-title { font-size: 2rem; }
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 dashboard-welcome animate-card">
            <h4>Selamat Datang di Sistem Informasi Perpustakaan</h4>
            <p>Kelola koleksi buku, anggota, dan transaksi peminjaman dengan mudah dan efisien.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h4 class="mb-4">Dashboard</h4>
            <div class="row">
                <div class="col-md-3 animate-card">
                    <a href="index.php?modul=buku" class="card-link">
                        <div class="card text-white bg-primary stat-card">
                            <div class="card-header">Total Buku</div>
                            <div class="card-body">
                                <i class="fas fa-book card-icon"></i>
                                <h5 class="card-title"><?= $total_buku ?></h5>
                                <p class="mb-0">Koleksi buku perpustakaan</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 animate-card">
                    <a href="index.php?modul=buku" class="card-link">
                        <div class="card text-white bg-success stat-card">
                            <div class="card-header">Buku Tersedia</div>
                            <div class="card-body">
                                <i class="fas fa-check-circle card-icon"></i>
                                <h5 class="card-title"><?= $total_buku_tersedia ?></h5>
                                <p class="mb-0">Buku siap dipinjam</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 animate-card">
                    <a href="index.php?modul=peminjaman" class="card-link">
                        <div class="card text-white bg-warning stat-card">
                            <div class="card-header">Buku Dipinjam</div>
                            <div class="card-body">
                                <i class="fas fa-exchange-alt card-icon"></i>
                                <h5 class="card-title"><?= $total_buku_dipinjam ?></h5>
                                <p class="mb-0">Sedang dipinjam anggota</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 animate-card">
                    <a href="index.php?modul=anggota" class="card-link">
                        <div class="card text-white bg-info stat-card">
                            <div class="card-header">Total Anggota</div>
                            <div class="card-body">
                                <i class="fas fa-users card-icon"></i>
                                <h5 class="card-title"><?= $total_anggota ?></h5>
                                <p class="mb-0">Anggota terdaftar</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.stat-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.boxShadow = '0 15px 30px rgba(0,0,0,0.2)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
        });
    });

    const welcomeSection = document.querySelector('.dashboard-welcome');
    window.addEventListener('scroll', function() {
        const position = welcomeSection.getBoundingClientRect().top;
        const screenPosition = window.innerHeight / 1.3;
        if(position < screenPosition) {
            welcomeSection.style.opacity = '1';
            welcomeSection.style.transform = 'translateY(0)';
        }
    });
});
</script>

<?php include('./view/layout/footer.php'); ?>
