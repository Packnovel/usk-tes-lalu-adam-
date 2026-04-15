<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

// Tangani tambah produk
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];
    
    $sql = "INSERT INTO products (name, price, stock, category) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdis", $name, $price, $stock, $category);
    $stmt->execute();
    
    $success_message = "Produk berhasil ditambahkan!";
}

// Tangani update produk
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];
    
    $sql = "UPDATE products SET name = ?, price = ?, stock = ?, category = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdisi", $name, $price, $stock, $category, $id);
    $stmt->execute();
    
    $success_message = "Produk berhasil diperbarui!";
}

// Tangani hapus produk
if (isset($_POST['delete_product'])) {
    $id = $_POST['id'];
    
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $success_message = "Produk berhasil dihapus!";
}

// Ambil semua produk
$products = array();
$sql = "SELECT * FROM products ORDER BY category, name";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1> Kelola Produk</h1>
        <p>Tambah, edit, dan kelola produk Anda</p>
    </header>
    
    <nav>
        <a href="dashboard.php"> Dashboard</a>
        <a href="index.php"> Kasir</a>
        <a href="products.php" class="active"> Kelola Produk</a>
        <?php if (isAdmin()): ?>
        <a href="users.php"> Kelola Pengguna</a>
        <?php endif; ?>
        <a href="sales.php"> Riwayat Penjualan</a>
        <a href="?logout=1" class="logout-btn"> Logout</a>
    </nav>
    
    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="message success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="products-section">
            <h2 class="section-title">Tambah Produk Baru</h2>
            <form method="post" class="add-product-form">
                <div class="form-grid">
                    <div>
                        <label class="form-label">Nama:</label>
                        <input type="text" name="name" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Harga:</label>
                        <input type="number" name="price" step="0.01" min="0" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Stok:</label>
                        <input type="number" name="stock" min="0" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Kategori:</label>
                        <input type="text" name="category" class="form-input">
                    </div>
                    <div>
                        <button type="submit" name="add_product" class="checkout-btn">Tambah Produk</button>
                    </div>
                </div>
            </form>
            
            <h2 class="section-title">Daftar Produk</h2>
            <div class="products-table-container">
                <table class="products-table">
                    <thead>
                        <tr class="table-header">
                            <th class="table-header-cell">Nama</th>
                            <th class="table-header-cell">Harga</th>
                            <th class="table-header-cell">Stok</th>
                            <th class="table-header-cell">Kategori</th>
                            <th class="table-header-cell action">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr class="table-row">
                                <td class="table-cell"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td class="table-cell price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td class="table-cell stock">
                                    <?php echo $product['stock']; ?>
                                    <?php if ($product['stock'] == 0): ?>
                                        <span class="stock-empty">(HABIS)</span>
                                    <?php elseif ($product['stock'] < 10): ?>
                                        <span class="stock-low">(Stok Rendah)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="table-cell"><?php echo htmlspecialchars($product['category']); ?></td>
                                <td class="table-cell action">
                                    <button onclick="editProduct(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>, <?php echo $product['stock']; ?>, '<?php echo htmlspecialchars($product['category']); ?>')" 
                                            class="edit-btn">
Ubah
                                    </button>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" name="delete_product" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')"
                                                class="delete-btn">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Edit Product Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3 class="modal-title">Edit Produk</h3>
            <form method="post">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label class="form-label">Nama:</label>
                    <input type="text" name="name" id="edit_name" required class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Harga:</label>
                    <input type="number" name="price" id="edit_price" step="0.01" min="0" required class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Stok:</label>
                    <input type="number" name="stock" id="edit_stock" min="0" required class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori:</label>
                    <input type="text" name="category" id="edit_category" class="form-input">
                </div>
                <div class="form-buttons">
                    <button type="submit" name="update_product" class="checkout-btn">Perbarui Produk</button>
                    <button type="button" onclick="closeEditModal()" class="clear-cart-btn">Batal</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function editProduct(id, name, price, stock, category) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_stock').value = stock;
            document.getElementById('edit_category').value = category;
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
