<?php
require_once 'config.php';
require_owner();

// Filter tanggal
$tanggal_mulai = isset($_GET['tanggal_mulai']) ? $_GET['tanggal_mulai'] : date('Y-m-01');
$tanggal_selesai = isset($_GET['tanggal_selesai']) ? $_GET['tanggal_selesai'] : date('Y-m-d');

// Query untuk rekap transaksi
$query_rekap = "SELECT 
                    DATE(created_at) as tanggal,
                    COUNT(*) as total_transaksi,
                    SUM(total_harga) as total_pendapatan,
                    AVG(total_harga) as rata_rata_transaksi
                FROM tb_transaksi 
                WHERE DATE(created_at) BETWEEN ? AND ?
                GROUP BY DATE(created_at)
                ORDER BY tanggal DESC";

$stmt = $conn->prepare($query_rekap);
$stmt->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
$stmt->execute();
$result_rekap = $stmt->get_result();

// Query untuk detail transaksi
$query_detail = "SELECT 
                    id,
                    nama_menu,
                    jumlah,
                    harga_satuan,
                    total_harga,
                    catatan,
                    created_by,
                    created_at
                FROM tb_transaksi 
                WHERE DATE(created_at) BETWEEN ? AND ?
                ORDER BY created_at DESC";

$stmt_detail = $conn->prepare($query_detail);
$stmt_detail->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
$stmt_detail->execute();
$result_detail = $stmt_detail->get_result();

// Hitung total keseluruhan
$query_total = "SELECT 
                    COUNT(*) as total_transaksi,
                    SUM(total_harga) as total_pendapatan
                FROM tb_transaksi 
                WHERE DATE(created_at) BETWEEN ? AND ?";

$stmt_total = $conn->prepare($query_total);
$stmt_total->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$data_total = $result_total->fetch_assoc();

// Data untuk export
$rekap_data = [];
while ($row = $result_rekap->fetch_assoc()) {
    $rekap_data[] = $row;
}
$result_rekap->data_seek(0); // Reset pointer
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Transaksi - Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .filter-form {
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        
        .filter-group input,
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .btn-filter {
            background: #8B4513;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-filter:hover {
            background: #A0522D;
        }
        
        .btn-export {
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-export:hover {
            background: #218838;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .summary-card h3 {
            color: #8B4513;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .summary-card p {
            color: #666;
            margin: 0;
        }
        
        .tabs {
            display: flex;
            background: white;
            border-radius: 10px 10px 0 0;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tab-button {
            flex: 1;
            padding: 15px 20px;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .tab-button.active {
            background: #8B4513;
            color: white;
        }
        
        .tab-content {
            display: none;
            background: white;
            padding: 20px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tab-content.active {
            display: block;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-selesai {
            background: #d4edda;
            color: #155724;
        }
        
        .status-dibatalkan {
            background: #f8d7da;
            color: #721c24;
        }
        
        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-group {
                width: 100%;
            }
        }
    </style>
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
                <a href="dashboard_owner.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="rekap_transaksi.php" class="nav-item active">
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
                <h1>Rekap Transaksi</h1>
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <h3>Filter Periode</h3>
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo $tanggal_mulai; ?>">
                    </div>
                    <div class="filter-group">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?php echo $tanggal_selesai; ?>">
                    </div>
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="export_rekap.php?tanggal_mulai=<?php echo $tanggal_mulai; ?>&tanggal_selesai=<?php echo $tanggal_selesai; ?>" class="btn-export">
                        <i class="fas fa-download"></i> Export Excel
                    </a>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="summary-grid">
                <div class="summary-card">
                    <h3><?php echo $data_total['total_transaksi']; ?></h3>
                    <p>Total Transaksi</p>
                </div>
                <div class="summary-card">
                    <h3><?php echo format_rupiah($data_total['total_pendapatan']); ?></h3>
                    <p>Total Pendapatan</p>
                </div>
                <div class="summary-card">
                    <h3><?php echo $data_total['total_transaksi'] > 0 ? format_rupiah($data_total['total_pendapatan'] / $data_total['total_transaksi']) : 'Rp 0'; ?></h3>
                    <p>Rata-rata per Transaksi</p>
                </div>
                <div class="summary-card">
                    <h3><?php echo date('d', strtotime($tanggal_selesai)) - date('d', strtotime($tanggal_mulai)) + 1; ?></h3>
                    <p>Periode (Hari)</p>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-button active" onclick="showTab('rekap-harian')">
                    <i class="fas fa-calendar-day"></i> Rekap Harian
                </button>
                <button class="tab-button" onclick="showTab('detail-transaksi')">
                    <i class="fas fa-list"></i> Detail Transaksi
                </button>
            </div>

            <!-- Rekap Harian Tab -->
            <div id="rekap-harian" class="tab-content active">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Total Transaksi</th>
                                <th>Total Pendapatan</th>
                                <th>Rata-rata per Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result_rekap->num_rows > 0): ?>
                                <?php $no = 1; while ($rekap = $result_rekap->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($rekap['tanggal'])); ?></td>
                                        <td><?php echo $rekap['total_transaksi']; ?> transaksi</td>
                                        <td><?php echo format_rupiah($rekap['total_pendapatan']); ?></td>
                                        <td><?php echo format_rupiah($rekap['rata_rata_transaksi']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data dalam periode yang dipilih</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Detail Transaksi Tab -->
            <div id="detail-transaksi" class="tab-content">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Menu</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total</th>
                                <th>Catatan</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result_detail->num_rows > 0): ?>
                                <?php $no = 1; while ($detail = $result_detail->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($detail['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($detail['nama_menu']); ?></td>
                                        <td><?php echo $detail['jumlah']; ?></td>
                                        <td><?php echo format_rupiah($detail['harga_satuan']); ?></td>
                                        <td><?php echo format_rupiah($detail['total_harga']); ?></td>
                                        <td><?php echo htmlspecialchars($detail['catatan'] ?? '-'); ?></td>
                                        <td>User ID: <?php echo $detail['created_by']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data dalam periode yang dipilih</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab button
            event.target.classList.add('active');
        }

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

        // Auto-submit form when dates change
        document.getElementById('tanggal_mulai').addEventListener('change', function() {
            if (document.getElementById('tanggal_selesai').value) {
                this.form.submit();
            }
        });

        document.getElementById('tanggal_selesai').addEventListener('change', function() {
            if (document.getElementById('tanggal_mulai').value) {
                this.form.submit();
            }
        });
    </script>
</body>
</html>