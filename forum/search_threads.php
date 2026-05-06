<?php
  require 'db_connect.php';
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Search Threads</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="Search threads page of forum scenario" />
    <link rel="stylesheet" type="text/css" href="forum_stylesheet.css" />
  </head>

  <body>
    <h3>Search Threads</h3>
    <p><a href="list_threads.php">List</a>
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
    ?>
    <form name="search_threads" method="get" action="search_threads.php" >
      <p>Search: <input type="text" name="search_term" placeholder="Enter search term..." autofocus /> <input type="submit" value="Submit" /></p>
    </form>
    
    <?php
      // Execute a query if there's a search term in the URL data
      if (isset($_GET['search_term']))
      {
        echo '<h4>Search results for "'.$_GET['search_term'].'"</h4>';
        
        // Put wildcard characters on each end of the search term
        $search_term = '%'.$_GET['search_term'].'%';
        
        $stmt = $db->prepare("SELECT *, UNIX_TIMESTAMP(post_date) AS post_date FROM thread_view 
                              WHERE title LIKE ? OR content LIKE ? ORDER BY post_date DESC");

        // Provide the same value for both placeholders to search the title and content columns
        $stmt->execute( [$search_term, $search_term] );
        
        
        // Fetch all of the results as an array
        $result_data = $stmt->fetchAll();
        
        date_default_timezone_set('Australia/Perth');
        
        // Display results or a "no results" message as appropriate
        if (count($result_data) > 0)
        { 
          echo '<p>Found '.count($result_data).' result/s<p>';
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
          echo '<p>No results found.</p>';
        }
      }
    ?>
  </body>
</html>