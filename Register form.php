<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="Style.css">
    <title>register Form</title>
        </head>
        <body>
             <h1>Register New Users</h1> 
      
     <?php
     require_once('Dbconnection2.php'); // include connection code

     //recieve details
    $Fullnames=$_POST['Fullnames'];
    $Username=$_POST['Username'];
    $Email=$_POST['Email'];
    $Password=md5($_POST['Fullnames']);

    //check if user name exits
    $checkusername = mysqli_query($myconn, "SELECT * FROM register WHERE Username = '".$Username."'");
    //if username exist display
    
    if (mysqli_num_rows($checkusername) == 1){
        echo 'error it exist';
    }else{
        //insert into table
        $registerquery = mysqli_query($myconn, "INSERT INTO register (Fullnames, Username, Email, Password)
        VALUES ('$Fullnames', '$Username', '$Email', '$Password')");
    if($registerquery){
        echo "<p>Success</p>";
        echo "User Account Created.";
    }else{
        echo "<p>Error</p>";
        echo "Registration Failed. Try Again";
    }    
    }
     ?>
        </body>
</html>
     
   
