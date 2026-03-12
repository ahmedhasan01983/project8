<?php 

session_start();
session_destroy(); //session remove
header("location:index.php"); //redirect
?>