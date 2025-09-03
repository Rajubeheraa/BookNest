<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include('../includes/db.php');

if (isset($_POST['place_order'])) {
    $user_id  = $_SESSION['user_id'];
    $full_name = $_POST['full_name'];
    $mobile    = $_POST['mobile'];
    $house_no  = $_POST['house_no'];
    $area      = $_POST['area'];
    $pincode   = $_POST['pincode'];
    $city      = $_POST['city'];

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, full_name, mobile, house_no, area, pincode, city) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $full_name, $mobile, $house_no, $area, $pincode, $city]);

    $order_id = $conn->lastInsertId();

    // Insert order items
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$order_id, $product_id, $quantity]);
    }

    // Clear cart after placing order
    unset($_SESSION['cart']);

    echo "<div style='text-align:center; margin-top:40px;'>
            <p style='color:green; font-size:18px;'>Order placed successfully!</p>
            <a href='../index.php' 
               style='display:inline-block; margin-top:15px; padding:10px 20px; background:#28a745; color:#fff; 
                      text-decoration:none; border-radius:5px; font-weight:bold;'>
                Go to Home
            </a>
          </div>";
}
?>
