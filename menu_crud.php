<?php
require_once 'config.php';
require_admin();

// Tambah menu
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];

   $gambar = '';
if ($_FILES['gambar']['name']) {
    $nama_file = time() . '_' . basename($_FILES['gambar']['name']);
    move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $nama_file);
    $gambar = $nama_file;
}


    $stmt = $conn->prepare("INSERT INTO tb_menu (nama_menu, kategori, harga, deskripsi, gambar, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $nama, $kategori, $harga, $deskripsi, $gambar, $status);
    $stmt->execute();
    header("Location: menu_crud.php");
    exit;
}

// Edit menu
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];

   $gambar = $_POST['gambar_lama'];
if ($_FILES['gambar']['name']) {
    $nama_file = time() . '_' . basename($_FILES['gambar']['name']);
    move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $nama_file);
    $gambar = $nama_file;
}


    $stmt = $conn->prepare("UPDATE tb_menu SET nama_menu=?, kategori=?, harga=?, deskripsi=?, gambar=?, status=? WHERE id=?");
    $stmt->bind_param("ssisssi", $nama, $kategori, $harga, $deskripsi, $gambar, $status, $id);
    $stmt->execute();
    header("Location: menu_crud.php");
    exit;
}

// Hapus menu
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM tb_menu WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: menu_crud.php");
    exit;
}

// Ambil semua data menu
$menus = $conn->query("SELECT * FROM tb_menu ORDER BY created_at DESC");

// Ambil data untuk form edit
$edit_mode = false;
$menu_edit = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM tb_menu WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $menu_edit = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Menu - Admin</title>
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
            <a href="menu_crud.php" class="active"><i class="fas fa-utensils"></i> Kelola Menu</a>
            <a href="promo_crud.php"><i class="fas fa-tags"></i> Kelola Promo</a>
            <a href="transaksi_input.php"><i class="fas fa-cash-register"></i> Input Transaksi</a>
            <a href="index.php"><i class="fas fa-home"></i> Lihat Website</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <header class="content-header">
            <h1>Kelola Menu</h1>
            <div class="user-info">
                <i class="fas fa-user-shield"></i>
                <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
            </div>
        </header>

        <!-- Form Tambah/Edit -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-plus"></i> <?php echo $edit_mode ? 'Edit Menu' : 'Tambah Menu'; ?></h3>
            </div>
            <div class="card-content">
                <form action="" method="POST" enctype="multipart/form-data" class="form-grid">
                    <input type="hidden" name="id" value="<?php echo $menu_edit['id'] ?? ''; ?>">
                    <input type="text" name="nama_menu" placeholder="Nama Menu" value="<?php echo $menu_edit['nama_menu'] ?? ''; ?>" required>
                    <select name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <?php
                        $kategori_list = ['best_seller', 'coffee', 'non_coffee', 'food', 'snack'];
                        foreach ($kategori_list as $kategori) {
                            $selected = isset($menu_edit['kategori']) && $menu_edit['kategori'] == $kategori ? 'selected' : '';
                            echo "<option value='$kategori' $selected>$kategori</option>";
                        }
                        ?>
                    </select>
                    <input type="number" name="harga" placeholder="Harga (Rp)" value="<?php echo $menu_edit['harga'] ?? ''; ?>" required>
                    <textarea name="deskripsi" placeholder="Deskripsi"><?php echo $menu_edit['deskripsi'] ?? ''; ?></textarea>
                    <input type="file" name="gambar">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="gambar_lama" value="<?php echo $menu_edit['gambar']; ?>">
                        <?php if ($menu_edit['gambar']): ?>
                           <img src="uploads/<?php echo htmlspecialchars($menu_edit['gambar']); ?>" width="100">

                        <?php endif; ?>
                    <?php endif; ?>
                    <select name="status" required>
                        <option value="aktif" <?php if (($menu_edit['status'] ?? '') == 'aktif') echo 'selected'; ?>>Aktif</option>
                        <option value="tidak_aktif" <?php if (($menu_edit['status'] ?? '') == 'tidak_aktif') echo 'selected'; ?>>Tidak Aktif</option>
                    </select>
                    <button type="submit" name="<?php echo $edit_mode ? 'edit' : 'tambah'; ?>">
                        <?php echo $edit_mode ? 'Simpan Perubahan' : 'Tambah Menu'; ?>
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="menu_crud.php" class="btn-small">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Tabel Menu -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Daftar Menu</h3>
            </div>
            <div class="card-content table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($menu = $menus->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if ($menu['gambar']): ?>
                                     <img src="uploads/<?php echo htmlspecialchars($menu['gambar']); ?>" width="80">

                                    <?php else: ?> - <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($menu['nama_menu']); ?></td>
                                <td><?php echo $menu['kategori']; ?></td>
                                <td>Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $menu['status']; ?></td>
                                <td>
                                    <a href="menu_crud.php?edit=<?php echo $menu['id']; ?>" class="btn-small">Edit</a>
                                    <a href="menu_crud.php?hapus=<?php echo $menu['id']; ?>" onclick="return confirm('Yakin ingin hapus?')" class="btn-small danger">Hapus</a>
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
