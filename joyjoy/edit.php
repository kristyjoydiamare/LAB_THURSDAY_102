<?php
include "config.php";

$id = (int)$_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

$categories = $conn->query("SELECT id,name FROM categories");
$suppliers = $conn->query("SELECT id,name FROM suppliers");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

$name = $conn->real_escape_string($_POST['name']);
$desc = $conn->real_escape_string($_POST['description']);
$price = (float)$_POST['price'];
$stock = (int)$_POST['stock'];
$cat = (int)$_POST['category_id'];
$sup = (int)$_POST['supplier_id'];

$conn->query("
UPDATE products SET
name='$name',
description='$desc',
price=$price,
stock=$stock,
category_id=$cat,
supplier_id=$sup
WHERE id=$id
");

header("Location: index.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

<style>
body{font-family:Arial;background:#f4f6f9;}
.box{width:400px;margin:50px auto;background:white;padding:20px;}
input,textarea,select{width:100%;padding:10px;margin:8px 0;}
button{width:100%;padding:10px;background:#28a745;color:white;}
</style>
</head>

<body>

<div class="box">

<h2>Edit Product</h2>

<form method="POST">

<input name="name" value="<?= $product['name'] ?>">
<textarea name="description"><?= $product['description'] ?></textarea>
<input type="number" step="0.01" name="price" value="<?= $product['price'] ?>">
<input type="number" name="stock" value="<?= $product['stock'] ?>">

<select name="category_id">
<?php while($c=$categories->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>"
<?= $c['id']==$product['category_id']?'selected':'' ?>>
<?= $c['name'] ?>
</option>
<?php endwhile; ?>
</select>

<select name="supplier_id">
<?php while($s=$suppliers->fetch_assoc()): ?>
<option value="<?= $s['id'] ?>"
<?= $s['id']==$product['supplier_id']?'selected':'' ?>>
<?= $s['name'] ?>
</option>
<?php endwhile; ?>
</select>

<button>Update</button>

</form>

</div>

</body>
</html>