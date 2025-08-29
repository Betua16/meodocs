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
                        <h1 class="h5 mb-0 text-gray-800"><b>ACCOUNTS SECTION</b></h1>
                        <a class="btn btn-dark" href="addacc.php"><i class="fa fa-fw fa-pen"></i> | Add New Account</a>

                    </div>


<!-- ################################################################################################################################ -->

<div class="card-body">
    <form action="filteraccounts.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Enter data to Search</label>
                    <input type="text" name="searchdata" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by Accounts' Name)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>

                    &nbsp;&nbsp;&nbsp;
                    <a href="accounts.php" type="submit" class="btn btn-danger">Clear</a>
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
                    <th><center>Firstname</center></th>
                    <th><center>Middle Name</center></th>
                    <th><center>Lastname</center></th>
                    <th><center>Job Specification</center></th>
                    <th><center>Username</center></th>
                    <th><center>Password</center></th>
                    <th><center>Action</center></th>
                </tr>
            </thead>
            <tbody>

                 <?php
                    if (isset($_GET['searchdata']))
                     {
                        $firstname = $_GET['searchdata'];

                        $filtersearchdata_query = "SELECT * FROM accounts WHERE firstname = '$firstname'";
                        $filtersearchdata_result = mysqli_query($connection, $filtersearchdata_query);

                        if (mysqli_num_rows($filtersearchdata_result) > 0) 
                        {
                            foreach ($filtersearchdata_result as $row) 
                            {
                                ?>
                                    <tr>
                                        <td hidden><center><?php echo $row['id']; ?></center></td>
                                        <td><center><?php echo $row['firstname']; ?></center></td>
                                        <td><center><?php echo $row['middlename']; ?></center></td>
                                        <td><center><?php echo $row['lastname']; ?></center></td>
                                        <td><center><?php echo $row['jobspecification']; ?></center></td>
                                        <td><center><?php echo $row['username']; ?></center></td>
                                        <td><center><?php echo $row['password']; ?></center></td>
                                        <td>
                                            <a href="editacc.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5">|</i></a>
                                            <a href="deleteacc.php?id=<?php echo $row['id'] ?>" class="link-dark"><i class="fa-solid fa-trash fs-5"></i></a>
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

