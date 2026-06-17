<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
	header("Location: login.php");
	exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

// Handle delete message
if (isset($_POST['delete_message'])) {
	$message_id = $_POST['message_id'];
	$mysqli->query("DELETE FROM contact_messages WHERE id = $message_id");
	$_SESSION['delete_success'] = "Message deleted successfully!";
	header("Location: contact_messages.php");
	exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Contact Messages</title>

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
			<?php if (isset($_SESSION['delete_success'])): ?>
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<i class="fa fa-check-circle"></i> <?php echo $_SESSION['delete_success']; unset($_SESSION['delete_success']); ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
			<?php endif; ?>

			<!-- Contact Messages Section -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header bg-info text-white">
							<h5><i class="fa fa-envelope me-2"></i>Contact Messages</h5>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-striped" id="contactTable">
									<thead>
										<tr>
											<th>Name</th>
											<th>Email</th>
											<th>Message</th>
											<th>Date</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$result = $mysqli->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
										if ($result && $result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												echo "<tr>";
												echo "<td>" . htmlspecialchars($row['name']) . "</td>";
												echo "<td>" . htmlspecialchars($row['email']) . "</td>";
												echo "<td>" . htmlspecialchars($row['message']) . "</td>";
												echo "<td>" . $row['created_at'] . "</td>";
												echo "<td>";
												echo "<form method='post' style='display:inline;'>";
												echo "<input type='hidden' name='message_id' value='" . $row['id'] . "'>";
												echo "<button type='submit' name='delete_message' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</button>";
												echo "</form>";
												echo "</td>";
												echo "</tr>";
											}
										} else {
											echo "<tr><td colspan='5' class='text-center'>No messages found</td></tr>";
										}
										?>
									</tbody>
								</table>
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
	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

	<script>
		$(document).ready(function () {
			$('#contactTable').DataTable();
		});
	</script>
</body>

</html>
