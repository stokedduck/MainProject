<?php session_start(); ?>
<?php

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");

}
?>


<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Wise Sales Report</title>


    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- for table -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <link rel="stylesheet" type="text/css" href="side_style.css">

</head>

<body>
    <div id="maindashboardcontainer">
        <?php include('sidebar.php'); ?>
        <div class="dashboard_content_container">
            <?php include('nav.php'); ?>
            <div class="dashboard_content">
                <div class="dashboard_content_main">
                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Customer Wise Sales List
                                            <a href="sale.php" class="btn btn-primary" style="float:right;"><i
                                                    class="fa fa-plus" aria-hidden="true"></i>&nbsp;Start Sells</a>
                                        </h4>

                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive mb-3">
                                            <?php
                                            require('C:/xampp/htdocs/mainProject/RSMS/connection.php');

                                            $query = "SELECT SUM(bill_table.grandTotal) AS Total, COUNT(*) AS Total_Bill, customer.cid, customer.cname,customer.cphone, bill_table.payment_mode FROM bill_table INNER JOIN customer ON bill_table.cid = customer.cid GROUP BY customer.cid, customer.cname";

                                            $prepared = $mysqli->prepare($query);
                                            $prepared->execute();
                                            $result = $prepared->get_result();
                                            ?>
                                            <table class="table table-bordered table-striped" id="dataTable">
                                                <thead class="bg-dark text-white">
                                                    <tr>
                                                        <th>Serial No</th>
                                                        <th>Customer Name</th>
                                                        <th>Phone No</th>
                                                        <th>Total Purchase</th>
                                                        <th>Total Bill Purchase</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if ($result->num_rows > 0) {
                                                        $sn = 1;
                                                        while ($data = $result->fetch_assoc()) {

                                                            ?>
                                                            <tr>
                                                                <td><?php echo $sn; ?> </td>
                                                                <td><?php echo $data['cname']; ?> </td>
                                                                <td><?php echo $data['cphone']; ?></td>
                                                                <td>Rs <?php echo $data['Total']; ?> </td>
                                                                <td><?php echo $data['Total_Bill']; ?> </td>

                                                                <td>
                                                                    <button class="btn btn-success view-button"
                                                                        data-bill-id="<?php echo $data['cid']; ?>" title="View">
                                                                        <i class="fa fa-eye"></i>
                                                                    </button>
                                                                </td>

                                                            </tr>
                                                            <?php
                                                            $sn++;
                                                        }
                                                    } else {
                                                        ?>
                                                        <tr>
                                                            <td>No data found</td>
                                                        </tr>

                                                    <?php } ?>

                                                </tbody>
                                            </table>


                                            <?php
                                            $query = "SELECT SUM(grandTotal) AS totalSales FROM bill_table;";
                                            $result = mysqli_query($mysqli, $query);

                                            if ($result) {
                                                $row = mysqli_fetch_assoc($result);
                                                $totalSales = $row['totalSales'];
                                            } else {
                                                $totalSales = 0;
                                            }
                                            ?>
                                            <label>Total Sales :</label><b>Rs <?= $totalSales; ?></b>

                                            <?php

                                            $sql = "SELECT COUNT(*) AS count FROM bill_table;";
                                            $result = mysqli_query($mysqli, $sql);

                                            if ($result) {
                                                $row = mysqli_fetch_assoc($result);
                                                $count = $row['count'];
                                            } else {
                                                $count = 0;
                                            }
                                            ?>
                                            &nbsp;
                                            <label>No of Sales:</label> <b><?= $count; ?></b>

                                        </div>
                                    </div>

                                    <!-- modal start -->
                                    <div id="myModal" class="modal fade" role="dialog" tabindex="-1"
                                        aria-labelledby="editModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">

                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">

                                                    <h5 class="modal-title">Details of Bills</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body" id="modal">

                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-success"
                                                        onclick="printModalContent('modal')">Print</button>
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
    </div>


    <script type="text/javascript">

        $(document).ready(function () {
            $('.view-button').click(function () {
                var cid = $(this).data('bill-id');

                $.ajax({
                    url: "selectBillDetails.php",
                    method: "POST",
                    data: {
                        cid: cid
                    },
                    success: function (data) {
                        $('.modal-body').html(data);
                        // Display the modal here, assuming you have the modal element with an ID of 'myModal'.
                        $('#myModal').modal('show');
                    },
                    error: function (xhr, status, error) {
                        // Handle errors, e.g., display an error message.
                        console.log("Error: " + error);
                    }
                });
            });

            // Close modal when the close button is clicked
            $('#myModal .close').click(function () {
                $('#myModal').modal('hide');
            });
        });
    </script>

    <script>
        function printModalContent(modalId) {
            var printContents = document.getElementById(modalId).innerHTML;
            var originalContents = document.body.innerHTML;

            // Replace the body content with the modal content
            document.body.innerHTML = printContents;

            // Call the print function
            window.print();

            // Restore the original body content
            document.body.innerHTML = originalContents;

            // Re-open the modal if necessary (optional)
            // $('#myModal').modal('show');
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- for table -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>

        $(document).ready(function () {

            $('#dataTable').DataTable();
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