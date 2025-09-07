<?php
require 'db.php';

// Only admins can make requests
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity = $_POST['quantity'];
    $requested_by = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO requests (product_id, supplier_id, quantity, requested_by) VALUES (?,?,?,?)");
    $stmt->bind_param("iiii", $product_id, $supplier_id, $quantity, $requested_by);
    $stmt->execute();
    $stmt->close();

    header("Location: requests.php?success=1");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Requests</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>📦 Request Products from Supplier</h2>

        <?php if (isset($_GET['success'])): ?>
            <p class="success">Request sent successfully!</p>
        <?php endif; ?>

        <form method="post" class="form-container">
            <label>Product</label>
            <select name="product_id" required>
                <?php
                $res = $conn->query("SELECT id, name FROM products");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
                ?>
            </select>

            <label>Supplier</label>
            <select name="supplier_id" required>
                <?php
                $res = $conn->query("SELECT id, name FROM suppliers");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
                ?>
            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" min="1" required>

            <input type="submit" value="Send Request">
        </form>

        <p><a href="index.php">⬅ Back to Dashboard</a></p>
    </div>
</body>
</html>
