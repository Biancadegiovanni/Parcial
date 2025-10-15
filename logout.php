<?php
session_start(); 

session_destroy(); // Destruyo la sesión
header("Location: login.php"); // Redirijo al login
exit(); 

?>
