<?php
require_once 'config.php';
require_admin();

// Statistik dashboard
$stats = array();

// Total menu
$query = "SELECT COUNT(*) as total FROM tb_menu WHERE status = 'aktif'";
$result = $conn->query($query);
$stats['total_menu'] = $result->fetch_assoc()['total'];

// Total promo
$query = "SELECT COUNT(*) as total FROM tb_promo WHERE status = 'aktif'";
$result = $conn->query($query);
$stats['total_promo'] = $result->fetch_assoc()['total'];

// Total transaksi hari ini
$query = "SELECT COUNT(*) as total, SUM(total_harga) as total_omzet FROM tb_transaksi WHERE DATE(tanggal) = CURDATE()";
$result = $conn->query($query);
$transaksi_hari_ini = $result->fetch_assoc();
$stats['transaksi_hari_ini'] = $transaksi_hari_ini['total'];
$stats['omzet_hari_ini'] = $transaksi_hari_ini['total_omzet'] ? $transaksi_hari_ini['total_omzet'] : 0;

// Total transaksi bulan ini
$query = "SELECT COUNT(*) as total, SUM(total_harga) as total_omzet FROM tb_transaksi WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())";
$result = $conn->query($query);
$transaksi_bulan_ini = $result->fetch_assoc();
$stats['transaksi_bulan_ini'] = $transaksi_bulan_ini['total'];
$stats['omzet_bulan_ini'] = $transaksi_bulan_ini['total_omzet'] ? $transaksi_bulan_ini['total_omzet'] : 0;

// Transaksi terbaru
$query = "SELECT t.*, u.nama_lengkap FROM tb_transaksi t 
          LEFT JOIN tb_users u ON t.created_by = u.id 
          ORDER BY t.created_at DESC LIMIT 5";
$result_transaksi = $conn->query($query);

// Menu terlaris
$query = "SELECT nama_menu, SUM(jumlah) as total_terjual 
          FROM tb_transaksi 
          GROUP BY nama_menu 
          ORDER BY total_terjual DESC 
          LIMIT 5";
$result_terlaris = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="dashboard-page">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-coffee"></i>
            <h3>Coffee Shop</h3>
        </div>
        <nav class="sidebar-nav">
            <a href="admin_dashboard.php" class="active">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
            <a href="menu_crud.php">
                <i class="fas fa-utensils"></i>
                Kelola Menu
            </a>
            <a href="promo_crud.php">
                <i class="fas fa-tags"></i>
                Kelola Promo
            </a>
            <a href="transaksi_input.php">
                <i class="fas fa-cash-register"></i>
                Input Transaksi
            </a>
            <a href="crud_slides.php">
                <i class="fas fa-cash-register"></i>
                Kelola Slides
            </a>
            <a href="index.php">
                <i class="fas fa-home"></i>
                Lihat Website
            </a>
            <a href="logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="content-header">
            <h1>Dashboard Admin</h1>
            <div class="user-info">
                <i class="fas fa-user-shield"></i>
                <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
            </div>
        </header>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_menu']; ?></h3>
                    <p>Total Menu Aktif</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_promo']; ?></h3>
                    <p>Promo Aktif</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['transaksi_hari_ini']; ?></h3>
                    <p>Transaksi Hari Ini</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo format_rupiah($stats['omzet_hari_ini']); ?></h3>
                    <p>Omzet Hari Ini</p>
                </div>
            </div>
        </div>

        <!-- Charts and Tables -->
        <div class="dashboard-grid">
            <!-- Transaksi Terbaru -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-clock"></i> Transaksi Terbaru</h3>
                    <a href="transaksi_input.php" class="btn-small">Tambah Transaksi</a>
                </div>
                <div class="card-content">
                    <?php if ($result_transaksi->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Menu</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th>Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($transaksi = $result_transaksi->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo format_tanggal($transaksi['tanggal']); ?></td>
                                            <td><?php echo htmlspecialchars($transaksi['nama_menu']); ?></td>
                                            <td><?php echo $transaksi['jumlah']; ?></td>
                                            <td><?php echo format_rupiah($transaksi['total_harga']); ?></td>
                                            <td><?php echo htmlspecialchars($transaksi['nama_lengkap']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="no-data">Belum ada transaksi.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Menu Terlaris -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-star"></i> Menu Terlaris</h3>
                </div>
                <div class="card-content">
                    <?php if ($result_terlaris->num_rows > 0): ?>
                        <div class="menu-terlaris">
                            <?php $no = 1; while ($menu = $result_terlaris->fetch_assoc()): ?>
                                <div class="menu-item">
                                    <div class="menu-rank"><?php echo $no; ?></div>
                                    <div class="menu-info">
                                        <h4><?php echo htmlspecialchars($menu['nama_menu']); ?></h4>
                                        <p><?php echo $menu['total_terjual']; ?> porsi terjual</p>
                                    </div>
                                </div>
                            <?php $no++; endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p class="no-data">Belum ada data penjualan.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Ringkasan Bulanan -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-line"></i> Ringkasan Bulan Ini</h3>
                </div>
                <div class="card-content">
                    <div class="summary-stats">
                        <div class="summary-item">
                            <i class="fas fa-shopping-cart"></i>
                            <div>
                                <h4><?php echo $stats['transaksi_bulan_ini']; ?></h4>
                                <p>Total Transaksi</p>
                            </div>
                        </div>
                        <div class="summary-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <h4><?php echo format_rupiah($stats['omzet_bulan_ini']); ?></h4>
                                <p>Total Omzet</p>
                            </div>
                        </div>
                        <div class="summary-item">
                            <i class="fas fa-calculator"></i>
                            <div>
                                <h4><?php echo $stats['transaksi_bulan_ini'] > 0 ? format_rupiah($stats['omzet_bulan_ini'] / $stats['transaksi_bulan_ini']) : 'Rp 0'; ?></h4>
                                <p>Rata-rata per Transaksi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
                </div>
                <div class="card-content">
                    <div class="quick-actions">
                        <a href="transaksi_input.php" class="quick-action">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Transaksi</span>
                        </a>
                        <a href="menu_crud.php" class="quick-action">
                            <i class="fas fa-utensils"></i>
                            <span>Kelola Menu</span>
                        </a>
                        <a href="promo_crud.php" class="quick-action">
                            <i class="fas fa-tags"></i>
                            <span>Kelola Promo</span>
                        </a>
                        <a href="index.php" class="quick-action">
                            <i class="fas fa-eye"></i>
                            <span>Lihat Website</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>