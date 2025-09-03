<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT o.*, 
           GROUP_CONCAT(CONCAT(p.name, ' (x', oi.quantity, ')') SEPARATOR '<br>') AS products
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE o.user_id = ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
        }
        h2 {
            text-align: center;
            margin: 20px 0;
            color: #333;
        }
        .table-container {
            width: 95%;
            max-width: 1000px;
            margin: auto;
            overflow-x: auto;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .status {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9em;
            font-weight: bold;
        }
        .pending {
            background: #ffeeba;
            color: #856404;
        }
        .completed {
            background: #c3e6cb;
            color: #155724;
        }
        .other {
            background: #d6d8db;
            color: #383d41;
        }

        /* Mobile friendly */
        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>

    <h2>My Orders</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Products</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <!-- <td><?= $order['id'] ?></td> -->
                    <td><?= $order['products'] ?></td>
                    <td><?= htmlspecialchars($order['house_no'] . ', ' . $order['area'] . ', ' . $order['city']) ?></td>
                    <td>
                        <?php if ($order['status'] == 'Pending'): ?>
                            <span class="status pending"><?= $order['status'] ?></span>
                        <?php elseif ($order['status'] == 'Completed'): ?>
                            <span class="status completed"><?= $order['status'] ?></span>
                        <?php else: ?>
                            <span class="status other"><?= $order['status'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= date("d M Y, h:i A", strtotime($order['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
