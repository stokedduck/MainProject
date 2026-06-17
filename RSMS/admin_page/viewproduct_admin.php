 <?php session_start();?>
<?php 
   
    if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) 
    {   
        header("Location: login.php");
        
    }
?>

<?php

include 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

$show = false;
if (isset($_POST['delete'])) {
    $pid = mysqli_real_escape_string($mysqli, $_POST['delete']);

    $query = "DELETE FROM product WHERE productId='$pid'";
    $query_run = mysqli_query($mysqli, $query);

    if ($query_run){

        $show = "Deleted Successfully";
        
      
    } else {
        
        $show = "Not Deleted !";
        
    }
}
?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product List</title>


    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <!-- for table -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

     <link rel="stylesheet" type="text/css" href="side_style.css">

</head>
<body>
    <div id="maindashboardcontainer">
            <?php include('admin_sidebar.php'); ?>
        <div class="dashboard_content_container">
             <?php include('admin_nav.php'); ?>
                <div class="dashboard_content">
                    <div class="dashboard_content_main">
                        <div class="container-fluid">

                            <?php

                                if(isset($_SESSION['status'])) :
                            ?>

                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Hey!</strong> <?php echo $_SESSION['status']; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </div>

                            <?php 
                                unset($_SESSION['status']);
                                endif;
                            ?>
                            <?php

                                if(isset($_SESSION['updated'])) :
                            ?>

                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Hey!</strong> <?php echo $_SESSION['updated']; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </div>

                            <?php 
                                unset($_SESSION['updated']);
                                endif;
                            ?>

                            <?php

                                if($show){
                                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                          <strong>Warning</strong> '.$show.'
                                          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                          </button>
                                        </div>';
                                    }
                            ?>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>List Of Product
                                                <a href="admin_addproduct.php" class="btn btn-primary" style="float:right;"><li class="fa fa-plus "></li>&nbsp;Add Product</a>
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive mb-3">
                                            <?php
                                                    require('C:/xampp/htdocs/mainProject/RSMS/connection.php');

                                                    $query = "SELECT * FROM `product` ORDER BY p_name;";
                                                    $prepared = $mysqli->prepare($query);
                                                    $prepared->execute();
                                                    $result = $prepared->get_result();
                                            ?>
                                            <table id="myTable" class="table table-bordered table-striped">
                                                <thead class="bg-dark text-white">
                                                    <tr>
                                                        <th>S.N</th>
                                                        <th>ID</th>
                                                        <th>Product</th>
                                                        <th>Unit</th>
                                                        <th>Available Qty</th>
                                                        <th>Rate</th>
                                                        <th>Status</th>
                                                        <th>Image</th>
                                                        <th>Description</th>
                                                        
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
                                                               <td><?php echo $data['product_id'];?></td>
                                                               <td><?php echo $data['p_name']; ?> </td>
                                                               <td><?php echo $data['p_unit']; ?> </td>
                                                               <td><?php echo $data['op_qty']; ?> </td>
                                                               <td><?php echo $data['op_rate']; ?> </td>
                                                               <td><?php echo $data['product_status']; ?> </td>
                                                               <?php echo "<td><img src='uploads/{$data['image']}' width='80'></td>";?>
                                                               <td><?php echo $data['description'];?></td>
                                                               
                                                                <td>
                                                                <form method="post" action="viewProduct.php" style="display:flex;">
                                                                    <a href="editProduct.php?id=<?= $data['product_id']; ?>" class="btn btn-success btn-sm" data="tooltip" data-placement="left" title="Edit"><li class="fas fa-edit"></li></a>
                                                                    
                                                                    <!-- <button type="submit" name="delete" value="<?php echo $data['product_id']; ?>" class="btn btn-danger btn-sm" data="tooltip" data-placement="right" title="Delete" style="margin-left: 2px;"><li class="fa fa-trash"></li></button> -->
                                                                    </form>
                                                                </td>
                                                            </tr>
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
        </div>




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
        $(document).ready(function() {
        // Initialize Bootstrap tooltips
            $('[data="tooltip"]').tooltip();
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