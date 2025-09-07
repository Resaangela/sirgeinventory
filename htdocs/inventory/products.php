<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM products");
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
    <title>Inventory List</title>
</head>
<body>
   <a href="index.php" class="back">⬅ Go Back to Dashboard</a>
    <h2>Inventory List</h2>
    <a href="add.php">➕ Add New Item</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th><th>Name</th><th>Quantity</th><th>Price</th><th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= number_format($row['price'], 2) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>">✏️ Edit</a> | 
                    <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')">🗑️ Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
