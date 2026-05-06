<?php
  require 'db_connect.php';
?>
<!DOCTYPE html>
<html>
  <head>
    <title>List Threads</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="List threads page of forum scenario" />
    <link rel="stylesheet" type="text/css" href="forum_stylesheet.css" />
  </head>

  <body>
    <h3>List Threads</h3>
    <p><a href="search_threads.php">Search</a>
    <?php 
    if ($_SESSION['uid'])
    {
      if ($_SESSION['level'] == 'admin')
      {
        echo ' | <a href="view_logs.php">View Logs</a>';
      }
      echo ' | <a href="new_thread_form.php">New Thread</a></p>
      <p>Hello '.nl2br(htmlentities($_SESSION['uname'])).', you are logged in as a '.$_SESSION['level'].'</p>
      <a onclick="return confirm(\'Are you sure you want to log out?\')" href="logout.php">Logout</a></p>';
    }
    else 
    {
      echo '</p>
      <p>Hello, you are not logged in</p>
      <p><a href="login.php">Log in</a> or <a href="register_form.php">Register</a></p>';
    }
    ?>
    <form name="list_threads" method="get" action="list_threads.php" >
      <p><input type="button" value="Show All Threads" onclick="window.location.href = 'list_threads.php'" /> or filter to
        <select name="forum_id">
          <option value="" selected disabled>Select a forum</option>
          <?php  
            // Select details of all forums
            $result = $db->query("SELECT * FROM forum ORDER BY forum_id");
      
            // Loop through each forum to generate an option of the drop-down list
            foreach($result as $row)
            {
              echo '<option value="'.$row['forum_id'].'">'.$row['forum_name'].'</option>';
        
              // If there is a forum_id in the URL data, assign the current forum's name to a variable to display later
              // (this simply saves us having to use a separate query to get the name of the selected forum)
              if (isset($_GET['forum_id']) && $_GET['forum_id'] == $row['forum_id'])
              {
                $current_forum_name = $row['forum_name'];
              }
            }
          ?>
        </select> <input type="submit" value="Filter" />
      </p>
    </form>
    
    <?php
      // Execute a query with or without a WHERE clause depending on whether there's a forum_id in the URL data
      if (isset($_GET['forum_id']))
      {
        echo '<h4>'.$current_forum_name.' Threads</h4>';
        
        $stmt = $db->prepare("SELECT *, UNIX_TIMESTAMP(post_date) AS post_date FROM thread_view 
                              WHERE forum_id = ? ORDER BY post_date DESC");

        $stmt->execute( [$_GET['forum_id']] );
      }
      else
      {
        echo '<h4>All Threads</h4>';
        
        $stmt = $db->prepare("SELECT *, UNIX_TIMESTAMP(post_date) AS post_date FROM thread_view 
                              ORDER BY post_date DESC");
                              
        $stmt->execute();
      }
      
      
      // Fetch all of the results as an array
      $result_data = $stmt->fetchAll();
      
      //Set default timezone to perth time
      date_default_timezone_set('Australia/Perth');
      
      // Display results or a "no threads" message as appropriate
      if (count($result_data) > 0)
      {      
        echo '<p>There are '.count($result_data).' thread/s<p>';
        // Loop through results to display links to threads
        foreach($result_data as $row)
        {
          $post_date = date('d/m/Y, h:ia',$row['post_date']);
          echo '<p><a href="view_thread.php?id='.$row['thread_id'].'">'.$row['title'].'</a><br />';
          echo '<small>Posted by <a href="view_profile.php?username='.$row['username'].'">'.$row['username'].
            '</a> in <a href="list_threads.php?forum_id='.$row['forum_id'].'">'.$row['forum_name'].
            '</a> on '.$post_date.'</a>';
          if ($_SESSION['uid'] == $row['user_id'])
          {
            echo ' | <a href="edit_thread_form.php?id='.$row['thread_id'].'">Edit</a>
                   | <a onclick="return confirm(\'Are you sure you want to delete this thread?\')" href="delete_thread.php?id='.$row['thread_id'].'">Delete</a>';
          }
          echo '</small></p>';
        }
      }
      else
      {
        echo '<p>No threads posted.</p>';
      }
    ?>
  </body>
</html>