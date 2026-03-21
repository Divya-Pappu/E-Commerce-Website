<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT products.name, products.price, cart.quantity
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<style>
body{
font-family:Arial;
background:#f5f5f5;
padding:40px;
}

.box{
background:white;
padding:30px;
max-width:600px;
margin:auto;
border-radius:10px;
}

h2{
text-align:center;
}

.item{
display:flex;
justify-content:space-between;
padding:10px 0;
border-bottom:1px solid #ddd;
}

.total{
font-size:20px;
font-weight:bold;
text-align:right;
margin-top:20px;
}

.btn{
display:block;
margin-top:20px;
text-align:center;
padding:12px;
background:#28a745;
color:white;
text-decoration:none;
border-radius:6px;
}
</style>
</head>

<body>

<div class="box">

<h2>Checkout</h2>

<?php foreach($items as $item): 
$item_total = $item['price'] * $item['quantity'];
$total += $item_total;
?>

<div class="item">
<span><?= $item['name'] ?> (x<?= $item['quantity'] ?>)</span>
<span>$<?= number_format($item_total,2) ?></span>
</div>

<?php endforeach; ?>

<div class="total">
Total: $<?= number_format($total,2) ?>
</div>

<a class="btn" href="../index.php">Place Order</a>

</div>

</body>
</html>