<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
	header("Location: login.php");
	exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

// Create tables if not exist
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

// Handle delete image
if (isset($_POST['delete_image'])) {
    $image_id = $_POST['image_id'];
    $result = $mysqli->query("SELECT image FROM image WHERE id = $image_id");
    if ($row = $result->fetch_assoc()) {
        $file_path = '../images/' . $row['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $mysqli->query("DELETE FROM image WHERE id = $image_id");
    $_SESSION['delete_success'] = "Image deleted successfully!";
    header("Location: upload_images.php");
    exit();
}

// Handle image upload
if (isset($_POST['upload_image'])) {
    $page = $_POST['page'];
    $target_dir = "../images/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $file_type = $_FILES["image_file"]["type"];
    
    if (in_array($file_type, $allowed_types) && $_FILES["image_file"]["size"] < 5000000) {
        $file_extension = pathinfo($_FILES["image_file"]["name"], PATHINFO_EXTENSION);
        $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
            $stmt = $mysqli->prepare("INSERT INTO image (image, description) VALUES (?, ?)");
            $description = $page . '_hero|Uploaded from admin';
            $stmt->bind_param("ss", $new_filename, $description);
            $stmt->execute();
            
            // Update settings table
            $image_path = './images/' . $new_filename;
            $setting_key = $page . '_hero';
            $stmt = $mysqli->prepare("INSERT INTO images (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $setting_key, $image_path, $image_path);
            $stmt->execute();
            
            $_SESSION['upload_success'] = "Image uploaded successfully for " . ucfirst($page) . " page!";
        } else {
            $_SESSION['upload_error'] = "Failed to upload image.";
        }
    } else {
        $_SESSION['upload_error'] = "Invalid file type or size. Only JPG, PNG, GIF under 5MB allowed.";
    }
    header("Location: upload_images.php");
    exit();
}

// Get uploaded images
$images_result = $mysqli->query("SELECT * FROM image WHERE description LIKE '%_hero%' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Upload Images</title>

	<!-- FontAwesome -->
	<script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

	<style>
		body {
			overflow-x: hidden;
			background-color: #f8f9fa;
		}

		#sidebar {
			min-width: 250px;
			max-width: 250px;
			background: #343a40;
			color: #fff;
			transition: all 0.3s;
			height: 100vh;
			position: fixed;
			top: 0;
			left: 0;
			z-index: 100;
		}

		#content {
			width: calc(100% - 250px);
			margin-left: 250px;
			transition: all 0.3s;
		}

		.navbar {
			background: #212529 !important;
			color: white;
			position: sticky;
			top: 0;
			z-index: 999;
		}

		.card {
			border-radius: 10px;
		}

		.preview-img {
			max-width: 100%;
			height: 200px;
			object-fit: cover;
			border-radius: 10px;
		}
	</style>
</head>

<body>
	<!-- Sidebar -->
	<?php include('admin_sidebar.php'); ?>

	<!-- Content -->
	<div id="content">
		<!-- Navbar -->
		<?php include('admin_nav.php'); ?>

		<div class="container-fluid mt-4">
			<?php if (isset($_SESSION['upload_success'])): ?>
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<i class="fa fa-check-circle"></i> <?php echo $_SESSION['upload_success']; unset($_SESSION['upload_success']); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
			<?php endif; ?>
			<?php if (isset($_SESSION['upload_error'])): ?>
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<i class="fa fa-exclamation-circle"></i> <?php echo $_SESSION['upload_error']; unset($_SESSION['upload_error']); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
			<?php endif; ?>
			<?php if (isset($_SESSION['delete_success'])): ?>
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<i class="fa fa-check-circle"></i> <?php echo $_SESSION['delete_success']; unset($_SESSION['delete_success']); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
			<?php endif; ?>

			<!-- Image Upload Section -->
			<div class="row mb-4">
				<div class="col-md-5">
					<div class="card">
						<div class="card-header bg-primary text-white">
							<h5><i class="fa fa-upload me-2"></i>Upload Page Images</h5>
						</div>
						<div class="card-body">
							<form method="post" enctype="multipart/form-data">
								<div class="mb-3">
									<label class="form-label">Select Page</label>
									<select name="page" class="form-select" required>
										<option value="">-- Choose Page --</option>
										<option value="index">Index (Home Page)</option>
										<option value="aboutus">About Us Page</option>
									</select>
								</div>
								<div class="mb-3">
									<label class="form-label">Choose Image (JPG, PNG, GIF - Max 5MB)</label>
									<input type="file" name="image_file" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif" required>
								</div>
								<button type="submit" name="upload_image" class="btn btn-primary w-100">
									<i class="fa fa-upload"></i> Upload Image
								</button>
							</form>
							<hr>
							<small class="text-muted">
								<i class="fa fa-info-circle"></i> <strong>Note:</strong> Uploaded images will automatically display on the selected page's hero section.
							</small>
						</div>
					</div>
				</div>

				<div class="col-md-7">
					<div class="card">
						<div class="card-header bg-success text-white">
							<h5><i class="fa fa-images me-2"></i>Uploaded Images</h5>
						</div>
						<div class="card-body">
							<div class="row g-3">
								<?php 
								if ($images_result && $images_result->num_rows > 0):
									while ($img = $images_result->fetch_assoc()): 
										$parts = explode('|', $img['description']);
										$page_name = str_replace('_hero', '', $parts[0]);
									?>
									<div class="col-md-6">
										<div class="card">
											<img src="../images/<?php echo $img['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?php echo htmlspecialchars($page_name); ?>">
											<div class="card-body">
												<h6 class="card-title text-capitalize"><?php echo htmlspecialchars($page_name); ?> Page</h6>
												<p class="card-text"><small class="text-muted">Uploaded: <?php echo date('M d, Y', strtotime($img['created_at'])); ?></small></p>
												<form method="post" style="display:inline;">
													<input type="hidden" name="image_id" value="<?php echo $img['id']; ?>">
													<button type="submit" name="delete_image" class="btn btn-danger btn-sm w-100" onclick="return confirm('Delete this image?')">
														<i class="fa fa-trash"></i> Delete
													</button>
												</form>
											</div>
										</div>
									</div>
								<?php 
									endwhile;
								else: 
								?>
									<div class="col-12">
										<p class="text-center text-muted">No images uploaded yet</p>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- JS -->
	<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
