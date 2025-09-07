<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];

    $stmt = $conn->prepare("INSERT INTO products (name, quantity, price) VALUES (?,?,?)");
    $stmt->bind_param("sid", $name, $quantity, $price);
    $stmt->execute();
    $stmt->close();

    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 20px;
        color: #333;
    }
    header {
        background: #3a86ff;
        color: white;
        padding: 15px;
        text-align: center;
        font-size: 1.3em;
        font-weight: bold;
    }
    a.back {
        display: inline-block;
        margin: 15px 0;
        text-decoration: none;
        color: #3a86ff;
        font-weight: 500;
    }
    a.back:hover {
        text-decoration: underline;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }
    th {
        background: #e0e7ff;
    }
    tr:hover {
        background: #f1f5ff;
    }
    input, select {
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-top: 6px;
    }
    input[type="submit"] {
        background: #3a86ff;
        color: white;
        border: none;
        cursor: pointer;
        padding: 10px 20px;
        margin-top: 12px;
    }
    input[type="submit"]:hover {
        background: #2d6cdf;
    }
</style>

<head>

    <title>Add Product</title>
</head>
<body>
    <a href="index.php" class="back">⬅ Go Back to Dashboard</a>
    <h2>Add Product</h2>
    <form method="post">
        <label>Name: <input type="text" name="name" required></label><br><br>
        <label>Quantity: <input type="number" name="quantity" required></label><br><br>
        <label>Price: <input type="number" step="0.01" name="price" required></label><br><br>
        <input type="submit" value="Add">
    </form>
</body>
</html>
