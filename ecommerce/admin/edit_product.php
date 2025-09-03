<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Product not found!");
    }
}

if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/$image");
    } else {
        $image = $product['image']; // keep old image
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, image=? WHERE id=?");
    $stmt->execute([$name, $price, $image, $product_id]);

    echo "<p style='color:green; text-align:center;'>Product updated successfully!</p>";
    header("Refresh:2; url=manage_products.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>
    <h2>Edit Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required><br><br>

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price" value="<?= $product['price']; ?>" required><br><br>

        <label>Image:</label><br>
        <input type="file" name="image"><br>
        <img src="../images/<?= htmlspecialchars($product['image']); ?>" width="100"><br><br>

        <button type="submit" name="update_product">Update Product</button>
    </form>
</body>
</html>
