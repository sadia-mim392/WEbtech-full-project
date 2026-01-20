<?php
session_start();
require_once '../config/db.php';

/* Security: only customer */
if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'customer') {
    header("Location: ../views/login.php");
    exit;
}

/* Handle form submit */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $order_id   = intval($_POST['order_id']);
    $service_id = intval($_POST['service_id']);
    $customer_id = $_SESSION['user']['id'];
    $rating  = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    $sql = "
        INSERT INTO reviews (order_id, service_id, customer_id, rating, comment)
        VALUES ('$order_id', '$service_id', '$customer_id', '$rating', '$comment')
    ";

    $conn->query($sql);

    header("Location: my-orders.php");
    exit;
}

/* Get IDs from URL */
$order_id   = intval($_GET['order_id'] ?? 0);
$service_id = intval($_GET['service_id'] ?? 0);
?>

<link rel="stylesheet" href="../public/styles/style.css">
<link rel="stylesheet" href="../public/styles/navbar.css">
<link rel="stylesheet" href="../public/styles/footer.css">
<?php include '../views/layouts/navbar.php'; ?>

<div class="container" style="max-width:500px;margin:50px auto">
    <div class="card">
        <h2>Rate Your Experience</h2>

        <form method="POST">

            <input type="hidden" name="order_id" value="<?= $order_id ?>">
            <input type="hidden" name="service_id" value="<?= $service_id ?>">

            <label style="display:block;margin:1rem 0 0.5rem;">Rating</label>
            <select name="rating"
                style="width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;"
                required>
                <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                <option value="4">⭐⭐⭐⭐ (Good)</option>
                <option value="3">⭐⭐⭐ (Average)</option>
                <option value="2">⭐⭐ (Fair)</option>
                <option value="1">⭐ (Poor)</option>
            </select>

            <label style="display:block;margin:1.5rem 0 0.5rem;">Your Feedback</label>
            <textarea name="comment"
                required
                style="width:100%;height:100px;padding:10px;border-radius:8px;border:1px solid #ddd;"></textarea>

            <button type="submit" class="btn" style="width:100%;margin-top:1.5rem;">
                Submit Review
            </button>

        </form>
    </div>
</div>
<?php include '../views/layouts/footer.php'; ?>
</body>
</html>
