<?php 
session_start();
include 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

if(isset($_POST['submit']))
{
    $product_id = mysqli_real_escape_string($mysqli, $_POST['product_id']);

    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $unit = mysqli_real_escape_string($mysqli, $_POST['unit']);
    $op_qty = mysqli_real_escape_string($mysqli, $_POST['oppening_qty']);
    $rate = mysqli_real_escape_string($mysqli, $_POST['p_rate']);
    $balance = mysqli_real_escape_string($mysqli, $_POST['balance']);
    $description = mysqli_real_escape_string($mysqli, $_POST['description']);

    $new_image  =mysqli_real_escape_string($mysqli, $_FILES['new_image']['name']);
    $old_image = mysqli_real_escape_string($mysqli, $_POST['old_image']);

    if ($new_image != '') {
        
        $updateImage = $new_image;
    

            if (file_exists("uploads/".$_FILES['new_image']['name']))
            {

                $filename = $_FILES['new_image']['name'];
                $_SESSION['status'] = $filename. " Image already exits";
                header("Location: viewProduct.php");
                exit();
            }
    }
    else
    {
            $updateImage = $old_image;
    }
    
        $query = "UPDATE product SET p_name='$name', p_unit='$unit', op_qty='$op_qty', op_rate='$rate', op_balance='$balance',description = '$description', image = '$updateImage', product_status = if($op_qty > 0 ,'Available','Out of Stock') WHERE product_id='$product_id'";
        $query_run = mysqli_query($mysqli, $query);

        if($query_run)
        {
            if ($_FILES['new_image']['name'] !='') {
                
                move_uploaded_file($_FILES['new_image']['tmp_name'],'uploads/' .$_FILES['new_image']['name']);
                unlink("uploads/".$old_image);
            }

            $_SESSION['updated'] = "Data Updated Successfully";
            header("Location: viewProduct.php");
            
        }
        else
        {
            $_SESSION['message'] = "Data Not Updated";
            header("Location: editProduct.php");
            
        }

    }


?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product</title>

    <!-- fontawesome  -->
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
     <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet">
    

    <link rel="stylesheet" type="text/css" href="side_style.css">
</head>
<body>
<div id="maindashboardcontainer">
        <?php include('sidebar.php'); ?>
    <div class="dashboard_content_container">
            <?php include('nav.php'); ?>

        <div class="dashboard_content">
            <div class="container-fluid">

                <?php include 'message.php';?>
                <div class="card mt-2">
                    <div class="card-header">
                        <h4>Product Edit
                            <a href="viewProduct.php" class="btn btn-danger" style="float:right;">BACK</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <?php
                        if(isset($_GET['id']))
                        {
                            $product_id = mysqli_real_escape_string($mysqli, $_GET['id']);
                            $query = "SELECT * FROM product WHERE product_id='$product_id' ";
                            $query_run = mysqli_query($mysqli, $query);

                            if(mysqli_num_rows($query_run) > 0)
                            {
                                $pro_data = mysqli_fetch_array($query_run);
                                ?>
                                <form action="editProduct.php" method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                    <input type="hidden" name="product_id" value="<?= $pro_data['product_id']; ?>">

                                    <div class="col-md-12 mb-3">
                                        <label for="name">Product Name</label>
                                        <input type="text" name="name" id="name" value="<?=$pro_data['p_name'];?>" class="form-control">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="des">Description</label><br>
                                        <input type="text" name="description" value="<?=$pro_data['description'];?>" class="form-control" rows="3">
                                        
                                    </div>
                                    <div class="col-md-6 mb-3">
                                         <label for="unit">Unit</label>
                                            <select name="unit" id="unit" class="form-control" required>
                                                <option value="" disabled selected>-- Select a Unit --</option>
                                                <option value="PCS" <?= ($pro_data['p_unit'] === 'PCS') ? 'selected' : '' ?>>PCS</option>
                                                <option value="KGS" <?= ($pro_data['p_unit'] === 'KGS') ? 'selected' : '' ?>>KGS</option>
                                            </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="">Change Image File *</label>
                                        <input type="file" name="new_image" class="form-control">
                                        <input type="hidden" name="old_image" value="<?= $pro_data['image'];?>" width='80'>
                                        <?php echo "<td><img src='uploads/{$pro_data['image']}' width='80'></td>";?>
                                    </div>  

                                    <div class="col-md-6 mb-3">
                                        <label for="opening_qty">Quantity</label>
                                        <input type="number" name="oppening_qty" id="opening_qty" oninput="multiply();" value="<?=$pro_data['op_qty'];?>" class="form-control">
                                    </div>  
                                    <div class="col-md-6 mb-3">
                                        <label for="op_rate">Rate</label>
                                        <input type="number" name="p_rate" id="op_rate" value="<?=$pro_data['op_rate'];?>" oninput="multiply();"  class="form-control">
                                    </div>
                                    <div class="col-md-4 mt-2">
                                        <input type="submit" value="Update" name="submit" class="btn btn-primary">
                                        
                                    </div>

                                </form>
                                <?php
                            }
                            else
                            {
                                echo "<h4>No Such Id Found</h4>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>



</div>
</div>
</div>
   
    <script type="text/javascript">
        function multiply()
        {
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
    
    <script>
        $(document).ready(function () {

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });

        });


    </script>
</body>
</html>