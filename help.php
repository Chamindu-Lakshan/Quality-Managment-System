<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>OQMS - Help Page</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('assets/help.jpg') no-repeat center center fixed;
            background-size: contain;
            height: 100%; 
            color: #333;
        }

        h2 {
            color: #666;
            font-size: 24px;
            margin: 20px 0; 
            font-weight: bold;
            line-height: 1.4;
            border-bottom: 2px solid #ddd; 
            padding-bottom: 10px; 
        }
        p, ol {
            font-size: 18px;
            margin: 0; 
            line-height: 1.6;
        }
        p {
            margin-bottom: 20px;
        }
        ol {
            padding-left: 20px; 
        }
        ol li {
            margin-bottom: 20px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <?php 
        if (isset($_SESSION['username'])){
            include("header.php"); 
        }
        ?>
        <div class="sub_container">
            <h2>What is PagePrime?</h2>
            <p><strong>PagePrime</strong> is a leading book production company dedicated to delivering high-quality publications. Our commitment to excellence is supported by our robust Quality Management System, designed to continuously improve the quality of our productions and ensure that our clients receive nothing but the best.</p>
        </div>
        <div class="sub_container">
            <h2>Getting Started for a New Employee</h2>
            <ol>
                <li><strong>Contact Our Admin</strong><br>
                    - Email: <b>adminPageprime@gmail.com</b><br>
                    - Phone: <b>0112345678 / 0712345678</b>
                </li>
                <li><strong>Log in to the System</strong><br>
                    - Use your username and password provided by the admin<br>
                    - Click <a href="login.php">Login here</a> to access the system
                </li>
                <li><strong>Updating Your Profile</strong><br>
                    - Select <b>User Profile</b><br>
                    - Then click <b>View Profile</b><br>
                    - Fill in the required details<br>
                    - Finally, click <b>Update Profile</b>
                </li>
            </ol>
        </div>
        <div class="sub_container" >
            <h2>Updating Defect Data, Profit Data, and Generating a Report</h2>
            <ol>
                <li><strong>Add Data</strong><br>
                    - Click <b>Add Data</b> on the navigation bar<br>
                    - Fill in the required defect and profit data<br>
                    - Then click <b>Add Defect Data</b> and <b>Add Profit Data</b> buttons
                </li>
                <li><strong>Report Generation</strong><br>
                    - Click <b>Report Generation</b> on the navigation bar or click the <b>Generate Report</b> button at the bottom of the home page<br>
                    - Select the required date range and click the <b>Update</b> button
                </li>
            </ol>
        </div>
    </dev>
</body>
</html>
