<?php
session_start();

if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'customer') {
    header("Location: ../views/login.php");
    exit;
}

require_once '../config/db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Service not found");

$res = $conn->query("
    SELECT services.id, services.title, services.price,
           categories.name AS category
    FROM services
    JOIN categories ON services.category_id = categories.id
    WHERE services.id = '$id' AND services.status = 'active'
");

if ($res->num_rows === 0) die("Service not found");
$service = $res->fetch_assoc();
?>
<link rel="stylesheet" href="../public/styles/style.css">
<link rel="stylesheet" href="../public/styles/navbar.css">
<link rel="stylesheet" href="../public/styles/footer.css">
<?php include '../views/layouts/navbar.php'; ?>

<div class="container">
    <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:3rem;align-items:start;margin:20px auto;max-width:80%">

        <div>

            <h1 style="font-size:2.5rem;margin:1.5rem 0 1rem;">
                <?= htmlspecialchars($service['title']) ?>
            </h1>

            <p style="font-size:1rem;color:#475569;">
                Category: <?= htmlspecialchars($service['category']) ?>
            </p>
        </div>

        <div class="card" style="position:sticky;top:2rem;">
            <h2>Reservation</h2>

            <p style="font-size:2rem;font-weight:700;">
                ৳<?= number_format($service['price'],2) ?>
            </p>

            <hr style="border-top:1px solid #e2e8f0;margin:1.5rem 0;">

            <form action="checkout.php" method="GET">
                <input type="hidden" name="id" value="<?= $service['id'] ?>">
                <p style="font-size:0.9rem;color:#64748b;">
                    Includes premium service support.
                </p>

                <button class="btn" style="width:100%;padding:1.2rem;">
                    Continue to Booking
                </button>
            </form>
        </div>

    </div>
</div>
<?php include '../views/layouts/footer.php'; ?>
</body>
</html>
