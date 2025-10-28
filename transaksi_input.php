<?php
require_once 'config.php';
require_admin();

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_transaksi') {
    $tanggal = clean_input($_POST['tanggal']);
    $nama_pelanggan = clean_input($_POST['nama_pelanggan']);
    $menu_items = $_POST['menu_items'];
    
    if (empty($menu_items)) {
        $message = 'Pilih minimal satu menu!';
        $message_type = 'error';
    } else {
        // Mulai transaction
        $conn->begin_transaction();
        
        try {
            // Process setiap menu item
            foreach ($menu_items as $item) {
                if ($item['jumlah'] > 0) {
                    // Ambil data menu
                    $query_menu = "SELECT nama_menu, harga FROM tb_menu WHERE id = ? AND status = 'aktif'";
                    $stmt_menu = $conn->prepare($query_menu);
                    $stmt_menu->bind_param("i", $item['id_menu']);
                    $stmt_menu->execute();
                    $result_menu = $stmt_menu->get_result();
                    
                    if ($result_menu->num_rows > 0) {
                        $menu_data = $result_menu->fetch_assoc();
                        $nama_menu = $menu_data['nama_menu'];
                        $harga_satuan = $menu_data['harga'];
                        $total_harga = $harga_satuan * $item['jumlah'];
                        
                        // Insert ke tb_transaksi (sesuai struktur database)
                        $query_transaksi = "INSERT INTO tb_transaksi (tanggal, nama_menu, jumlah, harga_satuan, total_harga, catatan, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)";
                        $stmt_transaksi = $conn->prepare($query_transaksi);
                        $catatan = "Pelanggan: " . $nama_pelanggan;
                        $stmt_transaksi->bind_param("ssiissi", $tanggal, $nama_menu, $item['jumlah'], $harga_satuan, $total_harga, $catatan, $_SESSION['user_id']);
                        $stmt_transaksi->execute();
                    }
                    $stmt_menu->close();
                }
            }
            
            // Commit transaction
            $conn->commit();
            $message = 'Transaksi berhasil ditambahkan!';
            $message_type = 'success';
            
        } catch (Exception $e) {
            // Rollback jika error
            $conn->rollback();
            $message = 'Error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// Ambil data menu untuk form
$query_menu = "SELECT * FROM tb_menu WHERE status = 'aktif' ORDER BY kategori, nama_menu";
$result_menu = $conn->query($query_menu);

// Ambil data transaksi hari ini
$today = date('Y-m-d');
$query_today = "SELECT t.*, u.nama_lengkap FROM tb_transaksi t 
                LEFT JOIN tb_users u ON t.created_by = u.id 
                WHERE DATE(t.tanggal) = ? ORDER BY t.created_at DESC";
$stmt_today = $conn->prepare($query_today);
$stmt_today->bind_param("s", $today);
$stmt_today->execute();
$result_today = $stmt_today->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Transaksi - Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Tambahan styling untuk user-friendly interface */
        .transaction-layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 20px;
            height: calc(100vh - 120px);
        }

        .transaction-form {
            overflow-y: auto;
        }

        .customer-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .customer-info .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .menu-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .tab-button {
            padding: 10px 20px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .tab-button.active {
            background: #8B4513;
            color: white;
            border-color: #8B4513;
        }

        .tab-button:hover {
            border-color: #8B4513;
            color: #8B4513;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .menu-item {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 15px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .menu-item:hover {
            border-color: #8B4513;
            box-shadow: 0 4px 12px rgba(139, 69, 19, 0.1);
        }

        .menu-item.selected {
            border-color: #8B4513;
            background: #fff8f0;
        }

        .menu-item-header {
            display: flex;
            justify-content: between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .menu-name {
            font-weight: 600;
            color: #333;
            margin: 0;
            font-size: 16px;
        }

        .menu-price {
            color: #8B4513;
            font-weight: bold;
            font-size: 16px;
        }

        .menu-description {
            color: #666;
            font-size: 13px;
            margin: 5px 0 15px 0;
            line-height: 1.4;
        }

        .quantity-controls {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .menu-item.selected .quantity-controls {
            display: flex;
        }

        .qty-btn {
            width: 35px;
            height: 35px;
            border: 2px solid #8B4513;
            background: white;
            color: #8B4513;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: #8B4513;
            color: white;
        }

        .qty-display {
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 15px;
            min-width: 60px;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
        }

        .order-summary {
            position: sticky;
            top: 0;
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid #e9ecef;
        }

        .summary-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .cart-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 15px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 500;
            color: #333;
            margin-bottom: 3px;
        }

        .cart-item-details {
            color: #666;
            font-size: 13px;
        }

        .cart-item-remove {
            background: #dc3545;
            color: white;
            border: none;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .total-section {
            border-top: 2px solid #8B4513;
            padding-top: 15px;
            margin-top: 15px;
        }

        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #8B4513;
            text-align: center;
            margin-bottom: 15px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .submit-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }

        .clear-all-btn {
            width: 100%;
            padding: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 10px;
            transition: all 0.3s;
        }

        .clear-all-btn:hover {
            background: #c82333;
        }

        .empty-cart {
            text-align: center;
            color: #666;
            padding: 20px;
        }

        .quick-add {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #8B4513;
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            opacity: 0;
            transition: all 0.3s;
        }

        .menu-item:hover .quick-add {
            opacity: 1;
        }

        .transaction-list {
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .transaction-layout {
                grid-template-columns: 1fr;
                height: auto;
            }
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
            
            .customer-info .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
            <a href="transaksi_input.php" class="active">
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
            <h1><i class="fas fa-cash-register"></i> Input Transaksi</h1>
            <div class="user-info">
                <i class="fas fa-user-shield"></i>
                <span>Admin: <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                <span class="badge">Tanggal: <?= date('d/m/Y') ?></span>
            </div>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type == 'success' ? 'success' : 'error' ?>">
                <i class="fas fa-<?= $message_type == 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
                <?= $message ?>
                <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

        <div class="transaction-layout">
            <!-- Form Area -->
            <div class="transaction-form">
                <!-- Customer Info -->
                <div class="customer-info">
                    <h3><i class="fas fa-user"></i> Informasi Pelanggan</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-input" id="tanggal" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-input" id="namaPelanggan" placeholder="Masukkan nama pelanggan">
                        </div>
                    </div>
                </div>

                <!-- Menu Categories -->
                <div class="menu-tabs" id="menuTabs">
                    <button type="button" class="tab-button active" onclick="showCategory('all')">Semua Menu</button>
                </div>

                <!-- Menu Grid -->
                <div class="menu-grid" id="menuGrid">
                    <?php 
                    $categories = [];
                    $result_menu->data_seek(0); // Reset pointer
                    while ($menu = $result_menu->fetch_assoc()): 
                        if (!in_array($menu['kategori'], $categories)) {
                            $categories[] = $menu['kategori'];
                        }
                    ?>
                        <div class="menu-item" data-category="<?= $menu['kategori'] ?>" data-id="<?= $menu['id'] ?>">
                            <button type="button" class="quick-add" onclick="quickAdd(<?= $menu['id'] ?>)">+</button>
                            
                            <div class="menu-item-header">
                                <div>
                                    <h4 class="menu-name"><?= htmlspecialchars($menu['nama_menu']) ?></h4>
                                    <div class="menu-price">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></div>
                                </div>
                            </div>
                            
                            <?php if ($menu['deskripsi']): ?>
                                <p class="menu-description"><?= htmlspecialchars($menu['deskripsi']) ?></p>
                            <?php endif; ?>
                            
                            <div class="quantity-controls">
                                <button type="button" class="qty-btn" onclick="changeQuantity(<?= $menu['id'] ?>, -1)">−</button>
                                <div class="qty-display" id="qty_<?= $menu['id'] ?>">0</div>
                                <button type="button" class="qty-btn" onclick="changeQuantity(<?= $menu['id'] ?>, 1)">+</button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Order Summary & Transaction List -->
            <div class="transaction-list">
                <!-- Order Summary -->
                <div class="order-summary">
                    <div class="summary-header">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Pesanan</h3>
                    </div>
                    
                    <div class="cart-items" id="cartItems">
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart fa-2x" style="color: #ccc; margin-bottom: 10px;"></i>
                            <p>Belum ada menu dipilih</p>
                        </div>
                    </div>
                    
                    <div class="total-section" style="display: none;" id="totalSection">
                        <button type="button" class="clear-all-btn" onclick="clearAll()">
                            <i class="fas fa-trash"></i> Kosongkan Semua
                        </button>
                        <div class="total-amount">
                            Total: Rp <span id="totalAmount">0</span>
                        </div>
                        <button type="button" class="submit-btn" onclick="submitOrder()" id="submitBtn" disabled>
                            <i class="fas fa-check"></i>
                            Simpan Transaksi
                        </button>
                    </div>
                </div>

                <!-- Today's Transactions -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> Transaksi Hari Ini</h3>
                    </div>
                    <div class="card-content">
                        <div class="transaction-scroll">
                            <?php if ($result_today->num_rows > 0): ?>
                                <?php 
                                $total_hari_ini = 0;
                                while ($transaksi = $result_today->fetch_assoc()): 
                                    $total_hari_ini += $transaksi['total_harga'];
                                ?>
                                    <div class="transaction-item">
                                        <div class="transaction-header">
                                            <small class="transaction-time"><?= date('H:i', strtotime($transaksi['created_at'])) ?></small>
                                            <small class="transaction-admin"><?= htmlspecialchars($transaksi['nama_lengkap']) ?></small>
                                        </div>
                                        <h6 class="transaction-menu"><?= htmlspecialchars($transaksi['nama_menu']) ?></h6>
                                        <div class="transaction-details">
                                            <span><?= $transaksi['jumlah'] ?> x Rp <?= number_format($transaksi['harga_satuan'], 0, ',', '.') ?></span>
                                            <strong class="transaction-total">Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></strong>
                                        </div>
                                        <?php if ($transaksi['catatan']): ?>
                                            <small class="transaction-note"><?= htmlspecialchars($transaksi['catatan']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endwhile; ?>
                                <div class="daily-total">
                                    <h5>Total Hari Ini</h5>
                                    <h4>Rp <?= number_format($total_hari_ini, 0, ',', '.') ?></h4>
                                </div>
                            <?php else: ?>
                                <div class="no-transaction">
                                    <i class="fas fa-coffee fa-3x"></i>
                                    <p>Belum ada transaksi hari ini</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Data menu untuk referensi
        const menuData = {};
        <?php 
        $result_menu->data_seek(0);
        while ($menu = $result_menu->fetch_assoc()): 
        ?>
        menuData[<?= $menu['id'] ?>] = {
            id: <?= $menu['id'] ?>,
            nama: "<?= htmlspecialchars($menu['nama_menu']) ?>",
            harga: <?= $menu['harga'] ?>,
            kategori: "<?= $menu['kategori'] ?>"
        };
        <?php endwhile; ?>

        // Categories untuk tabs
        const categories = <?= json_encode($categories) ?>;
        
        // State management
        let cart = {};
        let totalAmount = 0;

        // Initialize categories tabs
        function initializeTabs() {
            const tabsContainer = document.getElementById('menuTabs');
            categories.forEach(category => {
                const categoryName = category.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'tab-button';
                button.onclick = () => showCategory(category);
                button.textContent = categoryName;
                tabsContainer.appendChild(button);
            });
        }

        // Show menu by category
        function showCategory(category) {
            // Update active tab
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Show/hide menu items
            document.querySelectorAll('.menu-item').forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Quick add function
        function quickAdd(menuId) {
            changeQuantity(menuId, 1);
        }

        // Change quantity
        function changeQuantity(menuId, change) {
            if (!cart[menuId]) {
                cart[menuId] = { quantity: 0, data: menuData[menuId] };
            }

            cart[menuId].quantity += change;

            if (cart[menuId].quantity <= 0) {
                delete cart[menuId];
                document.querySelector(`[data-id="${menuId}"]`).classList.remove('selected');
            } else {
                document.querySelector(`[data-id="${menuId}"]`).classList.add('selected');
            }

            updateDisplay();
        }

        // Remove item from cart
        function removeFromCart(menuId) {
            delete cart[menuId];
            document.querySelector(`[data-id="${menuId}"]`).classList.remove('selected');
            updateDisplay();
        }

        // Clear all items
        function clearAll() {
            cart = {};
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('selected');
            });
            updateDisplay();
        }

        // Update all displays
        function updateDisplay() {
            updateQuantityDisplays();
            updateCartDisplay();
            updateTotal();
        }

        // Update quantity displays in menu items
        function updateQuantityDisplays() {
            Object.keys(menuData).forEach(menuId => {
                const qtyDisplay = document.getElementById(`qty_${menuId}`);
                const quantity = cart[menuId] ? cart[menuId].quantity : 0;
                qtyDisplay.textContent = quantity;
            });
        }

        // Update cart display
        function updateCartDisplay() {
            const cartItems = document.getElementById('cartItems');
            const totalSection = document.getElementById('totalSection');

            if (Object.keys(cart).length === 0) {
                cartItems.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart fa-2x" style="color: #ccc; margin-bottom: 10px;"></i>
                        <p>Belum ada menu dipilih</p>
                    </div>
                `;
                totalSection.style.display = 'none';
            } else {
                let html = '';
                Object.keys(cart).forEach(menuId => {
                    const item = cart[menuId];
                    const subtotal = item.quantity * item.data.harga;
                    html += `
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <div class="cart-item-name">${item.data.nama}</div>
                                <div class="cart-item-details">
                                    ${item.quantity} x Rp ${new Intl.NumberFormat('id-ID').format(item.data.harga)} = 
                                    Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}
                                </div>
                            </div>
                            <button type="button" class="cart-item-remove" onclick="removeFromCart(${menuId})">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                });
                cartItems.innerHTML = html;
                totalSection.style.display = 'block';
            }
        }

        // Update total amount
        function updateTotal() {
            totalAmount = 0;
            Object.keys(cart).forEach(menuId => {
                const item = cart[menuId];
                totalAmount += item.quantity * item.data.harga;
            });

            document.getElementById('totalAmount').textContent = new Intl.NumberFormat('id-ID').format(totalAmount);
            
            // Enable/disable submit button
            const submitBtn = document.getElementById('submitBtn');
            const namaPelanggan = document.getElementById('namaPelanggan').value.trim();
            
            if (Object.keys(cart).length > 0 && namaPelanggan) {
                submitBtn.disabled = false;
            } else {
                submitBtn.disabled = true;
            }
        }

        // Submit order
        function submitOrder() {
            const namaPelanggan = document.getElementById('namaPelanggan').value.trim();
            const tanggal = document.getElementById('tanggal').value;

            if (!namaPelanggan) {
                alert('Nama pelanggan harus diisi!');
                return;
            }

            if (Object.keys(cart).length === 0) {
                alert('Pilih minimal satu menu!');
                return;
            }

            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';

            // Add action
            const actionInput = document.createElement('input');
            actionInput.name = 'action';
            actionInput.value = 'add_transaksi';
            form.appendChild(actionInput);

            // Add customer data
            const namaInput = document.createElement('input');
            namaInput.name = 'nama_pelanggan';
            namaInput.value = namaPelanggan;
            form.appendChild(namaInput);

            const tanggalInput = document.createElement('input');
            tanggalInput.name = 'tanggal';
            tanggalInput.value = tanggal;
            form.appendChild(tanggalInput);

            // Add menu items
            let index = 0;
            Object.keys(cart).forEach(menuId => {
                const item = cart[menuId];

                const idInput = document.createElement('input');
                idInput.name = `menu_items[${index}][id_menu]`;
                idInput.value = menuId;
                form.appendChild(idInput);

                const jumlahInput = document.createElement('input');
                jumlahInput.name = `menu_items[${index}][jumlah]`;
                jumlahInput.value = item.quantity;
                form.appendChild(jumlahInput);

                index++;
            });

            document.body.appendChild(form);
            form.submit();
        }

        // Event listeners
        document.getElementById('namaPelanggan').addEventListener('input', updateTotal);

        // Initialize
        initializeTabs();
        updateDisplay();

        // Reset form after successful submission
        <?php if ($message_type == 'success'): ?>
        cart = {};
        document.getElementById('namaPelanggan').value = '';
        document.querySelectorAll('.menu-item').forEach(item => {
            item.classList.remove('selected');
        });
        updateDisplay();
        <?php endif; ?>
    </script>
</body>
</html>