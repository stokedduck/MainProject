<?php session_start(); ?>
<?php
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
}
?>
<!-- for deletion of bill  -->
<!-- this is not require  -->
<?php
require_once '../connection.php';
$show = false;
if (isset($_POST['delete'])) {
    $tranId = mysqli_real_escape_string($mysqli, $_POST['delete']);
    $query = "DELETE FROM sales WHERE tranID ='$tranId '";
    $query_run = mysqli_query($mysqli, $query);
    if ($query_run) {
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
    <title>Sales List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css"
        rel="stylesheet">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>List of Sales
                                            <a href="/MainProject/RSMS/admin_page/export_dataOfCustomer.php?export"
                                                class="btn btn-success" style="float:right; margin-left:5px;"
                                                title="Export To Excel"><i class="fa fa-file-excel-o"
                                                    aria-hidden="true"></i></a>&nbsp;
                                            <a href="sale.php" class="btn btn-primary" style="float:right;"><i
                                                    class="fa fa-plus" aria-hidden="true"></i>&nbsp;Start Sells</a>
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive mb-3">
                                            <?php
                                            require_once '../connection.php';
                                            $query = "SELECT * FROM bill_table AS b JOIN customer AS c ON c.cid = b.cid;";
                                            $prepared = $mysqli->prepare($query);
                                            $prepared->execute();
                                            $result = $prepared->get_result();
                                            ?>
                                            <table class="table table-bordered table-striped " id="myTable">
                                                <thead class="bg-dark text-white">
                                                    <tr>
                                                        <th>Serial No</th>
                                                        <th>Bill No</th>
                                                        <th>Customer Name</th>
                                                        <th>Bill Amt</th>
                                                        <th>Bill Date</th>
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
                                                                <td><?php echo $data['bill_id']; ?></td>
                                                                <td><?php echo $data['cname']; ?> </td>
                                                                <td>Rs <?php echo $data['grandTotal']; ?> </td>
                                                                
                                                                <td><?php echo $data['bill_date']; ?> </td>
                                                                <td>
                                                                    <button class="btn btn-success view-button"
                                                                        data-bill-id="<?php echo $data['bill_id']; ?>"
                                                                        title="View">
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
                                                <tfoot>
                                                </tfoot>
                                            </table>
                                            <?php
                                            $query = "SELECT SUM(grandTotal) AS totalSales FROM bill_table;";
                                            $result = mysqli_query($mysqli, $query);
                                            if ($result) {
                                                $row = mysqli_fetch_assoc($result);
                                                $totalSales = $row['totalSales'];
                                            } else {
                                                $totalSales = 0; // Handle the case where the query fails
                                            }
                                            ?>
                                            <label>Total Sales :<b>Rs <?= $totalSales; ?></b></label>
                                            <?php
                                            // Assuming you have a database connection established
                                            $sql = "SELECT COUNT(*) AS count FROM bill_table;";
                                            $result = mysqli_query($mysqli, $sql);
                                            if ($result) {
                                                $row = mysqli_fetch_assoc($result);
                                                $count = $row['count'];
                                            } else {
                                                $count = 0; // Handle the case where the query fails
                                            }
                                            ?>
                                            &nbsp;
                                            <label>No of Sales: </label><b><?= $count; ?></b>
                                        </div>
                                    </div>
                                    <!-- modal start -->
                                    <div id="myModal" class="modal fade" role="dialog" tabindex="-1"
                                        aria-labelledby="editModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Bill Details</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body" id="modal">
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-success" onclick="printBill()"><i class="fa fa-print"></i> Print</button>
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
        function printBill() {
            var printContent = document.getElementById('modal').innerHTML;
            var originalContent = document.body.innerHTML;
            
            // Create print-friendly content
            var printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Bill Print</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .text-right { text-align: right; }
                        .float-right { float: right; }
                        @media print {
                            body { margin: 0; }
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h2>RETAIL STORE</h2>
                        <p>Sales Invoice</p>
                    </div>
                    ${printContent}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
            printWindow.close();
        }
        
        $(document).ready(function () {
            $('.view-button').click(function () {
                var billId = $(this).data('bill-id');
                $.ajax({
                    url: "select.php",
                    method: "POST",
                    data: {
                        billId: billId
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