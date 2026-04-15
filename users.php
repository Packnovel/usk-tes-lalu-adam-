<?php
require_once 'config.php';
require_once 'auth.php';

requireAdmin();

// Tangani tambah pengguna
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // Plain text password
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];
    
    $sql = "INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $password, $full_name, $role);
    $stmt->execute();
    
    $success_message = "Pengguna berhasil ditambahkan!";
}

// Tangani update pengguna
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];
    
    // Update password hanya jika diisi
    if (!empty($_POST['password'])) {
        $password = $_POST['password']; // Plain text password
        $sql = "UPDATE users SET username = ?, password = ?, full_name = ?, role = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $username, $password, $full_name, $role, $id);
    } else {
        $sql = "UPDATE users SET username = ?, full_name = ?, role = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $username, $full_name, $role, $id);
    }
    
    $stmt->execute();
    
    $success_message = "Pengguna berhasil diperbarui!";
}

// Tangani hapus pengguna
if (isset($_POST['delete_user'])) {
    $id = $_POST['id'];
    
    // Cegah hapus pengguna saat ini
    if ($id != $_SESSION['user_id']) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $success_message = "Pengguna berhasil dihapus!";
    }
}

// Ambil semua pengguna
$users = array();
$sql = "SELECT * FROM users ORDER BY role, full_name";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1> Kelola Pengguna</h1>
        <p>Tambah, edit, dan kelola pengguna sistem</p>
    </header>
    
    <nav>
        <a href="dashboard.php"> Dashboard</a>
        <a href="index.php"> Kasir</a>
        <a href="products.php"> Kelola Produk</a>
        <a href="users.php" class="active"> Kelola Pengguna</a>
        <a href="sales.php"> Riwayat Penjualan</a>
        <a href="?logout=1" class="logout-btn"> Logout</a>
    </nav>
    
    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="message success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="users-section">
            <h2 class="section-title">Tambah Pengguna Baru</h2>
            <form method="post" class="add-user-form">
                <div class="form-grid">
                    <div>
                        <label class="form-label">Username:</label>
                        <input type="text" name="username" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Password:</label>
                        <input type="password" name="password" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Nama Lengkap:</label>
                        <input type="text" name="full_name" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Role:</label>
                        <select name="role" required class="form-input">
                            <option value="">Pilih Role</option>
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" name="add_user" class="checkout-btn">Tambah Pengguna</button>
                    </div>
                </div>
            </form>
            
            <h2 class="section-title">Daftar Pengguna</h2>
            <div class="users-table-container">
                <table class="users-table">
                    <thead>
                        <tr class="table-header">
                            <th class="table-header-cell">Username</th>
                            <th class="table-header-cell">Nama Lengkap</th>
                            <th class="table-header-cell">Role</th>
                            <th class="table-header-cell">Dibuat</th>
                            <th class="table-header-cell action">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="table-row">
                                <td class="table-cell"><?php echo htmlspecialchars($user['username']); ?></td>
                                <td class="table-cell"><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td class="table-cell">
                                    <span class="role-badge <?php echo $user['role']; ?>">
                                        <?php echo $user['role'] === 'admin' ? 'Admin' : 'Petugas'; ?>
                                    </span>
                                </td>
                                <td class="table-cell"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                <td class="table-cell action">
                                    <button onclick="editUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo htmlspecialchars($user['full_name']); ?>', '<?php echo $user['role']; ?>')" 
                                            class="edit-btn">
Ubah
                                    </button>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" name="delete_user" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')"
                                                class="delete-btn">
                                            Hapus
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Edit User Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3 class="modal-title">Edit Pengguna</h3>
            <form method="post">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label class="form-label">Username:</label>
                    <input type="text" name="username" id="edit_username" required class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Password (kosongkan jika tidak diubah):</label>
                    <input type="password" name="password" id="edit_password" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Lengkap:</label>
                    <input type="text" name="full_name" id="edit_full_name" required class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Role:</label>
                    <select name="role" id="edit_role" required class="form-input">
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-buttons">
                    <button type="submit" name="update_user" class="checkout-btn">Perbarui Pengguna</button>
                    <button type="button" onclick="closeEditModal()" class="clear-cart-btn">Batal</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function editUser(id, username, fullName, role) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_full_name').value = fullName;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_password').value = '';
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
