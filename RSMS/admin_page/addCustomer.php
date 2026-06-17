<?php 
    session_start();	
    if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) 
   {	
 	   header("Location: login.php");
	   exit();		
   }

?>

<!-- for insertion -->

<?php
if (isset($_POST['submit'])) {

    include('C:/xampp/htdocs/MainProject/RSMS/connection.php');

    $cname = $_POST['customer_name'];
    
    $cemail = $_POST['customer_email'];
    $cphone = $_POST['customer_phone'];
    $caddress = $_POST['customer_address'];

    // Validation
    $errors = array();

    // Check if fields are empty
    if (empty($cname)) {
        $errors[] = "Customer name is required.";
    }
    
    if (empty($cemail)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($cemail, FILTER_VALIDATE_EMAIL)) { // Check for valid email format
        $errors[] = "Invalid email format.";
    }
    if (empty($cphone)) {
        $errors[] = "Phone number is required.";
    }
    if (empty($caddress)) {
        $errors[] = "Customer address is required.";
    }

    // If no validation errors
    if (count($errors) == 0) {
       
        
            // Insert new customer
            $sql = "INSERT INTO `customer` (`cname`, `cemail`, `caddress`, `cphone`) VALUES ('$cname','$cemail','$caddress','$cphone')";

            if (mysqli_query($mysqli, $sql)) {
                echo '<script> alert("Customer is created!"); </script>';
            } else {
                echo '<script> alert("Error while creating customer."); </script>';
            }
        
    } else {
        // Show validation errors
        foreach ($errors as $error) {
            echo '<script> alert("' . $error . '"); </script>';
        }
    }
}
?>


<!-- for deletion -->
<?php

if(isset($_POST['delete']))
{
    include 'C:/xampp/htdocs/MainProject/RSMS/connection.php';
    $cid = intval($_POST['delete']);

    // Delete sales linked to this customer's bills
    $mysqli->query("DELETE FROM sales WHERE bill_id IN (SELECT bill_id FROM bill_table WHERE cid = $cid)");
    // Delete bills linked to this customer
    $mysqli->query("DELETE FROM bill_table WHERE cid = $cid");
    // Delete the customer
    $stmt = $mysqli->prepare("DELETE FROM customer WHERE cid = ?");
    $stmt->bind_param("i", $cid);
    if ($stmt->execute()) {
        echo '<script> alert("Customer and all related records deleted successfully!"); </script>';
    } else {
        echo '<script> alert("Not Deleted!"); </script>';
    }
    $stmt->close();
}

?>

<!-- for customer updating -->

<?php 



if(isset($_POST['updateCustomer']))
{
	include 'C:/xampp/htdocs/MainProject/RSMS/connection.php';
	
    $cid = mysqli_real_escape_string($mysqli, $_POST['cid']);

    $name = mysqli_real_escape_string($mysqli, $_POST['editName']);
   
    $email = mysqli_real_escape_string($mysqli, $_POST['editEmail']);
    $phone = mysqli_real_escape_string($mysqli, $_POST['editPhone']);
    $address = mysqli_real_escape_string($mysqli, $_POST['editAdress']);

    $query = "UPDATE customer SET cname='$name', cphone='$phone', cemail='$email', caddress='$address' WHERE cid='$cid' ";
    $query_run = mysqli_query($mysqli, $query);

    if($query_run)
    {
        
        echo '<script> alert("Updated Successfully !");</script>';
    }
    else
    {
        
        echo '<script> alert("Not Updated !;</script>';
    }

}

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add Customer</title>
	 <!-- fontawesome  -->
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
     <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- for table -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
   
	<link rel="stylesheet" type="text/css" href="side_style.css">
   
</head>
<body>
	<div id="maindashboardcontainer">
		<?php include('sidebar.php'); ?>
		<div class="dashboard_content_container">
				<?php include('nav.php');?>
			<div class="dashboard_content">
				<div class="dashboard_content_main">
					<div class="container-fluid">
					    <div class="row">
					        <div class="col-md-12">
					            <div class="card">
					                <div class="card-header">
					                    <h4>
					                    	<i class="fa fa-plus"></i>&nbsp;Create Customer <a href="/MainProject/RSMS/admin_page/sale.php" class="btn btn-danger float-right">BACK</a>
					                    </h4>
					                </div>
					               		<div class="card-body">
					                		<form method="post" action="addCustomer.php">
					                			<div class="row">
					                        		<div class="col-md-4 mb-3">
					                            	<label for="name">Name:</label>
					                            	<input type="text" name="customer_name" id="name" class="form-control" required>
					                        		</div>
					                        	
					                        		<div class="col-md-4 mb-3">
					                            	<label for="phone">Phone:</label>
					                           	 	<input type="number" name="customer_phone" id="phone" class="form-control">
					                            	</div>	
					                            	<div class="col-md-6">
					                        		<label for="email">Email:</label>
					                            	<input type="email" name="customer_email" id="email" class="form-control">
					                        		</div>
					                            
					                            	<div class="col-md-6">
					                            	<label for="address">Address:</label>
					                            	<textarea name="customer_address" id="address" class="form-control" rows="3"></textarea>
					                            	</div>
					                            
					                      			<div class="col-md-6 mt-3">
												  	<input type="submit" name="submit" value="Create" class="btn btn-success">
													</div>
												</div>
					                		</form>
					                	</div>

					            </div>
					        </div>
					    </div><br>
					    <div class="row">
					    	 <div class="col-md-12">
				                <div class="card">
				                    <div class="card-header">
				                        <h4 class="">List Of Customer
				                        	<a href="/MainProject/RSMS/admin_page/export_data.php?export" class="btn btn-success btn-sm float-right">Export to Excel</a>
				                        </h4>
				                    </div>
				                    <div class="card-body">
				                    	<div class="table-responsive mb-3">
				                        <?php
				                                require('C:/xampp/htdocs/mainProject/RSMS/connection.php');

				                                $query = "SELECT * FROM `customer` ORDER BY cname;";
				                                $prepared = $mysqli->prepare($query);
				                                $prepared->execute();
				                                $result = $prepared->get_result();
				                                ?>
				                        <table class="table table-bordered table-striped" id="myTable">
				                            <thead class="btn-dark text-white">
				                                <tr>
				                                    <th>S.N</th>
				                                    <th>ID</th>
				                                    <th>Name</th>
				                                    
				                                    <th>Email</th>
				                                    <th>Phone</th>
				                                    <th>Address</th>
				                                    <th>Action</th>
				                                </tr>
				                            </thead>
				                            <tbody>
				                                <?php
				                                if ($result->num_rows > 0) {
				                                  $sn=1;
				                                  while($data = $result->fetch_assoc()) {
				                                 ?>
				                    						<tr>
				                                             	   <td><?php echo $sn; ?> </td>
				                                                   <td><?php echo $data['cid'];?></td>
				                                                   <td><?php echo $data['cname']; ?> </td>
				                                                  
				                                                   <td><?php echo $data['cemail']; ?> </td>
				                                                   <td><?php echo $data['cphone']; ?> </td>
				                                                   <td><?php echo $data['caddress']; ?> </td>
				                                                <td>
				                                           			<form method="post" action="addCustomer.php">
																    <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data="tooltip" data-placement="left" title="Edit" data-target="#editModal<?php echo $data['cid']; ?>"><li class="fas fa-edit"></li></button>

																    <button type="submit" name="delete" value="<?php echo $data['cid']; ?>" class="btn btn-danger btn-sm" data="tooltip" data-placement="right" title="Delete"><li class="fa fa-trash-can"></li></button>
																    </form>

				                                                </td>
				                                            </tr>
													                <!-- Add this modal outside of the loop, for each customer -->
															<div class="modal fade" id="editModal<?php echo $data['cid']; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
															    <div class="modal-dialog">
															        <div class="modal-content">
															            <div class="modal-header">
															                <h5 class="modal-title" id="editModalLabel">Edit Customer</h5>
															                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            								<span aria-hidden="true">&times;</span>
															                </button>
															            </div>
															            <div class="modal-body">
															                
															                <form method="post" action="addCustomer.php"> <!-- Change the action accordingly -->
															                    <input type="hidden" name="cid" value="<?php echo $data['cid']; ?>">
															                    <!-- Add your form fields for editing customer data -->
															                    <div class="form-group">
															                        <label for="editName">Name</label>
															                        <input type="text" class="form-control" id="editName" name="editName" value="<?php echo $data['cname']; ?>">
															                    </div>
															                    
															                    <div class="form-group">
															                        <label for="editName">Email</label>
															                        <input type="text" class="form-control" id="editEmail" name="editEmail" value="<?php echo $data['cemail']; ?>">
															                    </div>
															                    <div class="form-group">
															                        <label for="editName">Phone</label>
															                        <input type="number" class="form-control" id="editPhone" name="editPhone" value="<?php echo $data['cphone']; ?>">
															                    </div>
															                    <div class="form-group">
															                        <label for="editName">Address</label>
															                        <input type="text" class="form-control" id="editAdress" name="editAdress" value="<?php echo $data['caddress']; ?>">
															                    </div>
															                    <!-- Add more fields as needed -->
															                    <button type="submit" class="btn btn-primary col-md-12" name="updateCustomer">Save</button>
															                </form>
															            </div>
															        </div>
															    </div>
															</div>
															<!-- end here the modal -->

	                                                    <?php
	                                                      $sn++;}
	                                                    } else { 
	                                                      ?>
	                                                    <tr>
	                                                        <td colspan="8">No data found</td>
	                                                    </tr>

	                                                    <?php } ?>
				                                                				                                 		                  
				                            </tbody>
				                        </table>
				                    </div>
				                </div>
				            </div>
					    </div>
						
					</div>								
				</div>
			</div>			
		</div>
	</div>

<script>
    $(document).ready(function() {
        // Initialize Bootstrap tooltips
        $('[data="tooltip"]').tooltip();
    });
</script>
<!-- jQuery CDN - Slim version (=without AJAX) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>


    <!-- for table -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>    

    <script>
        
        $(document).ready(function(){

            $('#myTable').DataTable();
        });

    </script>
	<script>
        $(document).ready(function () {

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });

        });
    </script>


</body>
</html>