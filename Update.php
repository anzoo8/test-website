<?php
            require_once('Dbconnection.php');
            $ID = null;
            $FirstName = '';
            $LastName = '';
            $Gender = '';
            $Facility = '';
            $TypeofOffence = '';
            $DateofBirth = '';
            $DateofIncarceration = '';
            $DateofRelease = '';
            $PrisonId = '';
            $PersonalId = '';
            $message = ''; // To display messages to the user

            $ID = $_GET['ID'] ?? $_POST['ID'] ?? null;

            // If an ID is provided, fetch the existing data from the database to pre-fill the form
        if ($ID !== null) {
           // Use a prepared statement to prevent SQL injection
           $stmt = $myconn->prepare("SELECT * FROM prisons WHERE id = ?");
        if ($stmt === false) {
           $message = "Error preparing database query: " . $myconn->error;
        } else {
           $stmt->bind_param("i", $ID); // "i" for integer ID
           $stmt->execute();
           $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            // Populate variables with fetched data
            $FirstName = htmlspecialchars($row['First_Name'] ?? '');
            $LastName = htmlspecialchars($row['Last_Name'] ?? '');
            $Gender = htmlspecialchars($row['Gender'] ?? '');
            $Facility = htmlspecialchars($row['Facility'] ?? '');
            $TypeofOffence = htmlspecialchars($row['Type_of_Offence'] ?? '');
            $DateofBirth = htmlspecialchars($row['Date_of_Birth'] ?? '');
            $DateofIncarceration = htmlspecialchars($row['Date_of_Incarceration'] ?? '');
            $DateofRelease = htmlspecialchars($row['Date_of_Release'] ?? '');
            $PrisonId = htmlspecialchars($row['Prison_Id'] ?? '');
            $PersonalId = htmlspecialchars($row['Personal_Id'] ?? '');
        } else {
            $message = "No prisoner found with the provided ID.";
        }
        $stmt->close();
    }
} else {
    $message = "No prisoner ID provided for update.";
}

//close db connection
if (isset($myconn) && $myconn) {
    $myconn->close();
}
            ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viewer Details</title>
        </head>
        <style>
            body {
            font-family: Arial, sans-serif;
            background-color: lightgray;
            padding: 20px;
        }
        h2 {
            color: darkgray;
            text-align: center;
        }
        form {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 20px auto;
        }
        .jah {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        .jah label {
            font-weight: bold;
            text-align: right;
            padding-right: 10px;
            align-self: center;
        }
        .jah input[type="text"],
        .jah input[type="email"],
        .jah select {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .jah input[readonly] {
            background-color: #e9e9e9;
            cursor: not-allowed;
        }
        .log {
            text-align: center;
            margin-top: 20px;
        }
        .log input[type="submit"],
        .log input[type="reset"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin: 0 10px;
            transition: background-color 0.3s ease;
        }
        .log input[type="reset"] {
            background-color: #6c757d;
        }
        .log input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .log input[type="reset"]:hover {
            background-color: #5a6268;
        }
        .message {
            text-align: center;
            color: red;
            margin-top: 10px;
        }
        </style>
            <body>
                <h2>Prisoner Detail Update</h2>
                <form name="Updateform" action="Detail Output_update.php" method="POST">
                    <div class="jah"><input type="hidden" name="ID" value="<?php echo htmlspecialchars($ID); ?>">
                    FirstName: <input type="text" name="First_Name" value="<?php echo $FirstName?>" readonly>
                    LastName:  <input type="text" name="Last_Name" value="<?php echo $LastName?>" readonly>
                    Gender:    <input type="text" name="Gender" value="<?php echo $Gender?>">
                    Facility:  <select name="Facility">
                                   <option value="<?php echo $Facility; ?>" selected="selected"><?php echo $Facility?></option>
                                   <option value="Kamiti">Kamiti</option>
                                   <option value="Muthaiga">Muthaiga</option>
                                   <option value="Industrial Area">Industrial Area</option>
                               </select>
                    TypeofOffence:       <input type="text" name="Type_of_Offence" value="<?php echo $TypeofOffence?>">
                    DateofBirth:         <input type="text" name="Date_of_Birth" value="<?php echo $DateofBirth?>">
                    DateofIncarceration: <input type="text" name="Date_of_Incarceration" value="<?php echo $DateofIncarceration?>">
                    DateofRelease:       <input type="text" name="Date_of_Release" value="<?php echo $DateofRelease?>">
                    PrisonId:            <input type="text" name="Prison_Id" value="<?php echo $PrisonId?>">
                    PersonalId:          <input type="text" name="Personal_Id" value="<?php echo $PersonalId?>">
                    </div>
                    <div class="log">
                        <input type="submit" value="Update Prisoner Detail">
                        <input type="reset" value="Reset Detail">
                    </div>
                </form>
            </body>
            </html>