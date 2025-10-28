<?php
require_once 'config.php';
require_owner();

// Ambil statistik
$query_total_menu = "SELECT COUNT(*) as total FROM tb_menu WHERE status = 'aktif'";
$result_total_menu = $conn->query($query_total_menu);
$total_menu = $result_total_menu->fetch_assoc()['total'];

$query_total_promo = "SELECT COUNT(*) as total FROM tb_promo WHERE status = 'aktif'";
$result_total_promo = $conn->query($query_total_promo);
$total_promo = $result_total_promo->fetch_assoc()['total'];

$query_total_transaksi_hari_ini = "SELECT COUNT(*) as total, SUM(total_harga) as pendapatan FROM tb_transaksi WHERE DATE(tanggal) = CURDATE()";
$result_total_transaksi_hari_ini = $conn->query($query_total_transaksi_hari_ini);
$data_hari_ini = $result_total_transaksi_hari_ini->fetch_assoc();
$total_transaksi_hari_ini = $data_hari_ini['total'] ?? 0;
$pendapatan_hari_ini = $data_hari_ini['pendapatan'] ?? 0;

$query_pendapatan_bulan_ini = "SELECT SUM(total_harga) as pendapatan FROM tb_transaksi WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())";
$result_pendapatan_bulan_ini = $conn->query($query_pendapatan_bulan_ini);
$pendapatan_bulan_ini = $result_pendapatan_bulan_ini->fetch_assoc()['pendapatan'] ?? 0;

// Data untuk grafik 7 hari terakhir
$query_grafik = "SELECT DATE(tanggal) as tanggal, SUM(total_harga) as pendapatan, COUNT(*) as transaksi 
                FROM tb_transaksi 
                WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
                GROUP BY DATE(tanggal) 
                ORDER BY tanggal ASC";
$result_grafik = $conn->query($query_grafik);

$data_grafik = [];
for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $data_grafik[$tanggal] = ['pendapatan' => 0, 'transaksi' => 0];
}

while ($row = $result_grafik->fetch_assoc()) {
    $data_grafik[$row['tanggal']] = [
        'pendapatan' => $row['pendapatan'],
        'transaksi' => $row['transaksi']
    ];
}

// Menu terlaris
$query_menu_terlaris = "SELECT nama_menu, SUM(jumlah) as total_terjual
                        FROM tb_transaksi
                        WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                        GROUP BY nama_menu
                        ORDER BY total_terjual DESC
                        LIMIT 5";

$result_menu_terlaris = $conn->query($query_menu_terlaris);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-coffee"></i> Coffee Shop</h2>
                <p>Dashboard Owner</p>
            </div>
            <nav class="sidebar-nav">
                <a href="#dashboard" class="nav-item active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="rekap_transaksi.php" class="nav-item">
                    <i class="fas fa-chart-line"></i> Rekap Transaksi
                </a>
                <a href="index.php" class="nav-item">
                    <i class="fas fa-home"></i> Kembali ke Website
                </a>
                <a href="logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="content-header">
                <h1>Dashboard Owner</h1>
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_menu; ?></h3>
                        <p>Total Menu Aktif</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-percent"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_promo; ?></h3>
                        <p>Promo Aktif</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_transaksi_hari_ini; ?></h3>
                        <p>Transaksi Hari Ini</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo format_rupiah($pendapatan_hari_ini); ?></h3>
                        <p>Pendapatan Hari Ini</p>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Grafik Pendapatan 7 Hari Terakhir</h2>
                </div>
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Menu Terlaris -->
                <div class="content-section">
                    <div class="section-header">
                        <h2>Menu Terlaris (30 Hari Terakhir)</h2>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Menu</th>
                                    <th>Total Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result_menu_terlaris->num_rows > 0): ?>
                                    <?php $no = 1; while ($menu = $result_menu_terlaris->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo htmlspecialchars($menu['nama_menu']); ?></td>
                                            <td><?php echo $menu['total_terjual']; ?> porsi</td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Summary -->
                <div class="content-section">
                    <div class="section-header">
                        <h2>Ringkasan Pendapatan</h2>
                    </div>
                    <div class="summary-cards">
                        <div class="summary-card">
                            <h4>Pendapatan Bulan Ini</h4>
                            <p class="amount"><?php echo format_rupiah($pendapatan_bulan_ini); ?></p>
                        </div>
                        <div class="summary-card">
                            <h4>Rata-rata Harian</h4>
                            <p class="amount"><?php echo format_rupiah($pendapatan_bulan_ini / date('j')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart untuk pendapatan 7 hari terakhir
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const chartData = <?php echo json_encode($data_grafik); ?>;
        
        const labels = Object.keys(chartData).map(date => {
            const d = new Date(date);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        });
        
        const pendapatanData = Object.values(chartData).map(item => item.pendapatan);
        const transaksiData = Object.values(chartData).map(item => item.transaksi);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: pendapatanData,
                    borderColor: '#8B4513',
                    backgroundColor: 'rgba(139, 69, 19, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                }, {
                    label: 'Jumlah Transaksi',
                    data: transaksiData,
                    borderColor: '#D2691E',
                    backgroundColor: 'rgba(210, 105, 30, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Tanggal'
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Pendapatan (Rp)'
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Jumlah Transaksi'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (context.datasetIndex === 0) {
                                    return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                                } else {
                                    return 'Transaksi: ' + context.parsed.y;
                                }
                            }
                        }
                    }
                }
            }
        });

        // Navigation
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (this.getAttribute('href').startsWith('#')) {
                    e.preventDefault();
                }
                document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>