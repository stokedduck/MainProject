<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

    <?php
    require_once 'connection.php';
    
    // Create tables if they don't exist
    $mysqli->query("CREATE TABLE IF NOT EXISTS images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    $mysqli->query("CREATE TABLE IF NOT EXISTS image (
        id INT AUTO_INCREMENT PRIMARY KEY,
        image VARCHAR(225) NOT NULL,
        description VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Get index hero image
    $hero_image = './images/store.jpg'; // Default
    
    // First try: Get from images settings table
    $result = $mysqli->query("SELECT setting_value FROM images WHERE setting_key = 'index_hero'");
    if ($result && $row = $result->fetch_assoc()) {
        $hero_image = $row['setting_value'];
    } else {
        // Second try: Get latest image with 'index_hero' description from image table
        $result = $mysqli->query("SELECT image FROM image WHERE description LIKE 'index_hero%' ORDER BY created_at DESC LIMIT 1");
        if ($result && $row = $result->fetch_assoc()) {
            $hero_image = './images/' . $row['image'];
        }
    }
    ?>

    <!-- Custom CSS -->
    <style>
        /* Hero Section */
        .hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?php echo $hero_image; ?>');
            background-size: cover;
            background-position: center;
            color: #ffffff;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.5rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
            margin-bottom: 2rem;
        }

        .hero .btn {
            font-size: 1.2rem;
            padding: 12px 30px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .hero .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }

        /* Features Section */
        .features h2 {
            text-align: center;
            margin-bottom: 3rem;
            font-weight: bold;
        }

        .feature {
            text-align: center;
            padding: 2rem 1rem;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .feature i {
            color: #0d6efd;
            margin-bottom: 1rem;
        }

        /* Footer */
        footer {
            background: #343a40;
            color: #fff;
            padding: 2rem 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php include("header.php"); ?>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <h1>Welcome to Store Management System!</h1>
            <p>Your complete solution for efficient and effective retail store operations.</p>
            <a href="login.php" class="btn btn-primary btn-lg mt-3">Get Started Now</a>
        </div>
    </header>

    <!-- Features Section -->
    <section class="features py-5 bg-light">
        <div class="container">
            <h2>Key Features</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature">
                        <i class="fas fa-cash-register fa-3x"></i>
                        <h3 class="mt-3">Point of Sale (POS)</h3>
                        <p>Efficiently manage sales transactions and payments at your store.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature">
                        <i class="fas fa-box-open fa-3x"></i>
                        <h3 class="mt-3">Inventory Management</h3>
                        <p>Track and control your store's inventory with ease.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature">
                        <i class="fas fa-users fa-3x"></i>
                        <h3 class="mt-3">Customer Management</h3>
                        <p>Build and maintain strong customer relationships with our tools.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('footer.php'); ?>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>