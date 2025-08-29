<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Certificate of Annual Inspection</title>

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
           $query = "SELECT * FROM `cai` WHERE id = $id LIMIT 1";
           $result = mysqli_query($connection, $query);
           $row = mysqli_fetch_assoc($result);

           echo "<script type='text/javascript'>window.print();</script>";
      	?>


    <img src="img/bontoc_seal.jpg" style="position: absolute; width: 8%; top: 7.5%; left: 25%; opacity:100%">

    <img src="img/bagongpilipinas_seal.jpg" style="position: absolute; width: 10%; top: 6.5%; left: 67%; opacity:100%">

    <img src="img/bontoc_seal.jpg" style="position: absolute; width: 75%; top: 250px; left: 100px; opacity:10%">

	<p>Republic of the Philippines <br>Province of Southern Leyte <br><b>Municipality of BONTOC</b><br>-oOo-<br><br><i style="font-family: Lucida Handwriting; font-size: 16px;"><b>Office of the Municipal Engineer/Building Official</b></i><br><br><br><b style="font-family: Times New Roman; font-size: 18px;">CERTIFICATE OF ANNUAL INSPECTION</b></p><br><br>

	<p1 style="position: absolute; margin-left: 50px; margin-right: 50px; text-align: justify;"><b>TO WHOM IT MAY CONCERN:</b><br><br><br>
	
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>THIS IS TO CERTIFY</b> that as per ocular inspection of the structure <b><?php echo $row['businessname']?></b> owned by <b><?php echo $row['ownername']?></b> located at Brgy. <b><?php echo $row['address']?></b>, Bontoc, Southern Leyte, where his/her business occupied is structurally safe for occupancy & business purposes.<br><br>

	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;This certification is being issued in the connection with his/her business permit application.<br><br>
	
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Done this <b><?php echo $row['datereleased']?></b> at Bontoc, Southern Leyte.</p1><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

    <p2><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ANTONINO B. MANCIO</b><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Municipal Engineer</p2><br><br><br><br><br><br><br><br><br>


	<p3 style="position: absolute; margin-left: 50px; margin-right: 50px; text-align: justify;"><i><b>Paid under </b></i> <br>
	<b>O.R. No.: <?php echo $row['ornumber']?> </b> <br>
	<b>Date Paid: <?php echo $row['ordate']?> </b> <br>
	<b>Amount Paid: P 200.00  </b><br>
	<b>DST Amount: P 30.00  <p3></b><br>

</body>
</html>