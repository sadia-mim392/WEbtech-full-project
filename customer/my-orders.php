<?php
session_start();

if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'customer') {
    header("Location: ../views/login.php");
    exit;
}

require_once '../config/db.php';

$customer_id = $_SESSION['user']['id'];

$sql = "
    SELECT id, total_amount, status, created_at
    FROM orders
    WHERE customer_id = '$customer_id'
    ORDER BY created_at DESC
";

$result = $conn->query($sql);
$orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<link rel="stylesheet" href="../public/styles/style.css">
<link rel="stylesheet" href="../public/styles/navbar.css">
<link rel="stylesheet" href="../public/styles/footer.css">

<?php include '../views/layouts/navbar.php'; ?>

<div class="container" style="margin-top: 50px;">
    <h2>My Orders</h2>
    <hr>

    <?php if (empty($orders)): ?>
        <p>
            You have no orders yet.
            Go to <a href="browse.php">Explore Services</a> to place an order.
        </p>
    <?php else: ?>

        <table style="width:100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background:#f1f5f9;border-bottom:2px solid #e2e8f0;">
                    <th style="padding:15px;">Order ID</th>
                    <th style="padding:15px;">Total Amount</th>
                    <th style="padding:15px;">Status</th>
                    <th style="padding:15px;">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <td style="padding:15px;font-weight:600;">
                        #<?= $o['id'] ?>
                    </td>
                    <td style="padding:15px;">
                        ৳<?= number_format($o['total_amount'], 2) ?>
                    </td>
                    <td style="padding:15px;">
                        <span style="background:#dbeafe;color:#2563eb;
                                     padding:4px 8px;border-radius:4px;
                                     font-size:0.8rem;">
                            <?= ucfirst($o['status']) ?>
                        </span>
                    </td>
                    <td style="padding:15px;">
                        <?= $o['created_at'] ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>
<?php include '../views/layouts/footer.php'; ?>
</body>
</html>