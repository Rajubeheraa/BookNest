<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle "Add to Cart"
if (isset($_POST['add_to_cart']) && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
}

// Handle "Update Quantity"
if (isset($_POST['update_quantity']) && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $new_qty = max(1, intval($_POST['quantity'])); // prevent 0
    $_SESSION['cart'][$product_id] = $new_qty;
}

// Handle "Remove"
if (isset($_POST['remove']) && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    unset($_SESSION['cart'][$product_id]);
}

// Fetch products in cart
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $placeholders = implode(',', array_fill(0, count($_SESSION['cart']), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute(array_keys($_SESSION['cart']));
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $id = $product['id'];
        $quantity = $_SESSION['cart'][$id];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;

        $cart_items[] = [
            'id' => $id,
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
        }
        .cart-item img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-right: 15px;
        }
        .cart-info {
            flex: 1;
            display: flex;
            align-items: center;
        }
        .cart-info div {
            margin-left: 10px;
        }
        .cart-actions {
            display: flex;
            align-items: center;
        }
        input[type="number"] {
            width: 60px;
            padding: 5px;
            text-align: center;
            margin-right: 10px;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            margin-left: 5px;
        }
        .btn-update {
            background-color: #007bff;
        }
        .btn-remove {
            background-color: #dc3545;
        }
        .btn-back {
            background-color: #28a745;
            text-decoration: none;
            padding: 10px 18px;
            display: inline-block;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn-back:hover {
            background-color: #218838;
        }
        .total {
            text-align: right;
            font-size: 18px;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Your Cart</h1>

    <?php if (empty($cart_items)) : ?>
        <p>Your cart is empty.</p>
    <?php else : ?>
        <?php foreach ($cart_items as $item) : ?>
            <div class="cart-item">
                <div class="cart-info">
                    <?php if (!empty($item['image'])) : ?>
                        <img src="../images/<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>">
                    <?php endif; ?>
                    <div>
                        <strong><?= htmlspecialchars($item['name']); ?></strong><br>
                        ₹<?= number_format($item['price'], 2); ?> × <?= $item['quantity']; ?>
                    </div>
                </div>
                <div class="cart-actions">
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                        <input type="number" name="quantity" value="<?= $item['quantity']; ?>" min="1">
                        <button type="submit" name="update_quantity" class="btn btn-update">Update Quantity</button>
                    </form>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                        <button type="submit" name="remove" class="btn btn-remove">Remove</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="total">
            Total: ₹<?= number_format($total, 2); ?>
        </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; margin-top: 20px;">
        <a href="../index.php" style="padding: 10px 20px; background: green; color: white; text-decoration: none; border-radius: 5px;">⬅ Back to Shop</a>
        <a href="order.php" style="padding: 10px 20px; background: green; color: white; text-decoration: none; border-radius: 5px;">Proceed to Buy ➡</a>
    </div>

</div>
</body>
</html>
