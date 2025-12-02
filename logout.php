<?php
include 'session.php';
session_destroy(); // Destroy all session data
header('Location: index.php');
exit;
?>
