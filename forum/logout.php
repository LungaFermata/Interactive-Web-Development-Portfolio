<?php
require 'db_connect.php';
$e_type = 'Logout';
$log = $db->prepare("INSERT INTO event_log (event_type, ip_address, user_id) VALUES (?, ?, ?)");
$log->execute( [ $e_type, $_SERVER['REMOTE_ADDR'], $_SESSION['uid']]);
session_destroy();
setcookie(session_name(), '', 1);
header('Location: list_threads.php');
?>