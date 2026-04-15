<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Tangani tambah ke keranjang
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = 1;
    
    // Cek jika produk sudah ada di keranjang
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    header('Location: index.php');
    exit();
}

// Tangani update jumlah keranjang
if (isset($_POST['update_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    
    if ($quantity > 0) {
        $_SESSION['cart'][$product_id] = $quantity;
    } else {
        unset($_SESSION['cart'][$product_id]);
    }
    
    header('Location: index.php');
    exit();
}

// Tangani hapus dari keranjang
if (isset($_POST['remove_from_cart'])) {
    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    
    header('Location: index.php');
    exit();
}

// Tangani kosongkan keranjang
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = array();
    header('Location: index.php');
    exit();
}

// Tangani checkout
if (isset($_POST['checkout'])) {
    $payment_amount = $_POST['payment_amount'];
    $total_amount = 0;
    
    // Hitung total
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $sql = "SELECT price FROM products WHERE id = $product_id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $total_amount += $product['price'] * $quantity;
        }
    }
    
    if ($payment_amount >= $total_amount && $total_amount > 0) {
        $change_amount = $payment_amount - $total_amount;
        
        // Masukkan record penjualan
        $sql = "INSERT INTO sales (total_amount, payment_amount, change_amount) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ddd", $total_amount, $payment_amount, $change_amount);
        $stmt->execute();
        $sale_id = $conn->insert_id;
        
        // Masukkan item penjualan
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $sql = "SELECT price, name FROM products WHERE id = $product_id";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                $unit_price = $product['price'];
                $subtotal = $unit_price * $quantity;
                
                $sql = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iiddd", $sale_id, $product_id, $quantity, $unit_price, $subtotal);
                $stmt->execute();
                
                // Update stok
                $sql = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $quantity, $product_id);
                $stmt->execute();
            }
        }
        
        // Simpan data struk dan kosongkan keranjang
        $_SESSION['receipt'] = array(
            'sale_id' => $sale_id,
            'total_amount' => $total_amount,
            'payment_amount' => $payment_amount,
            'change_amount' => $change_amount
        );
        $_SESSION['cart'] = array();
        
        header('Location: receipt.php');
        exit();
    } else {
        $error_message = "Jumlah pembayaran tidak valid atau keranjang kosong!";
    }
}

// Ambil produk dari database
$products = array();
$sql = "SELECT * FROM products ORDER BY category, name";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Hitung total keranjang
$cart_total = 0;
$cart_items = array();

foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $subtotal = $product['price'] * $quantity;
        $cart_items[] = array(
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        );
        $cart_total += $subtotal;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body>
    <header>
        <h1> Kasir</h1>
        <p>Sistem Transaksi Penjualan</p>
    </header>
    
    <nav>
        <a href="dashboard.php"> Dashboard</a>
        <a href="index.php" class="active"> Kasir</a>
        <a href="products.php"> Kelola Produk</a>
        <a href="sales.php"> Riwayat Penjualan</a>
        <a href="?logout=1" class="logout-btn"> Logout</a>
    </nav>
    
    <div class="container">
        <?php if (isset($error_message)): ?>
            <div class="message error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="main-content">
            <section class="products-section">
                <h2 class="section-title">📦 Produk</h2>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php if ($product['stock'] > 0): ?>
                            <div class="product-item" onclick="addToCart(<?php echo $product['id']; ?>)">
                                <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="product-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                                <div class="product-stock">Stok: <?php echo $product['stock']; ?></div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
            
            <section class="cart-section">
                <h2 class="section-title">🛒 Keranjang Belanja</h2>
                
                <div class="cart-items">
                    <?php if (empty($cart_items)): ?>
                        <p>Keranjang kosong</p>
                    <?php else: ?>
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-info">
                                    <div class="cart-item-name"><?php echo htmlspecialchars($item['product']['name']); ?></div>
                                    <div class="cart-item-price">Rp <?php echo number_format($item['product']['price'], 0, ',', '.'); ?></div>
                                </div>
                                <div class="quantity-controls">
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] - 1; ?>">
                                        <button type="submit" name="update_cart" class="quantity-btn">-</button>
                                    </form>
                                    <span class="quantity"><?php echo $item['quantity']; ?></span>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] + 1; ?>">
                                        <button type="submit" name="update_cart" class="quantity-btn">+</button>
                                    </form>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                        <button type="submit" name="remove_from_cart" class="remove-btn">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($cart_items)): ?>
                    <div class="cart-summary">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Pajak (10%):</span>
                            <span>Rp <?php echo number_format($cart_total * 0.1, 0, ',', '.'); ?></span>
                        </div>
                        <div class="total-row">
                            <span>Total:</span>
                            <span>Rp <?php echo number_format($cart_total * 1.1, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                    
                    <div class="payment-section">
                        <form method="post">
                            <input type="number" name="payment_amount" class="payment-input" 
                                   placeholder="Masukkan jumlah pembayaran" step="1000" min="0" required>
                            <button type="submit" name="checkout" class="checkout-btn">
                                ✅ Selesaikan Transaksi
                            </button>
                        </form>
                        <form method="post">
                            <button type="submit" name="clear_cart" class="clear-cart-btn">
                                🗑️ Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
    
    <script>
        function addToCart(productId) {
            const form = document.createElement('form');
            form.method = 'post';
            form.style.display = 'none';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'product_id';
            input.value = productId;
            
            const submit = document.createElement('input');
            submit.type = 'hidden';
            submit.name = 'add_to_cart';
            submit.value = '1';
            
            form.appendChild(input);
            form.appendChild(submit);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
