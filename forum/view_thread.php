<?php
  require 'db_connect.php';
  
  if (!isset($_GET['id']) || !ctype_digit($_GET['id']))
  { // If there is no "id" URL data or it isn't a number
    header('location: list_threads.php');
    exit;
  }

  // Select details of specified thread
  // Since the user could tamper with the URL data, a prepared statement is used
  $stmt = $db->prepare("SELECT *, UNIX_TIMESTAMP(post_date) AS post_date FROM thread_view WHERE thread_id = ?");
  $stmt->execute( [$_GET['id']] );
  $thread = $stmt->fetch();
  
  //Set default timezone to perth time
  date_default_timezone_set('Australia/Perth');
      
  if (!$thread)
  { // If no data (no thread with that ID in the database)
    header('location: list_threads.php');
    exit;  
  }
  $stmt = $db->prepare("SELECT reply.*, UNIX_TIMESTAMP(reply.post_date) AS post_date, user.username AS username FROM reply INNER JOIN user ON reply.user_id = user.user_id WHERE thread_id = ?");
  $stmt->execute([$_GET['id']]);
  $replies = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
  <head>
    <title><?= nl2br(htmlentities($thread['title'])) ?></title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="View thread page of forum scenario" />
    <link rel="stylesheet" type="text/css" href="forum_stylesheet.css" />
  </head>

  <body>
    <h3>View Thread</h3>
    <p><a href="list_threads.php">List</a> | <a href="search_threads.php">Search</a>
    <?php 
      if ($_SESSION['uid'])
      {
        echo ' | <a href="new_thread_form.php">New Thread</a></p>
        <p>Hello, '.nl2br(htmlentities($_SESSION['uname'])).' you are logged in as a '.$_SESSION['level'].'</p>
        <a onclick="return confirm(\'Are you sure you want to log out?\')" href="logout.php">Logout</a></p>';
      }
      else 
      {
        echo '</p>
        <p>Hello, you are not logged in</p>
        <p><a href="login.php">Log in</a> or <a href="register_form.php">Register</a></p>';
      } 
      if ($_SESSION['uid'] == $thread['user_id']) 
      {
        echo '<a href="edit_thread_form.php?id='.$thread['thread_id'].'">Edit</a>
               | <a onclick="return confirm(\'Are you sure you want to delete this thread?\')" href="delete_thread.php?id='.$thread['thread_id'].'">Delete</a>';
      }
      else if ($_SESSION['level'] == 'admin')
      {
        echo '<a onclick="return confirm(\'Are you sure you want to delete this thread?\')" href="delete_thread.php?id='.$thread['thread_id'].'">Delete</a>';
      }
    ?>
    </p>
        
		<?php
      // Display the thread's details
      $post_date = date('d/m/Y, h:ia',$thread['post_date']);
      
      echo '<h4>'.$thread['title'].'</h4>';
      echo '<p><small><em>Posted by <a href="view_profile.php?username='.$thread['username'].'">'.$thread['username'].'</a> in <a href="list_threads.php?forum_id='.$thread['forum_id'].'">'.$thread['forum_name'].'</a> on <a>'.$post_date.'</a></small></p>';
	  
      echo '<p>'.nl2br(htmlentities($thread['content'])).'</p>';
      
      if (count($replies) > 0)
      {
        foreach($replies as $reply)
        {
          $reply_date = date('d/m/Y, h:ia',$reply['post_date']);
          echo '<br><p><small><em>Posted by <a href="view_profile.php?username='.$reply['username'].'">'.nl2br(htmlentities($reply['username'])).'</a> on <a>'.$reply_date.'</a></small></p>';
          echo '<p>'.nl2br(htmlentities($reply['content'])).'</p>';
        }
      }
      if ($_SESSION['uid'])
      {
        echo '<br><form name="reply-form" method="post" action="reply.php" onsubmit="return validateForm()">
              <textarea name="content" style="width: 600px; height: 150px" title="Reply" placeholder="New Reply" required></textarea>
              <input type="hidden" name="thread_id" value="'.$thread['thread_id'].'">
              <input type="submit" name="submit" value="Submit" /></p></form>';
      }
    ?>
  </body>
</html>
