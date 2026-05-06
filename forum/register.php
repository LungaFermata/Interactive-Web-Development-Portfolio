<?php
  require 'db_connect.php';
// If the request includes form data...

if ($_SESSION['uid'])
{
  header('Location: list_threads.php');
}


if (isset($_POST['submit']))
{ // Validate and process the form

  // This array will be used to store validation error messages
  // When an error is detected, the relevant message is added to the array
  $errors = [];
  
  //Variables for validating age
  $current_date = new DateTime();
  $current_date->modify("-18 years");
  $dob = new DateTime($_POST["dob"]);
  
  // The following "if" statements validate the form data
  // By using separate "if" statements, we always check all of the fields,
  // rather than stopping after finding a single error
  
  // Tests if the username field is empty
  if ($_POST['uname'] == '')
  {
    $errors[] = 'Username is empty.';
  }
   
  // Tests if the password field is less than 6 characters long
  if (strlen($_POST['pword']) < 6)
  {
    $errors[] = 'Password must be at least 6 characters long.';
  }
  
  // Tests if the password and password confirmation fields do not match
  if ($_POST['pword'] != $_POST['pword_conf'])
  {
    $errors[] = 'Password does not match confirmation.';
  }
  
  // Tests if the date field is empty
  if ($dob == '')
  {
    $errors[] = 'Date of birth is empty.';
  }
  
  // Tests if the date field is empty
  if ($dob > $current_date)
  {
    $errors[] = 'Age is below 18 years old.';
  }
  
  // Tests if the "I agree" checkbox is unchecked (and hence not available)
  if (!isset($_POST['agree'])) 
  {
    $errors[] = 'You must agree to the terms and conditions.';
  }
  
  
  // If the error message array contains any items, it evaluates to True
  if ($errors)
  { // Display all error messages and link back to form
    foreach ($errors as $error)
    {
      echo '<p>'.$error.'</p>';
    }
   
    echo '<a href="javascript: window.history.back()">Return to form</a>';
  }
  
  else
  { // Validation successful (code to process the data would go here)
    $hash = password_hash($_POST['pword'], PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO user (username, password, real_name, dob) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute( [$_POST['uname'], $hash, $_POST['rname'], $_POST['dob']]);
    
    if ($result)
    {
      $e_type = 'Register Account';
      $e_detail = $_POST['rname'].' | '.$_POST['dob'];
      $log = $db->prepare("INSERT INTO event_log (event_type, ip_address, user_id, event_details) VALUES (?, ?, ?, ?)");
      $log->execute( [ $e_type, $_SERVER['REMOTE_ADDR'], ($db->lastInsertId()), $e_detail ]); 
      echo '<p>Registration Successful!</p>';
      echo '<p><a href="login.php">Log in</a></p>';
    }
    else if ($stmt->errorCode() == '23000')
    {
      echo '<p>Username <strong>'.$_POST['uname'].'</strong> already exists.</p>';
      echo '<p><a href="javascript: window.history.back()">Return to form</a>.';
    }
    else
    {
      echo 'Something went wrong';
      echo '<p><a href="javascript: window.history.back()">Return to form</a>.';
    }
  }
}
else
{ // Show message if the form has not been submitted
  echo 'Please submit the <a href="register_form.php">form</a>.';
}
?>