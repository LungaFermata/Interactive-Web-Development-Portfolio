<?php
  require 'db_connect.php';

  if ($_SESSION['uid'])
  {
    header('Location: list_threads.php');
  }

?>
<!DOCTYPE html>
<html>
  <head>
    <title>Register</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="Account registration" />
    <!<link rel="stylesheet" type="text/css" href="placeholder.css" />
    <script>     
      // This function is used to validate the form
      // It is called when the form is submitted, and returns false if an error is found
      function validateForm() {
    
        // Create a variable to refer to the form
        var form = document.create_form;
        var vali_error = [];
        var dob = new Date(form.dob.value);
        curr_date.setFullYear(curr_date.getFullYear() - 14);


        // Tests if the username field is between 6 and 20 characters
        if (6 > form.uname.value.length || form.uname.value.length > 20) {
          vali_error.push('username must be between 6 and 20 characters.');
        }
        

        // Tests if the password field is 8 atleast characters
        if (form.pword.value.length < 8) {
          vali_error.push('password must be atleast 8 characters.');
        }


        // Tests if the password and password confirmation fields do not match
        if (form.pword.value != form.pword_conf.value) {
          vali_error.push('Password does not match confirmation.');
        }


        // Tests if the user has entered their dob
        if (form.dob.value == '') {
          vali_error.push('You must enter your date of birth'); 
        }


        // Tests if the date of birth is more than 14 years ago
        if (dob > curr_date) {
          vali_error.push('You must be at least 14 years old to register');
        }
        
        
        // Tests if the "I agree" checkbox is unchecked
          if (!form.agree.checked) {
          vali_error.push('You must agree to the terms and conditions.');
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
    <h3>Create Account</h3>
    <form name="create_form" method="post" action="register.php" onsubmit="return validateForm()">

      <fieldset><legend>User Credentials</legend>
        <p><input type="text" name="uname" placeholder="Username" title="Username" /></p>
        <p>
           <input type="password" name="pword" placeholder="Password" title="Password" />
           <input type="password" name="pword_conf" placeholder="Confirm password" title="Confirm password" />
        </p>
  
      </fieldset>
  
      <fieldset><legend>Other Details</legend>
        <p>
          <input type="rname" name="rname" placeholder="Real Name" title="Real Name" />
          <input type="date"  name="dob" title= "Date of Birth">
        </p>

        <label class="middle"><input type="checkbox" name="agree" /> I agree to all <a href="javascript: alert('Nobody reads this...')">terms and conditions</a>.</label>
        <br />
        <input type="submit" name="submit" value="Submit" class="middle" />
      </fieldset>
    </form>
	<p><a href="list_threads.php">Back to Threads</a></p>
  </body>
</html>