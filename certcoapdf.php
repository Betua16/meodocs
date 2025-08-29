<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Certificate of Appearance</title>

	<style>
		p{
			font-family: Verdana, Geneveva, Tahoma, sans-serif, Arial, Times New Roman;
			text-align: center;
			margin-top: 80px;
		}
	</style>

</head>

<body>

		<?php 
          include ("includes/dbcon.php");
     
           $id = $_GET['id'];
           $query = "SELECT * FROM `coa` WHERE id = $id LIMIT 1";
           $result = mysqli_query($connection, $query);
           $row = mysqli_fetch_assoc($result);

           echo "<script type='text/javascript'>window.print();</script>";
      	?>


    <img src="img/bontoc_seal.jpg" style="position: absolute; width: 8%; top: 7.5%; left: 25%; opacity:100%">

    <img src="img/bagongpilipinas_seal.jpg" style="position: absolute; width: 10%; top: 6.5%; left: 67%; opacity:100%">

    <img src="img/bontoc_seal.jpg" style="position: absolute; width: 75%; top: 250px; left: 100px; opacity:10%">

	<p>Republic of the Philippines <br>Province of Southern Leyte <br><b>Municipality of BONTOC</b><br>-oOo-<br><br><i style="font-family: Lucida Handwriting; font-size: 16px;"><b>Office of the Municipal Engineer</b></i><br><br><br><b style="font-family: Times New Roman; font-size: 18px;">CERTIFICATE OF APPEARANCE</b></p><br><br>

	<p1 style="position: absolute; margin-left: 50px; margin-right: 50px; text-align: justify;"><b>TO WHOM IT MAY CONCERN:</b><br><br><br>
	
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;This is to certify that <b><?php echo $row['name']?></b> of the <b><?php echo $row['entityname']?></b> appeared in the Municipal Engineer’s Office on <b><?php echo $row['dateappeared']?></b> for the purpose of <b><?php echo $row['purposeofappearance']?></b>.<br><br>

	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;This certification is issued for whatever legal purpose it may serve.<br><br>
	
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Issued this <b><?php echo $row['dateissued']?></b> at Bontoc Municipal Hall, Poblacion, Bontoc, Southern Leyte.</p1><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

    <p2><b><center>ANTONINO B. MANCIO</center></b><center>Municipal Engineer</center></p2><br><br><br><br><br><br><br><br><br>


</body>
</html>