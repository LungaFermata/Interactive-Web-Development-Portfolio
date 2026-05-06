<?php
  require 'db_connect.php';
  
  if (!isset($_GET['id']) || !ctype_digit($_GET['id']))
  { // If there is no "id" URL data or it isn't a number
    header('location: list_threads.php');
    exit;
  }

  // Select details of specified thread
  // Since the user could tamper with the URL data, a prepared statement is used
  $stmt = $db->prepare("SELECT * FROM thread_view WHERE thread_id = ? AND user_id = ?");
  $stmt->execute( [$_GET['id'], $_SESSION['uid']] );
  $thread = $stmt->fetch();

  if (!$thread)
  { // If no data (no thread with that ID in the database)
    header('location: list_threads.php');
    exit;  
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Edit Thread</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="Edit thread creation" />
    <!<link rel="stylesheet" type="text/css" href="placeholder.css" />
    <script>     
      // This function is used to validate the form
      // It is called when the form is submitted, and returns false if an error is found
      function validateForm() {
    
        // Create a variable to refer to the form
        var form = document.create_form;
        var vali_error = [];


        // Tests if the user has entered a title
        if (form.title.value.trim() == '') {
          vali_error.push('You must enter a title');
        }


        // Tests if the user has entered content
        if (form.content.value.trim() == '') {
          vali_error.push('The content field must not be left empty');
        }
        
        
        // Tests if the user has selected a forum
        if (form.forum_id.value == '') {
          vali_error.push('You must select a forum with the dropdown menu');
        }

        
        // If any tests were failed, aleart the user to the validation errors and return false
        if (!vali_error.length == 0) {
          alert(vali_error.join('\n'));
          return false;
        }
    
      }
    </script>
  </head>

<body>
    <h1>Edit Thread</h1>
 
    <form name="create_form" method="post" action="edit_thread.php" onsubmit="return validateForm()">
	
      <p><strong>Title:</strong><br />
        <input type="text" name="title" style="width: 600px;" title="Title" value="<?= $thread['title']?>"/>
      </p>

      <p><strong>Content:</strong><br />
        <textarea name="content" style="width: 600px; height: 200px" title="Thread content"><?= $thread['content']?></textarea>
      </p>

      <p><strong>Select Forum:</strong>
        <select name="forum_id" title="Select forum">
          <option value="" disabled>Select a Forum</option>
          <?php  
            // Select details of all forums
            $result = $db->query("SELECT * FROM forum ORDER BY forum_id");
      
            // Loop through each forum to generate an option of the drop-down list
            foreach($result as $row)
            {
              $text = $thread['forum_id'] == $row['forum_id'] ? 'selected' : '';
              echo '<option value="'.$row['forum_id'].'" '.$text.'>'.$row['forum_name'].'</option>';
            }
          ?>
        </select>
      </p>
      <input type="hidden" name="thread_id" value="7">
      <p>
        <input type="submit" name="submit" value="Submit" />
      </p>

    </form>
	<p><a href="index.php">Back to Index</a></p>
  </body>
</html>