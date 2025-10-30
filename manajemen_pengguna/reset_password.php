<?php
require 'db.php';

if(!isset($_GET['token'])){
    die("Token tidak ditemukan!");
}

$token = $_GET['token'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token=?");
$stmt->execute([$token]);
$user = $stmt->fetch();

if(!$user){
    die("Token tidak valid atau sudah digunakan!");
}

// Reset password
if(isset($_POST['reset'])){
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if($new === $confirm){
        $stmt = $pdo->prepare("UPDATE users SET password=?, reset_token=NULL WHERE id=?");
        $stmt->execute([password_hash($new,PASSWORD_DEFAULT), $user['id']]);
        $success = "Password berhasil diubah! <a href='index.php'>Login sekarang</a>";
    } else {
        $error = "Password baru tidak cocok!";
    }
}
?>

<h2>Reset Password</h2>
<form method="post">
    Password Baru: <input type="password" name="new_password" required><br>
    Konfirmasi Password Baru: <input type="password" name="confirm_password" required><br>
    <button type="submit" name="reset">Ubah Password</button>
</form>

<?php
if(isset($success)) echo "<p style='color:green;'>$success</p>";
if(isset($error)) echo "<p style='color:red;'>$error</p>";
?>
