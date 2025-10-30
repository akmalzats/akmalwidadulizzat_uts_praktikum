<?php
require 'db.php';

$popup = "";
$popupType = "";

if(isset($_POST['send'])){
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='ACTIVE'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user){
        $token = bin2hex(random_bytes(32));
        $stmt = $pdo->prepare("UPDATE users SET reset_token=? WHERE id=?");
        $stmt->execute([$token, $user['id']]);

        $reset_link = "http://localhost/manajemen_pengguna/reset_password.php?token=$token";

        $popup = "Link reset password: <a href='$reset_link'>Klik di sini untuk reset password</a>";
        $popupType = "success";
    } else {
        $popup = "Email tidak ditemukan atau akun belum aktif.";
        $popupType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Lupa Password</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
* { box-sizing:border-box; margin:0; padding:0; font-family:'Roboto', sans-serif; }
body { background:#f5f5f5; padding:20px; }
.container { max-width:500px; margin:auto; background:#fff; padding:25px 30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
h2 { color:#333; margin-bottom:15px; }

/* Tombol kembali */
.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 20px;
    background: #2575FC;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: 0.3s;
}
.back-btn:hover { background: #6A11CB; color:#fff; }

/* Form card */
.form-card { background:#f9f9f9; padding:20px; border-radius:10px; margin-bottom:25px; }
.form-card input {
    width:100%; padding:10px 12px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; font-size:15px; transition:0.3s;
}
.form-card input:focus { border-color:#2575FC; box-shadow:0 0 5px rgba(37,117,252,0.5); }
.form-card button {
    padding:12px 20px; border:none; border-radius:8px; background:#2575FC; color:#fff; font-size:16px; cursor:pointer; transition:0.3s;
}
.form-card button:hover { background:#6A11CB; }

/* Popup */
.popup {
    position: fixed; top:20px; left:50%; transform:translateX(-50%);
    background:#fff; padding:15px 25px; border-radius:8px;
    box-shadow:0 5px 20px rgba(0,0,0,0.3); display:none; z-index:999;
    min-width:250px; text-align:center;
}
.popup.success { border-left:5px solid green; }
.popup.error { border-left:5px solid red; }
.popup.show { display:block; animation: slideDown 0.5s ease; }
@keyframes slideDown { from { opacity:0; transform: translate(-50%, -50px); } to { opacity:1; transform: translate(-50%,0); } }
</style>
</head>
<body>

<div class="container">
    <h2>Lupa Password</h2>
    <a class="back-btn" href="index.php">← Kembali Login</a>

    <div class="form-card">
        <form method="post">
            <input type="email" name="email" placeholder="Masukkan Email" required>
            <button type="submit" name="send">Kirim Link Reset</button>
        </form>
    </div>
</div>

<!-- Popup -->
<div id="popup" class="popup <?= $popupType ?>"><?= $popup ?></div>

<script>
window.onload = function(){
    var popup = document.getElementById("popup");
    if(popup.innerHTML.trim() !== ""){
        popup.classList.add("show");
        setTimeout(function(){ popup.classList.remove("show"); }, 5000);
    }
};
</script>

</body>
</html>
