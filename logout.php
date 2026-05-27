<?php session_start();
session_unset();
header('Location: signin_process.php');
      exit();
?>