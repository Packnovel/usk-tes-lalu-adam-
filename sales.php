<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

// Ambil rentang tanggal untuk filter
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Ambil data penjualan
$sales = array();
$sql = "SELECT s.*, COUNT(si.id) as item_count FROM sales s 
        LEFT JOIN sale_items si ON s.id = si.sale_id 
        WHERE DATE(s.sale_date) BETWEEN ? AND ? 
        GROUP BY s.id 
        ORDER BY s.sale_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
    $sales[] = $row;
}

// Hitung total
$total_sales = 0;
$total_revenue = 0;
foreach ($sales as $sale) {
    $total_sales++;
    $total_revenue += $sale['total_amount'];
}

// Ambil produk terlaris
$top_products = array();
$sql = "SELECT p.name, SUM(si.quantity) as total_sold, SUM(si.subtotal) as revenue 
        FROM sale_items si 
        JOIN products p ON si.product_id = p.id 
        JOIN sales s ON si.sale_id = s.id 
        WHERE DATE(s.sale_date) BETWEEN ? AND ? 
        GROUP BY p.id, p.name 
        ORDER BY total_sold DESC 
        LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
    $top_products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penjualan - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
    <style>
    <style>
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #3498db;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 1.1em;
        }
        
        .filter-section {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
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
            font-weight: bold;
            color: #2c3e50;
        }
        
        .filter-group input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .filter-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            height: fit-content;
            transition: background-color 0.3s;
        }
        
        .filter-btn:hover {
            background-color: #2980b9;
        }
        
        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow-x: auto;
        }
        
        .sales-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .sales-table th {
            background-color: #f8f9fa;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #3498db;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .sales-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .sales-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .view-btn {
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }
        
        .view-btn:hover {
            background-color: #229954;
        }
        
        .top-products {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .product-rank {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .product-rank:last-child {
            border-bottom: none;
        }
        
        .rank-number {
            background-color: #3498db;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }
        
        .product-info {
            flex: 1;
        }
        
        .product-name {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .product-stats {
            color: #7f8c8d;
            font-size: 0.9em;
        }
        
        .product-revenue {
            font-weight: bold;
            color: #27ae60;
        }
        
        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .sales-table {
                font-size: 0.9em;
            }
            
            .sales-table th,
            .sales-table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>📈 Riwayat Penjualan</h1>
        <p>Lihat dan analisis data penjualan Anda</p>
    </header>
    
    <nav>
        <a href="dashboard.php"> Dashboard</a>
        <a href="index.php"> Kasir</a>
        <a href="products.php"> Kelola Produk</a>
        <?php if (isAdmin()): ?>
        <a href="users.php"> Kelola Pengguna</a>
        <?php endif; ?>
        <a href="sales.php" class="active"> Riwayat Penjualan</a>
        <a href="?logout=1" > Logout</a>
    </nav>
    
    <div class="container">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_sales; ?></div>
                <div class="stat-label">Total Penjualan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">Rp <?php echo number_format($total_sales > 0 ? $total_revenue / $total_sales : 0, 0, ',', '.'); ?></div>
                <div class="stat-label">Rata-rata Penjualan</div>
            </div>
        </div>
        
        <div class="filter-section">
            <form method="get" class="filter-form">
                <div class="filter-group">
                    <label for="start_date">Tanggal Mulai:</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required>
                </div>
                <div class="filter-group">
                    <label for="end_date">Tanggal Selesai:</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required>
                </div>
                <button type="submit" class="filter-btn">Filter</button>
            </form>
        </div>
        
        <div class="table-container">
            <h2 class="section-title">Transaksi Penjualan</h2>
            <table class="sales-table">
                <thead>
                    <tr>
                        <th>No. Struk</th>
                        <th>Tanggal</th>
                        <th>Item</th>
                        <th>Jumlah Total</th>
                        <th>Pembayaran</th>
                        <th>Kembalian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 20px; color: #7f8c8d;">
                                Tidak ada penjualan dalam rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td>#<?php echo sprintf('%06d', $sale['id']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($sale['sale_date'])); ?></td>
                                <td><?php echo $sale['item_count']; ?></td>
                                <td>Rp <?php echo number_format($sale['total_amount'], 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($sale['payment_amount'], 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($sale['change_amount'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="receipt_details.php?id=<?php echo $sale['id']; ?>" class="view-btn">Lihat Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="top-products">
            <h2 class="section-title">Produk Terlaris</h2>
            <?php if (empty($top_products)): ?>
                <p style="text-align: center; color: #7f8c8d; padding: 20px;">
                    Tidak ada data penjualan untuk periode yang dipilih.
                </p>
            <?php else: ?>
                <?php foreach ($top_products as $index => $product): ?>
                    <div class="product-rank">
                        <div style="display: flex; align-items: center;">
                            <div class="rank-number"><?php echo $index + 1; ?></div>
                            <div class="product-info">
                                <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="product-stats">
                                    <?php echo $product['total_sold']; ?> unit terjual
                                </div>
                            </div>
                        </div>
                        <div class="product-revenue">
                            Rp <?php echo number_format($product['revenue'], 0, ',', '.'); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
