<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
	header("Location: login.php");
	exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

// Count summary stats
$totalUsers = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT COUNT(*) AS total FROM tbl_users"))['total'];
$approvedUsers = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT COUNT(*) AS total FROM tbl_users WHERE status='Approved'"))['total'];
$pendingUsers = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT COUNT(*) AS total FROM tbl_users WHERE status=''"))['total'];
$rejectedUsers = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT COUNT(*) AS total FROM tbl_users WHERE status='Rejected'"))['total'];

// Handle approve/reject actions
if (isset($_POST["approved"])) {
	$id_location = $_POST['id'];
	mysqli_query($mysqli, "UPDATE tbl_users SET status='Approved' WHERE id='$id_location'");
}
if (isset($_POST["rejected"])) {
	$id_location = $_POST['id'];
	mysqli_query($mysqli, "UPDATE tbl_users SET status='Rejected' WHERE id='$id_location'");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>SMS Admin Dashboard</title>

	<!-- FontAwesome -->
	<script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- DataTables -->
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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

		#sidebar.active {
			margin-left: -250px;
		}

		#sidebar .sidebar-header {
			padding: 20px;
			background: #212529;
			text-align: center;
			font-size: 1.3rem;
			font-weight: bold;
		}

		#sidebar ul.components {
			padding: 20px 0;
		}

		#sidebar ul li a {
			padding: 10px 20px;
			display: block;
			color: #ddd;
			text-decoration: none;
			transition: background 0.2s;
		}

		#sidebar ul li a:hover {
			background: #495057;
			color: #fff;
		}

		#content {
			width: calc(100% - 250px);
			margin-left: 250px;
			transition: all 0.3s;
		}

		#sidebar.active+#content {
			margin-left: 0;
			width: 100%;
		}

		.navbar {
			background: #212529 !important;
			color: white;
			position: sticky;
			top: 0;
			z-index: 999;
		}

		.username {
			font-weight: 500;
		}

		.card {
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
			<!-- Summary Cards -->
			<div class="row g-3 text-center">
				<div class="col-md-3">
					<div class="card shadow-sm border-primary">
						<div class="card-body">
							<h6 class="card-title text-primary"><i class="fa fa-users"></i> Total Users</h6>
							<h3><?php echo $totalUsers; ?></h3>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card shadow-sm border-success">
						<div class="card-body">
							<h6 class="card-title text-success"><i class="fa fa-check-circle"></i> Approved</h6>
							<h3><?php echo $approvedUsers; ?></h3>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card shadow-sm border-warning">
						<div class="card-body">
							<h6 class="card-title text-warning"><i class="fa fa-hourglass-half"></i> Pending</h6>
							<h3><?php echo $pendingUsers; ?></h3>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card shadow-sm border-danger">
						<div class="card-body">
							<h6 class="card-title text-danger"><i class="fa fa-times-circle"></i> Rejected</h6>
							<h3><?php echo $rejectedUsers; ?></h3>
						</div>
					</div>
				</div>
			</div>

			<!-- User List -->

			<!--  -->

		</div>
	</div>

	<!-- JS -->
	<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

	<script>
		$(document).ready(function () {
			$('#myTable').DataTable();

			$('#sidebarCollapse').on('click', function () {
				$('#sidebar').toggleClass('active');
				$('#content').toggleClass('active');
			});
		});
	</script>
</body>

</html>