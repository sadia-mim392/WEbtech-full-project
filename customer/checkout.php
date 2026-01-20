<?php
session_start();

if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'customer') {
    header("Location: ../views/login.php");
    exit;
}

require_once '../config/db.php';

$service_id = intval($_GET['id'] ?? 0);
if ($service_id <= 0) die("No service selected");

$res = $conn->query("SELECT title, price FROM services WHERE id='$service_id'");
$service = $res->fetch_assoc();
?>

<link rel="stylesheet" href="../public/styles/style.css">
<link rel="stylesheet" href="../public/styles/navbar.css">
<link rel="stylesheet" href="../public/styles/footer.css">
<?php include '../views/layouts/navbar.php'; ?>

<div class="container" style="max-width:600px;margin:50px auto;">
    <div class="card">
        <h2 style="text-align:center;">Finalize Your Booking</h2>

        <p style="text-align:center;color:#64748b;">
            Service: <strong><?= htmlspecialchars($service['title']) ?></strong>
        </p>

        <p style="text-align:center;font-size:2rem;font-weight:700;">
            ৳<?= number_format($service['price'],2) ?>
        </p>

        <form action="process-booking.php" method="POST">
            <input type="hidden" name="service_id" value="<?= $service_id ?>">
            <button type="submit" class="btn" style="width:100%;">
                Confirm Reservation
            </button>
        </form>
    </div>
</div>
<?php include '../views/layouts/footer.php'; ?>
</body>
</html>