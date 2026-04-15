<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1> Dashboard</h1>
        <p>Selamat datang di Sistem Kasir</p>
    </header>
    
    <nav>
        <a href="dashboard.php" class="active"> Dashboard</a>
        <a href="index.php"> Kasir</a>
        <a href="products.php"> Kelola Produk</a>
        <?php if (isAdmin()): ?>
        <a href="users.php"> Kelola Pengguna</a>
        <?php endif; ?>
        <a href="sales.php"> Riwayat Penjualan</a>
        <a href="?logout=1" class="logout-btn"> Logout</a>
    </nav>
    
    <div class="container">
        <div class="welcome-section">
            <h1>Selamat Datang, <?php echo htmlspecialchars($user['full_name']); ?>!</h1>
            <p><?php echo $user['role'] === 'admin' ? 'Panel Administrator - Akses Penuh' : 'Panel Petugas - Akses Transaksi'; ?></p>
        </div>
        
        <div class="stats-grid">
            <?php
            // Ambil penjualan hari ini
            $today = date('Y-m-d');
            $sql = "SELECT COUNT(*) as count, SUM(total_amount) as total FROM sales WHERE DATE(sale_date) = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $today);
            $stmt->execute();
            $result = $stmt->get_result();
            $today_stats = $result->fetch_assoc();
            
            // Ambil total produk
            $sql = "SELECT COUNT(*) as count FROM products";
            $result = $conn->query($sql);
            $total_products = $result->fetch_assoc()['count'];
            
            // Ambil produk stok rendah
            $sql = "SELECT COUNT(*) as count FROM products WHERE stock < 10";
            $result = $conn->query($sql);
            $low_stock = $result->fetch_assoc()['count'];
            
            // Ambil total pengguna (admin only)
            $total_users = 0;
            if (isAdmin()) {
                $sql = "SELECT COUNT(*) as count FROM users";
                $result = $conn->query($sql);
                $total_users = $result->fetch_assoc()['count'];
            }
            ?>
            
            <div class="stat-card">
                <div class="stat-icon"> Penjualan Hari Ini</div>
                <div class="stat-number"><?php echo $today_stats['count']; ?></div>
                <div class="stat-label">Transaksi</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"> Pendapatan Hari Ini</div>
                <div class="stat-number">Rp <?php echo number_format($today_stats['total'], 0, ',', '.'); ?></div>
                <div class="stat-label">Total</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"> Total Produk</div>
                <div class="stat-number"><?php echo $total_products; ?></div>
                <div class="stat-label">Items</div>
            </div>
            
            <?php if ($low_stock > 0): ?>
            <div class="stat-card warning">
                <div class="stat-icon"> Stok Rendah</div>
                <div class="stat-number"><?php echo $low_stock; ?></div>
                <div class="stat-label">Produk</div>
            </div>
            <?php endif; ?>
            
            <?php if (isAdmin()): ?>
            <div class="stat-card">
                <div class="stat-icon"> Total Pengguna</div>
                <div class="stat-number"><?php echo $total_users; ?></div>
                <div class="stat-label">Users</div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="quick-actions">
            <h2>Aksi Cepat</h2>
            <div class="action-buttons">
                <a href="index.php" class="action-btn">
                    <span class="action-btn-icon"> Kasir</span>
                    <div>
                        <div class="action-title">Transaksi Baru</div>
                        <div class="action-desc">Mulai penjualan</div>
                    </div>
                </a>
                
                <a href="products.php" class="action-btn">
                    <span class="action-btn-icon"> Kelola Produk</span>
                    <div>
                        <div class="action-title">Kelola Produk</div>
                        <div class="action-desc">Tambah & edit produk</div>
                    </div>
                </a>
                
                <?php if (isAdmin()): ?>
                <a href="users.php" class="action-btn">
                    <span class="action-btn-icon"> Kelola Pengguna</span>
                    <div>
                        <div class="action-title">Kelola Pengguna</div>
                        <div class="action-desc">Tambah/Edit pengguna</div>
                    </div>
                </a>
                <?php endif; ?>
                
                <a href="sales.php" class="action-btn">
                    <span class="action-btn-icon"> Lihat Laporan</span>
                    <div>
                        <div class="action-title">Lihat Laporan</div>
                        <div class="action-desc">Riwayat penjualan</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
