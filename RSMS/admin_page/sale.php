<?php 
    session_start();    
    if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) 
   {    
       header("Location: login.php");
       exit();      
   }

?>


<?php
if (isset($_POST['submit'])) {

    $bill_no = $_POST['billNo'];
    $bill_date = $_POST['bill_date'];
    $customer_name = $_POST['cus_name'];

    include('C:/xampp/htdocs/MainProject/RSMS/connection.php');

    $stmt = $mysqli->prepare("SELECT cid FROM customer WHERE cname = ?");
    $stmt->bind_param("s", $customer_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $cusId = $row['cid'];


            // Use a prepared statement to prevent SQL injection
            $sql = "INSERT INTO `bill_table` (`bill_id`, `cid`, `bill_date`) VALUES (?, ?, ?)";
            
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("sss", $bill_no, $cusId, $bill_date);

            if ($stmt->execute()) {
                // Successful insertion
                header('Location: billing_portal.php');
                exit(); // Make sure to exit after a redirect
            } else {
                // Handle database errors
                echo "Not Inserted: " . $stmt->error;
            }

    }
    $stmt->close();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <title>Add Sales</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <!-- for select -->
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
                        <?php

                                if(isset($_SESSION['showSale'])) :
                            ?>

                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Hey!</strong> <?php echo $_SESSION['showSale']; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </div>

                            <?php 
                                unset($_SESSION['showSale']);
                                endif;
                            ?>
                            <?php

                                if(isset($_SESSION['qty_available'])) :
                            ?>

                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Hey!</strong> <?php echo $_SESSION['qty_available']; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </div>

                            <?php 
                                unset($_SESSION['qty_available']);
                                endif;
                            ?>
                            <?php

                                if(isset($_SESSION['billSaved'])) :
                            ?>

                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Hey!</strong> <?php echo $_SESSION['billSaved']; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </div>

                            <?php 
                                unset($_SESSION['billSaved']);
                                endif;
                            ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="mb-0"><i class="fa fa-plus"></i>&nbsp;Item Billing -Customer Details</h4>
                                    </div>
                                    <div class="card-body">
                                        <form method="post" action="sale.php" enctype="multipart/form-data" id="form">
                                            <div class="row">
                                                <div class="col-md-4 mb-2">
                                                    <label for="Search_customer">Select Customer:</label>
                                                    <select name="customer_name" class="form-control" onchange="fetchCus()" id="customer_name">
                                                        <option value="" selected>--Select--</option>
                                                            <?php
                                                                require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';
                                                           
                                                              $sql = "SELECT cid,cname FROM `customer` ORDER BY cname;";
                                                                $result = mysqli_query($mysqli,$sql);
                                                                while($row = mysqli_fetch_array($result)){
                                                                    
                                                            ?>
                                                            <option value="<?= $row['cid']; ?>"><?= $row['cname']; ?></option>
                                                            <?php } ?>
                                                    </select>

                                               
                                                </div>
                                                <div class="col-md-4 mt-4">
                                                    <a href="addCustomer.php" class="btn btn-success"><li class="fa fa-plus"></li>&nbsp;Create Customer</a>
                                                </div>
                                                
                                                <div class="col-md-12 mb-2"><span>OR</span></div>

                                                <?php
                                                    require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

                                                    $query = "SELECT bill_id FROM bill_table ORDER BY bill_id DESC LIMIT 1;";
                                                    $result = mysqli_query($mysqli, $query);

                                                    if (mysqli_num_rows($result) > 0) {
                                                        $row = mysqli_fetch_assoc($result);
                                                        $newBillID = $row['bill_id'];
                                                        $_SESSION['billNo'] = ($newBillID === null) ? 1 : $newBillID + 1;
                                                    } else {
                                                        // If there are no records, set a default value for newBillID
                                                        $newBillID = 1;

                                                        $_SESSION['billNo'] = $newBillID;
                                                    }

                                                    // Display the bill number
                                                    
                                                    ?>


                                                <div class="col-md-6 mb-2">
                                                    <label>Bill No:</label>
                                                    <input type="number" name="billNo" value="<?=$_SESSION['billNo'];?>" class="form-control" readonly>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                <?php 
                                                $month = date('m');
                                                $day = date('d');
                                                $year = date('Y');

                                                $today = $year . '-' . $month . '-' . $day;
                                                ?>
                                                    <label>Bill Date:</label>
                                                    <input type="date" class="form-control" name="bill_date" value="<?php echo $today; ?>">                                                
                                                </div>

                                               
                                                <div class="col-md-6 mb-2">
                                                    <label for="cname">Customer Name * </label>
                                                    <input type="text" name="cus_name" id="cname" class="form-control" readonly>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label for="mobile">Mobile no: </label>
                                                    <input type="number" name="cus_mobile" id="mobile" class="form-control" readonly>
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                    <button name="submit" class="btn btn-primary">Continue</button>
                                                    <button class="btn btn-danger" id="reset_form" onclick="myFunction()">Reset</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    
     <!-- for jquery  -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- this is the select search code -->
     <script>
       function myFunction() {
         document.getElementById("form").reset();
        }
    </script>
    
    <!-- jQuery CDN - Slim version (=without AJAX) -->
    <!-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script> -->
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- for select -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- <script>
        $(document).ready(function(){
            $('#customer_name').select2();

        })
    </script> -->
    <script>
        function fetchCus(){
            var customerId = document.getElementById("customer_name").value;

            $.ajax({
                url: "fetchdata.php",
                method: "POST",
                data:{
                    cid : customerId
                },
                dataType: "JSON",
                success: function(data) {
                    document.getElementById('cname').value = data.name;
                    document.getElementById('mobile').value = data.mobile;

                }
            })

            
        }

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