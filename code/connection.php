<?php 
error_reporting(0);
session_start();
$con=mysqli_connect("localhost","root","","ration_db");
$conn=mysqli_connect("localhost","root","","ration_db");
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ration_db";

// Create database connection
$con = new mysqli($host, $user, $pass, $dbname);
$conn = new mysqli($host, $user, $pass, $dbname);
if ($con) {
	// code...
//echo "<script>alert('connected....');</script>";

}
 ?>