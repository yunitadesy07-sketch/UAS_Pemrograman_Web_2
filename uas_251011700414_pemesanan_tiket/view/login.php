<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pemesanan Tiket</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #71b7e6, #9b59b6); height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { background-color: #fff; padding: 40px 30px; border-radius: 10px; box-shadow: 0 15px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .container h2 { text-align: center; margin-bottom: 25px; color: #333; font-weight: 600; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; outline: none; }
        .btn { width: 100%; padding: 12px; background: #9b59b6; border: none; border-radius: 5px; color: white; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .btn:hover { background: #8e44ad; }
        .footer-text { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer-text a { color: #9b59b6; text-decoration: none; font-weight: 600; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .alert-error { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login Sistem</h2>
        
        <?php
        if(isset($_GET['msg'])) {
            if($_GET['msg'] == 'registered') {
                echo "<div class='alert-success'>Registrasi berhasil! Silakan login.</div>";
            } else if($_GET['msg'] == 'failed') {
                echo "<div class='alert-error'>Username atau kata sandi salah.</div>";
            }
        }
        ?>

        <form action="../controller/AuthController.php" method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            
            <div class="input-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>
            
            <button type="submit" name="login" class="btn">Masuk</button>
        </form>
        
        <div class="footer-text">
            Belum punya akun? <a href="register.php">Registrasi di sini</a>
        </div>
    </div>
</body>
</html>