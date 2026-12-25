<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="Style.css">
    <title>register Form</title>
        </head>
<body>
    <?php
include "Dbconnection2.php";

$Username = "";
$Password = "";
$message = "Fill In Your Detail To Continue.."; // Default message

// Check if the form has been submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if 'Username' and 'Password'  exist 
    if (isset($_POST['Username']) && isset($_POST['Password'])) {

        $Username = trim(htmlspecialchars($_POST['Username']));
        $Password = trim(htmlspecialchars($_POST['Password'])); // This is the raw password from the form

        // Check if username and password fields are not empty after trimming
        if (!empty($Username) && !empty($Password)) {
            $hashedPassword = md5($Password);
            $stmt = $myconn->prepare("SELECT * FROM register WHERE username = ? AND password = ?");
            if ($stmt === false) {
                // Handle prepare error
                $message = "Database query preparation failed: " . $myconn->error;
            } else {
                $stmt->bind_param("ss", $Username, $hashedPassword); // "ss" means two string parameters
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows == 1) {
                    // User found, login successful
                    $row = $result->fetch_assoc(); // Use fetch_assoc() for associative array
                    $message = "You Are Logged in as: " . htmlspecialchars($row['Username']) . "<p>Success</p>";
                    $message .= "<a href='Myproject.php'>Click Here to See</a><br>";
                    $message .= "<a href='Viewerdetail.php'>View Details</a><br>";
                } else {
                    // No user found with those credentials
                    $message = "Error<p>Sorry, your Username or Password Invalid. <a href='loginform.php'>Click Here to Try Again</a>.</p>";
                }
                $stmt->close(); // Close the statement
            }
        } else {
            $message = "Please enter both username and password.";
        }
    } else {
        $message = "Form fields are missing. Please ensure 'Username' and 'Password' fields are present.";
    }
}

// Display the message to the user
echo $message;

// Close the database connection if it was opened
if (isset($myconn) && $myconn) {
    $myconn->close();
}
?>
</body>