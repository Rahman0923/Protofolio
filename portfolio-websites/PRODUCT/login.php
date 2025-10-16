<?php
session_start();
if (isset($_SESSION['username'])) {
    header('Location: list_product.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko</title>
    <style>
        * {margin: 0; padding: 0; box-sizing: border-box;}
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        h2 {text-align: center; margin-bottom: 30px; color: #333;}
        .form-group {margin-bottom: 20px;}
        .form-group label {display: block; margin-bottom: 8px; font-weight: bold; color: #333;}
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group input:focus {outline: none; border-color: #667eea;}
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-login:hover {transform: translateY(-2px);}
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-error {background: #fee; color: #c33; border: 1px solid #fcc;}
        .alert-success {background: #efe; color: #3c3; border: 1px solid #cfc;}
        .demo-info {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        .demo-info h3 {font-size: 14px; margin-bottom: 8px;}
        .demo-info p {font-size: 13px; color: #666; margin: 4px 0;}
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Toko</h2>
        
        <?php
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-error">Username atau password salah!</div>';
        }
        if (isset($_GET['status']) && $_GET['status'] == 'logout') {
            echo '<div class="alert alert-success">Anda telah berhasil logout.</div>';
        }
        ?>
        
        <form action="proses_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <div class="demo-info">
            <h3>Akun Demo:</h3>
            <p><strong>Username:</strong> admin</p>
            <p><strong>Password:</strong> 12345</p>
        </div>
    </div>
</body>
</html>