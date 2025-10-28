<?php
require_once 'config.php';
require_admin();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $judul = mysqli_real_escape_string($conn, $_POST['judul']);
                $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
                $gambar = mysqli_real_escape_string($conn, $_POST['gambar']);
                $urutan = intval($_POST['urutan']);
                $status = mysqli_real_escape_string($conn, $_POST['status']);
                
                $query = "INSERT INTO tb_slides (judul, deskripsi, gambar, urutan, status, created_at) 
                         VALUES ('$judul', '$deskripsi', '$gambar', $urutan, '$status', NOW())";
                
                if ($conn->query($query)) {
                    $success_message = "Slide berhasil ditambahkan!";
                } else {
                    $error_message = "Error: " . $conn->error;
                }
                break;
                
            case 'edit':
                $id = intval($_POST['id']);
                $judul = mysqli_real_escape_string($conn, $_POST['judul']);
                $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
                $gambar = mysqli_real_escape_string($conn, $_POST['gambar']);
                $urutan = intval($_POST['urutan']);
                $status = mysqli_real_escape_string($conn, $_POST['status']);
                
                $query = "UPDATE tb_slides SET 
                         judul = '$judul', 
                         deskripsi = '$deskripsi', 
                         gambar = '$gambar', 
                         urutan = $urutan, 
                         status = '$status',
                         updated_at = NOW()
                         WHERE id = $id";
                
                if ($conn->query($query)) {
                    $success_message = "Slide berhasil diupdate!";
                } else {
                    $error_message = "Error: " . $conn->error;
                }
                break;
                
            case 'delete':
                $id = intval($_POST['id']);
                $query = "DELETE FROM tb_slides WHERE id = $id";
                
                if ($conn->query($query)) {
                    $success_message = "Slide berhasil dihapus!";
                } else {
                    $error_message = "Error: " . $conn->error;
                }
                break;
        }
    }
}

// Get slides data
$query = "SELECT * FROM tb_slides ORDER BY urutan ASC, created_at DESC";
$result_slides = $conn->query($query);

// Statistics
$stats = array();

// Total slides
$query = "SELECT COUNT(*) as total FROM tb_slides";
$result = $conn->query($query);
$stats['total_slides'] = $result->fetch_assoc()['total'];

// Active slides
$query = "SELECT COUNT(*) as total FROM tb_slides WHERE status = 'aktif'";
$result = $conn->query($query);
$stats['active_slides'] = $result->fetch_assoc()['total'];

// Inactive slides
$query = "SELECT COUNT(*) as total FROM tb_slides WHERE status = 'nonaktif'";
$result = $conn->query($query);
$stats['inactive_slides'] = $result->fetch_assoc()['total'];

// Get slide for editing if edit ID is provided
$edit_slide = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $query = "SELECT * FROM tb_slides WHERE id = $edit_id";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        $edit_slide = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Slides - Coffee Shop</title>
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
            <a href="admin_dashboard.php">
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
            <a href="crud_slides.php" class="active">
                <i class="fas fa-images"></i>
                Kelola Slides
            </a>
            <a href="transaksi_input.php">
                <i class="fas fa-cash-register"></i>
                Input Transaksi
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
            <h1>Kelola Slides</h1>
            <div class="user-info">
                <i class="fas fa-user-shield"></i>
                <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
            </div>
        </header>

        <!-- Alert Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_slides']; ?></h3>
                    <p>Total Slides</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['active_slides']; ?></h3>
                    <p>Slides Aktif</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-eye-slash"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['inactive_slides']; ?></h3>
                    <p>Slides Nonaktif</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-sort-numeric-up"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['active_slides']; ?></h3>
                    <p>Slides Ditampilkan</p>
                </div>
            </div>
        </div>

        <!-- Charts and Tables -->
        <div class="dashboard-grid">
            <!-- Form Tambah/Edit Slide -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>
                        <i class="fas fa-<?php echo $edit_slide ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_slide ? 'Edit Slide' : 'Tambah Slide Baru'; ?>
                    </h3>
                    <?php if ($edit_slide): ?>
                        <a href="crud_slides.php" class="btn-small">Batal Edit</a>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_slide ? 'edit' : 'add'; ?>">
                        <?php if ($edit_slide): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_slide['id']; ?>">
                        <?php endif; ?>
                        
                        <div style="margin-bottom: 15px;">
                            <label>Judul Slide</label>
                            <input type="text" name="judul" 
                                   value="<?php echo $edit_slide ? htmlspecialchars($edit_slide['judul']) : ''; ?>" 
                                   required style="width: 100%; padding: 8px; margin-top: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" rows="3" required 
                                      style="width: 100%; padding: 8px; margin-top: 5px;"><?php echo $edit_slide ? htmlspecialchars($edit_slide['deskripsi']) : ''; ?></textarea>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label>URL Gambar</label>
                            <input type="url" name="gambar" 
                                   value="<?php echo $edit_slide ? htmlspecialchars($edit_slide['gambar']) : ''; ?>" 
                                   placeholder="https://example.com/gambar.jpg" required 
                                   style="width: 100%; padding: 8px; margin-top: 5px;">
                        </div>
                        
                        <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <label>Urutan</label>
                                <input type="number" name="urutan" min="1" 
                                       value="<?php echo $edit_slide ? $edit_slide['urutan'] : '1'; ?>" 
                                       required style="width: 100%; padding: 8px; margin-top: 5px;">
                            </div>
                            
                            <div style="flex: 1;">
                                <label>Status</label>
                                <select name="status" required style="width: 100%; padding: 8px; margin-top: 5px;">
                                    <option value="aktif" <?php echo ($edit_slide && $edit_slide['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="nonaktif" <?php echo ($edit_slide && $edit_slide['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                            <i class="fas fa-<?php echo $edit_slide ? 'save' : 'plus'; ?>"></i>
                            <?php echo $edit_slide ? 'Update Slide' : 'Tambah Slide'; ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Slides -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-images"></i> Daftar Slides</h3>
                    <a href="crud_slides.php" class="btn-small">Refresh</a>
                </div>
                <div class="card-content">
                    <?php if ($result_slides->num_rows > 0): ?>
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background: #f8f9fa;">
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6;">Preview</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6;">Judul</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6;">Deskripsi</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6;">Urutan</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6;">Status</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($slide = $result_slides->fetch_assoc()): ?>
                                        <tr style="border-bottom: 1px solid #dee2e6;">
                                            <td style="padding: 12px;">
                                                <img src="<?php echo htmlspecialchars($slide['gambar']); ?>" 
                                                     alt="<?php echo htmlspecialchars($slide['judul']); ?>"
                                                     style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;"
                                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA2MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjQwIiBmaWxsPSIjZjNmNGY2Ii8+CjxwYXRoIGQ9Ik0yMCAxNUw0MCAxNUw0MCAyNUwyMCAyNUwyMCAxNVoiIGZpbGw9IiNkMWQ1ZGIiLz4KPC9zdmc+'">
                                            </td>
                                            <td style="padding: 12px;">
                                                <strong><?php echo htmlspecialchars($slide['judul']); ?></strong>
                                            </td>
                                            <td style="padding: 12px;">
                                                <?php echo htmlspecialchars(substr($slide['deskripsi'], 0, 80)); ?>
                                                <?php if (strlen($slide['deskripsi']) > 80) echo '...'; ?>
                                            </td>
                                            <td style="padding: 12px;">
                                                <span style="background: #17a2b8; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">
                                                    <?php echo $slide['urutan']; ?>
                                                </span>
                                            </td>
                                            <td style="padding: 12px;">
                                                <span style="background: <?php echo $slide['status'] == 'aktif' ? '#28a745' : '#dc3545'; ?>; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">
                                                    <?php echo ucfirst($slide['status']); ?>
                                                </span>
                                            </td>
                                            <td style="padding: 12px;">
                                                <a href="crud_slides.php?edit=<?php echo $slide['id']; ?>" 
                                                   style="background: #ffc107; color: #212529; padding: 6px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; font-size: 12px;">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form method="POST" style="display: inline;" 
                                                      onsubmit="return confirm('Yakin ingin menghapus slide ini?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $slide['id']; ?>">
                                                    <button type="submit" 
                                                            style="background: #dc3545; color: white; padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p style="text-align: center; color: #6c757d; padding: 20px;">Belum ada slide.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
                </div>
                <div class="card-content">
                    <div class="quick-actions">
                        <a href="admin_dashboard.php" class="quick-action">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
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
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>