<?php
require_once 'config.php';
require_once 'auth.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

// Tangani login
$error_message = '';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (login($username, $password)) {
        header('Location: dashboard.php');
        exit();
    } else {
        $error_message = 'Username atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1> Login</h1>
        <p>Silakan login untuk melanjutkan</p>
    </header>
    
    <div class="container">
        <div class="login-container">
            <?php if ($error_message): ?>
                <div class="message error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" class="login-form">
                <div class="form-group">
                    <label class="form-label">Username:</label>
                    <input type="text" name="username" required class="form-input" autofocus>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password:</label>
                    <input type="password" name="password" required class="form-input">
                </div>
                
                <button type="submit" name="login" class="checkout-btn">Login</button>
            </form>
            
            <div class="demo-info">
                <h4>Akun Demo:</h4>
                <p><strong>Admin:</strong> admin / admin123 <span class="role-badge admin">Admin</span></p>
                <p><strong>Petugas:</strong> petugas / petugas123 <span class="role-badge petugas">Petugas</span></p>
            </div>
        </div>
    </div>
</body>
</html>
