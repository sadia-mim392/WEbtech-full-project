<?php
session_start();

if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'customer') {
    header("Location: ../views/login.php");
    exit;
}

require_once '../config/db.php';
include 'includes/header.php';
?>

<link rel="stylesheet" href="../public/styles/style.css">
<link rel="stylesheet" href="../public/styles/navbar.css">
<link rel="stylesheet" href="../public/styles/footer.css">

<?php include '../views/layouts/navbar.php'; ?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Available Services</h2>
        <span id="service-count" style="background: #e2e8f0; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem;">Loading...</span>
    </div>

    <div id="services-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {
    $.getJSON('api/get_services.php', function(data) {

        $('#service-count').text(data.length + ' Services Found');
        let grid = $('#services-grid');

        if (data.length === 0) {
            grid.html('<p>No services available</p>');
            return;
        }

        data.forEach(service => {
            grid.append(`
                <div class="card">
                    <h3>${service.title}</h3>
                    <p>Category: ${service.category}</p>
                    <p>Price: ৳${service.price}</p>
                    <a href="service-details.php?id=${service.id}" class="btn">
                        View Details
                    </a>
                </div>
            `);
        });
    })
    .fail(function(xhr) {
        console.error("AJAX Error:", xhr.responseText);
    });
});
</script>
<?php include '../views/layouts/footer.php'; ?>
</body>

</html>