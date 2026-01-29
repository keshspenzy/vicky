<?php
session_start();
// session_unset($_SESSION['user_id']);
// session_unset($_SESSION['username']);
session_destroy();
session_unset();
header("Location:login.php");
?>