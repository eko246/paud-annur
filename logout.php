<?php
// Path: logout.php (di root)
session_start();
$_SESSION = array();
session_destroy();
header("Location: login.php"); // Redirect ke file sesama root
exit;
?>