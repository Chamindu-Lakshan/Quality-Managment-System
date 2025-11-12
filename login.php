
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Login/styles.css">
    <title>OQMS - Login</title>
</head>
<body>
<img src="./login/login.png" 
style="width: 948px;height: 742px; position: fixed; object-fit: cover; ">
    <div class="login-container">
        <h2>Login</h2>
        
        <!-- login failed error message -->
        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == 1): ?>
                <p style="color: red;">Incorrect username or password. Please try again.</p>
            <?php elseif ($_GET['error'] == 2): ?>
                <p style="color: red;">Username and password fields cannot be empty.</p>
            <?php endif; ?>
        <?php endif; ?>
        <form action="login_process.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
        </form>
        
        <p>You're not logged in,Please Login to access the system.</p>
        <p>Learn more about us and get Help. <br><a href="help.php">Click here</a></p>
    </div>
</body>
</html>
