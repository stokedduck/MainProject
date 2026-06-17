<?php 
	session_start();

   require_once '../connection.php';

   if (isset($_POST['billId'])) {
   	

   	$billId = $_POST['billId'];

	$sql = "SELECT * FROM sales AS s 
        JOIN bill_table AS b ON s.bill_id = b.bill_id JOIN product AS p ON s.product_id = p.product_id 
        WHERE b.bill_id = '$billId' AND s.bill_id= '$billId'";

    

   	$result = mysqli_query($mysqli, $sql);


   	?>

   	<?php
 	require_once '../connection.php';  	
   	$query = $query = "SELECT * FROM bill_table AS b JOIN customer AS c ON c.cid = b.cid WHERE b.bill_id = '$billId'";

    $queryResult = mysqli_query($mysqli, $query);

   	if ($queryResult->num_rows > 0) {
   		$data = mysqli_fetch_array($queryResult);

   		$bill_id = $data['bill_id'];
   		$date = $data['bill_date'];
   		$customer = $data['cname'];
   		
   		?>

   	<label>Bill No: <?php echo $bill_id; ?> </label>
   	<label class="float-right">Date <?php echo $date; ?></label><br>
   	<label>Customer: <?php echo $customer; ?></label><br>
   	
   		<?php 
   	}

   	?> 

   

   	<br>

   	<table class="table table-bordered table-striped">
   		<thead class="bg-dark text-white">
		   	<tr>
			   	<td>Sn</td>
			   	<td>Product</td>
			   	<td>Qty</td>
			   	<td>Rate</td>
			   	<td>Total</td>
		   	</tr>
   		</thead>
   		<tbody>
   			
			<?php
			if ($result->num_rows > 0) {
			    $sn = 1;
			    $_SESSION['total'] = 0;
			    $_SESSION['TotalAmount'] = 0;
			    while ($row = mysqli_fetch_array($result)) {
			        ?>
			        <tr>
			            <td><?php echo $sn; ?></td>
			            <td><?php echo $row['p_name']; ?></td>
			            <td><?php echo $row['qty']; ?></td>
			            <td>Rs <?php echo $row['productRate']; ?></td>
			            <td>Rs <?php echo $row['total']; ?></td>
			        </tr>
			        <?php 
			        $sn++;

			        $_SESSION['total'] += $row['total'];
			        $_SESSION['TotalAmount'] = $row['grandTotal'];

			    }
			}

			
			 else {
			    ?>
			    <tr>
			        <td colspan="5">No data found</td>
			    </tr>
			    <?php
					//calculate the discount amount 
					}
					$subtotal = isset($_SESSION['total']) ? $_SESSION['total'] : 0;
					$grandTotal = isset($_SESSION['TotalAmount']) ? $_SESSION['TotalAmount'] : 0;
					$discountPercentage = ($subtotal > 0) ? (($subtotal - $grandTotal) / $subtotal) * 100 : 0;

				?>
   		
   		</tbody>
   		 <tfoot>
        <tr>
            <td class="text-right" colspan="4">Sub Total</td>
            <td>
                <input type="number" id="subtotal" value="<?php echo $subtotal; ?>" class="form-control" name="sub_total" readonly placeholder="Rs">
            </td>
        </tr>
        <tr>
            <td class="text-right" colspan="4">Discount %</td>
            <td>
                <input type="number" value="<?php echo $discountPercentage; ?>" class="form-control" readonly>
            </td>
        </tr>
        <tr>
            <td class="text-right" colspan="4">Grand Total</td>
            <td>
                <input type="number" id="grandTotal" value="<?php echo $grandTotal; ?>" class="form-control" name="totalAmount" readonly placeholder="Rs">
            </td>
        </tr>
    </tfoot>
</table>

<?php }

?>

