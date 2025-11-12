<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PagePrime - Home</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <style>
        .vector-art {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 20px auto;
        }

        .welcome .vector-art {
            max-width: 400px;
        }
        .welcome {
            margin-top: 40px;
            text-align: center;
            background-color: #f2f2f2;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        /* company description style */
        .company-description {
            margin-top: 40px;
            text-align: center;
            background-color: #f2f2f2;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .company-description img.logo {
            width: 150px;
            height: auto;
            margin-bottom: 20px;
        }

        .company-description h3 {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
        }

        .company-description p {
            font-size: 16px;
            line-height: 1.8;
            color: #666;
        }

        /* action section style */
        .cta-section {
            margin-top: 40px;
            text-align: center;
            background-color: #00a550  ;
            color: white;
            padding: 40px;
            border-radius: 10px;
        }

        .cta-section h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .cta-section p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .cta-button {
            background-color: #059033;
            color: #007bff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .cta-button:hover {
            background-color: #e6e6e6;
        }
        .features {
        max-width: 1200px;
        margin: 4rem auto;
        padding: 0 2rem;
        text-align: center;
        }

        .features h2 {
        font-size: 2rem;
        margin-bottom: 2rem;
        }

        .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        }

        .feature-card {
        background-color: #f9f9f9;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        }

        .feature-card:hover {
        transform: translateY(-5px);
        }

        .feature-card img {
        max-width: 100%;
        max-height: 100%;
        margin-bottom: 1rem;
        }

        .feature-card h3 {
        font-size: 1.2rem;
        margin-bottom: 1rem;
        }

        footer {
        background-color: #2c3e50;
        color: #fff;
        text-align: center;
        padding: 1rem 0;
        }

    </style>
    <div class="container">
        <!-- header section -->
        <?php include("header.php"); ?>
        
        <!-- welcome section -->
        <div class="welcome">
            <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
            <p>At PagePrime, we deliver top-quality notebooks through a precise quality management system. Explore our advanced defect analysis and product optimization features.</p>
            <div class="feature-grid">
                <div class="feature-card">
                    <img src="assets/standard-quality.jpg" alt="Data Visualization">
                </div>
                <div class="feature-card">
                    <img src="assets/quality control.jpg" alt="Predictive Analytics">
                </div>
            </div>
        </div>

        <!-- company description Section -->
        <div class="company-description">
            <h3>About PagePrime</h3>
            <p>
                PagePrime, a leading manufacturer of high-quality notebooks, ensures precision in every product. With cutting-edge defect detection and analysis systems, we are committed to perfection.
            </p>
        </div>

        <!--action section -->
        <div class="cta-section">
            <h3>Our Commitment to Quality</h3>
            <p>Explore our advanced Quality Monitoring System, which tracks defects in real time to continuously improve production.</p>
            <a href="report_generation.php" class="cta-button">Generate Report</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
