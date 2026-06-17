<!-- bill saved grand total and mode of payment -->
<?php 

session_start();

require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

if (isset($_POST['saveBill'])) {
    
    $grandTotal = $_POST['totalAmount'];


    $bill_no = $_SESSION['billNo'];



    $sql = "UPDATE bill_table set grandTotal = '$grandTotal' WHERE bill_id = '$bill_no'";

    if (mysqli_query($mysqli, $sql)) {
        
        $_SESSION['billSaved'] = "Your Bill Saved Successfully";
        
        header('Location: sale.php');
        
    }else{

        $_SESSION['billSaved'] = " Bill Not Saved ". $mysqli->error;

        
    }


}

$mysqli->close();


?>