
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <style>
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 10px;
            background-color: rgba(249, 249, 249, 0.8);
        }


        .logo img {
            height: 90px;
            width: auto;
            margin-bottom: -25px;
        }

        .user-info-box {
            position: relative; 
            display: flex;
            align-items: center;
            background-color: #f1f1f1;
            padding: 5px 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        .user-info-box span {
            margin-right: 15px;
            font-size: 16px;
            color: #333;
        }

        .user-info-box .user-img {
            height: 40px;
            width: 40px;
            border-radius: 50%;
            border: 2px solid #ccc;
        }

        .user-info-box:hover .dropdown,
        .user-info-box:focus-within .dropdown {
            display: block;
        }
    </style>

    <div class="header">
        <div class="logo">
            <img src="assets/PagePrime.png" alt="PagePrime Logo">
        </div>

        <div class="user-info-box">
            <span><?php echo $_SESSION['username']; ?></span>
            <img src="assets/user.png" alt="User Image" class="user-img">

            <div class="dropdown">
                <a href="profile.php">View Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="add_data.php">Add Data</a></li>
            <li><a href="report_generation.php">Report Generation</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="admin.php">Admin</a></li>
            <?php endif; ?>
            <li><a href="help.php">Help</a></li>
        </ul>
    </nav>

</body>
</html>


