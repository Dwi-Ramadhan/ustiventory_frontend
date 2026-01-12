<?php
include "config.php";


/* =========================
INDEX PUBLIK (TANPA LOGIN)
========================= */

$page     = max(1, (int)($_GET['page'] ?? 1));
$search   = $_GET['search'] ?? '';
$kategori = $_GET['kategori'] ?? '';

/* =========================
   URL API BARANG
========================= */
$query = http_build_query(array_filter([
    'page'     => $page,
    'search'   => $search,
    'kategori' => $kategori
]));

$URL = $BASE_API_URL . "barang/?$query";

/* =========================
   AMBIL BARANG
========================= */
$barang = [];
$response = @file_get_contents($URL);

if ($response !== false) {
    $data = json_decode($response, true);
    $barang = $data['results'] ?? [];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>USTInventory</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="theme-color" content="#0d6efd">

    <link rel="manifest" href="/ustiventory/public/manifest.json">
    <link rel="icon" type="image/png" href="assets/logo192.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --usti-blue: #0B5ED7;
            --usti-dark-blue: #0A4DB6;
            --usti-gold: #FFD700;
            --usti-light-gold: #FFF3CD;
            --usti-bg: #F8F9FA;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--usti-bg);
        }

        /* Custom Button Styles */
        .btn-usti {
            background-color: var(--usti-gold);
            color: #000;
            border: none;
            font-weight: 600;
        }

        .btn-usti:hover {
            background-color: #E6C200;
            color: #000;
        }

        .btn-usti-outline {
            background-color: transparent;
            border: 2px solid var(--usti-gold);
            color: #000;
        }

        .btn-usti-outline:hover {
            background-color: var(--usti-gold);
            color: #000;
        }

        /* Navbar Custom */
        .navbar-custom {
            background: linear-gradient(135deg, var(--usti-blue) 0%, var(--usti-dark-blue) 100%);
            box-shadow: 0 4px 12px rgba(11, 94, 215, 0.15);
        }

        /* Card Styles */
        .card-usti {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            border-top: 4px solid var(--usti-gold);
        }

        .card-usti:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .card-usti img {
            height: 160px;
            object-fit: contain;
            padding: 15px;
            background: white;
        }

        /* Badge */
        .badge-usti {
            background-color: var(--usti-light-gold);
            color: #856404;
            font-weight: 500;
        }

        /* Search Box */
        .search-box {
            border-radius: 50px;
            border: 2px solid var(--usti-gold);
            padding-left: 45px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%230B5ED7' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: 15px center;
            background-size: 20px;
        }

        .search-box:focus {
            border-color: var(--usti-blue);
            box-shadow: 0 0 0 0.25rem rgba(11, 94, 215, 0.25);
        }

        /* Footer */
        .footer-custom {
            background: linear-gradient(135deg, var(--usti-dark-blue) 0%, var(--usti-blue) 100%);
            color: white;
        }

        /* Stock Indicator */
        .stock-available {
            color: #198754;
            font-weight: 600;
        }

        .stock-low {
            color: #fd7e14;
            font-weight: 600;
        }

        .stock-out {
            color: #dc3545;
            font-weight: 600;
        }

        /* Realtime Notification */
        .realtime-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: none;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Loading animation */
        .loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #0B5ED7;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <!-- Realtime Notification -->
    <div id="realtimeNotification" class="realtime-notification alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-sync-alt me-2"></i>
        <span id="notificationText">Data berhasil diperbarui</span>
        <button type="button" class="btn-close" onclick="hideNotification()"></button>
    </div>

    <!-- Loading Indicator -->
    <div id="loadingIndicator" class="position-fixed top-50 start-50 translate-middle" style="display: none; z-index: 9999;">
        <div class="loading-spinner"></div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-custom navbar-expand-lg px-4 py-3" style="position: sticky; top: 0; z-index: 1000;">
        <div class="container-fluid">
            <!-- Logo and Brand -->
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white py-2 rounded-3" style="box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <img src="/assets/logo-usti.png"
                        alt="Logo USTI"
                        style="height: 70px; width: auto;">
                </div>
                <div class="text-white">
                    <h1 class="h2 mb-2 fw-bold tracking-wide">USTIventory</h1>
                    <p class="mb-0 small opacity-90">
                        <i class="fas fa-boxes me-1"></i> Sistem Peminjaman Barang
                    </p>
                </div>
            </div>

            <!-- Navigation Items -->
            <div class="d-flex align-items-center gap-3">
                <a href="<?= "keranjang.php" ?>">
                <button class="btn btn-usti d-flex align-items-center gap-2">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="d-none d-md-inline">Keranjang</span>
                    <span class="badge bg-dark rounded-pill" id="cart-count">0</span>
                </button>
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="py-5" style="background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'); background-size: cover;">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-5 fw-bold mb-3" style="color: var(--usti-blue);">
                        <i class="fas fa-boxes me-3"></i>SISTEM PEMINJAMAN BARANG
                    </h1>
                    <p class="lead mb-4 text-muted">
                        Fasilitas peminjaman barang untuk kebutuhan akademik dan non-akademik
                        bagi seluruh civitas akademika USTI Pekanbaru
                    </p>

                    <!-- Search Box -->
                    <form method="GET" class="mt-4">
                        <div class="position-relative mx-auto" style="max-width: 600px;">
                            <input type="text"
                                name="search"
                                value="<?= htmlspecialchars($search) ?>"
                                placeholder="Cari barang (nama, kategori, atau kode barang)..."
                                class="form-control form-control-lg search-box">
                            <div class="mt-3">
                                <button type="submit" class="btn btn-usti px-4">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                                <?php if ($search): ?>
                                    <a href="?" class="btn btn-outline-secondary ms-2">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <div class="container px-10 py-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 fw-bold" style="color: var(--usti-blue);">
                    <i class="fas fa-th-list me-2"></i>Daftar Barang Tersedia
                </h2>
            </div>
        </div>

        <!-- Barang Grid -->
        <?php if (empty($barang)): ?>
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x mb-3" style="color: #6c757d;"></i>
                <h4 class="text-muted">Tidak ada barang ditemukan</h4>
                <p class="text-muted">Coba gunakan kata kunci pencarian yang berbeda</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($barang as $b): ?>
                    <?php
                    $kode    = $b['kode'];
                    $jumlah  = (int)$b['jumlah'];
                    $isAvailable = true;

                    // Determine stock status
                    $stock_class = 'stock-available';
                    $stock_text = 'Tersedia';
                    if ($jumlah == 0) {
                        $isAvailable = false;;
                        $stock_class = 'stock-out';
                        $stock_text = 'Barang Tidak Tersedia';
                    }
                    ?>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3" id="barang-<?= htmlspecialchars($kode) ?>">
                        <div class="card card-usti h-100 shadow-sm">
                            <!-- Badge -->
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge badge-usti rounded-pill px-3 py-2">
                                    <i class="fas fa-tag me-1"></i><?= htmlspecialchars($b['kategori'] ?? 'Umum') ?>
                                </span>
                            </div>

                            <!-- Gambar Barang -->
                            <div class="text-center p-3 bg-light">
                                <?php if (!empty($b['gambar'])): ?>
                                    <img src="<?= htmlspecialchars($b['gambar']) ?>"
                                        class="img-fluid rounded"
                                        alt="<?= htmlspecialchars($b['nama']) ?>"
                                        onerror="this.src='https://via.placeholder.com/300x200/0B5ED7/FFFFFF?text=USTI'">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x200/0B5ED7/FFFFFF?text=USTI"
                                        class="img-fluid rounded"
                                        alt="No Image">
                                <?php endif; ?>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold" style="color: var(--usti-blue);">
                                    <?= htmlspecialchars($b['nama']) ?>
                                </h5>

                                <p class="card-text small text-muted mb-2">
                                    <i class="fas fa-barcode me-1"></i>Kode: <?= htmlspecialchars($kode) ?>
                                </p>

                                <?php if (!empty($b['deskripsi'])): ?>
                                    <p class="card-text small mb-3">
                                        <?= htmlspecialchars($b['deskripsi']) ?>
                                    </p>
                                <?php endif; ?>

                                <!-- Stock Information -->
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <span class="d-block <?= $isAvailable ? 'stock-available' : 'stock-out' ?>" id="status-<?= htmlspecialchars($kode) ?>">
                                                <i class="fas fa-cubes me-1"></i><?= $isAvailable ? "Tersedia" : "Barang Tidak Tersedia" ?>
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            <div class="h5 mb-0 fw-bold" style="color: var(--usti-blue);" id="sisa-<?= htmlspecialchars($kode) ?>">
                                                <?= $isAvailable ? $jumlah : null ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-grid gap-2">
                                        <?php if ($isAvailable): ?>
                                            <button class="btn btn-primary tambah-keranjang d-flex align-items-center justify-content-center gap-2" data-kode="<?= htmlspecialchars($kode) ?>" data-nama="<?= htmlspecialchars($b['nama']) ?>">
                                                <i class="fas fa-cart-plus"></i>
                                                Tambah ke Keranjang
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-secondary disabled d-flex align-items-center justify-content-center gap-2">
                                                <i class="fas fa-times-circle"></i>
                                                Stok Habis
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

    <!-- FOOTER -->
    <footer class="footer-custom px-7 py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-white p-2 rounded">
                            <img src="/assets/logo-usti.png"
                                alt="Logo USTI"
                                style="height: 50px; width: auto;">
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">USTIventory</h5>
                            <small>Sistem Peminjaman Barang</small>
                        </div>
                    </div>
                    <p class="small opacity-75">
                        Sistem informasi peminjaman barang terpadu untuk mendukung
                        kegiatan akademik dan non-akademik di lingkungan Universitas
                        Sains dan Teknologi Indonesia.
                    </p>
                </div>

                <div class="col-lg-4 mb-4">
                    <h6 class="fw-bold mb-3">Kontak Kami</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Purwodadi, Pekanbaru, Riau
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            (0761) 12345
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            inventory@usti.ac.id
                        </li>
                    </ul>
                </div>

                <div class="col-lg-4 mb-4">
                    <h6 class="fw-bold mb-3">Jam Operasional</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2">
                            <i class="fas fa-clock me-2"></i>
                            Senin - Kamis: 08:00 - 16:00
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock me-2"></i>
                            Jumat: 08:00 - 11:30, 13:00 - 16:00
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock me-2"></i>
                            Sabtu: 08:00 - 12:00
                        </li>
                    </ul>

                </div>
            </div>

            <hr class="my-4 opacity-25">

            <div class="text-center small opacity-75">
                <p class="mb-0">
                    &copy; <?= date('Y') ?> Universitas Sains dan Teknologi Indonesia.
                    Hak cipta dilindungi.
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('realtimeNotification');
            const notificationText = document.getElementById('notificationText');

            notification.className = `realtime-notification alert alert-${type} alert-dismissible fade show`;
            notificationText.textContent = message;
            notification.style.display = 'block';

            // Auto hide after 3 seconds
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        function hideNotification() {
            const notification = document.getElementById('realtimeNotification');
            notification.style.display = 'none';
        }

        function showLoading() {
            document.getElementById('loadingIndicator').style.display = 'block';
        }

        function hideLoading() {
            document.getElementById('loadingIndicator').style.display = 'none';
        }


        const CART_KEY = 'usti_cart';

        /* Ambil keranjang */
        function getCart() {
            return JSON.parse(localStorage.getItem(CART_KEY)) || [];
        }

        /* Simpan keranjang */
        function saveCart(cart) {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
            updateCartBadge();
        }

        /* Update badge */
        function updateCartBadge() {
            const cart = getCart();
            const total = cart.reduce((sum, i) => sum + i.qty, 0);
            document.getElementById('cart-count').textContent = total;
        }


        /* Tambah ke keranjang */
        document.addEventListener('click', function(e) {
            const add_cart_btn = e.target.closest('.tambah-keranjang');
            if (add_cart_btn){
                const kode = add_cart_btn.dataset.kode;
                const nama = add_cart_btn.dataset.nama;
                let cart = getCart();
                const item = cart.find(i => i.kode === kode);
                
                if (item) {
                    item.qty++;
                } else {
                    cart.push({
                        kode,
                        qty: 1
                    });
                }
                alert(`"${nama}" telah ditambahkan ke keranjang!`);
                saveCart(cart);
            }
        });

        /* Init */
        document.addEventListener('DOMContentLoaded', updateCartBadge);

        if ("serviceWorker" in navigator) {
            navigator.serviceWorker.register("/sw.js")
                .then(reg => console.log("Service Worker Registered"))
                .catch(err => console.log("SW Failed", err));
        }
    </script>

</body>

</html>