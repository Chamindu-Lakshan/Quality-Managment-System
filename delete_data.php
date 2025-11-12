<?php
session_start();
require('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $table = $_POST['table'];

    // Prevent sql injection 
    if ($table == 'profit' || $table == 'defect_analysis') {
        $delete_sql = "DELETE FROM $table WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            // redirecting
            header('Location: add_data.php?msg=Record+deleted+successfully');
        } else {
            header('Location: add_data.php?msg=Failed+to+delete+record');
        }
        $stmt->close();
    } else {
        header('Location: add_data.php?msg=Invalid+table');
    }
}

$conn->close();
?>
