<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$popup = "";
$popupType = "";

// Update Nama
if(isset($_POST['update_name'])){
    $stmt = $pdo->prepare("UPDATE users SET name=? WHERE id=?");
    $stmt->execute([$_POST['name'],$_SESSION['user_id']]);
    $_SESSION['user_name'] = $_POST['name'];
    $popup = "Nama berhasil diupdate!";
    $popupType = "success";
}

// Ganti Password
if(isset($_POST['change_password'])){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if(password_verify($current,$user['password'])){
        if($new === $confirm){
            $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['user_id']]);
            $popup = "Password berhasil diubah!";
            $popupType = "success";
        } else {
            $popup = "Password baru tidak cocok!";
            $popupType = "error";
        }
    } else {
        $popup = "Password lama salah!";
        $popupType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil User</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',sans-serif;}
body{background:#f4f6f8; min-height:100vh;}
.container{display:flex; max-width:1200px; margin:auto; padding:30px;}
.sidebar{
    width:220px; background:#6c63ff; color:#fff; border-radius:12px; padding:20px; display:flex; flex-direction:column;
}
.sidebar h2{margin-bottom:30px; font-size:20px; text-align:center;}
.sidebar nav a{
    color:#fff; text-decoration:none; margin-bottom:15px; padding:12px 15px; border-radius:8px; display:flex; align-items:center; transition:0.3s; font-weight:500;
}
.sidebar nav a:hover{background:#574fd6;}
.sidebar .icon{margin-right:10px; font-size:18px;}
.main{flex:1; margin-left:20px;}
.card{background:#fff; border-radius:12px; padding:20px; margin-bottom:20px; box-shadow:0 10px 20px rgba(0,0,0,0.1);}
h2,h3{color:#333; margin-bottom:15px;}

/* Form card */
.form-card{background:#f9f9f9; padding:20px; border-radius:10px; margin-bottom:25px;}
.form-card input{width:100%; padding:10px 12px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; font-size:15px; transition:0.3s;}
.form-card input:focus{border-color:#6c63ff; box-shadow:0 0 5px rgba(108,99,255,0.3);}
.form-card button{padding:12px 20px; border:none; border-radius:8px; background:#6c63ff; color:#fff; font-size:16px; cursor:pointer; transition:0.3s;}
.form-card button:hover{background:#574fd6;}

/* Popup */
.popup{position:fixed; top:20px; right:20px; background:#fff; padding:18px 28px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.2); font-weight:500; display:none; justify-content:space-between; align-items:center; min-width:280px; z-index:1000;}
.popup.success{border-left:5px solid #28a745;}
.popup.error{border-left:5px solid #dc3545;}
.popup button{background:transparent; border:none; font-size:18px; cursor:pointer; color:#333;}
</style>
</head>
<body>

<div class="container">
    <div class="sidebar">
        <h2>Admin Gudang</h2>
        <nav>
            <a href="dashboard.php"><span class="icon">🏠</span> Dashboard</a>
            <a href="products.php"><span class="icon">📦</span> Kelola Produk</a>
            <a href="user_profile.php"><span class="icon">👤</span> Profil</a>
            <a href="logout.php"><span class="icon">🚪</span> Logout</a>
        </nav>
    </div>
    <div class="main">
        <div class="card">
            <h2>Profil <?= htmlspecialchars($user['name']); ?></h2>

            <h3>Update Nama</h3>
            <div class="form-card">
                <form method="post">
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
                    <button type="submit" name="update_name">Update Nama</button>
                </form>
            </div>

            <h3>Ganti Password</h3>
            <div class="form-card">
                <form method="post">
                    <input type="password" name="current_password" placeholder="Password Lama" required>
                    <input type="password" name="new_password" placeholder="Password Baru" required>
                    <input type="password" name="confirm_password" placeholder="Konfirmasi Password Baru" required>
                    <button type="submit" name="change_password">Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Popup -->
<?php if($popup): ?>
<div class="popup <?= $popupType ?>" id="popup">
    <?= htmlspecialchars($popup) ?>
    <button onclick="document.getElementById('popup').style.display='none'">&times;</button>
</div>
<script>
const popup = document.getElementById('popup');
popup.style.display = 'flex';
setTimeout(()=>{popup.style.display='none'},4000);
</script>
<?php endif; ?>

</body>
</html>
