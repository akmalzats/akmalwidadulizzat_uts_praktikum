<?php
require 'db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek email sudah ada
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->fetch()){
        $message = "Email sudah terdaftar!";
        $msgType = "error";
    } else {
        $passwordHash = password_hash($password,PASSWORD_DEFAULT);
        $activation_code = bin2hex(random_bytes(32));
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password,activation_code) VALUES (?,?,?,?)");
        $stmt->execute([$name,$email,$passwordHash,$activation_code]);
        
        // Link aktivasi
        $activation_link = "http://localhost/manajemen_pengguna/activate.php?code=$activation_code";
        $message = "Registrasi berhasil! Klik link ini untuk aktivasi: <a href='$activation_link'>Aktivasi Akun</a>";
        $msgType = "success";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi Admin Gudang</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Roboto', sans-serif; }
body {
    height: 100vh;
    background: linear-gradient(135deg, #6A11CB, #2575FC);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card Form */
.register-card {
    background: rgba(255,255,255,0.95);
    padding: 40px 35px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    width: 380px;
    text-align: center;
    position: relative;
    transition: 0.3s;
}
.register-card:hover { transform: translateY(-5px); }
.register-card h2 { margin-bottom: 25px; font-weight: 700; color: #333; }
.input-group { margin-bottom: 20px; }
.input-group input {
    width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid #ccc;
    font-size: 15px; outline: none; transition: 0.3s;
}
.input-group input:focus {
    border-color: #2575FC;
    box-shadow: 0 0 5px rgba(37,117,252,0.5);
}
.register-card button {
    width: 100%; padding: 12px; border: none; border-radius: 8px;
    background: #2575FC; color: #fff; font-size: 16px; font-weight: 500;
    cursor: pointer; transition: 0.3s;
}
.register-card button:hover { background: #6A11CB; }
.links { margin-top: 15px; font-size: 14px; }
.links a { text-decoration: none; color: #2575FC; transition: 0.3s; }
.links a:hover { color: #6A11CB; }

/* Popup */
.popup {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: #fff;
    color: #333;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    display: none;
    z-index: 999;
    min-width: 250px;
    text-align: center;
}
.popup.success { border-left: 5px solid green; }
.popup.error { border-left: 5px solid red; }
.popup a { color: #2575FC; text-decoration: underline; }
.popup.show { display: block; animation: slideDown 0.5s ease; }
@keyframes slideDown {
    from { opacity: 0; transform: translate(-50%, -50px); }
    to { opacity: 1; transform: translate(-50%, 0); }
}
</style>
</head>
<body>

<div class="register-card">
    <h2>Registrasi Admin Gudang</h2>

    <form method="post">
        <div class="input-group">
            <input type="text" name="name" placeholder="Nama Lengkap" required>
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" name="register">Daftar</button>
    </form>

    <div class="links">
        <a href="index.php">Login</a>
    </div>
</div>

<!-- Popup -->
<div id="popup" class="popup <?php if(isset($msgType)) echo $msgType; ?>">
    <?php if(isset($message)) echo $message; ?>
</div>

<script>
window.onload = function(){
    var popup = document.getElementById("popup");
    if(popup.innerHTML.trim() !== ""){
        popup.classList.add("show");
        // Hilang otomatis setelah 5 detik
        setTimeout(function(){
            popup.classList.remove("show");
        }, 5000);
    }
};
</script>

</body>
</html>
