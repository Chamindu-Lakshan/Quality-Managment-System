<?php
session_start();
require('db_connection.php');

// output function
function sanitize_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// select date range 
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-01');
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-t');

// filter defect data by date range
$defect_sql = "SELECT * FROM defect_analysis WHERE date >= ? AND date <= ? ORDER BY id DESC";
$defect_stmt = $conn->prepare($defect_sql);
$defect_stmt->bind_param('ss', $start_date, $end_date);
$defect_stmt->execute();
$defect_result = $defect_stmt->get_result();

// filter profit data by the date range
$profit_sql = "SELECT * FROM profit WHERE date >= ? AND date <= ? ORDER BY id DESC";
$profit_stmt = $conn->prepare($profit_sql);
$profit_stmt->bind_param('ss', $start_date, $end_date);
$profit_stmt->execute();
$profit_result = $profit_stmt->get_result();

// profit data -arrays and variables 
$profits = [];
$incomes = [];
$production_rates = [];
$num_profit_records = $profit_result->num_rows;

if ($num_profit_records > 0) {
    while ($row = $profit_result->fetch_assoc()) {
        $profits[] = $row['total_profit'];
        $incomes[] = $row['total_income'];
        $production_rates[] = $row['daily_production_rate'];
    }

    // calculate profit data
    $total_profit = array_sum($profits);
    $total_income = array_sum($incomes);
    $avg_total_profit = $total_profit / $num_profit_records;
    $avg_total_income = $total_income / $num_profit_records;
    $min_total_profit = min($profits);
    $max_total_profit = max($profits);
    $min_total_income = min($incomes);
    $max_total_income = max($incomes);

    $avg_production_rate = array_sum($production_rates) / $num_profit_records;
    $min_production_rate = min($production_rates);
    $max_production_rate = max($production_rates);
    $total_productions = array_sum($production_rates);
} else {
    $total_profit = $avg_total_profit = $min_total_profit = $max_total_profit = 0;
    $total_income = $avg_total_income = $min_total_income = $max_total_income = 0;
    $avg_production_rate = $min_production_rate = $max_production_rate =$total_productions= 0;
}

// defect data-arrays and variables 
$page_thicknesses = [];
$binding_qualities = [];
$ink_qualities = [];
$page_alignments = [];
$num_defect_records = $defect_result->num_rows;

if ($num_defect_records > 0) {
    while ($row = $defect_result->fetch_assoc()) {
        $page_thicknesses[] = $row['page_thickness'];
        $binding_qualities[] = $row['binding_quality'];
        $ink_qualities[] = $row['ink_quality'];
        $page_alignments[] = $row['page_alignment'];
    }

    // calculate defect data
    $avg_page_thickness = array_sum($page_thicknesses) / $num_defect_records;
    $min_page_thickness = min($page_thicknesses);
    $max_page_thickness = max($page_thicknesses);

    $avg_binding_quality = array_sum($binding_qualities) / $num_defect_records;
    $min_binding_quality = min($binding_qualities);
    $max_binding_quality = max($binding_qualities);

    $avg_ink_quality = array_sum($ink_qualities) / $num_defect_records;
    $min_ink_quality = min($ink_qualities);
    $max_ink_quality = max($ink_qualities);

    $avg_page_alignment = array_sum($page_alignments) / $num_defect_records;
    $min_page_alignment = min($page_alignments);
    $max_page_alignment = max($page_alignments);
} else {
    $avg_page_thickness = $min_page_thickness = $max_page_thickness = 0;
    $avg_binding_quality = $min_binding_quality = $max_binding_quality = 0;
    $avg_ink_quality = $min_ink_quality = $max_ink_quality = 0;
    $avg_page_alignment = $min_page_alignment = $max_page_alignment = 0;
}

$defect_stmt->close();
$profit_stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OQMS - Quality Monitoring Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('assets/reportgeneration.jpg') no-repeat center center fixed;
            background-size: contain;
            font-family: Arial, sans-serif;
            color: #333;
        }

        /* stat box styles*/
        .container {
            width: 90%;
            margin: 20px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        h2, h3, h4 {
            color: #444;
            text-align: center;
            margin-bottom: 20px;
            margin-top: 20px;
        }
        .stats-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
            margin-top: 20px;
        }
        .stat-box {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: calc(33% - 20px);
            border-radius: 8px;
            text-align: center;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        .stat-box:hover {
            background-color: #e0f7fa;
            transform: translateY(-5px);
        }
        .stat-label {
            font-size: 1.2em;
            font-weight: bold;
            color: #555;
        }
        .stat-value {
            font-size: 1.8em;
            color: #333;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include("header.php");?>
        <h2>Descriptive Statistics of the Company</h2>
        <h4>From <?php echo sanitize_output($start_date); ?> to <?php echo sanitize_output($end_date); ?></h4>

        <!-- date range form-->
        <div class="sub_container" >
            <form method="POST" action="">
                <table>
                    <tr>
                        <td><label for="start_date">Start Date:</label></td>
                        <td><input type="date" id="start_date" name="start_date" value="<?php echo sanitize_output($start_date); ?>" required></td>
                        <td><label for="end_date">End Date:</label></td>
                        <td><input type="date" id="end_date" name="end_date" value="<?php echo sanitize_output($end_date); ?>" required></td>
                        <td><button type="submit">Update</button></td>
                    </tr>
                </table>
            </form>
        </div>

        <div class="sub_container" >
            <?php if ($num_profit_records > 0): ?>
                <h3>Profit Data</h3>
                <div class="stats-container">
                    <div class="stat-box">
                        <div class="stat-label">Total Profit</div>
                        <div class="stat-value"><?php echo number_format($total_profit, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Total Income</div>
                        <div class="stat-value"><?php echo number_format($total_income, 2); ?></div>
                    </div>
                    <div class="stat-box">
                                <div class="stat-label">Total Productions</div>
                                <div class="stat-value"><?php echo number_format($total_productions, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Average Profit</div>
                        <div class="stat-value"><?php echo number_format($avg_total_profit, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Average Income</div>
                        <div class="stat-value"><?php echo number_format($avg_total_income, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Average Daily Production Rate</div>
                        <div class="stat-value"><?php echo number_format($avg_production_rate, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Min Profit</div>
                        <div class="stat-value"><?php echo number_format($min_total_profit, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Min Income</div>
                        <div class="stat-value"><?php echo number_format($min_total_income, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Min Production Rate</div>
                        <div class="stat-value"><?php echo number_format($min_production_rate, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Max Profit</div>
                        <div class="stat-value"><?php echo number_format($max_total_profit, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Max Income</div>
                        <div class="stat-value"><?php echo number_format($max_total_income, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Max Production Rate</div>
                        <div class="stat-value"><?php echo number_format($max_production_rate, 2); ?></div>
                    </div>
                </div>
            <?php else: ?>
                <p style="text-align:center;">No profit data available for the selected date range.</p>
            <?php endif; ?>
        </div>

        <div class="sub_container" >
            <?php if ($num_defect_records > 0): ?>
                <h3>Defect Analysis Data</h3>
                <div class="stats-container">
                    <div class="stat-box">
                        <div class="stat-label">Average Page Thickness</div>
                        <div class="stat-value"><?php echo number_format($avg_page_thickness, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Min Page Thickness</div>
                        <div class="stat-value"><?php echo number_format($min_page_thickness, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Max Page Thickness</div>
                        <div class="stat-value"><?php echo number_format($max_page_thickness, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Average Binding Quality</div>
                        <div class="stat-value"><?php echo number_format($avg_binding_quality, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Min Binding Quality</div>
                        <div class="stat-value"><?php echo number_format($min_binding_quality, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Max Binding Quality</div>
                        <div class="stat-value"><?php echo number_format($max_binding_quality, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Average Ink Quality</div>
                        <div class="stat-value"><?php echo number_format($avg_ink_quality, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Min Ink Quality</div>
                        <div class="stat-value"><?php echo number_format($min_ink_quality, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Max Ink Quality</div>
                        <div class="stat-value"><?php echo number_format($max_ink_quality, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Average Page Alignment</div>
                        <div class="stat-value"><?php echo number_format($avg_page_alignment, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Min Page Alignment</div>
                        <div class="stat-value"><?php echo number_format($min_page_alignment, 2); ?></div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Max Page Alignment</div>
                        <div class="stat-value"><?php echo number_format($max_page_alignment, 2); ?></div>
                    </div>
                </div>
            <?php else: ?>
                <p style="text-align:center;">No defect analysis data available for the selected date range.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
