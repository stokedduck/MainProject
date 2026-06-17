<?php
include 'C:/xampp/htdocs/MainProject/RSMS/connection.php';

// export table data to excel

if (isset($_GET['export'])) {
    $output = "";

    $output .= '<table class="table table-bordered" border="1">
                <tr>  
                    <th scope="col">S.N</th>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Address</th>
                </tr>';

    $sql = "SELECT * FROM customer ORDER BY cid DESC";
    $stmt = $mysqli->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result(); // Get the result set
    $sn = 1;

    while ($row = $result->fetch_assoc()) {
        $output .= '<tr>  
                        <td>'.($sn).'</td>   
                        <td>' . $row['cid'] . '</td> 
                        <td>' . $row['cname'] . '</td>  
                           
                        <td>' . $row['cemail'] . '</td>   
                        <td>' . $row['cphone'] . '</td>   
                        <td>' . $row['caddress'] . '</td>   
                    </tr>';
                    $sn++;
    }
    
    $output .= '</table>';

    $filename = "table_data_export_" . date('Ymd') . ".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    echo $output;
}
?>
