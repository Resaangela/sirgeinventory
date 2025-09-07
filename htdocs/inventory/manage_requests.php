<?php
require 'db.php';

// Only managers can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: index.php");
    exit();
}

// Approve/Reject request
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'receive') {
        // Mark as received + update product stock
        $conn->query("UPDATE requests SET status='received' WHERE id=$id");

        // Increase product quantity
        $q = $conn->query("SELECT product_id, quantity FROM requests WHERE id=$id");
        if ($q && $row = $q->fetch_assoc()) {
            $conn->query("UPDATE products SET quantity = quantity + {$row['quantity']} WHERE id={$row['product_id']}");
        }
    } elseif ($action === 'not_receive') {
        $conn->query("UPDATE requests SET status='not_received' WHERE id=$id");
    }

    header("Location: manage_requests.php");
    exit();
}

// Fetch requests
$sql = "SELECT r.id, p.name AS product, s.name AS supplier, r.quantity, r.status, u.username AS requested_by
        FROM requests r
        JOIN products p ON r.product_id = p.id
        JOIN suppliers s ON r.supplier_id = s.id
        LEFT JOIN users u ON r.requested_by = u.id
        ORDER BY r.id DESC";
$requests = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Requests</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #3a86ff; color: #fff; }
        a.btn { padding: 6px 10px; border-radius: 6px; color:#fff; text-decoration:none; margin: 0 3px; }
        .receive { background:#06d6a0; }
        .not-receive { background:#ef476f; }
    </style>
</head>
<body>
    <a href="index.php" class="back">⬅ Go Back to Dashboard</a>
    <h2>📦 Manage Requests</h2>

    <?php if ($requests && $requests->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Supplier</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Requested By</th>
                <th>Action</th>
            </tr>
            <?php while ($r = $requests->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['product']) ?></td>
                    <td><?= htmlspecialchars($r['supplier']) ?></td>
                    <td><?= $r['quantity'] ?></td>
                    <td><?= htmlspecialchars($r['status']) ?></td>
                    <td><?= $r['requested_by'] ? htmlspecialchars($r['requested_by']) : 'Unknown' ?></td>
                    <td>
                        <?php if ($r['status'] === 'pending'): ?>
                            <a href="?action=receive&id=<?= $r['id'] ?>" class="btn receive">✅ Receive</a>
                            <a href="?action=not_receive&id=<?= $r['id'] ?>" class="btn not-receive">❌ Not Receive</a>
                        <?php else: ?>
                            <?= ucfirst($r['status']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No requests found.</p>
    <?php endif; ?>
</body>
</html>
