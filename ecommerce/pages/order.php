<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Place Order</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: #fff;
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #28a745;
      border: none;
      color: white;
      font-size: 16px;
      font-weight: bold;
      border-radius: 4px;
      cursor: pointer;
    }

    button:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Delivery Address</h2>
    <form action="place_order.php" method="POST">
      <label>Full Name:</label>
      <input type="text" name="full_name" required>

      <label>Mobile Number:</label>
      <input type="text" name="mobile" required>

      <label>House No:</label>
      <input type="text" name="house_no" required>

      <label>Area:</label>
      <input type="text" name="area" required>

      <label>Pincode:</label>
      <input type="text" name="pincode" required>

      <label>City:</label>
      <input type="text" name="city" required>

      <button type="submit" name="place_order">Place Order</button>
    </form>
  </div>
</body>
</html>