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
                        <h1 class="h5 mb-0 text-gray-800"><b>PROGRAM OF WORKS SECTION</b></h1>
                    <a class="btn btn-dark" href="addpow.php"><i class="fa fa-fw fa-file-circle-plus"></i> | New Program of Works</a>
                    </div>     
        </div>
                    <!-- End of Main Content -->


 <!-- ################################################################################################################################ -->


<div class="card-body">
    <form action="filterpowbydate.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by Month)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>

                    &nbsp;
                    <a href="pow.php" type="submit" class="btn btn-danger">Clear</a>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card-body">
    <form action="filterpowbysearchdata.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Enter data to Search</label>
                    <input type="text" name="searchdata" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by Program's Title)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>

                    &nbsp;
                    <a href="pow.php" type="submit" class="btn btn-danger">Clear</a>
                </div>
            </div>
        </div>
    </form>
</div>            


<div class="card mt-4">
    <div class="card-body">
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
                    if (isset($_GET['searchdata']))
                     {
                        $barangayname = $_GET['searchdata'];
                        $titleofprogram = $_GET['searchdata'];
                        $requestedby = $_GET['searchdata'];

                        $filtersearchdata_query = "SELECT * FROM pow WHERE barangayname = '$barangayname' OR titleofprogram = '$titleofprogram' OR requestedby = '$requestedby'";
                        $filtersearchdata_result = mysqli_query($connection, $filtersearchdata_query);

                        if (mysqli_num_rows($filtersearchdata_result) > 0) 
                        {
                            foreach ($filtersearchdata_result as $row) 
                            {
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
                        else
                        {
                            ?>
                                <tr>
                                    <td colspan=11>No record found</td>
                                </tr>

                            <?php
                        }
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>



                    
<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>



