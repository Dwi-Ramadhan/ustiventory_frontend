<?php
$BASE_URL = "/USTIVENTORY/admin/";
$load = $_GET['load'] ?? '';
session_start();

/* CEK LOGIN */
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

$token = $_SESSION['token'];
$pesan = '';

// Cek jika request AJAX untuk realtime
$isAjaxRealtime = isset($_GET['ajax_realtime']) && $_GET['ajax_realtime'] == 1;

/* ======================
   NOTIFIKASI SIDEBAR
====================== */

// Pengajuan menunggu
$ch = curl_init("https://ustiventory.dwirr.com/api/pengajuan/?status=menunggu");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
]);
$res = curl_exec($ch);
curl_close($ch);
$pengajuan_baru = json_decode($res, true);
$total_pengajuan = $pengajuan_baru['count'] ?? 0;

// Pinjaman dipinjam
$ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/?status=dipinjam");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
]);
$res = curl_exec($ch);
curl_close($ch);
$pinjaman_aktif = json_decode($res, true);
$total_pinjaman = $pinjaman_aktif['count'] ?? 0;

/* AMBIL PENGAJUAN DISETUJUI */
$ch = curl_init("https://ustiventory.dwirr.com/api/pengajuan/?status=disetujui");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$response = curl_exec($ch);
curl_close($ch);

$pengajuan_data = json_decode($response, true);
$dipinjam = [];

/* HITUNG TOTAL DIPINJAM PER BARANG */
if (!empty($pengajuan_data['results'])) {
    foreach ($pengajuan_data['results'] as $p) {
        foreach ($p['barang_diajukan'] as $b) {
            $kode = $b['barang'];
            $qty  = (int)$b['jumlah_pinjam'];

            if (!isset($dipinjam[$kode])) {
                $dipinjam[$kode] = 0;
            }
            $dipinjam[$kode] += $qty;
        }
    }
}

/* PROSES HAPUS BARANG */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['hapus_kode'])) {
    $kode = trim($_POST['hapus_kode']);

    $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "DELETE",
        CURLOPT_HTTPHEADER => [
            "Authorization: Token $token"
        ]
    ]);

    curl_exec($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http === 204) {
    echo "<script>
        window.location = 'dashboard.php?msg=deleted';
    </script>";
    exit;
} else {
    $pesan = "❌ Gagal menghapus barang ($kode)";
}

}

/* PARAMETER LIST */
$page     = max(1, (int)($_GET['page'] ?? 1));
$search   = $_GET['search'] ?? '';
$kategori = $_GET['kategori'] ?? '';

$query = http_build_query(array_filter([
    'page'     => $page,
    'search'   => $search,
    'kategori' => $kategori
]));

$url = "https://ustiventory.dwirr.com/api/barang/?$query";

/* REQUEST API */
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$response = curl_exec($ch);
curl_close($ch);

$data   = json_decode($response, true);
$barang = $data['results'] ?? [];

// Jika request AJAX realtime, kembalikan hanya data JSON
if ($isAjaxRealtime) {
    header('Content-Type: application/json');
    
    // Hitung notifikasi
    $notifikasi = [
        'pengajuan' => $total_pengajuan,
        'pinjaman' => $total_pinjaman,
        'total_barang' => count($barang)
    ];
    
    // Hitung statistik barang
    $statistik = [
        'total' => count($barang),
        'dipinjam' => array_sum($dipinjam),
        'tersedia' => 0
    ];
    
    foreach ($barang as $b) {
        $kode = $b['kode'];
        $jumlah = (int)$b['jumlah'];
        $dipakai = $dipinjam[$kode] ?? 0;
        $statistik['tersedia'] += ($jumlah - $dipakai);
    }
    
    echo json_encode([
        'success' => true,
        'notifikasi' => $notifikasi,
        'statistik' => $statistik,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// Cek jika request partial untuk tabel
$isPartial = isset($_GET['partial']) && $_GET['partial'] == 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin USTiventory - Daftar Barang</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
            transition: all 0.3s;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        .navbar-custom {
            background: linear-gradient(90deg, #0d6efd 0%, #0b5ed7 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .card-custom {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s;
        }
        .card-custom:hover {
            transform: translateY(-2px);
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 20px;
        }
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .sidebar-link {
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-radius: 8px;
            margin: 4px 10px;
            transition: all 0.3s;
        }
        .sidebar-link:hover {
            background-color: #334155;
            color: white;
            transform: translateX(5px);
        }
        .sidebar-link.active {
            background-color: #0d6efd;
            color: white;
        }
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e9ecef;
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
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Blink effect for notifications */
        .blink-badge {
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .main-content.active {
                margin-left: 250px;
            }
        }
    </style>
</head>
<body>
    <!-- Realtime Notification -->
    <div id="realtimeNotification" class="realtime-notification alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-sync-alt me-2"></i>
        <span id="notificationText">Dashboard diperbarui</span>
        <button type="button" class="btn-close" onclick="hideNotification()"></button>
    </div>
    
    <!-- Loading Indicator -->
    <div id="loadingIndicator" class="position-fixed top-50 start-50 translate-middle" style="display: none; z-index: 9999;">
        <div class="loading-spinner"></div>
    </div>

<?php if (!$isPartial): ?>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column">
        <div class="p-4">
            <h3 class="text-white mb-0">USTiventory</h3>
            <small class="text-muted">Admin Panel</small>
        </div>
        
        <div class="flex-grow-1">
            <a href="dashboard.php" class="sidebar-link <?= empty($load) ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
           <a href="dashboard.php?load=barang_tambah_content.php" class="sidebar-link <?= ($load == 'barang_tambah_content.php') ? 'active' : '' ?>">
               <i class="fas fa-plus-circle me-2"></i>Tambah Barang
            </a>
            <a href="dashboard.php?load=daftar_pengajuan_content.php" class="sidebar-link <?= ($load == 'daftar_pengajuan_content.php') ? 'active' : '' ?>">
                <i class="fas fa-clipboard-list me-2"></i>Pengajuan
                <?php if($total_pengajuan > 0): ?>
                    <span id="badge-pengajuan" class="badge bg-danger ms-2 blink-badge">
                        <?= $total_pengajuan ?>
                    </span>
                <?php else: ?>
                    <span id="badge-pengajuan" class="badge bg-danger ms-2" style="display: none;">0</span>
                <?php endif; ?>
            </a>
            
            <a href="dashboard.php?load=daftar_pinjaman_content.php" class="sidebar-link <?= ($load == 'daftar_pinjaman_content.php') ? 'active' : '' ?>">
                <i class="fas fa-hand-holding me-2"></i>Daftar Pinjaman
                <?php if($total_pinjaman > 0): ?>
                    <span id="badge-pinjaman" class="badge bg-warning ms-2 blink-badge">
                        <?= $total_pinjaman ?>
                    </span>
                <?php else: ?>
                    <span id="badge-pinjaman" class="badge bg-warning ms-2" style="display: none;">0</span>
                <?php endif; ?>
            </a>
        </div>
        
        <div class="p-3 border-top border-gray-700">
            <a href="logout.php" class="sidebar-link text-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar navbar-custom navbar-expand-lg px-4 py-3 mb-4 rounded-3"
     style="position: sticky; top: 0; z-index: 1000;">
    <div class="container-fluid">

        <!-- LEFT: Sidebar toggle + Logo + Brand -->
        <div class="d-flex align-items-center gap-3">

            <!-- Sidebar toggle (mobile) -->
            <button class="btn btn-light d-md-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Logo -->
            <div class="bg-white p-2 rounded-3"
                 style="box-shadow: 0 4px 6px rgba(0,0,0,0.15);">
                <img src="/ustiventory/uploads/logo-usti.png"
                     alt="Logo USTI"
                     style="height: 60px; width: auto;">
            </div>

            <!-- Brand text -->
            <div class="text-white">
                <h1 class="h5 mb-0 fw-bold">Universitas Sains dan Teknologi Indonesia</h1>
                <small class="opacity-75">
                    <i class="fas fa-map-marker-alt me-1"></i>Pekanbaru, Riau
                </small>
            </div>

        </div>

        <!-- RIGHT: Status + Actions -->
        <div class="d-flex align-items-center gap-2 flex-wrap">

            <!-- Auto refresh info -->
            <div class="text-white text-end d-none d-md-block me-3">
                <small class="d-block">
                    <i class="fas fa-sync-alt me-1"></i>Auto-refresh 15 detik
                </small>
                <small>
                    Terakhir update:
                    <span id="last-update"><?= date('H:i:s') ?></span>
                </small>
            </div>

            <!-- Dashboard -->
            <a href="dashboard.php" class="btn btn-light btn-sm">
                <i class="fas fa-home me-1"></i>
                <span class="d-none d-md-inline">Dashboard</span>
            </a>

        </div>

    </div>
</nav>


<?php endif; // End of !$isPartial ?>

        <!-- Content -->
        <div class="container-fluid" id="page-content">
            <?php
            if ($load && !$isPartial) {
                include $load;
                exit;
            }
            ?>

            <!-- Alert Message -->
            <?php if ($pesan): ?>
                <?php if(isset($_GET['msg']) && $_GET['msg']=="deleted"): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        ✔️ Barang berhasil dihapus
                        <button class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($pesan) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

           
                    <?php if (!$isPartial): ?>
<div class="card card-custom mb-3 shadow-sm"
     style="position: sticky; top: 90px; z-index: 999;">
     
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

        <!-- SEARCH -->
        <form method="GET" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="load" value="<?= htmlspecialchars($load) ?>">

            <input type="text"
                   name="search"
                   class="form-control"
                   style="width:260px"
                   placeholder="Cari nama / kode barang"
                   value="<?= htmlspecialchars($search) ?>">

            <button class="btn btn-primary">
                <i class="fas fa-search"></i>
            </button>
        </form>

        <!-- INFO BARANG -->
        <div class="d-flex gap-3 flex-wrap align-items-center">

            <span class="fw-bold">
                Total:
                <span class="badge bg-dark">
                    <?= $data['count'] ?? 0 ?>
                </span>
            </span>

            

        </div>

    </div>
</div>
<?php endif; ?>

           
                                   
                    <!-- Table Container -->
                    <div id="table-barang-container">
                        <?php include 'partial_table_barang.php'; ?>
                    </div>
                </div>
               
                    
                
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.main-content').classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const sidebarToggle = document.getElementById('sidebarToggle');
            
            if (window.innerWidth <= 768 && 
                sidebar.classList.contains('active') && 
                !sidebar.contains(event.target) && 
                !sidebarToggle.contains(event.target)) {
                sidebar.classList.remove('active');
                mainContent.classList.remove('active');
            }
        });
    </script>
    
    <script>
    // Realtime functionality for dashboard
    let lastUpdateTime = Date.now();
    let isUpdating = false;
    let updateInterval;
    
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
    
    // Update notification badges and stats
    async function updateDashboardStats() {
        try {
            const response = await fetch(`dashboard.php?ajax_realtime=1&_t=${Date.now()}`, {
                headers: {
                    'Cache-Control': 'no-cache',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const result = await response.json();
            
            if (!result.success) throw new Error('API returned error');
            
            // Update notification badges
            const pengajuanBadge = document.getElementById('badge-pengajuan');
            const pinjamanBadge = document.getElementById('badge-pinjaman');
            
            if (pengajuanBadge) {
                const pengajuanCount = result.notifikasi.pengajuan;
                if (pengajuanCount > 0) {
                    pengajuanBadge.textContent = pengajuanCount;
                    pengajuanBadge.style.display = 'inline-block';
                    pengajuanBadge.classList.add('blink-badge');
                } else {
                    pengajuanBadge.style.display = 'none';
                    pengajuanBadge.classList.remove('blink-badge');
                }
            }
            
            if (pinjamanBadge) {
                const pinjamanCount = result.notifikasi.pinjaman;
                if (pinjamanCount > 0) {
                    pinjamanBadge.textContent = pinjamanCount;
                    pinjamanBadge.style.display = 'inline-block';
                    pinjamanBadge.classList.add('blink-badge');
                } else {
                    pinjamanBadge.style.display = 'none';
                    pinjamanBadge.classList.remove('blink-badge');
                }
            }
            
            // Update stats cards
            document.getElementById('stat-total-barang').textContent = result.statistik.total;
            document.getElementById('stat-dipinjam').textContent = result.statistik.dipinjam;
            document.getElementById('stat-pengajuan').textContent = result.notifikasi.pengajuan;
            document.getElementById('stat-pinjaman').textContent = result.notifikasi.pinjaman;
            
            // Update last update time
            document.getElementById('last-update').textContent = new Date().toLocaleTimeString();
            
        } catch (error) {
            console.error('Error updating dashboard stats:', error);
        }
    }
    
    // Update table barang
    async function updateTableBarang() {
        if (isUpdating) return;
        
        isUpdating = true;
        
        try {
            const params = new URLSearchParams(window.location.search);
            
            const response = await fetch(`dashboard.php?${params.toString()}&partial=1&_t=${Date.now()}`, {
                headers: {
                    'Cache-Control': 'no-cache',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const html = await response.text();
            
            // Update table container
            document.getElementById('table-barang-container').innerHTML = html;
            
            // Update total count
            const cardElements = document.querySelectorAll('#table-barang-container [id^="barang-"]');
            const totalBarang = cardElements.length;
            
            // Update stats
            await updateDashboardStats();
            
            // Show notification if there was a change
            const currentTime = Date.now();
            if (currentTime - lastUpdateTime > 5000) {
                showNotification('Dashboard berhasil diperbarui', 'success');
                lastUpdateTime = currentTime;
            }
            
        } catch (error) {
            console.error('Error updating table:', error);
            showNotification('Gagal memperbarui data', 'danger');
        } finally {
            isUpdating = false;
        }
    }
    
    // Force refresh table
    function forceRefreshTable() {
        showLoading();
        updateTableBarang().finally(() => {
            hideLoading();
        });
    }
    
    // Force refresh entire dashboard
    function forceRefreshDashboard() {
        showLoading();
        Promise.all([
            updateDashboardStats(),
            updateTableBarang()
        ]).finally(() => {
            hideLoading();
        });
    }
    
    // Initialize realtime updates
    function startRealtimeUpdates() {
        // Update stats immediately
        updateDashboardStats();
        
        // Update table immediately (with delay)
        setTimeout(updateTableBarang, 2000);
        
        // Then update stats every 10 seconds
        setInterval(updateDashboardStats, 10000);
        
        // Update table every 15 seconds
        setInterval(updateTableBarang, 15000);
        
        // Also update when page becomes visible again
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                setTimeout(() => {
                    updateDashboardStats();
                    updateTableBarang();
                }, 1000);
            }
        });
    }
    
    // Start realtime updates when page loads
    window.addEventListener('load', startRealtimeUpdates);
    
    // Stop updates when leaving page
    window.addEventListener('beforeunload', function() {
        if (updateInterval) {
            clearInterval(updateInterval);
        }
    });
    
    // Function to load page (for delete confirmation)
    function loadPage(page) {
        fetch(page)
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const content = doc.querySelector('#page-content');
                
                if (content) {
                    document.getElementById('page-content').innerHTML = content.innerHTML;
                    // Restart realtime updates after page load
                    startRealtimeUpdates();
                } else {
                    alert("Format halaman tidak cocok");
                }
            })
            .catch(() => {
                alert('Gagal memuat halaman');
            });
    }
    
    // Function to delete barang
    function hapusBarang(kode) {
        if (!confirm("Yakin hapus barang ini?")) return;
        
        fetch("hapus_barang.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "kode=" + encodeURIComponent(kode)
        })
        .then(res => res.text())
        .then(res => {
            if (res.trim() === "OK") {
                showNotification('Barang berhasil dihapus', 'success');
                // Refresh table after deletion
                setTimeout(updateTableBarang, 1000);
            } else {
                showNotification('Gagal menghapus barang', 'danger');
            }
        })
        .catch(() => showNotification('Server error', 'danger'));
    }
    </script>
</body>
</html>