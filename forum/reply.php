<?php
  require 'db_connect.php';

if (!$_SESSION['uid'])
{
  header('Location: list_threads.php');
}

// If the request includes form data...
if (isset($_POST['submit']))
{ // Validate and process the form

  // Tests if the profile field is not empty and contains only whitespace
  if(!trim($_POST['content']))
  {
    $errors[] = 'Replies cannot be empty or contain only whitespace.';
  }
  
  // Tests if the profile is too long
  if (strlen($_POST['content']) > 10000)
  {
    $errors[] = 'Replies cannot be longer than 10000 characters.';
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
    $stmt = $db->prepare("INSERT INTO reply (user_id, thread_id, content) VALUES (?, ?, ?)");
    $result = $stmt->execute( [$_SESSION['uid'], $_POST['thread_id'], $_POST['content']]);
    
    if ($result)
    {
      header('Location: view_thread.php?id='.$_POST['thread_id']);
    }
    else
    {
      echo 'Something went wrong';
    }
  }
}
else
{ // Show message if the form has not been submitted
  echo 'Please submit the <a href="new_thread_form.php">form</a>.';
}
?>