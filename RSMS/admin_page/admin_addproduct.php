<?php 
    session_start();	
    if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) 
   {	
 	   header("Location: login.php");
	   exit();		
   }

?>

<?php
$created = false;
if (isset($_POST['submit']))
{

 include('C:/xampp/htdocs/MainProject/RSMS/connection.php');

	$productName = $_POST['product'];
	$productUnit = $_POST['unit'];
	$productOp_qty = $_POST['op_qty'];
	$productOp_rate = $_POST['op_rate'];
	$productDes = $_POST['description'];
	$productOp_balance = $_POST['op_Balance'];
	

	$image  = $_FILES['image'];
	$image_name=$image['name'];  
	$image_tmp_name=$image['tmp_name'];
	$destination="uploads/".$image_name; 
	move_uploaded_file($image_tmp_name , $destination);
	


	// if (isset($_POST['op_Balance'])) {
	// 	$productOp_balance = $_POST['op_Balance'];
	// } else{
	// 	echo "op balance is not defined";
	// }

    $exitsSql = "SELECT * FROM `product` where p_name = '$productName'";
    $result = mysqli_query($mysqli, $exitsSql);
    $numExitsRows = mysqli_num_rows($result);

    if ($numExitsRows > 0){
        echo '<script> alert("Given Product is already created...");</script>';
    }else{
   

    	$sql = "INSERT INTO `product` (`p_name`, `p_unit`, `op_qty`, `op_rate`, `op_balance`,`product_status`,`image`,`description`) VALUES ('$productName', '$productUnit', '$productOp_qty','$productOp_rate','$productOp_balance', if($productOp_qty > 0 ,'Available','Out of Stock'),'$image_name','$productDes')";
    	 
    	if(mysqli_query($mysqli, $sql)){
    		
    		$_SESSION['message'] = "Product is created !";
    		header('Location: /MainProject/RSMS/admin_page/viewProduct.php');
    	}
    	
    }
}
		
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add Product</title>

    <!-- fontawesome  -->
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
     <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="side_style.css">
   
</head>
<body>
	<div id="maindashboardcontainer">
		<?php include('admin_sidebar.php'); ?>
		<div class="dashboard_content_container">
				<?php include('admin_nav.php');?>
			<div class="dashboard_content">
				
				<div class="container-fluid">
					<?php include 'message.php'; ?>
					<div class="card mt-2">
						<div class="card-header">
							<h4 class="mb-0"><i class="fa fa-plus"></i>&nbsp;Add Product
							<a href="viewProduct.php" class="btn btn-danger float-right">BACK</a></h4>
						</div>
					
						<div class="card-body">
							 <form method="post" action="add_product.php" enctype="multipart/form-data">

								<div class="row">
									<div class="col-md-12 mb-3">
										<label for="create">Product Name *</label>
						          		<input type="text" name="product" id="create" class="form-control" required>
									</div>
									<div class="col-md-12 mb-3">
										<label for="description">Description</label>
						          		<textarea name="description" id="description" class="form-control" rows="3"></textarea>
									</div>
									<div class="col-md-4 mb-3">
										<label for="unit">Unit</label>
							          	<select name="unit" id="unit" class="form-control" required>
								            <option value="--select--" selected>--Select--</option>
								            <option value="KGS" name="kgs">KGS</option>
								            <option value="PCS" name="pcs">PCS</option>
								         </select>
									</div>
									
									<div class="col-md-4 mb-3">
										<label for="">Select Image File *</label>
										<input type="file" name="image" class="form-control">
									</div>

									<div class="col-md-4 mb-3">
										<label for="opening_qty">Quantity</label>&nbsp;
						            	<input type="number" name="op_qty" id="opening_qty" oninput="multiply();" value="0" class="form-control">
									</div>
									<div class="col-md-4 mb-3">
										<label for="op_rate">Rate</label>&nbsp;
						           	 	<input type="number" name="op_rate" id="op_rate" oninput="multiply();" value="" class="form-control">
									</div>
									<div class="col-md-4 mb-3">
										<label for="total_price">Balance:</label>&nbsp;
						            	<input type="number" id="total_price" name="op_Balance" class="form-control" readonly>
									</div>

									<div class="col-md-6 mt-3">
										<input type="submit" name="submit" value="Add Product" class="btn btn-primary">
									</div>


								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

					
	<script>
		function multiply(){
		  const n1 = parseInt(document.getElementById('opening_qty').value);
		  const n2 = parseInt(document.getElementById('op_rate').value);
		  const mul = n1 * n2;
		  document.getElementById('total_price').value = isNaN(mul) ? '' : mul; 
		  // Update the balance input field
		}

		// Add event listeners to the input fields
		document.getElementById('opening_qty').addEventListener('input', multiply);
		document.getElementById('op_rate').addEventListener('input', multiply);
	</script>

	
	<!-- jQuery CDN - Slim version (=without AJAX) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function () {

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });

        });


    </script>

</body>
</html>