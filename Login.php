<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/login.css">
    <title>Login User</title>
</head>
<body>
 <div class="login-container">
        <h2>User Login</h2>
        <?php
        if (isset($_SESSION['error_message'])) {
            echo '<p class="error">' . $_SESSION['error_message'] . '</p>';
            unset($_SESSION['error_message']); // Clear the error after displaying
        }
        ?>
        <form name="Login.php" action="loginform.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="Username" name="Username" required>

            <label for="password">Password:</label>
            <input type="password" id="Password" name="Password" required>

            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>