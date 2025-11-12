<?php
session_start();
require('db_connection.php');

// check user is an admin ?
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// adding a user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    $stmt = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
    if ($stmt) {
        $stmt->bind_param('sss', $username, $password, $role);
        $stmt->execute();
        $stmt->close();
    }
}

// removing a user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_user'])) {
    if (isset($_POST['user_id']) && !empty($_POST['user_id'])) {
        $user_id = $_POST['user_id'];

        $stmt = $conn->prepare('DELETE FROM users WHERE user_id = ?');
        if ($stmt) {
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $stmt->close();
        } else {
            echo "Error: Failed to prepare the statement.";
        }
    } else {
        echo "Error: User ID is not set.";
    }
}

// change user password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare('UPDATE users SET password = ? WHERE user_id = ?');
    if ($stmt) {
        $stmt->bind_param('si', $new_password, $user_id);
        $stmt->execute();
        $stmt->close();
    } else {
        echo "Error: Failed to prepare the statement.";
    }
}

// retrieve all users
$result = $conn->query('SELECT * FROM users');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('assets/usermanagement.png') no-repeat center center fixed;
            background-size: contain;
            font-family: Arial, sans-serif;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(249, 249, 249, 0.1);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
    <div class="container">
        <?php include('header.php'); ?>  
        <div class="sub_container">
            <h2>User Account Details</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Contact Number</th>
                    <th>Date of Birth</th>
                    <th>Role</th>
                    <th>Remove User</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['contact_number']; ?></td>
                        <td><?php echo $row['date_of_birth']; ?></td>
                        <td><?php echo $row['role']; ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirmDeletion(this);">
                                <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                                <button type="submit" name="remove_user">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!--add a new user -->
        <div class="sub_container">
            <form method="POST">
                <h2>Add New User</h2>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <label for="role">Role:</label>
                <select id="role" name="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="add_user">Add User</button>
            </form>
        </div>

        <!--change user password -->
        <div class="sub_container">
            <form method="POST">
                <h2>Change User Password</h2>
                <table>
                    <tr>
                        <td>
                        <label for="user_id">User ID:</label>
                        <input type="number" id="user_id" name="user_id" required>
                        </td>
                        <td>
                        <label for="new_password">New Password:</label>
                        <input type="password" id="new_password" name="new_password" required>
                        </td>
                    </tr>
                </table>
                <button type="submit" name="change_password">Change Password</button>
            </form>
        </div>
    </div>
    <script>
    function confirmDeletion(form) {
        var confirmation = confirm("Are you sure you want to remove this user?");
        return confirmation;
    }
    </script>
</body>
</html>
