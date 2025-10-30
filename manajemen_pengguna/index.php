<?php
session_start();
require 'db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='ACTIVE'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['message'] = [
            'type' => 'success',
            'text' => 'Login berhasil! Selamat datang, '.$user['name'].'!'
        ];
        header("Location: dashboard.php");
        exit;
    } else {
        $popup = ['type'=>'error','text'=>'Email/password salah atau akun belum aktif.'];
    }
}
if(isset($_GET['activated'])){
    $popup = ['type'=>'success','text'=>'Akun berhasil diaktifkan, silakan login!'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin Gudang</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',sans-serif;}
body{height:100vh; display:flex; justify-content:center; align-items:center; background:linear-gradient(135deg,#6A11CB,#2575FC);}
.login-card{background:rgba(255,255,255,0.95); padding:40px 35px; border-radius:15px; box-shadow:0 20px 40px rgba(0,0,0,0.25); width:400px; text-align:center; transition:0.3s;}
.login-card:hover{transform:translateY(-5px);}
.login-card h2{margin-bottom:30px;color:#333;}
.input-group{position:relative;margin-bottom:20px;}
.input-group input{width:100%;padding:12px 40px 12px 12px;border-radius:8px;border:1px solid #ccc;font-size:15px;outline:none;transition:0.3s;}
.input-group input:focus{border-color:#2575FC; box-shadow:0 0 5px rgba(37,117,252,0.5);}
.input-group i{position:absolute; right:12px; top:50%; transform:translateY(-50%); color:#999; font-size:18px;}
.login-card button{width:100%; padding:12px; border:none; border-radius:8px; background: linear-gradient(135deg,#6A11CB,#2575FC); color:#fff; font-size:16px; font-weight:500; cursor:pointer; transition:0.3s;}
.login-card button:hover{background: linear-gradient(135deg,#2575FC,#6A11CB);}
.links{margin-top:15px; font-size:14px;}
.links a{text-decoration:none; color:#2575FC; transition:0.3s;}
.links a:hover{color:#fff;}

/* Popup */
.popup{position:fixed; top:20px; right:20px; background:#fff; padding:18px 28px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.2); font-weight:500; display:flex; justify-content:space-between; align-items:center; min-width:280px; z-index:1000; animation: slideIn 0.5s forwards;}
.popup.success{border-left:5px solid #28a745;}
.popup.error{border-left:5px solid #dc3545;}
.popup button{background:transparent; border:none; font-size:18px; cursor:pointer; color:#333;}
@keyframes slideIn{from{opacity:0; transform: translateX(100%);} to{opacity:1; transform: translateX(0);}}
</style>
</head>
<body>

<div class="login-card">
    <h2>Login Admin Gudang</h2>
    <form method="post">
        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
            <i class="fa fa-envelope"></i>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
            <i class="fa fa-lock"></i>
        </div>
        <button type="submit" name="login">Login</button>
    </form>

    <div class="links">
        <a href="register.php">Daftar Akun</a> | 
        <a href="forgot_password.php">Lupa Password?</a>
    </div>
</div>

<?php if(isset($popup)): ?>
    <div class="popup <?= $popup['type'] ?>" id="popup">
        <?= $popup['text'] ?>
        <button onclick="document.getElementById('popup').style.display='none'">&times;</button>
    </div>
    <script>
        setTimeout(() => {
            const popup = document.getElementById('popup');
            if(popup) popup.style.display='none';
        }, 4000);
    </script>
<?php endif; ?>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
