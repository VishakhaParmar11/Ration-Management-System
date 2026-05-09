<?php 
session_start();

unset($_SESSION['branch_username']);
unset($_SESSION['branch_title']);
unset($_SESSION['branch_id']);

 echo "<script>window.location.href='login.php';</script>";


 ?>