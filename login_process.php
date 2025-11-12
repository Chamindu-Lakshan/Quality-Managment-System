<?php
session_start();
require('db_connection.php');

$username = $_POST['username'];
$password = $_POST['password'];

// checking username and password
if (!empty($username) && !empty($password)) {

    // check admin credentials
    if ($username == 'uoc' && $password == 'uoc') {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'admin';
        header("Location: welcome.php"); // 
        exit();
    } else {
        // check username
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // verify password 
            if (password_verify($password, $row['password'])) {
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role']; 

                // redirect to welcome
                header("Location: welcome.php");
                exit();
            } else {
                // incorrect password
                header("Location: login.php?error=1");
                exit();
            }
        } else {
            // incorrect username
            header("Location: login.php?error=1"); 
            exit();
        }
    }
} else {
    // empty usernmae and password
    header("Location: login.php?error=2");
    exit();
}

$conn->close();
?>
