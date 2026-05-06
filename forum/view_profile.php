<?php
require 'db_connect.php';

if (!isset($_GET['username']))
{ // If there is no username in the URL
  header('location: list_threads.php');
  exit;
}
// selecting all from a SQL view which contains all relevant information for the profile
$stmt = $db->prepare("SELECT user.real_name, YEAR(user.dob) AS year, COUNT(thread.thread_id) AS count FROM user LEFT JOIN thread ON user.user_id = thread.user_id WHERE username = ?");
$stmt->execute( [$_GET['username']] );
$user = $stmt->fetch();

if (!$user)
{ // If no data (no album with that ID in the database)
  echo '<h3>Bad Set</h3>';
  echo '<p><a href="javascript: window.history.back()">Go Back</a>';
  echo '<p><a href="index.php">Go to Index</a>.';
  exit;  
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title><?=nl2br(htmlentities($_GET['username']))?>'s Profile</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="View user page of forum scenario" />
    <!-- <link rel="stylesheet" type="text/css" href="placeholder.css" /> -->
  </head>
  
  <body>
  		<?php
    // Display the Profile details
    
    
    echo '<h2>'.nl2br(htmlentities($_GET['username'])).'</h2>';
    echo '<h3>Year of Birth: '.$user['year'].'</h3>';
    if (empty($user['real_name']))
    {
      echo '<h3>Real Name: '.$user['real_name'].'</h3>';
    }
    else 
    {
      echo '<h3>Real Name: <i>Not Disclosed</i></h3>';
    }
    echo '<h3>Threads posted: '.$user['count'].'</h3>';
    echo '<p><a href="javascript: window.history.back()">Go Back</a>';
    ?>