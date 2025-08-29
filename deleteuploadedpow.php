<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');

	$filename = $_GET['filename'];

	$query = "DELETE FROM `uploadfile` WHERE filename = $filename";

	$result = mysqli_query($connection, $query);

	if ($result) {

	}
	else{
		echo "Failed: " . mysqli_error($connection);
	}
 ?>


<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>
