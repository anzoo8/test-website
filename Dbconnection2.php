<?php
$host ="localhost";
$user ="root";
$pwd ="";
$db ="registration";

$myconn=mysqli_connect($host, $user, $pwd, $db);
if($myconn)
{
    echo "Connection to database server established<br>";
}
else
echo "Connection to database server Failed<br>";
?>