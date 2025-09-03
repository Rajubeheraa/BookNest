<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Mark as Delivered action
if (isset($_GET['deliver_id'])) {
    $deliver_id = intval($_GET['deliver_id']);
    $stmt = $conn->prepare("UPDATE orders SET status = 'Delivered' WHERE id = ?");
    $stmt->execute([$deliver_id]);
    header("Location: admin_orders.php");
    exit();
}

// Fetch all orders with product details
$stmt = $conn->query("SELECT o.*, 
    GROUP_CONCAT(p.name, ' (x', oi.quantity, ')') AS products
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.id
    GROUP BY o.id
    ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders</title>
    <style>
        body { 
            font-family: Arial, 
            sans-serif; 
            background: #f4f4f4; 
        }
        .container { width: 90%; margin: 30px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #4CAF50; color: #fff; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
        .pending { background: #f39c12; color: white; }
        .delivered { background: #2ecc71; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Received Orders</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Products</th>
                <th>Full Name</th>
                <th>Mobile</th>
                <th>Address</th>
                <th>Pincode</th>
                <th>City</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= $order['user_id'] ?></td>
                <td><?= htmlspecialchars($order['products']) ?></td>
                <td><?= htmlspecialchars($order['full_name']) ?></td>
                <td><?= htmlspecialchars($order['mobile']) ?></td>
                <td><?= htmlspecialchars($order['house_no'] . ', ' . $order['area']) ?></td>
                <td><?= htmlspecialchars($order['pincode']) ?></td>
                <td><?= htmlspecialchars($order['city']) ?></td>
                <td>
                    <?php if ($order['status'] == 'Pending'): ?>
                        <span class="pending">Pending</span>
                    <?php else: ?>
                        <span class="delivered">Delivered</span>
                    <?php endif; ?>
                </td>
                <td><?= $order['created_at'] ?></td>
                <td>
                    <?php if ($order['status'] == 'Pending'): ?>
                        <a href="admin_orders.php?deliver_id=<?= $order['id'] ?>" class="btn delivered">Delivered</a>
                    <?php else: ?>
                        ✔
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
