<?php
//session_start(); //Store info on server
//include ("functions.php");
?>
<!-- <!DOCTYPE html>
<html> 

<head>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <
</head>

<body> -->
<div id="page">
<?php
if(!isset($_POST['submit']))
  {
    echo '<h1>Contact Form</h1>
          <h2>Please fill out the following form:</h2>';
    echo '<form method="post" action="">';
  if (isset($_GET['error'])) {
    if(strstr($_GET['error'], "fnNull")) { // $firstName is null (empty)
      echo '
          <div class="form-group has-error" id="unGroup">
            <label class="control-label" for="inputSuccess1">First Name:</label>
            <input type="text" class="form-control" name="firstName" aria-describedby="helpBlock2">
            <span id="usernameFB" class="help-block">First name cannot be blank</span>
          </div> ';
    }
    elseif (strstr($_GET['error'], "fnInvalid")) { // $firstName has invalid characters
      echo '<div class="form-group has-error" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">First Name:</label> ';
          echo '  <input type="text" class="form-control" name="firstName" 
            aria-describedby="helpBlock2" value="'.$_SESSION['firstName'].'">';
          echo '  <span id="usernameFB" class="help-block">First name contains invalid characters</span> ';
          echo '</div> ';
    }
    elseif (isset($_SESSION['firstName']) && $_SESSION['firstName'] != "") { // $firstName is valid
          echo '<div class="form-group has-success" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">First Name:</label> ';
          echo '  <input type="text" class="form-control" name="firstName" 
            aria-describedby="helpBlock2" value="'.$_SESSION['firstName'].'">';
          echo '  <span id="usernameFB" class="help-block"></span> ';
          echo '</div> ';
    }

    if(strstr($_GET['error'], "lnNull")) { // lastName is null (empty)
      echo '
          <div class="form-group has-error" id="unGroup">
            <label class="control-label" for="inputSuccess1">Last Name:</label>
            <input type="text" class="form-control" name="lastName" aria-describedby="helpBlock2">
            <span id="usernameFB" class="help-block">Last name cannot be blank</span>
          </div> ';
    }
    elseif (strstr($_GET['error'], "lnInvalid")) { // lastName contains invalid characters
      echo '<div class="form-group has-error" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Last Name:</label> ';
          echo '  <input type="text" class="form-control" name="lastName" 
            aria-describedby="helpBlock2" value="'.$_SESSION['lastName'].'">';
          echo '  <span id="usernameFB" class="help-block">Larst name contains invalid characters</span> ';
          echo '</div> ';
    }
    elseif (isset($_SESSION['lastName']) && $_SESSION['lastName'] != "") { // lastName is valid
          echo '<div class="form-group has-success" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Last Name:</label> ';
          echo '  <input type="text" class="form-control" name="lastName" 
            aria-describedby="helpBlock2" value="'.$_SESSION['lastName'].'">';
          echo '  <span id="usernameFB" class="help-block"></span> ';
          echo '</div> ';
    }

    if(strstr($_GET['error'], "emailNull")) { // email is null (empty)
      echo '
          <div class="form-group has-error" id="unGroup">
            <label class="control-label" for="inputSuccess1">Email:</label>
            <input type="text" class="form-control" name="email" aria-describedby="helpBlock2">
            <span id="usernameFB" class="help-block">Email cannot be blank</span>
          </div> ';
    }
    elseif (strstr($_GET['error'], "emailInvalid")) { // email is not in a valid form
      echo '<div class="form-group has-error" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Email:</label> ';
          echo '  <input type="text" class="form-control" name="email" 
            aria-describedby="helpBlock2" value="'.$_SESSION['email'].'">';
          echo '  <span id="usernameFB" class="help-block">Email is not in valid format</span> ';
          echo '</div> ';
    }
    elseif (isset($_SESSION['email']) && $_SESSION['email'] != "") { // email is valid
          echo '<div class="form-group has-success" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Email:</label> ';
          echo '  <input type="text" class="form-control" name="email" 
            aria-describedby="helpBlock2" value="'.$_SESSION['email'].'">';
          echo '  <span id="usernameFB" class="help-block"></span> ';
          echo '</div> ';
    }

    if(strstr($_GET['error'], "usernameNull")) { // username is null (empty)
      echo '
          <div class="form-group has-error" id="unGroup">
            <label class="control-label" for="inputSuccess1">Username:</label>
            <input type="text" class="form-control" name="username" aria-describedby="helpBlock2">
            <span id="usernameFB" class="help-block">Username cannot be blank</span>
          </div> ';
    }
    elseif (isset($_SESSION['username']) && $_SESSION['username'] != "") { // username is valid
          echo '<div class="form-group has-success" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Username:</label> ';
          echo '  <input type="text" class="form-control" name="username" 
            aria-describedby="helpBlock2" value="'.$_SESSION['username'].'">';
          echo '  <span id="usernameFB" class="help-block"></span> ';
          echo '</div> ';
    }

    if(strstr($_GET['error'], "passwordNull")) { // password is null (empty)
      echo '
          <div class="form-group has-error" id="unGroup">
            <label class="control-label" for="inputSuccess1">Password:</label>
            <input type="text" class="form-control" name="password" aria-describedby="helpBlock2">
            <span id="passwordFB" class="help-block">Password cannot be blank</span>
          </div> ';
    }
    elseif (isset($_SESSION['password']) && $_SESSION['password'] != "") { // password is valid
          echo '<div class="form-group has-success" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Password:</label> ';
          echo '  <input type="text" class="form-control" name="password" 
            aria-describedby="helpBlock2" value="'.$_SESSION['password'].'">';
          echo '  <span id="passwordFB" class="help-block"></span> ';
          echo '</div> ';
    }

    if(strstr($_GET['error'], "phoneNull")) { // phoneNumber is null (empty)
      echo '
          <div class="form-group has-error" id="unGroup">
            <label class="control-label" for="inputSuccess1">Phone Number:</label>
            <input type="text" class="form-control" name="phoneNumber" aria-describedby="helpBlock2">
            <span id="passwordFB" class="help-block">Phone Number cannot be blank</span>
          </div> ';
    }
    elseif(strstr($_GET['error'], "phoneInvalid")) { // phoneNumber contains something besides digits
      echo '
          <div class="form-group has-error" id="unGroup">';
            echo '<label class="control-label" for="inputSuccess1">Phone Number:</label>';
            echo '<input type="text" class="form-control" name="phoneNumber" ';
            echo 'aria-describedby="helpBlock2" value="'.$_SESSION['phoneNumber'].'">';
            echo '<span id="passwordFB" class="help-block">Phone Number can only contain digits</span> ';
          echo '</div> ';
    }
    elseif (isset($_SESSION['phoneNumber']) && $_SESSION['phoneNumber'] != "") { // phoneNumber is valid
          echo '<div class="form-group has-success" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Phone Number:</label> ';
          echo '  <input type="text" class="form-control" name="phoneNumber" 
            aria-describedby="helpBlock2" value="'.$_SESSION['phoneNumber'].'">';
          echo '  <span id="passwordFB" class="help-block"></span> ';
          echo '</div> ';
    }

    if(strstr($_GET['error'], "commentsNull")) { // comments is null (empty)
      echo '
          <div class="form-group has-error" id="unGroup">
            <label class="control-label" for="inputSuccess1">Comments:</label>
            <input type="text" class="form-control" name="comments" aria-describedby="helpBlock2">
            <span id="passwordFB" class="help-block">Comments cannot be blank</span>
          </div> ';
    }
    elseif (isset($_SESSION['comments']) && $_SESSION['comments'] != "") { // comments is valid
          echo '<div class="form-group has-success" id="unGroup">';
          echo '  <label class="control-label" for="inputSuccess1">Comments:</label> ';
          echo '  <input type="text" class="form-control" name="comments" 
            aria-describedby="helpBlock2" value="'.$_SESSION['comments'].'">';
          echo '  <span id="passwordFB" class="help-block"></span> ';
          echo '</div> ';
    }

  }
  else {
     // prints text field for firstName at start
      echo '
              <div class="form-group" id="unGroup">
                <label class="control-label" for="inputSuccess1">First Name:</label>
                <input type="text" class="form-control" name="firstName" 
                aria-describedby="helpBlock2">
                <span id="usernameFB" class="help-block"></span>
              </div> ';
      
       // prints text field for lastName at start
    echo '
      <div class="form-group" id="unGroup">
        <label class="control-label" for="inputSuccess1">Last Name:</label>
        <input type="text" class="form-control" name="lastName" aria-describedby="helpBlock2">
        <span id="usernameFB" class="help-block"></span>
      </div> ';

      // prints text field for email at start
    echo '
      <div class="form-group" id="unGroup">
        <label class="control-label" for="inputSuccess1">Email:</label>
        <input type="text" class="form-control" name="email" aria-describedby="helpBlock2">
        <span id="usernameFB" class="help-block"></span>
      </div> ';

     // prints text field for username at start
    echo '
      <div class="form-group" id="unGroup">
      <label class="control-label" for="inputSuccess1">Create Username:</label>
      <input type="text" class="form-control" name="username" aria-describedby="helpBlock2">
      <span id="usernameFB" class="help-block"></span>
    </div>';

    // prints text field for password at start
    echo '
      <div class="form-group" id="pwGroup">
      <label class="control-label" for="inputSuccess1">Create a Password:</label>
      <input type="password" class="form-control" name="password" aria-describedby="helpBlock2">
      <span id="passwordFB" class="help-block"></span>
      </div>';

    // prints text field for phoneNumber at start
    echo '
      <div class="form-group" id="unGroup"> 
      <label class="control-label" for="inputSuccess1">Phone Number:</label>
      <input type="text" class="form-control" name="phoneNumber" aria-describedby="helpBlock2">
      <span id="usernameFB" class="help-block"></span>
    </div>';

    // prints text field for comments at start
    echo '
  <div class="form-group" id="unGroup"> 
    <label class="control-label" for="inputSuccess1">Comments:</label>
    <input type="text" class="form-control" name="comments" aria-describedby="helpBlock2">
    <span id="usernameFB" class="help-block"></span>
  </div>';

  }
      
  echo '
  <input name="submit" type="submit" value="submit" />
  </form> ';
  }
  else
  {
    $firstName=addslashes($_POST['firstName']);
    $lastName=addslashes($_POST['lastName']);
    $email=addslashes($_POST['email']);
    $username=addslashes($_POST['username']);
    $password=addslashes($_POST['password']);
    $phoneNumber=addslashes($_POST['phoneNumber']);
    $comments=addslashes($_POST['comments']);

    $errors = ""; //Error string to hold all my errors

    if ($firstName=="") //checks if first name is null
      $errors.="fnNull";
    elseif (!preg_match("/^[a-zA-Z'-]+$/", $firstName)) { // Checks if firstName contains only letters, hyphens, or apostrophes
      $errors.="fnInvalid";
      $_SESSION['firstName']=$firstName; //Stores input for comments
    }
    else
      $_SESSION['firstName']=$firstName; //Stores input for comments

    if ($lastName=="")
      $errors.="lnNull";
    elseif (!preg_match("/^[a-zA-Z'-]+$/", $lastName)) { // Checks if firstName contains only letters, hyphens, or apostrophes
      $errors.="lnInvalid";
      $_SESSION['lastName']=$lastName; //Stores input for comments
    }
    else
      $_SESSION['lastName']=$lastName; //Stores input for comments

    if ($email=="")
      $errors.="emailNull";
    elseif (!preg_match("/^([a-zA-Z0-9_\.-]+)@([a-zA-Z0-9\.-]+)\.([a-zA-Z]{2,})$/", $email)) { // Checks if email is not in valid email address format
      $errors.="emailInvalid";
      $_SESSION['email']=$email; //Stores input for comments
    }
    else
      $_SESSION['email']=$email; //Stores input for comments

    if ($username=="")
      $errors.="usernameNull";
    else
      $_SESSION['username']=$username; //Stores input for comments

    if ($password=="")
      $errors.="passwordNull";
    else
      $_SESSION['password']=$password; //Stores input for comments

    if ($phoneNumber=="")
      $errors.="phoneNull";
    elseif(!preg_match('/^\d+$/', $phoneNumber)){
      $errors.="phoneInvalid";
      $_SESSION['phoneNumber']=$phoneNumber; //Stores input for comments
    }
    else
      $_SESSION['phoneNumber']=$phoneNumber; //Stores input for comments

    if ($comments=="")
      $errors.="commentsNull";
    else
      $_SESSION['comments']=$comments; //Stores input for comments


    if ($errors != "") { //check if there are any errors
      redirect("index.php?page=contactInformation&error=$errors");
    } else { //inserts the input into the database if everything is valid

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);

      $dblink = db_connect("contact_data"); // connect to database

      $sql="Insert into `contact_info`
      (`first_name`,`last_name`,`email`,`user_name`,`password`,`phone`,`comments`) values
      ('$firstName','$lastName','$email','$username','$password','$phoneNumber','$comments')";
      $dblink->query($sql) or
        die("<h2>Something went wrong with: $sql</h2>"."<p>".$dblink->error."</p>");
      echo "<h2>Data successfully entered into the database!</h2>";

    }
  }
?>
</div>

<!--
</body>
</html>
-->