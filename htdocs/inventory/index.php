<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background: #3a86ff;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .card a {
            text-decoration: none;
            color: #3a86ff;
            font-size: 1.1em;
            font-weight: 500;
        }
        .logout {
            margin-top: 30px;
            text-align: center;
        }
        .logout a {
            text-decoration: none;
            color: white;
            background: #ff006e;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.2s;
        }
        .logout a:hover {
            background: #d9045b;
        }
    </style>
</head>
<body>
    <header>📦 Inventory Dashboard</header>
    <div class="container">
        <div class="card-grid">
            <div class="card"><a href="products.php">📋 Products</a></div>
            <div class="card"><a href="categories.php">🏷 Categories</a></div>
            <div class="card"><a href="suppliers.php">🚚 Suppliers</a></div>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <div class="card"><a href="requests.php">📨 Request Products</a></div>
            <?php elseif ($_SESSION['role'] === 'manager'): ?>
                <div class="card"><a href="manage_requests.php">📥 Manage Requests</a></div>
            <?php endif; ?>

            <div class="card"><a href="users.php">👥 Users</a></div>
        </div>

        <div class="logout">
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
