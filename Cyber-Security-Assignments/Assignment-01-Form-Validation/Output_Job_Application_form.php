<?php
        session_start();
        $Fullname = isset($_SESSION["Fullname"]) ? $_SESSION["Fullname"] : "N/A";
        $Email = isset($_SESSION["Email"]) ? $_SESSION["Email"] : "N/A";
        $Contactnumber = isset($_SESSION["Contactnumber"]) ? $_SESSION["Contactnumber"] : "N/A";
        $DateofBirth = isset($_SESSION["DateofBirth"]) ? $_SESSION["DateofBirth"] : "N/A";
        $PositionAppliedFor = isset($_SESSION["PositionAppliedFor"]) ? $_SESSION["PositionAppliedFor"] : "N/A";
        $Resume = isset($_SESSION["Resume"]) ? $_SESSION["Resume"] : "N/A";
        $CoverLetter = isset($_SESSION["CoverLetter"]) ? $_SESSION["CoverLetter"] : "N/A";
        $LinkedInProfile = isset($_SESSION["LinkedInProfile"]) ? $_SESSION["LinkedInProfile"] : "N/A";
        $WorkExperience = isset($_SESSION["WorkExperience"]) ? $_SESSION["WorkExperience"] : "N/A";
        $Skills = (isset($_SESSION["Skills"]) && is_array($_SESSION["Skills"])) ? $_SESSION["Skills"] : [];

        session_unset();
        session_destroy();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Job Application Form</title>
    </head>
    <body>
        <h2>Output</h2>
        <?php
                echo $Fullname;
                echo "<br>";
                echo $Email;
                echo "<br>";
                echo $Contactnumber;
                echo "<br>";    
                echo $DateofBirth;  
                echo "<br>";
                echo $PositionAppliedFor;
                echo "<br>";
                echo $Resume;   
                echo "<br>";
                echo $CoverLetter;
                echo "<br>";
                echo $LinkedInProfile;
                echo "<br>";
                echo $WorkExperience;
                echo "<br>";
                echo !empty($Skills) ? implode(", ", $Skills) : "N/A";
                echo "<br>";
        ?>
        
    </body>
</html>
