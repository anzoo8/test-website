<?php
require_once ("Dbconnection.php");

$ID = $_REQUEST['ID'] ?? null;

    $del = mysqli_query($myconn, "DELETE FROM prisons WHERE id='$ID'");
    if ($del) {
        echo "Record Successfully Deleted!!";
    } else {
        echo "Record Not Deleted!!";
    }
echo "<a href='Viewerdetail.php'> Go back to records list</a>";
?>
