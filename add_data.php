<?php
session_start();
require('db_connection.php');

$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-01'); 
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-t');

//filter data by the date range
$defect_sql = "SELECT * FROM defect_analysis WHERE date >= ? AND date <= ? ORDER BY id DESC";
$stmt = $conn->prepare($defect_sql);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$defect_result = $stmt->get_result();

$profit_sql = "SELECT * FROM profit WHERE date >= ? AND date <= ? ORDER BY id DESC";
$stmt = $conn->prepare($profit_sql);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$profit_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OQMS - Add Data</title>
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
            background: url('assets/adddata.jpg') no-repeat center center fixed;
            background-size: contain;
            font-family: Arial, sans-serif;
            color: #333;
        }
        .container {
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 20px; 
            background-color: rgba(249, 249, 249, 0.8);
            border-radius: 8px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }


    </style>
    <div class="container">
        <?php include("header.php");?>
        <h2>Quality Monitoring Dashboard</h2>

        <!-- Defect data form-->
        <div class="sub_container">
            <form action="add_defect_data.php" method="POST">
                <h3>Add Defect Analysis Data</h3>
                <table border="1">
                    <tr>
                        <th>Page Thickness (gsm)</th>
                        <th>Binding Quality Rating</th>
                        <th>Ink Quality Rating</th>
                        <th>Defect in Page Alignment (mm)</th>
                    </tr>
                    <tr>
                        <td><input type="number" step="1" name="page_thickness" required></td>
                        <td><select name="binding_quality" required>
                                <option value="5">5</option>
                                <option value="4">4</option>
                                <option value="3">3</option>
                                <option value="2">2</option>
                                <option value="1">1</option>
                            </select></td>
                        <td><select name="ink_quality" required>
                                <option value="5">5</option>
                                <option value="4">4</option>
                                <option value="3">3</option>
                                <option value="2">2</option>
                                <option value="1">1</option>
                            </select></td>
                        <td><input type="number" step="1" name="page_alignment" required></td>
                    </tr>
                </table>
                <button type="submit">Add Defect Data</button>
            </form>
        </div>

        <!-- Profit data form-->
        <div class="sub_container">
            <form action="add_profit_data.php" method="POST">
                <h3>Add Profit Data</h3>
                <table border="1">
                    <tr>
                        <th>Daily Production Rate</th>
                        <th>Cost per Notebook (Rs)</th>
                        <th>Selling Price per Notebook</th>
                        <th>Page Size</th>
                    </tr>
                    <tr>
                        <td><input type="number" name="daily_production_rate" required></td>
                        <td><input type="number" step="0.01" name="cost_per_notebook" required></td>
                        <td><input type="number" step="0.01" name="selling_price_per_notebook" required></td>
                        <td>
                            <select name="page_size" required>
                                <option value="A4">A4</option>
                                <option value="A3">A3</option>
                                <option value="A5">A5</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <button type="submit">Add Profit Data</button>
            </form>
        </div>

        <!-- date range form-->
        <div class="sub_container">
            <h2> update date to filtert the data </h2>
            <form method="POST" action="" >
                <table>
                    <tr>
                        <td>
                            <label for="start_date">Start Date:</label>
                            <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required></td>
                        <td>
                            <label for="end_date">End Date:</label>
                            <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required></td>
                        <td>
                            <button type="submit">Update</button></td>
                    </tr>
                </table>
            </form>
        </div>


        <!-- Display Profit data -->
        <div class="sub_container">
            <?php if ($profit_result->num_rows > 0): ?>
                <h3>Profit Data</h3>
                <table border="1">
                    <tr>
                        <th>Date</th>
                        <th>Daily Production Rate</th>
                        <th>Cost per Notebook (Rs)</th>
                        <th>Selling Price per Notebook</th>
                        <th>Total Profit (Rs)</th>
                        <th>Profit per Notebook</th>
                        <th>Total Income (Rs)</th>
                        <th>Page Size</th>
                        <th>Delete Data</th>
                    </tr>
                    <?php while ($row = $profit_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['date']; ?></td>
                            <td><?php echo $row['daily_production_rate']; ?></td>
                            <td><?php echo $row['cost_per_notebook']; ?></td>
                            <td><?php echo $row['selling_price_per_notebook']; ?></td>
                            <td><?php echo $row['total_profit']; ?></td>
                            <td><?php echo $row['profit_per_notebook']; ?></td>
                            <td><?php echo $row['total_income']; ?></td>
                            <td><?php echo $row['page_size']; ?></td>
                            <td>
                                <form action="delete_data.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="table" value="profit">
                                    <button type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>No profit data available for the selected date range.</p>
            <?php endif; ?>
        </div>

        <!-- Display Defect Analysis data -->
        <div class="sub_container">
            <?php if ($defect_result->num_rows > 0): ?>
                <h3>Defect Analysis Data</h3>
                <table border="1">
                    <tr>
                        <th>Date</th>
                        <th>Page Thickness (gsm)</th>
                        <th>Binding Quality Rating</th>
                        <th>Ink Quality Rating</th>
                        <th>Defect in Page Alignment (mm)</th>
                        <th>Delete Data</th>
                    </tr>
                    <?php while ($row = $defect_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['date']; ?></td>
                            <td><?php echo $row['page_thickness']; ?></td>
                            <td><?php echo $row['binding_quality']; ?></td>
                            <td><?php echo $row['ink_quality']; ?></td>
                            <td><?php echo $row['page_alignment']; ?></td>
                            <td>
                                <form action="delete_data.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="table" value="defect_analysis">
                                    <button type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>No defect analysis data available for the selected date range.</p>
            <?php endif; ?>
        </div>

        <?php $conn->close(); ?>
    </div>
</body>
</html>
