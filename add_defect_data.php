<?php
session_start();
require('db_connection.php');

//  submission checking form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $page_thickness = $_POST['page_thickness'];
    $binding_quality = $_POST['binding_quality'];
    $ink_quality = $_POST['ink_quality'];
    $page_alignment = $_POST['page_alignment'];
    $date = date('Y-m-d');

    // insert the data --> defect_analysis table
    $sql = "INSERT INTO defect_analysis (page_thickness, binding_quality, ink_quality, page_alignment, date) 
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dddss", $page_thickness, $binding_quality, $ink_quality, $page_alignment, $date);

    // execute the query,for success
    if ($stmt->execute()) {
        // redirect
        header("Location: add_data.php?success=1");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
