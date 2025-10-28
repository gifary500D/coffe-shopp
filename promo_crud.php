<?php
require_once 'config.php';
require_admin();

// Tambah promo
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul_promo'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $status = $_POST['status'];

    $gambar = '';
    if ($_FILES['gambar']['name']) {
        $gambar = 'uploads/' . time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }

    $stmt = $conn->prepare("INSERT INTO tb_promo (judul_promo, deskripsi, gambar, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $judul, $deskripsi, $gambar, $tanggal_mulai, $tanggal_selesai, $status);
    $stmt->execute();
    header("Location: promo_crud.php");
    exit;
}

// Edit promo
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul_promo'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $status = $_POST['status'];

    $gambar = $_POST['gambar_lama'];
    if ($_FILES['gambar']['name']) {
        $gambar = 'uploads/' . time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }

    $stmt = $conn->prepare("UPDATE tb_promo SET judul_promo=?, deskripsi=?, gambar=?, tanggal_mulai=?, tanggal_selesai=?, status=? WHERE id=?");
    $stmt->bind_param("ssssssi", $judul, $deskripsi, $gambar, $tanggal_mulai, $tanggal_selesai, $status, $id);
    $stmt->execute();
    header("Location: promo_crud.php");
    exit;
}

// Hapus promo
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM tb_promo WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: promo_crud.php");
    exit;
}

// Ambil semua promo
$promos = $conn->query("SELECT * FROM tb_promo ORDER BY created_at DESC");

// Edit mode
$edit_mode = false;
$promo_edit = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM tb_promo WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $promo_edit = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Promo - Admin</title>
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
            <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="menu_crud.php"><i class="fas fa-utensils"></i> Kelola Menu</a>
            <a href="promo_crud.php" class="active"><i class="fas fa-tags"></i> Kelola Promo</a>
            <a href="transaksi_input.php"><i class="fas fa-cash-register"></i> Input Transaksi</a>
            <a href="index.php"><i class="fas fa-home"></i> Lihat Website</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <header class="content-header">
            <h1>Kelola Promo</h1>
            <div class="user-info">
                <i class="fas fa-user-shield"></i>
                <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
            </div>
        </header>

        <!-- Form Tambah/Edit -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-plus"></i> <?php echo $edit_mode ? 'Edit Promo' : 'Tambah Promo'; ?></h3>
            </div>
            <div class="card-content">
                <form action="" method="POST" enctype="multipart/form-data" class="form-grid">
                    <input type="hidden" name="id" value="<?php echo $promo_edit['id'] ?? ''; ?>">
                    <input type="text" name="judul_promo" placeholder="Judul Promo" value="<?php echo $promo_edit['judul_promo'] ?? ''; ?>" required>
                    <textarea name="deskripsi" placeholder="Deskripsi" required><?php echo $promo_edit['deskripsi'] ?? ''; ?></textarea>
                    <input type="date" name="tanggal_mulai" value="<?php echo $promo_edit['tanggal_mulai'] ?? ''; ?>" required>
                    <input type="date" name="tanggal_selesai" value="<?php echo $promo_edit['tanggal_selesai'] ?? ''; ?>" required>
                    <input type="file" name="gambar">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="gambar_lama" value="<?php echo $promo_edit['gambar']; ?>">
                        <?php if ($promo_edit['gambar']): ?>
                            <img src="<?php echo $promo_edit['gambar']; ?>" width="100">
                        <?php endif; ?>
                    <?php endif; ?>
                    <select name="status" required>
                        <option value="aktif" <?php if (($promo_edit['status'] ?? '') == 'aktif') echo 'selected'; ?>>Aktif</option>
                        <option value="tidak_aktif" <?php if (($promo_edit['status'] ?? '') == 'tidak_aktif') echo 'selected'; ?>>Tidak Aktif</option>
                    </select>
                    <button type="submit" name="<?php echo $edit_mode ? 'edit' : 'tambah'; ?>">
                        <?php echo $edit_mode ? 'Simpan Perubahan' : 'Tambah Promo'; ?>
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="promo_crud.php" class="btn-small">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Tabel Promo -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Daftar Promo</h3>
            </div>
            <div class="card-content table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($promo = $promos->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if ($promo['gambar']): ?>
                                        <img src="<?php echo $promo['gambar']; ?>" width="80">
                                    <?php else: ?> - <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($promo['judul_promo']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($promo['tanggal_mulai'])) . " - " . date('d/m/Y', strtotime($promo['tanggal_selesai'])); ?></td>
                                <td><?php echo $promo['status']; ?></td>
                                <td>
                                    <a href="promo_crud.php?edit=<?php echo $promo['id']; ?>" class="btn-small">Edit</a>
                                    <a href="promo_crud.php?hapus=<?php echo $promo['id']; ?>" onclick="return confirm('Yakin ingin hapus promo ini?')" class="btn-small danger">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
