<?php
require 'db_connect.php';

// redirect the user if they are not an admin
If ($_SESSION['level'] !== 'admin')
{
  header('Location: list_threads.php');
}
$stmt = $db->prepare("SELECT el.log_date, el.event_type, el.ip_address, el.event_details, user.username AS username FROM event_log AS el LEFT JOIN user ON el.user_id = user.user_id ORDER BY el.log_date DESC");
$stmt->execute();
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
  <head>
    <title>View Logs</title>
    <meta name="author" content="Isaac Davies" />
    <meta name="description" content="Log Viewing" />
    <!-- <link rel="stylesheet" type="text/css" href="placeholder.css" /> -->
    
  </head>
    <h2>Event Logs</h2>
    
    <table align="left" width="60%" cellpadding="2" cellspacing="0" border="1">
    <tr><td><h3>Date</h3></td><td><h3>Event Type</h3></td><td><h3>Username & IP Address</h3></td><td><h3>Event Details</h3></td></tr>
    <?php
    foreach ($logs as $log)
    {
      echo '<tr><td>'.$log['log_date'].'</td><td>'.$log['event_type'].'</td><td>'.$log['username'].' ('.$log['ip_address'].')</td><td>'.$log['event_details'].'</td></tr>';
    }
    
    ?>
    </table>
  </body>
</html>