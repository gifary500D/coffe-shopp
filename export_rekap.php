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

// Set headers untuk download Excel
$filename = "Rekap_Transaksi_" . str_replace('-', '', $tanggal_mulai) . "_" . str_replace('-', '', $tanggal_selesai) . ".xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Output Excel content
echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Rekap Transaksi Coffee Shop</title>";
echo "</head>";
echo "<body>";

// Header informasi
echo "<h2>REKAP TRANSAKSI COFFEE SHOP</h2>";
echo "<p>Periode: " . date('d/m/Y', strtotime($tanggal_mulai)) . " - " . date('d/m/Y', strtotime($tanggal_selesai)) . "</p>";
echo "<p>Dicetak pada: " . date('d/m/Y H:i:s') . "</p>";
echo "<br>";

// Tabel Rekap Harian
echo "<h3>REKAP HARIAN</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<thead>";
echo "<tr bgcolor='#8B4513' style='color: white;'>";
echo "<th>No</th>";
echo "<th>Tanggal</th>";
echo "<th>Total Transaksi</th>";
echo "<th>Total Pendapatan</th>";
echo "<th>Rata-rata per Transaksi</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";

$no = 1;
$total_transaksi_keseluruhan = 0;
$total_pendapatan_keseluruhan = 0;

while ($rekap = $result_rekap->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . date('d/m/Y', strtotime($rekap['tanggal'])) . "</td>";
    echo "<td>" . $rekap['total_transaksi'] . "</td>";
    echo "<td>Rp " . number_format($rekap['total_pendapatan'], 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($rekap['rata_rata_transaksi'], 0, ',', '.') . "</td>";
    echo "</tr>";
    
    $total_transaksi_keseluruhan += $rekap['total_transaksi'];
    $total_pendapatan_keseluruhan += $rekap['total_pendapatan'];
}

echo "<tr bgcolor='#f8f9fa' style='font-weight: bold;'>";
echo "<td colspan='2'>TOTAL</td>";
echo "<td>" . $total_transaksi_keseluruhan . "</td>";
echo "<td>Rp " . number_format($total_pendapatan_keseluruhan, 0, ',', '.') . "</td>";
echo "<td>Rp " . number_format($total_transaksi_keseluruhan > 0 ? $total_pendapatan_keseluruhan / $total_transaksi_keseluruhan : 0, 0, ',', '.') . "</td>";
echo "</tr>";

echo "</tbody>";
echo "</table>";
echo "<br><br>";

// Tabel Detail Transaksi
echo "<h3>DETAIL TRANSAKSI</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<thead>";
echo "<tr bgcolor='#8B4513' style='color: white;'>";
echo "<th>No</th>";
echo "<th>Tanggal & Waktu</th>";
echo "<th>Menu</th>";
echo "<th>Jumlah</th>";
echo "<th>Harga Satuan</th>";
echo "<th>Total Harga</th>";
echo "<th>Catatan</th>";
echo "<th>Created By</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";

$no = 1;
while ($detail = $result_detail->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . date('d/m/Y H:i', strtotime($detail['created_at'])) . "</td>";
    echo "<td>" . htmlspecialchars($detail['nama_menu']) . "</td>";
    echo "<td>" . $detail['jumlah'] . "</td>";
    echo "<td>Rp " . number_format($detail['harga_satuan'], 0, ',', '.') . "</td>";
    echo "<td>Rp " . number_format($detail['total_harga'], 0, ',', '.') . "</td>";
    echo "<td>" . htmlspecialchars($detail['catatan'] ?? '-') . "</td>";
    echo "<td>User ID: " . $detail['created_by'] . "</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";

echo "</body>";
echo "</html>";
?>