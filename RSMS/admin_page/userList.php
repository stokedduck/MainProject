<div class="container-fluid">
	<div class="card mt-4 user-card">
		<div class="card-header bg-dark text-white d-flex align-items-center">
			<h4 class="mb-0">
				<i class="fa fa-list mr-2"></i>List of Users
			</h4>
		</div>

		<div class="card-body">
			<?php
			require('C:/xampp/htdocs/mainProject/RSMS/connection.php');

			$query = "SELECT id, name, password, created_at, email, status FROM tbl_users";
			$prepared = $mysqli->prepare($query);
			$prepared->execute();
			$result = $prepared->get_result();
			?>

			<div class="table-responsive">
				<table class="table table-bordered table-striped" id="myTable" width="100%">
					<thead class="table-dark text-center">
						<tr>
							<th>S.N</th>
							<th>ID</th>
							<th>Username</th>
							<!-- <th>Password</th> -->
							<th>Created At</th>
							<th>Email</th>
							<th>Status</th>
							<th>Accept</th>
							<th>Reject</th>
							<th>Delete</>
						</tr>
					</thead>

					<tbody>
						<?php
						if ($result->num_rows > 0) {
							$sn = 1;
							while ($data = $result->fetch_assoc()) { ?>
								<tr>
									<td class="text-center"><?php echo $sn++; ?></td>
									<td><?php echo $data['id']; ?></td>
									<td><?php echo htmlspecialchars($data['name']); ?></td>
									<!-- <td><?php echo htmlspecialchars($data['password']); ?></td> -->
									<td><?php echo $data['created_at']; ?></td>
									<td><?php echo htmlspecialchars($data['email']); ?></td>
									<td class="text-center">
										<span class="badge 
										<?php
										if (empty($data['status'])) {
											echo 'bg-warning';     // Pending
										} elseif ($data['status'] == 'Approved') {
											echo 'bg-success';     // Approved
										} else {
											echo 'bg-danger';      // Rejected
										}
										?>">
											<?php
											if (empty($data['status'])) {
												echo 'Pending';
											} elseif ($data['status'] == 'Approved') {
												echo 'Approved';
											} else {
												echo 'Rejected';
											}
											?>
									</td>


									<td class="text-center">
										<form method="post" action="manage_user.php">
											<input type="hidden" name="id" value="<?php echo $data['id']; ?>">
											<button type="submit" name="approved" class="btn btn-success btn-sm px-3">
												<i class="fa fa-check"></i> Approve
											</button>
										</form>
									</td>
									<td class="text-center">
										<form method="post" action="manage_user.php">
											<input type="hidden" name="id" value="<?php echo $data['id']; ?>">
											<button type="submit" name="rejected" class="btn btn-danger btn-sm px-3">
												<i class="fa fa-times"></i> Reject
											</button>
										</form>
									</td>
									<td class="text-center">
										<form method="post" action="delete_user.php">
											<input type="hidden" name="id" value="<?php echo $data['id']; ?>">
											<button type="submit" name="delete" class="btn btn-danger btn-sm px-3">
												<i class="fa fa-times"></i> Delete
											</button>
										</form>
									</td>
								</tr>
							<?php }
						} else {
							echo '<tr><td colspan="9" class="text-center text-muted">No data found</td></tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<style>
	/* Match RSMS dashboard aesthetic */
	.user-card {
		border-radius: 12px;
		box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
	}

	.card-header h4 {
		font-weight: 600;
		letter-spacing: 0.5px;
	}

	.table-responsive {
		max-height: 70vh;
		overflow-y: auto;
	}

	.table th,
	.table td {
		vertical-align: middle !important;
		font-size: 14px;
	}

	.btn {
		font-weight: 500;
		border-radius: 6px;
	}

	/* Make table scroll smooth and responsive */
	@media (max-width: 992px) {
		.table-responsive {
			max-height: none;
			overflow-y: auto;
		}

		.table td,
		.table th {
			white-space: nowrap;
		}
	}
</style>