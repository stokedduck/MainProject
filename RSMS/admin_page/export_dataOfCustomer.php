<?php
include 'C:/xampp/htdocs/MainProject/RSMS/connection.php';

// export table data to excel

if (isset($_GET['export'])) {
    $output = "";

    $output .= '<table class="table table-bordered" border="1">  
                <tr>  
                    <th scope="col">S.N</th>
                    <th scope="col">Bill No</th>
                    <th scope="col">Name of Customer</th>
                    <th scope="col">Bill Amount</th>
                    <th scope="col">Payment Mode</th>
                    <th scope="col">Bill Date</th>
                </tr>
                ';

    $sql = "SELECT * FROM bill_table AS b JOIN customer AS c ON c.cid = b.cid ORDER BY b.bill_id";
    $stmt = $mysqli->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result(); // Get the result set
    $sn = 1;
    $grandTotal = 0;
    while ($row = $result->fetch_assoc()) {
        $output .= '<tr>  
                        <td>'.($sn).'</td>   
                        <td>' . $row['bill_id'] . '</td> 
                        <td>' . $row['cname'] . '</td>  
                        <td>' . $row['grandTotal'] . '</td>   
                        <td>' . $row['payment_mode'] . '</td>   
                        <td>' . $row['bill_date'] . '</td>   
                    </tr>

                    ';
                    $sn++;

                    $grandTotal += $row['grandTotal'];

            }
            $output .= '<tr>
                             <td colspan="4">Grand Total :'.$grandTotal . '</td>

                        </tr>'; 
    
    $output .= '</table>';

    $filename = "table_data_export_" . date('Ymd') . ".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    echo $output;
}
?>
