<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="Style.css">
    <title>Detail Output</title>
        </head>
        <body>
    <h1>Prisoner Detail</h1>
    <?php

    require_once('Dbconnection.php'); // include connection code

    //receive data from Myproject and assign to variables
$FirstName = $_POST["First_Name"] ?? '';
$LastName = $_POST["Last_Name"] ?? '';
$Gender = $_POST["Gender"] ?? '';
$Facility = $_POST["Facility"] ?? '';
$TypeofOffence = $_POST["Type_of_Offence"] ?? '';
$DateofBirth = $_POST["Date_of_Birth"] ?? '';
$DateofIncarceration = $_POST["Date_of_Incarceration"] ?? '';
$DateofRelease = $_POST["Date_of_Release"] ?? '';
$PrisonId = $_POST["Prison_Id"] ?? '';
$PersonalId = $_POST["Personal_Id"] ?? '';


    //print the details
    echo "First Name : ".$FirstName."<br>";
    echo "Last Name : ".$LastName."<br>";
    echo "Gender : ".$Gender."<br>";
    echo "Facility : ".$Facility."<br>";
    echo "Type of Offence : ".$TypeofOffence."<br>";
    echo "Date of Birth : ".$DateofBirth."<br>";
    echo "Date of Incarceration : ".$DateofIncarceration."<br>";
    echo "Date of Release : ".$DateofRelease."<br>";
    echo "Prison Id : ".$PrisonId."<br>";
    echo "Personal Id : ".$PersonalId."<br>";

    //insert details into database
    $insert="INSERT INTO prisons(First_Name,Last_Name,Gender,Facility,Type_of_Offence,Date_of_Birth,Date_of_Incarceration,Date_of_Release,Prison_Id,Personal_Id)
    values('$FirstName','$LastName','$Gender','$Facility','$TypeofOffence','$DateofBirth','$DateofIncarceration','$DateofRelease','$PrisonId','$PersonalId')";
    
    if(mysqli_query($myconn,$insert)){
        echo "Record Added Successfully<br>";
    }
    else
    echo "Failed. Try Again";
    ?>
    </body>
    </html>