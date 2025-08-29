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
                        <h1 class="h5 mb-0 text-gray-800"><b>CERTIFICATE OF ANNUAL INSPECTION SECTION</b></h1>
                        <a class="btn btn-dark"  href="addcai.php"><i class="fa fa-fw fa-hard-hat"></i> | New Annual Inspection</a>

                    </div>

          

<!-- ################################################################################################################################ -->

<div class="card-body">
    <form action="filtercaibydate.php" method="GET">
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
                    
                    &nbsp;&nbsp;&nbsp;
                    <a href="cai.php" type="submit" class="btn btn-danger">Clear</a>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card-body">
    <form action="filtercaibysearchdata.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Enter data to Search</label>
                    <input type="text" name="searchdata" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by Business Name)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>

                    &nbsp;&nbsp;&nbsp;
                    <a href="cai.php" type="submit" class="btn btn-danger">Clear</a>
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
                    <th><center>Business Name</center></th>
                    <th><center>Name of Owner</center></th>
                    <th><center>Address</center></th>
                    <th><center>OR Number</center></th>
                    <th><center>OR Date</center></th>
                    <th><center>Date Released</center></th>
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

                        $filterbydate_query = "SELECT * FROM cai WHERE datereleased BETWEEN '$from_date' AND '$to_date'";
                        $filterbydate_result = mysqli_query($connection, $filterbydate_query);

                        if (mysqli_num_rows($filterbydate_result) > 0) 
                        {
                            foreach ($filterbydate_result as $row) 
                            {
                                ?>
                                    <tr>
                                        <td><?= $row['businessname']; ?></td>
                                        <td><?= $row['ownername']; ?></td>
                                        <td><?= $row['address']; ?></td>
                                        <td><?= $row['ornumber']; ?></td>
                                        <td><?= $row['ordate']; ?></td>
                                        <td><?= $row['datereleased']; ?></td>
                                        <td><?= $row['remarks']; ?></td>
                                        <td>
                                            <a href="editcai.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5">|</i></a>
                                            <a href="deletecai.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-trash fs-5">|</i></a>
                                            <a href="certofannualinspection.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-print fs-5"></i></a> 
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