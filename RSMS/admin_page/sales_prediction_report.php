<?php
session_start();
require_once '../connection.php';

$prediction_result = null;
$error_message = null;
$success_message = null;


/* ------------------------------
   LINEAR REGRESSION FUNCTION
--------------------------------*/
function predictSales($mysqli, $future_date, $id){

    $id = (int)$id;

    $query = "
    SELECT b.bill_date, SUM(s.qty) AS daily_total 
    FROM sales s 
    JOIN bill_table b ON s.bill_id = b.bill_id
    WHERE s.product_id = $id 
    AND b.bill_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY b.bill_date
    ORDER BY b.bill_date ASC
    ";

    $result = $mysqli->query($query);

    $x = [];
    $y = [];
    $day = 1;

    while($row = $result->fetch_assoc()){
        $x[] = $day;
        $y[] = $row['daily_total'];
        $day++;
    }

    $n = count($x);

    if($n == 0){
        return ['prediction' => 0];
    }

    $sumX = array_sum($x);
    $sumY = array_sum($y);

    $sumXY = 0;
    $sumX2 = 0;

    for($i = 0; $i < $n; $i++){
        $sumXY += $x[$i] * $y[$i];
        $sumX2 += $x[$i] * $x[$i];
    }

    // $b = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
    $denominator = ($n * $sumX2 - $sumX * $sumX);

if ($denominator == 0) {
    $b = 0; // no trend
} else {
    $b = ($n * $sumXY - $sumX * $sumY) / $denominator;
}
    $a = ($sumY - $b * $sumX) / $n;

    $current_date = new DateTime();
    $future = new DateTime($future_date);

    $diff = $current_date->diff($future);
    $days_diff = (int)$diff->format('%r%a');

    $future_day = $n + $days_diff;

    $prediction = $a + ($b * $future_day);

    return [
        'prediction' => max(0, round($prediction, 2)),
        'method' => 'Linear Regression'
    ];
}


/* ------------------------------
   FORM SUBMISSION
--------------------------------*/
if(isset($_POST['predict'])){

    $future_date = $_POST['future_date'] ?? '';

    if(empty($future_date)){
        $error_message = "Please select a future date";
    }
    elseif(strtotime($future_date) <= strtotime('today')){
        $error_message = "Date must be in the future";
    }
    else{

        $query1 = "SELECT product_id FROM product";
        $result1 = $mysqli->query($query1);

        $productIds = [];

        while ($row1 = $result1->fetch_assoc()) {
            $productIds[] = $row1['product_id'];
        }

        for ($i = 0; $i < count($productIds); $i++) {

            $id = $productIds[$i];

            $prediction_data = predictSales($mysqli, $future_date, $id);
            $prediction_result = $prediction_data['prediction'];

            $fquery = "SELECT p_name FROM product WHERE product_id = $id";
            $fresult = $mysqli->query($fquery);

            $fproduct_row = $fresult->fetch_assoc();
            $fname = $fproduct_row['p_name'];

            $all_predictions[] = [
             'product_name' => $fname,
             'prediction' => $prediction_result
            ];

            $save_query = "
            INSERT INTO sales_predictions (prediction_date, predicted_amount, actual_amount,created_at, product_id)
            VALUES ($future_date, $prediction_result, 0, NOW(), $id)";
            // ON DUPLICATE KEY UPDATE predicted_amount = VALUES(predicted_amount)
            

            $save_stmt = $mysqli->query($save_query);

            // if($save_stmt){
            //     $save_stmt->bind_param("sdi", $future_date, $prediction_result, $id);
            //     $save_stmt->execute();
            //     $save_stmt->close();
            // }
        }

        $success_message = "All predictions saved successfully";
    }
}


/* ------------------------------
   RECENT PREDICTIONS
--------------------------------*/
$recent_query = "
SELECT 
    sp.prediction_date, 
    sp.predicted_amount, 
    sp.product_id, 
    p.p_name
FROM sales_predictions sp
JOIN product p ON sp.product_id = p.product_id
WHERE sp.predicted_amount > 0
ORDER BY sp.prediction_date DESC
LIMIT 20
";

$recent_predictions = $mysqli->query($recent_query);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Sales Prediction</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">

<script src="https://kit.fontawesome.com/bc1b1cb975.js"></script>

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

<div class="col-md-8">

<div class="card">

<div class="card-header bg-primary text-white">

<h4><i class="fa fa-chart-line"></i> Sales Prediction (Linear Regression)</h4>

</div>

<div class="card-body">

<form method="post">

<div class="row">

<div class="col-md-6">

<label>Future Date:</label>

<input type="date"
name="future_date"
class="form-control"
value="<?php echo isset($_POST['future_date'])?$_POST['future_date']:date('Y-m-d',strtotime('+1 day')); ?>"
min="<?php echo date('Y-m-d',strtotime('+1 day')); ?>"
required>

</div>

<div class="col-md-6">

<br>

<button type="submit"
name="predict"
class="btn btn-success">

<i class="fa fa-magic"></i> Predict

</button>

<button type="submit"
name="update_accuracy"
class="btn btn-info ml-2">

<i class="fa fa-refresh"></i> Update

</button>

</div>

</div>

</form>


<?php if($error_message): ?>

<div class="alert alert-danger mt-3">

<?php echo htmlspecialchars($error_message); ?>

</div>

<?php endif; ?>


<?php if($success_message): ?>

<div class="alert alert-success mt-3">

<?php echo htmlspecialchars($success_message); ?>

</div>

<?php endif; ?>


<?php if($prediction_result!==null): ?>

<div class="alert alert-success mt-3">

<h5>

Prediction:

<?php foreach ($all_predictions as $item) {
    echo "Product Name: " . $item['product_name'];
    echo " Prediction: " . $item['prediction'];
    echo "<br>";
} ?>

</h5>

<small>

For
<?php echo date('M d, Y',strtotime($_POST['future_date'])); ?>

</small>

</div>

<?php endif; ?>

</div>

</div>

</div>


<div class="col-md-4">

<div class="card">

<div class="card-header bg-info text-white">

<h5>Recent Predictions</h5>

</div>

<div class="card-body">

<?php if($recent_predictions && $recent_predictions->num_rows>0): ?>

<table class="table table-sm">

<thead>

<tr>

<th>Date</th>
<th>Product</th>
<th>Predicted</th>

</tr>

</thead>

<tbody>

<?php while($row=$recent_predictions->fetch_assoc()): ?>

<tr>

<td>

<?php echo date('M d',strtotime($row['prediction_date'])); ?>

</td>

<td>
   <?php
  $product_id = $row['product_id'];

$q = "SELECT p_name FROM product WHERE product_id = $product_id";
$r = $mysqli->query($q);

$product_row = $r->fetch_assoc();
$name = $product_row['p_name']; 

echo $name; ?>
</td>

<td>


<?php echo number_format($row['predicted_amount'],0); ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

<?php else: ?>

<p class="text-muted">

No predictions yet

</p>

<?php endif; ?>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

<script>

$(document).ready(function(){

$('#sidebarCollapse').on('click',function(){

$('#sidebar').toggleClass('active');

});

});

</script>

</body>
</html>
