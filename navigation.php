<?php

switch($page){
    case "schoolInformation":
        echo '<li><a href="index.php">Home</a></li>
            <li><a href="index.php?page=schoolInformation" class="active">School Information</a></li>
            <li><a href="index.php?page=hobbies">Hobbies</a></li>
            <li><a href="index.php?page=dreamJob">Dream Job</a></li>
            <li><a href="index.php?page=contactInformation">Contact Information</a></li>
            <li><a href="index.php?page=results">Results</a></li>';
        break;
    case "hobbies":
        echo '<li><a href="index.php">Home</a></li>
            <li><a href="index.php?page=schoolInformation">School Information</a></li>
            <li><a href="index.php?page=hobbies" class="active">Hobbies</a></li>
            <li><a href="index.php?page=dreamJob">Dream Job</a></li>
            <li><a href="index.php?page=contactInformation">Contact Information</a></li>
            <li><a href="index.php?page=results">Results</a></li>';
        break;
    case "dreamJob":
        echo '<li><a href="index.php">Home</a></li>
            <li><a href="index.php?page=schoolInformation">School Information</a></li>
            <li><a href="index.php?page=hobbies">Hobbies</a></li>
            <li><a href="index.php?page=dreamJob" class="active">Dream Job</a></li>
            <li><a href="index.php?page=contactInformation">Contact Information</a></li>
            <li><a href="index.php?page=results">Results</a></li>';
        break;
    case "contactInformation":
        echo '<li><a href="index.php">Home</a></li>
            <li><a href="index.php?page=schoolInformation">School Information</a></li>
            <li><a href="index.php?page=hobbies">Hobbies</a></li>
            <li><a href="index.php?page=dreamJob">Dream Job</a></li>
            <li><a href="index.php?page=contactInformation" class="active">Contact Information</a></li>
            <li><a href="index.php?page=results">Results</a></li>';
        break;
    case "results":
        echo '<li><a href="index.php">Home</a></li>
            <li><a href="index.php?page=schoolInformation">School Information</a></li>
            <li><a href="index.php?page=hobbies">Hobbies</a></li>
            <li><a href="index.php?page=dreamJob">Dream Job</a></li>
            <li><a href="index.php?page=contactInformation">Contact Information</a></li>
            <li><a href="index.php?page=results" class="active">Results</a></li>';
        break;
    default:
        echo '<li><a href="index.php" class="active">Home</a></li>
            <li><a href="index.php?page=schoolInformation">School Information</a></li>
            <li><a href="index.php?page=hobbies">Hobbies</a></li>
            <li><a href="index.php?page=dreamJob">Dream Job</a></li>
            <li><a href="index.php?page=contactInformation">Contact Information</a></li>
            <li><a href="index.php?page=results">Results</a></li>';
        break;
}
/*<li><a href="index.php" class="active">Home</a></li>
<li><a href="index.php?page=school">School Information</a></li>
<li><a href="index.php?page=hobbies">Hobbies</a></li>
<li><a href="index.php?page=job">Dream Job</a></li>
<li><a href="index.php?page=contact">Contact Information</a></li>*/
?>