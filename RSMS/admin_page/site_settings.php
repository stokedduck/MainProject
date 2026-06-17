<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: ../login.php");
    exit();
}
require_once '../connection.php';

// Create images table if not exists (renamed from site_settings)
$createTable = "CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$mysqli->query($createTable);

// Create image table if not exists
$createImagesTable = "CREATE TABLE IF NOT EXISTS image (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(225) NOT NULL,
    description VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$mysqli->query($createImagesTable);

// Handle delete
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $result = $mysqli->query("SELECT image FROM image WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $file_path = '../images/' . $row['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $mysqli->query("DELETE FROM image WHERE id = $id");
    $_SESSION['image_success'] = "Image deleted successfully!";
    header("Location: site_settings.php");
    exit();
}

// Handle image upload
if (isset($_POST['upload_image'])) {
    $description = $_POST['description'];
    $image_text = $_POST['image_text'] ?? '';
    $target_dir = "../images/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($_FILES["image_file"]["name"], PATHINFO_EXTENSION);
    $new_filename = time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
        $stmt = $mysqli->prepare("INSERT INTO image (image, description) VALUES (?, ?)");
        $full_description = $description . '|' . $image_text;
        $stmt->bind_param("ss", $new_filename, $full_description);
        $stmt->execute();
        
        // Update settings table for hero images
        if (strpos($description, '_hero') !== false) {
            $image_path = './images/' . $new_filename;
            $stmt = $mysqli->prepare("INSERT INTO images (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $description, $image_path, $image_path);
            $stmt->execute();
        }
        
        $_SESSION['image_success'] = "Image uploaded successfully!";
        header("Location: site_settings.php");
        exit();
    }
}

// Handle icon settings
if (isset($_POST['save_icons'])) {
    $invoice_icon = $_POST['invoice_icon'] ?? '';
    $product_icon = $_POST['product_icon'] ?? '';
    $customer_icon = $_POST['customer_icon'] ?? '';
    
    $settings = [
        'invoice_icon' => $invoice_icon,
        'product_icon' => $product_icon,
        'customer_icon' => $customer_icon
    ];
    
    foreach ($settings as $key => $value) {
        $stmt = $mysqli->prepare("INSERT INTO images (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    
    $_SESSION['image_success'] = "Icons saved successfully!";
    header("Location: site_settings.php");
    exit();
}

// Get current settings
$result = $mysqli->query("SELECT setting_key, setting_value FROM images");
$settings = [];
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Get uploaded images
$images_result = $mysqli->query("SELECT * FROM image ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Images</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="side_style.css">
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            cursor: pointer;
        }
        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 10px;
            transform: translateY(100%);
            transition: transform 0.3s;
        }
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .lightbox img {
            max-width: 90%;
            max-height: 80%;
            object-fit: contain;
        }
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 40px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div id="maindashboardcontainer">
        <?php include 'admin_sidebar.php'; ?>
        <div class="dashboard_content_container">
            <?php include 'admin_nav.php'; ?>
            <div class="dashboard_content">
                <div class="container-fluid">
                    <h3>Images - Gallery & Upload</h3>
                    
                    <?php if (isset($_SESSION['image_success'])): ?>
                        <div id="successMessage" class="alert alert-success"><?php echo $_SESSION['image_success']; ?></div>
                        <?php unset($_SESSION['image_success']); ?>
                    <?php endif; ?>
                    
                    <script>
                        setTimeout(function() {
                            var message = document.getElementById('successMessage');
                            if (message) message.style.display = 'none';
                        }, 5000);
                    </script>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5>Upload New Image</h5>
                                </div>
                                <div class="card-body">
                                    <form method="post" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label>Page/Section</label>
                                            <select name="description" class="form-control" required>
                                                <option value="">-- Select Page --</option>
                                                <option value="index_hero">Index - Hero Image</option>
                                                <option value="aboutus_hero">About Us - Hero Image</option>
                                                <option value="contact_hero">Contact - Hero Image</option>
                                                <option value="portfolio_hero">Portfolio - Hero Image</option>
                                                <option value="gallery">Gallery Image</option>
                                                <option value="banner">Banner Image</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Image Text/Title</label>
                                            <input type="text" name="image_text" class="form-control" placeholder="Optional text for image">
                                        </div>
                                        <div class="form-group">
                                            <label>Select Image</label>
                                            <input type="file" name="image_file" class="form-control" accept="image/*" required>
                                        </div>
                                        <button type="submit" name="upload_image" class="btn btn-primary btn-block">Upload Image</button>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-header bg-success text-white">
                                    <h5>Dashboard Icons</h5>
                                </div>
                                <div class="card-body">
                                    <form method="post">
                                        <div class="form-group">
                                            <label>Invoice Icon</label>
                                            <input type="text" name="invoice_icon" class="form-control" value="<?php echo $settings['invoice_icon'] ?? 'fa-solid fa-file-invoice'; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Product Icon</label>
                                            <input type="text" name="product_icon" class="form-control" value="<?php echo $settings['product_icon'] ?? 'fa fa-th-large'; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Customer Icon</label>
                                            <input type="text" name="customer_icon" class="form-control" value="<?php echo $settings['customer_icon'] ?? 'fa fa-user'; ?>">
                                        </div>
                                        <button type="submit" name="save_icons" class="btn btn-success btn-block">Save Icons</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5>Image Gallery</h5>
                                </div>
                                <div class="card-body">
                                    <div class="gallery-grid">
                                        <?php 
                                        $images_result = $mysqli->query("SELECT * FROM image ORDER BY created_at DESC");
                                        if ($images_result && $images_result->num_rows > 0):
                                            while ($img = $images_result->fetch_assoc()): 
                                                // Split description to get page and text
                                                $parts = explode('|', $img['description']);
                                                $page_name = $parts[0];
                                                $image_text = $parts[1] ?? '';
                                            ?>
                                            <div class="gallery-item" onclick="openLightbox('../images/<?php echo $img['image']; ?>')">
                                                <img src="../images/<?php echo $img['image']; ?>" alt="<?php echo htmlspecialchars($page_name); ?>">
                                                <div class="gallery-overlay">
                                                    <p class="mb-1"><strong><?php echo htmlspecialchars($page_name); ?></strong></p>
                                                    <?php if ($image_text): ?>
                                                        <small class="d-block mb-1"><?php echo htmlspecialchars($image_text); ?></small>
                                                    <?php endif; ?>
                                                    <small class="d-block mb-2"><?php echo date('M d, Y', strtotime($img['created_at'])); ?></small>
                                                    <div class="mt-2">
                                                        <a href="site_settings.php?delete_id=<?php echo $img['id']; ?>" class="btn btn-danger btn-sm" onclick="event.stopPropagation(); return confirm('Delete this image?')">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endwhile; 
                                        else: ?>
                                            <p class="text-center">No images found</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="lightbox-close">&times;</span>
        <img id="lightbox-img" src="" alt="Full Size">
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
    <script>
        function openLightbox(src) {
            document.getElementById('lightbox').style.display = 'flex';
            document.getElementById('lightbox-img').src = src;
        }
        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
        }
    </script>
</body>
</html>
