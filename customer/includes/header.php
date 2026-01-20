<?php
// [LABEL: XML Parsing] - Loading site name from XML

// Silencing the path warning with the @ symbol
$configPath = $_SERVER['DOCUMENT_ROOT'] . '/premium_services/config.xml';
$xml = @simplexml_load_file($configPath);
$siteName = ($xml) ? (string)$xml->brandName : "THRYVENX";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- <title><?php echo $siteName; ?> | Premium Services</title> -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #0f172a; --accent: #3b82f6; --bg: #f8fafc; --white: #ffffff; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); margin: 0; color: var(--primary); }
        
        /* Nav Styling */
        .navbar { background: var(--white); padding: 1rem 4rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .logo { font-weight: 700; font-size: 1.5rem; color: var(--primary); text-decoration: none; letter-spacing: -1px; }
        .nav-links a { text-decoration: none; color: #64748b; margin-left: 2rem; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: var(--accent); }
        
        /* Global Container */
        .container { max-width: 1100px; margin: 3rem auto; padding: 0 2rem; }
        .card { background: var(--white); padding: 2rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        
        /* Buttons */
        .btn { background: var(--primary); color: white; padding: 0.8rem 1.5rem; border-radius: 8px; text-decoration: none; display: inline-block; border: none; cursor: pointer; font-weight: 600; }
        .btn:hover { background: var(--accent); }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<!-- <body>
    <nav class="navbar">
        <a href="dashboard.php" class="logo"><?php echo $siteName; ?></a>
        <div class="nav-links">
            
            <a href="dashboard.php">Home</a>
            <a href="browse.php">Explore</a>
            <a href="my-orders.php">My Bookings</a>
            <a href="logout.php" style="color: #ef4444;">Logout</a>
        </div>
    </nav> -->
</html>