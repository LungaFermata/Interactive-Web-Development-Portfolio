<?php
  require 'db_connect.php';


  if (!isset($_GET['id']) || !ctype_digit($_GET['id']))
    { // If there is no "id" URL data or it isn't a number
      header('location: list_threads.php');
      exit;
    }
  
  // if logged in as admin, delete any thread
  if ($_SESSION['level'] == 'admin')
  {
    $stmt = $db->prepare("DELETE FROM thread WHERE thread_id=?");
    $result = $stmt->execute( [$_GET['id']]); 
  }
  // else delete thread if it contains the user's id
  else
  {
    $stmt = $db->prepare("DELETE FROM thread WHERE thread_id=? AND user_id=?");
    $result = $stmt->execute( [$_GET['id'], $_SESSION['uid']]);
  }
  
  if ($result)
  {
    $e_type = 'Thread Deleted';
    $e_detail = 'Thread_id: '.[$_GET['id'];s
    $log = $db->prepare("INSERT INTO event_log (event_type, ip_address, user_id, event_details) VALUES (?, ?, ?, ?)");
    $log->execute( [ $e_type, $_SERVER['REMOTE_ADDR'], $_SESSION['uid'], $e_detail ]); 
    echo "<p>Thread deleted!<br>";
    echo '<a href="list_threads.php">List threads</a></p>';
  }
  else
  {
    //echo $stmt->errorInfo()[2];
    echo 'Something went wrong';
  }
?>