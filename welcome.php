<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body 
            *{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: Verdana, sans-serif;
                line-height: 1.6;
                color: #333;
            }

            header {
                background-color: #2c3e50;
                color: #fff;
                padding: 1rem 0;
            }

            nav {
                display: flex;
                justify-content: space-between;
                align-items: center;
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 2rem;
            }

            .logo {
                font-size: 1.5rem;
                font-weight: bold;
            }

            nav ul {
                display: flex;
                list-style: none;
            }

            nav ul li {
                margin-left: 2rem;
            }

            nav ul li a {
                color: #fff;
                text-decoration: none;
                transition: color 0.3s ease;
            }

            nav ul li a:hover {
                color: #4caf50;
            }

            .hero {
                background-color: #4caf50;
                color: #fff;
                text-align: center;
                padding: 4rem 2rem;
            }

            .hero h1 {
                font-size: 2.5rem;
                margin-bottom: 1rem;
            }

            .hero p {
                font-size: 1.2rem;
                margin-bottom: 2rem;
            }

            .cta-button {
                background-color: #2b582d;
                color: #fff;
                border: none;
                padding: 0.8rem 2rem;
                font-size: 1rem;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            .cta-button:hover {
                background-color: #194c1d;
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
                width: 100px;
                height: 100px;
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

            @media (max-width: 768px) {
                nav {
                    flex-direction: column;
                }

                nav ul {
                    margin-top: 1rem;
                }

                nav ul li {
                    margin-left: 0;
                    margin-right: 1rem;
                }
            }
    </style>
</head>

<body>
    <main>
        <section id="home" class="hero">
            <h1>Unlock the Power of Your Data</h1>
            <p>Advanced analytics and visualization tools for informed decision-making</p>
            <button type="button" class="cta-button" onclick="window.location.href='login.php';">Get Started</button>

        </section>

        <section id="features" class="features">
            <h2>Our Features</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <img src="assets/6332308.png" alt="Data Visualization">
                    <h3>Data Visualization</h3>
                    <p>Transform complex data into clear, actionable insights with our powerful visualization tools.</p>
                </div>
                <div class="feature-card">
                    <img src="assets/10184472.png" alt="Predictive Analytics">
                    <h3>Predictive Analytics</h3>
                    <p>Forecast trends and make data-driven decisions with our advanced predictive models.</p>
                </div>
                <div class="feature-card">
                    <img src="assets/illustration-vector.jpg" alt="Real-time Analytics">
                    <h3>Real-time Analytics</h3>
                    <p>Monitor and analyze data in real-time to stay ahead of the curve and react quickly.</p>
                </div>
            </div>
        </section>
    </main>
</body>

</html>