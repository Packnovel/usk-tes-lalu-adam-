<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

// Check if sale ID is provided and valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: sales.php');
    exit();
}

$sale_id = $_GET['id'];

// Ambil detail penjualan
$sql = "SELECT * FROM sales WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: sales.php');
    exit();
}

$sale = $result->fetch_assoc();

// Ambil item penjualan
$sale_items = array();
$sql = "SELECT si.*, p.name FROM sale_items si 
        JOIN products p ON si.product_id = p.id 
        WHERE si.sale_id = ? ORDER BY si.id";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
    $sale_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Struk - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
    <style>
    <style>
        .receipt-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .receipt-header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .receipt-header h1 {
            color: #2c3e50;
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .receipt-info {
            text-align: center;
            margin-bottom: 20px;
            color: #7f8c8d;
        }
        
        .receipt-items {
            margin-bottom: 30px;
        }
        
        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .receipt-item-name {
            flex: 1;
        }
        
        .receipt-item-details {
            text-align: right;
            color: #7f8c8d;
            font-size: 0.9em;
        }
        
        .receipt-item-subtotal {
            text-align: right;
            font-weight: bold;
            min-width: 80px;
        }
        
        .receipt-summary {
            border-top: 2px solid #2c3e50;
            padding-top: 20px;
            margin-top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        
        .total-row {
            font-weight: bold;
            font-size: 1.3em;
            color: #2c3e50;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #bdc3c7;
        }
        
        .receipt-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ecf0f1;
            color: #7f8c8d;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .action-buttons button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }
        
        .print-btn {
            background-color: #3498db;
            color: white;
        }
        
        .print-btn:hover {
            background-color: #2980b9;
        }
        
        .back-btn {
            background-color: #95a5a6;
            color: white;
        }
        
        .back-btn:hover {
            background-color: #7f8c8d;
        }
        
        @media print {
            body {
                background-color: white;
            }
            
            .receipt-container {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 20px;
            }
            
            .action-buttons {
                display: none;
            }
            
            nav {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav>
        <a href="dashboard.php"> Dashboard</a>
        <a href="index.php"> Kasir</a>
        <a href="products.php"> Kelola Produk</a>
        <a href="sales.php"> Riwayat Penjualan</a>
        <a href="?logout=1" class="logout-btn"> Logout</a>
    </nav>
    
    <div class="container">
        <div class="receipt-container" id="receiptContent">
            <div class="receipt-header">
                <h1> Sistem Kasir</h1>
                <p>Detail Penjualan</p>
            </div>
            
            <div class="receipt-info">
                <p><strong>No. Struk:</strong> <?php echo sprintf('%06d', $sale['id']); ?></p>
                <p><strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($sale['sale_date'])); ?></p>
            </div>
            
            <div class="receipt-items">
                <?php foreach ($sale_items as $item): ?>
                    <div class="receipt-item">
                        <div class="receipt-item-name">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </div>
                        <div class="receipt-item-details">
                            <?php echo $item['quantity']; ?> × Rp <?php echo number_format($item['unit_price'], 0, ',', '.'); ?>
                        </div>
                        <div class="receipt-item-subtotal">
                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="receipt-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>Rp <?php echo number_format($sale['total_amount'], 0, ',', '.'); ?></span>
                </div>
                <div class="summary-row">
                    <span>Pajak (10%):</span>
                    <span>Rp <?php echo number_format($sale['total_amount'] * 0.1, 0, ',', '.'); ?></span>
                </div>
                <div class="total-row">
                    <span>Total:</span>
                    <span>Rp <?php echo number_format($sale['total_amount'] * 1.1, 0, ',', '.'); ?></span>
                </div>
                <div class="summary-row">
                    <span>Pembayaran:</span>
                    <span>Rp <?php echo number_format($sale['payment_amount'], 0, ',', '.'); ?></span>
                </div>
                <div class="total-row" style="color: #27ae60;">
                    <span>Kembalian:</span>
                    <span>Rp <?php echo number_format($sale['change_amount'], 0, ',', '.'); ?></span>
                </div>
            </div>
            
            <div class="receipt-footer">
                <p>Terima kasih atas pembelian Anda!</p>
                <p>Silakan datang kembali.</p>
            </div>
        </div>
        
        <div class="action-buttons">
            <button onclick="window.print()" class="print-btn">
                Cetak Struk
            </button>
            <a href="sales.php" class="back-btn">
                Kembali ke Penjualan
            </a>
        </div>
    </div>
</body>
</html>
