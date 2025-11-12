<?php
session_start();
require('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $daily_production_rate = $_POST['daily_production_rate'];
    $cost_per_notebook = $_POST['cost_per_notebook'];
    $selling_price_per_notebook = $_POST['selling_price_per_notebook'];
    $page_size = $_POST['page_size'];
    $date = date('Y-m-d'); 

    $stmt = $conn->prepare("INSERT INTO profit (daily_production_rate, cost_per_notebook, selling_price_per_notebook, page_size, date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('iddss', $daily_production_rate, $cost_per_notebook, $selling_price_per_notebook, $page_size, $date);

    if ($stmt->execute()) {
        echo "Profit data added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();


    header("Location: add_data.php");
    exit();
}
