<?php
  require 'db_connect.php';
  if (!$_SESSION['uid'])
  {
    header('Location: list_threads.php');
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <title>New Thread</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="New thread creation" />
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
    <h1>New Thread</h1>
    <p><a href="list_threads.php">List</a> | <a href="search_threads.php">Search</a>
 
    <form name="create_form" method="post" action="new_thread.php" onsubmit="return validateForm()">
	
      <p><strong>Title:</strong><br />
        <input type="text" name="title" style="width: 600px;" title="Title" />
      </p>

      <p><strong>Content:</strong><br />
        <textarea name="content" style="width: 600px; height: 200px" title="Thread content"></textarea>
      </p>

      <p><strong>Select Forum:</strong>
        <select name="forum_id" title="Select forum">
          <option value="" selected disabled>Select a Forum</option>
          <?php  
            // Select details of all forums
            $result = $db->query("SELECT * FROM forum ORDER BY forum_id");
      
            // Loop through each forum to generate an option of the drop-down list
            foreach($result as $row)
            {
              echo '<option value="'.$row['forum_id'].'">'.$row['forum_name'].'</option>';
            }
          ?>
        </select>
      </p>

      <p>
        <input type="submit" name="submit" value="Submit" />
      </p>

    </form>
	<p><a href="index.php">Back to Index</a></p>
  </body>
</html>