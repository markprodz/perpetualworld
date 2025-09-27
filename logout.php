<?php
// clear all the session variables and redirect to index
session_start();
if(isset($_SESSION['url'])) 
$url = $_SESSION['url'];
else 
$url = "home.php";
session_unset();
session_write_close();
header("Location: $url");
die;