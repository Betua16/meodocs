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
    <form action="filtercoabydate.php" method="GET">
        <div class="row">
            <div class="col-md-5">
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

            <div class="col-md-2">
                <div class="form-group">
                    <label><i>(by Month)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>

                    &nbsp;
                    <a href="coa.php" type="submit" class="btn btn-danger">Clear</a>
                </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card-body">
    <form action="filtercoabysearchdata.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Enter data to Search</label>
                    <input type="text" name="searchdata" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by Visitors' Name)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>

                    &nbsp;&nbsp;&nbsp;
                    <a href="coa.php" type="submit" class="btn btn-danger">Clear</a>
                </div>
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
                    <th><center>Name</center></th>
                    <th><center>Entity Name</center></th>
                    <th><center>Date of Appearance</center></th>
                    <th><center>Purpose of Appearance</center></th>
                    <th><center>Date Issued</center></th>
                    <th><center>Remark/s</center></th>
                    <th><center>Action</center></th>
                </tr>
            </thead>
            <tbody>

                <?php
                    if (isset($_GET['from_date']) && isset($_GET['to_date']))
                     {
                        $from_date = $_GET['from_date'];
                        $to_date = $_GET['to_date'];

                        $filterbydate_query = "SELECT * FROM coa WHERE dateissued BETWEEN '$from_date' AND '$to_date'";
                        $filterbydate_result = mysqli_query($connection, $filterbydate_query);

                        if (mysqli_num_rows($filterbydate_result) > 0) 
                        {
                            foreach ($filterbydate_result as $row) 
                            {
                                ?>
                                    <tr>
                                        <td><?= $row['name']; ?></td>
                                        <td><?= $row['entityname']; ?></td>
                                        <td><?= $row['dateappeared']; ?></td>
                                        <td><?= $row['purposeofappearance']; ?></td>
                                        <td><?= $row['dateissued']; ?></td>
                                        <td><?= $row['remarks']; ?></td>
                                        <td>
                                            <a href="editcoa.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5">|</i></a>
                                            <a href="deletecoa.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-trash fs-5">|</i></a>
                                            <a href="certofappearance.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-print fs-5"></i></a> 
                                        </td>
                                    </tr>
                                <?php
                            }
                        }
                        else
                        {
                            ?>
                                <tr>
                                    <td colspan="8">No record found</td>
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



