<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$popup = "";
$popupType = "";

// Tambah Produk
if(isset($_POST['add'])){
    $stmt = $pdo->prepare("INSERT INTO products (name,description,price,quantity) VALUES (?,?,?,?)");
    $stmt->execute([$_POST['name'],$_POST['description'],$_POST['price'],$_POST['quantity']]);
    $popup = "Produk berhasil ditambahkan!";
    $popupType = "success";
}

// Edit Produk
if(isset($_POST['edit'])){
    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, quantity=? WHERE id=?");
    $stmt->execute([$_POST['name'],$_POST['description'],$_POST['price'],$_POST['quantity'],$_POST['id']]);
    $popup = "Produk berhasil diperbarui!";
    $popupType = "success";
}

// Hapus Produk
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    $popup = "Produk berhasil dihapus!";
    $popupType = "success";
}

$product_edit = null;
if(isset($_GET['edit'])){
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $product_edit = $stmt->fetch();
}

$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Produk</title>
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
table{width:100%; border-collapse:collapse; border-radius:12px; overflow:hidden; box-shadow:0 10px 20px rgba(0,0,0,0.1);}
th,td{padding:12px 15px; text-align:left;}
th{background:#6c63ff; color:#fff;}
tr:nth-child(even){background:#f8f8f8;}
tr:hover{background:#eaeaff;}
.btn{padding:6px 12px; border-radius:8px; border:none; cursor:pointer; font-size:14px; font-weight:500; transition:0.3s; color:#fff; text-decoration:none; margin-right:5px;}
.btn-edit{background:#28a745;} .btn-edit:hover{background:#218838;}
.btn-delete{background:#dc3545;} .btn-delete:hover{background:#c82333;}

/* Form Tambah/Edit */
.form-card{background:#f9f9f9; padding:20px; border-radius:10px; margin-bottom:25px;}
.form-card input, .form-card textarea{width:100%; padding:10px 12px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; font-size:15px; transition:0.3s;}
.form-card input:focus, .form-card textarea:focus{border-color:#6c63ff; box-shadow:0 0 5px rgba(108,99,255,0.3);}
.form-card button{padding:12px 20px; border:none; border-radius:8px; background:#6c63ff; color:#fff; font-size:16px; cursor:pointer; transition:0.3s;}
.form-card button:hover{background:#574fd6;}

/* Popup */
.popup{position:fixed; top:20px; right:20px; background:#fff; padding:18px 28px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.2); font-weight:500; display:none; justify-content:space-between; align-items:center; min-width:280px; z-index:1000; animation: slideIn 0.5s forwards;}
.popup.success{border-left:5px solid #28a745;}
.popup.error{border-left:5px solid #dc3545;}
.popup button{background:transparent; border:none; font-size:18px; cursor:pointer; color:#333;}
@keyframes slideIn{from{opacity:0; transform: translateX(100%);} to{opacity:1; transform: translateX(0);}}

/* Modal Konfirmasi Hapus */
#deleteModal{display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:9999;}
#deleteModal .modal-content{background:#fff; padding:25px 30px; border-radius:12px; text-align:center; width:320px; box-shadow:0 10px 25px rgba(0,0,0,0.3);}
#deleteModal button{padding:10px 20px; border:none; border-radius:8px; cursor:pointer; margin:5px; font-weight:500;}
#deleteModal #confirmDelete{background:#dc3545; color:#fff;}
#deleteModal #cancelDelete{background:#ccc; color:#333;}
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
            <h2><?= $product_edit ? "Edit Produk" : "Tambah Produk" ?></h2>
            <div class="form-card">
                <form method="post">
                    <?php if($product_edit): ?>
                        <input type="hidden" name="id" value="<?= $product_edit['id'] ?>">
                    <?php endif; ?>
                    <input type="text" name="name" placeholder="Nama Produk" value="<?= $product_edit['name'] ?? '' ?>" required>
                    <textarea name="description" placeholder="Deskripsi"><?= $product_edit['description'] ?? '' ?></textarea>
                    <input type="number" name="price" placeholder="Harga" value="<?= $product_edit['price'] ?? '' ?>" required>
                    <input type="number" name="quantity" placeholder="Qty" value="<?= $product_edit['quantity'] ?? '' ?>" required>
                    <button type="submit" name="<?= $product_edit ? 'edit' : 'add' ?>"><?= $product_edit ? 'Update' : 'Tambah' ?></button>
                </form>
            </div>
        </div>

        <div class="card">
            <h3>Daftar Produk</h3>
            <?php if(count($products)==0): ?>
                <p>Belum ada produk.</p>
            <?php else: ?>
            <table>
                <tr>
                    <th>ID</th><th>Nama</th><th>Deskripsi</th><th>Harga</th><th>Qty</th><th>Aksi</th>
                </tr>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['description']) ?></td>
                    <td><?= number_format($p['price'],2,",",".") ?></td>
                    <td><?= $p['quantity'] ?></td>
                    <td>
                        <a href="products.php?edit=<?= $p['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="#" class="btn btn-delete" data-id="<?= $p['id'] ?>" onclick="confirmDelete(this)">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Popup notifikasi -->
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

<!-- Modal Konfirmasi Hapus -->
<div id="deleteModal">
    <div class="modal-content">
        <h3>Konfirmasi Hapus</h3>
        <p>Apakah Anda yakin ingin menghapus produk ini?</p>
        <button id="confirmDelete">Hapus</button>
        <button id="cancelDelete">Batal</button>
    </div>
</div>

<script>
let deleteId = null;
function confirmDelete(el){
    deleteId = el.getAttribute('data-id');
    document.getElementById('deleteModal').style.display='flex';
}

document.getElementById('cancelDelete').addEventListener('click', function(){
    document.getElementById('deleteModal').style.display='none';
});

document.getElementById('confirmDelete').addEventListener('click', function(){
    window.location.href = 'products.php?delete=' + deleteId;
});
</script>

</body>
</html>
