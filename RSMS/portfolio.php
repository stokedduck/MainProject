
<?php 
		session_start();
		
		if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) 
		{	
			header("Location: login.php");
			exit();
			
		}

?>
<?php 



if(isset($_POST['update']))
{
	include 'C:/xampp/htdocs/MainProject/RSMS/connection.php';

    $id = mysqli_real_escape_string($mysqli, $_POST['id']);

    $updateName = mysqli_real_escape_string($mysqli, $_POST['editName']);
    $updateEmail = mysqli_real_escape_string($mysqli, $_POST['editEmail']);
    

    $query = "UPDATE tbl_users SET name='$updateName', email='$updateEmail' WHERE id='$id' ";
    $query_run = mysqli_query($mysqli, $query);

    if($query_run)
    {
        
        $_SESSION['updateSuccessfully'] = "You have updated your data !";
        header('Location: login.php');
    }
    else
    {
        
        $_SESSION['updateSuccessfully'] = "Your data not updated !";
    }

}

?>
<!-- fetching data -->
	<?php
		require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';


		if (isset($_SESSION['username'])) {
		    $username = $_SESSION['username'];

		    $sql = "SELECT id, name, email, status FROM tbl_users WHERE name = '$username'";
		    $result = mysqli_query($mysqli, $sql);

		    if ($result && mysqli_num_rows($result) > 0) {
		        $row = mysqli_fetch_assoc($result);

		        $id = $row['id'];
		        $name = $row['name'];
		        $email = $row['email'];
		        $status = $row['status'];

		        // You can now use $id, $name, $email, and $status here
		        
		    } else {
		        echo "User not found.";
		    }
		} else {
		    echo "Session not found or user not logged in.";
		}

		
	?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Portfolio Manage</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    
    
    <link rel="stylesheet" href="admin_page/side_style.css">
   
</head>
<body>

<div id="maindashboardcontainer">	
	<?php include 'admin_page/sidebar.php';?>
	<div class="dashboard_content_container">
		<?php include 'admin_page/nav.php';?>
		<div class="dashboard_content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
					
					<div class="card">
						<div class="card-header">
							<h4 class="text-center">User Details</h4>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-12 text-center">
									<li class="fa fa-user fa-6x"></li>
								</div>
								
								<div class="col-md-6 mt-5">
									<label for="name">User Name: </label>
									<input type="text" name="userName" class="form-control" value="<?php echo $name; ?>" disabled>
								</div>
								<div class="col-md-6 mt-5">
									<label for="name">Email: </label>
									<input type="text" name="userName" class="form-control" value="<?php echo $email; ?>" disabled>
								</div>
								<div class="col-md-6 mt-5">
									<label for="name">Phone: </label>
									<input type="text" name="userName" class="form-control" value="9800000000" disabled>
								</div>
								<div class="col-md-6 mt-5">
									<label for="">Showing Status</label>
									<input type="text" name="" class="form-control" value="<?php echo $status; ?>" disabled>
									
								</div>

								<div class="col-md-6 mt-5">
									<button type="button" class="btn btn-success" data-toggle="modal" data-target="#editModal<?php echo $id; ?>">Edit</button>
								</div>
							
							</div>

						</div>
						<!-- Modal start -->

							<div class="modal fade" id="editModal<?php echo $id; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
							    <div class="modal-dialog">
							        <div class="modal-content">
							            <div class="modal-header">
							                <h5 class="modal-title" id="editModalLabel">Edit Customer</h5>
							                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            								<span aria-hidden="true">&times;</span>
							                </button>
							            </div>
							            <div class="modal-body">
							                <!-- Your edit form goes here -->
							                <form method="post" action="portfolio.php"> <!-- Change the action accordingly -->
							                    <input type="hidden" name="id" value="<?php echo $id; ?>">
							                    <!-- Add your form fields for editing customer data -->
							                    <div class="form-group">
							                        <label for="editName">User Name</label>
							                        <input type="text" class="form-control" id="editName" name="editName" value="<?php echo $name; ?>">
							                    </div>
							                    <div class="form-group">
							                        <label for="editName">Email</label>
							                        <input type="text" class="form-control" id="editEmail" name="editEmail" value="<?php echo $email; ?>">
							                    </div>
							                    
							                    <!-- Add more fields as needed -->
							                    <button type="update" class="btn btn-primary col-md-12" name="update">Save</button>
							                </form>
							            </div>
							        </div>
							    </div>
							</div>
							<!-- modal end -->
					</div>
				</div>
				</div>
			</div>

        </div>
	</div>
</div>




	  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery CDN - Slim version (=without AJAX) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
    
    <script>
        $(document).ready(function () {

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });

        });


    </script>

</body>

</html>