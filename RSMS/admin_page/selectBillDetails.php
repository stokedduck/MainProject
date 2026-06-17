<style>
	@media print {
		th {
			display: table-cell;
			font-weight: bold;
			border: 1px solid #000;
			/* Optional: Add borders for clarity */
			background-color: #f2f2f2;
			/* Optional: Different background for headers */
		}

		td {
			border: 1px solid #000;
		}

		table {
			border-collapse: collapse;
			width: 100%;
		}

		/* Ensure dark background color in print */
		.bg-dark {
			background-color: #343a40 !important;
			color: #fff !important;
			-webkit-print-color-adjust: exact;
		}
	}
</style>


<?php
session_start();

require('C:/xampp/htdocs/mainProject/RSMS/connection.php');

if (isset($_POST['cid'])) {


	$cid = $_POST['cid'];

	$sql = "SELECT * FROM `bill_table` WHERE cid = '$cid';";



	$result = mysqli_query($mysqli, $sql);


	?>

	<?php

	$query = "SELECT cname FROM customer WHERE cid = '$cid'";


	$queryResult = mysqli_query($mysqli, $query);

	if ($queryResult->num_rows > 0) {
		$data = mysqli_fetch_array($queryResult);

		$customer = $data['cname'];
		?>

		<h4>Customer Name: <?php echo $customer; ?></h4><br>

	<?php } ?>

	<table class="table table-bordered table-striped">
		<thead class="bg-dark text-white">
			<tr>

				<th><?php echo "Sn" ?></th>
				<th><?php echo "Bill No" ?></th>
				<th><?php echo "Bill Date" ?></th>
				<th><?php echo "Total Amount" ?></th>
				

			</tr>
		</thead>
		<tbody>

			<?php
			if ($result->num_rows > 0) {
				$sn = 1;
				$_SESSION['total'] = 0;
				while ($row = mysqli_fetch_array($result)) {
					?>
					<tr>
						<td><?php echo $sn; ?></td>
						<td><?php echo $row['bill_id']; ?></td>
						<td><?php echo $row['bill_date']; ?></td>
						<td><?php echo $row['grandTotal']; ?></td>
						
					</tr>
					<?php
					$sn++;

					$_SESSION['total'] += $row['grandTotal'];

				}
			} else {
				?>
				<tr>
					<td colspan="5">No data found</td>
				</tr>
				<?php
				//calculate the discount amount 
			}
			$subtotal = $_SESSION['total'];

			?>

		</tbody>
		<tfoot>
			<tr>
				<td class="text-right" colspan="4">Total</td>
				<td>
					<input type="number" id="subtotal" value="<?php echo $subtotal; ?>" class="form-control" name="sub_total"
						readonly>
				</td>
			</tr>
		</tfoot>
	</table>

<?php }

?>