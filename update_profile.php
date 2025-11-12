<?php
require('db_connection.php');

//submission Checking
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $contact_number = $_POST['contact_number'];
    $date_of_birth = $_POST['date_of_birth'];
    $password = $_POST['password'];

    //sql query
    $sql = "UPDATE users SET full_name = ?, email = ?, gender = ?, contact_number = ?, date_of_birth = ?";
    $params = [$full_name, $email, $gender, $contact_number, $date_of_birth];

    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $sql .= ", password = ?";
        $params[] = $password_hash;
    }

    $sql .= " WHERE user_id = ?";
    $params[] = $user_id;

    // execute the query
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($params) - 1) . 'i', ...$params);

    if ($stmt->execute()) {
        header("Location: profile.php");
        exit();
    } else {
        echo "Error updating profile: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
