<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="Style.css">
    <title>Viewer Details</title>
        </head>
        <body>
            <?php
require_once('Dbconnection.php'); //include connection code

//retrieving records from database and display in results web page
$result=mysqli_query($myconn,"SELECT * FROM prisons");

//create table headers
echo "<table border=1>";
echo "<tr>";
echo "<th> ID </th>";
echo "<th>First Name</th>";
echo "<th>Last name</th>";
echo "<th>Gender</th>";
echo "<th>Type of Offence</th>";
echo "<th>Date of Birth</th>";
echo "<th>Date of Incarceration</th>";
echo "<th>Date of Release</th>";
echo "<th>Prison Id</th>";
echo "<th>Personal Id</th>";
echo "<th>Delete</th>";
echo "<th>Update</th>";
echo "</tr>";

//fetch and loop the records
 while($row = mysqli_fetch_array($result))//fetch the row values
{
echo "<tr>";
echo "<td>".$row['ID']."</td>";
echo "<td>".$row['First_Name']."</td>";
echo "<td>".$row['Last_Name']."</td>";
echo "<td>".$row['Gender']."</td>";
echo "<td>".$row['Type_of_Offence']."</td>";
echo "<td>".$row['Date_of_Birth']."</td>";
echo "<td>".$row['Date_of_Incarceration']."</td>";
echo "<td>".$row['Date_of_Release']."</td>";
echo "<td>".$row['Prison_Id']."</td>";
echo "<td>".$row['Personal_Id']."</td>";
echo "<td><a href='Delete.php?id={$row['ID']}'>Delete record</a></td>";
echo "<td><a href='Update.php?id={$row['ID']}'>Update record</a></td>";
echo "</tr>";
}
?>
        </body>
</html>