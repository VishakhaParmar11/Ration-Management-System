<?php
		$con=mysqli_connect("localhost","root","")or die("Database server not found");
		$db=mysqli_select_db($con,"ration_db")or die("database not found");
		$item_id=$_GET['item_id'];
		$sql="DELETE FROM `tbl_branch_ration_item` WHERE `tbl_branch_ration_item`.`item_id` = $item_id;";
		$qry=mysqli_query($con,$sql)or die("Query Error");
		if ($qry) 
		{
			echo "<script>alert('record delete successfully');</script>";
			header('location:manage_ration_item.php');
		}
		else 
		{
			echo "<script>alert('record not delete successfully');</script>";
		}
?>