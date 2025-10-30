<?php
require 'db.php';

if(isset($_GET['code'])){
    $code = $_GET['code'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE activation_code=?");
    $stmt->execute([$code]);
    $user = $stmt->fetch();

    if($user){
        $stmt = $pdo->prepare("UPDATE users SET status='ACTIVE', activation_code=NULL WHERE id=?");
        $stmt->execute([$user['id']]);
        header("Location: index.php?activated=1");
        exit;
    } else {
        echo "Kode aktivasi tidak valid!";
    }
} else {
    echo "Kode aktivasi tidak ditemukan!";
}
