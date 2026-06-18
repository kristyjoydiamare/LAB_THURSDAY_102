<?php
include "config.php";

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
INSERT INTO products(name,description,price,stock,category_id,supplier_id)
VALUES('$name','$desc',$price,$stock,$cat,$sup)
");

header("Location: index.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body
{font-family:Arial;
background:wheat;
}
.box{
    width:400px;
    margin:50px auto;
    background:white;
    padding:20px;}
input,textarea,select{
    width:100%;
    padding:10px;
    margin:8px 0;
}
button{
    width:100%;
    padding:10px;
    background:#007bff;color:white;}
</style>
</head>

<body>

<div class="box">
<h2>Add Product</h2>

<form method="POST">

<input name="name" placeholder="Name" required>
<textarea name="description" placeholder="Description" required></textarea>
<input type="number" step="0.01" name="price" placeholder="Price" required>
<input type="number" name="stock" placeholder="Stock" required>

<select name="category_id" required>
<option value="">Category</option>
<?php while($c=$categories->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
<?php endwhile; ?>
</select>

<select name="supplier_id" required>
<option value="">Supplier</option>
<?php while($s=$suppliers->fetch_assoc()): ?>
<option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
<?php endwhile; ?>
</select>

<button>Save</button>

</form>
</div>

</body>
</html>