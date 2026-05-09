<?php
session_start();
session_destroy();
header('Location: /funeral-system/login.php');
exit;
?>