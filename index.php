<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="Css/Style.css">
    <title>Prison Application Form</title>
        </head>
        <body>
        <h1>Prison Application Form</h1>
         <form name="Prisoner" action="Detail Output.php" method="POST">
          <!-- Textbox -->
           <div class="Names">
            First Name: <input type="textarea" name="First Name">
            Last Name: <input type="textarea" name="Last Name">
           </div>
         <!-- Radio buttons -->
          Gender:
          <div class="Gender">
            <input type="radio" name="Gender" value="Male">Male
            <input type="radio" name="Gender" value="Female">Female
          </div>
         <!-- Date of Birth -->
         Date of Birth:
         <div class="Date of Birth">
            <input type="date" name="Date of Birth">
         </div>
         <!-- Date of Incarceration -->
          Date of Incarceration:
          <div class="Date of Incarceration">
            <input type="date" name="Date of Incarceration">
          </div>
          <!-- Date of Release -->
           Date of Release:
           <div class="Date of Release">
           <input type="date" name="Date of Release">
            </div>
           <!-- Dropdown -->
            Facility:
            <div class="Facility">
                <select name="Facility">
                <option value="Kamiti">Kamiti</option>
                <option value="Muthaiga">Muthaiga</option>
                <option value="Industrial Area">Industrial Area</option>
            </select>
            </div>
            <!-- Checkbox -->
             Type of Offence:
            <div class="TypeOfOffence">
            <input type="checkbox" name="TypeofOffence" value="Felony">Felony
            <input type="checkbox" name="TypeofOffence" value="Stealing">Stealing
            <input type="checkbox" name="TypeofOffence" value="House Breaking">House Breaking
            <input type="checkbox" name="TypeofOffence" value="Murder">Murder
            <input type="checkbox" name="TypeofOffence" value="Incest">Incest
            <input type="checkbox" name="TypeofOffence" value="Rape">Rape
             </div>
            <!-- Number -->
             Prison Id.:
             <div class="Prison Id">
                <input type="number" name="Prison Id">
             </div>
             Personal Id.:
             <div class="Personal Id">
                <input type="number" name="Personal Id">
             </div>
             <!-- Submit -->
              <div class="box">
                <input type="submit" name="SubmitButton" value="Submit">
                <input type="reset" name="ResetButton" value="Reset">
              </div>
</form>
</body>
</html>
