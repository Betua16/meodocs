<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');

	$id = $_GET['id'];

	$query = "DELETE FROM `pow` WHERE id = $id";

	$result = mysqli_query($connection, $query);

	if ($result) {

	}
	else{
		echo "Failed: " . mysqli_error($connection);
	}
 ?>

  <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class = "box1">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800"><b>PROGRAM OF WORK SECTION</b></h1>
                        <a class="btn btn-dark" href="addacc.php"><i class="fa fa-fw fa-pen"></i> | Add New POW</a>

                    </div>


<!-- ################################################################################################################################ -->
<!-- DATA DISPLAY IN TABLE -->   

<?php
    if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];

        echo '<div class="alert-warning alert-dismmissable fade show" role="alert">
        '.$msg.'
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-lable="Close"></button>
        </div>';
    }
?>
<div class="container">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th hidden><center>ID</center></th>
                <th><center>Date Visited</center></th>
                <th><center>Barangay Name</center></th>
                <th><center>Title of the Program</center></th>
                <th><center>Budget</center></th>
                <th><center>Requested by</center></th>
                <th><center>POW</center></th>
                <th><center>DED</center></th>
                <th><center>Date Claimed</center></th>
                <th><center>Claimed by</center></th>
                <th><center>Status</center></th>
                <th><center>Action</center></th>
            </tr>
        </thead>
    <tbody>

        <?php 

            $query = "select * from pow ORDER BY id DESC";

            $result = mysqli_query($connection, $query);

            if(!$result){
                die("query failed!".mysqli_error());
            }

            else{
                while($row = mysqli_fetch_assoc($result)){
                    ?>


                <tr>
                    <td hidden><center><?php echo $row['id']; ?></center></td>
                    <td><center><?php echo $row['datevisited']; ?></center></td>
                    <td><center><?php echo $row['barangayname']; ?></center></td>
                    <td><center><?php echo $row['titleofprogram']; ?></center></td>
                    <td><center><?php echo $row['budget']; ?></center></td>
                    <td><center><?php echo $row['requestedby']; ?></center></td>
                    <td><center><?php echo $row['pow']; ?></center></td>
                    <td><center><?php echo $row['ded']; ?></center></td>
                    <td><center><?php echo $row['dateclaimed']; ?></center></td>
                    <td><center><?php echo $row['claimedby']; ?></center></td>
                    <td><center><?php echo $row['status']; ?></center></td>
                    <td>
                        <a href="editpow.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5 me-3"></i></a>
                        <a href="deletepow.php?id=<?php echo $row['id'] ?>" class="link-dark"><i class="fa-solid fa-trash fs-5"></i></a>
                    </td>
                </tr> 
                    <?php
                }
            }
        ?>
    </tbody>
</table>

</div>



<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>
