<?php
session_start();
include '../includes/db.php';

$user_id = $_SESSION['user_id']; // Temporary fixed user (login system lekunte)

/* ===============================
   ADD TO CART
=================================*/
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];

    // Check if product already exists for this user
    $stmt = $conn->prepare("SELECT * FROM cart WHERE product_id = ? AND user_id = ?");
    $stmt->execute([$product_id, $user_id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        // Increase quantity
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?");
        $update->execute([$product_id, $user_id]);
    } else {
        // Insert new product
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert->execute([$user_id, $product_id]);
    }

    header("Location: cart.php");
    exit();
}


/* ===============================
   REMOVE (Decrease Quantity)
=================================*/
if (isset($_GET['remove'])) {

    $remove_id = $_GET['remove'];

    // Get current quantity
    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$remove_id, $user_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        if ($item['quantity'] > 1) {
            $update = $conn->prepare("UPDATE cart SET quantity = quantity - 1 WHERE id = ? AND user_id = ?");
            $update->execute([$remove_id, $user_id]);
        } else {
            $delete = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $delete->execute([$remove_id, $user_id]);
        }
    }

    header("Location: cart.php");
    exit();
}


/* ===============================
   FETCH CART ITEMS
=================================*/

$stmt = $conn->prepare("
    SELECT cart.id, products.name, products.price,
           products.image, cart.quantity
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #ddd;
        }

        .cart-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .cart-left img {
            width: 70px;
        }

        .cart-info h4 {
            margin: 0;
        }

        .cart-info p {
            margin: 5px 0;
            color: gray;
        }

        .cart-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-remove {
            background: #007bff;
            color: white;
        }

        .btn-remove:hover {
            background: #0056b3;
        }

        .total-section {
            text-align: center;
            margin-top: 30px;
            font-size: 20px;
            font-weight: bold;
        }

        .bottom-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .btn-back {
            background: #28a745;
            color: white;
        }

        .btn-checkout {
            background: #28a745;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .empty {
            text-align: center;
            font-size: 18px;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Your Cart</h2>

<?php if (empty($cart_items)) : ?>
    <p class="empty">Your cart is empty.</p>
<?php else : ?>

    <?php foreach ($cart_items as $item) : 
        $item_total = $item['price'] * $item['quantity'];
        $total += $item_total;
    ?>

    <div class="cart-item">
        <div class="cart-left">
           <img src="../images/<?php echo $item['image']; ?>" width="70">
            <div class="cart-info">
                <h4><?= htmlspecialchars($item['name']); ?></h4>
                <p>$<?= number_format($item['price'], 2); ?> x <?= $item['quantity']; ?></p>
            </div>
        </div>

        <div class="cart-actions">
            <strong>$<?= number_format($item_total, 2); ?></strong>
            <a class="btn btn-remo ve" href="cart.php?remove=<?= $item['id']; ?>">Remove</a>
        </div>
    </div>

    <?php endforeach; ?>

    <div class="total-section">
        Total: $<?= number_format($total, 2); ?>
    </div>

    <div class="bottom-buttons">
        <a class="btn btn-back" href="../index.php">Back to Shop</a>
       <a class="btn btn-checkout" href="checkout.php">Proceed to Checkout</a>
    </div>

<?php endif; ?>

</div>

</body>
</html>