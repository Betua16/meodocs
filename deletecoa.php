<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');

	$id = $_GET['id'];

	$query = "DELETE FROM `coa` WHERE id = $id";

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
                        <h1 class="h5 mb-0 text-gray-800"><b>APPEARANCE SECTION</b></h1>
                        <a class="btn btn-dark" href="addcoa.php"><i class="fa fa-fw fa-pen"></i> | Add New Appearance</a>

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
                <th><center>Name</center></th>
                <th><center>Entity Name</center></th>
                <th><center>Date Appeared</center></th>
                <th><center>Purpose of Appearance</center></th>
                <th><center>Date Issued</center></th>
                <th><center>Remark/s</center></th>
                <th><center>Action</center></th>
            </tr>
        </thead>
    <tbody>

        <?php 

            $query = "select * from coa ORDER BY id DESC";

            $result = mysqli_query($connection, $query);

            if(!$result){
                die("query failed!".mysqli_error());
            }

            else{
                while($row = mysqli_fetch_assoc($result)){
                    ?>


                <tr>
                    <td hidden><center><?php echo $row['id']; ?></center></td>
                    <td><center><?php echo $row['name']; ?></center></td>
                    <td><center><?php echo $row['entityname']; ?></center></td>
                    <td><center><?php echo $row['dateappeared']; ?></center></td>
                    <td><center><?php echo $row['purposeofappearance']; ?></center></td>
                    <td><center><?php echo $row['dateissued']; ?></center></td>
                    <td><center><?php echo $row['remarks']; ?></center></td>
                    <td>
                        <a href="editcoa.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5 me-3"></i></a>
                        <a href="deletecoa.php?id=<?php echo $row['id'] ?>" class="link-dark"><i class="fa-solid fa-trash fs-5"></i></a>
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
