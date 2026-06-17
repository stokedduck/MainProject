<?php
$mysqli = new mysqli("localhost", "root", "", "retail_db");

// Check connection
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

// Fetch sales data
$query = "SELECT bill_date, grandTotal FROM bill_table ORDER BY bill_date ASC";
$result = $mysqli->query($query);

$sales_data = [];
while ($row = $result->fetch_assoc()) {
    $sales_data[] = $row;
}

// Define the future date for which to predict sales
$future_date = '2025-01-15';

// Prepare data for the Python API
$data = array(
    'sales_data' => array_map(function ($entry) {
        return [
            'date' => $entry['bill_date'], // Ensure the date is in the correct format
            'sales' => $entry['grandTotal']
        ];
    }, $sales_data),
    'future_date' => $future_date
);

// Convert the data to JSON format
$json_data = json_encode($data);

// Make the API request to the Flask server
$api_url = 'http://127.0.0.1:5000/predict';
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

$response = curl_exec($ch);

// Check for cURL errors
if ($response === false) {
    echo "cURL Error: " . curl_error($ch);
    curl_close($ch);
    exit();
}

curl_close($ch);

// Decode the response from the Flask API
$responseData = json_decode($response, true);

// Check for errors in the response
if (isset($responseData['error'])) {
    echo "Error: " . $responseData['error'];
} else {
    // Check if 'predicted_sales' is set before using it
    $predicted_sales = isset($responseData['predicted_sales']) ? $responseData['predicted_sales'] : 'No prediction available';
    echo "Predicted Sales for $future_date: " . $predicted_sales;
}
?>