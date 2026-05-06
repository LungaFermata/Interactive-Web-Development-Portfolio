<?php
require 'db_connect.php';

if ($_SESSION['uid'])
{
  header('Location: list_threads.php');
}

// If the request includes form data...
if (isset($_POST['submit']))
{ // Validate username and password match

  $stmt = $db->prepare("SELECT user_id, username, access_level, password FROM user WHERE username=? ");
  $stmt->execute( [$_POST['uname']] );
  $user = $stmt->fetch();
  
  if (($user) && (password_verify($_POST['pword'], $user['password'])))
  { // if the username matched a database entry and the password matches the db hash, create session data to hold their username and access level
    $_SESSION['uid'] = $user['user_id'];
    $_SESSION['uname'] = $user['username'];
    $_SESSION['level'] = $user['access_level'];
    $e_type = 'Login (Successful)';
    $log = $db->prepare("INSERT INTO event_log (event_type, user_id, ip_address) VALUES (?, ?, ?)");
    $log->execute( [ $e_type, $_SESSION['uid'],$_SERVER['REMOTE_ADDR'] ]);
    header('Location: list_threads.php');
  }
  else
  { // Display an error message
    $e_type = 'Login (Failed)';
    $e_detail = 'username '.$_POST['uname'];
    $log = $db->prepare("INSERT INTO event_log (event_type, ip_address, event_details) VALUES (?, ?, ?)");
    $log->execute( [ $e_type, $_SERVER['REMOTE_ADDR'], $e_detail ]);
    echo 'Login failed!';
  }
}
?>
<head>
    <title>Log In</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="Log In" />
    <!<link rel="stylesheet" type="text/css" href="placeholder.css" />
</head>
<body>
<br><p><a href="list_threads.php">List</a> | <a href="search_threads.php">Search</a> | <a href="new_thread_form.php">New Thread</a></p>
<fieldset><legend>Log In</legend>
<form name="login_form" method="post" action="login.php">
<p><input type="text" name="uname" placeholder="Username" title="Username" required /></p>
<p><input type="password" name="pword" placeholder="Password" title="Password" required /></p>
<p><input type="submit" name="submit" value="log in" class="middle" /></p>
</form></fieldset>