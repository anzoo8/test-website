<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="designs.css">
</head>
<body>
    <form name="registration" action="Register form.php" method="POST">
    <div class="registration-container">
        <h2>Register New Account</h2>
        <div class="success-message" id="successMessage"></div>
        <form id="registrationForm" action="register_process.php" method="POST">
            <div class="form-group">
                <label for="fullnames">Fullnames:</label>
                <input type="text" id="Fullnames" name="Fullnames" required>
                <div class="error-message" id="FullnamesError"></div>
            </div>
            
            <div class="form-group">
                <label for="Username">Username:</label>
                <input type="text" id="Username" name="Username" required>
                <div class="error-message" id="UsernameError"></div>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="Email" name="Email" required>
                <div class="error-message" id="EmailError"></div>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="Password" name="Password" required>
                <div class="error-message" id="PasswordError"></div>
            </div>

            <div class="form-group">
                <input type="submit" value="Register">
            </div>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            Already have an account? <a href="login.php">Log In here</a>
        </p>
    </div>
    </form>
</body>
</html>