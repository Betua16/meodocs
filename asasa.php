<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');
?>

  <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class = "box1">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800"><b>CERTIFICATE OF APPEARANCE SECTION</b></h1>
                    <a class="btn btn-dark" href="addcoa.php"><i class="fa fa-fw fa-calendar"></i> | New Appearance</a>
                    </div>

                 


                </div>
            <!-- End of Main Content -->

 <!-- ################################################################################################################################ -->
    <div class="card-body">
        <div class="row">
            <div class="col-md-7">
                <form action="" method="GET">
                    <div class="input-group mb-3">
                        <input type="text"  required class="form-control" name="search" value="<?php if (isset($_GET['search'])) {echo $_GET['search'];} ?>" placeholder="Enter data to search here...">
                        <button type="submit" class="btn btn-primary"> Search</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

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

            $query = "select * from coa   ORDER BY id DESC";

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
                        <a href="editcoa.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5">|</i></a>
                        <a href="deletecoa.php?id=<?php echo $row['id'] ?>" class="link-dark"><i class="fa-solid fa-trash fs-5">|</i></a> 
                        <a href="printcoa.php?id=<?php echo $row['id'] ?>" class="link-dark"><i class="fa-solid fa-print fs-5"></i></a> 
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



