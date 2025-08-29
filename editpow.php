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
                        <h1 class="h5 mb-0 text-gray-800"><b>EDIT PROGRAM OF WORK INFORMATION SECTION</b></h1>
                    </div>

<!-- ################################################################################################################################ -->
<!-- ADDING OF ACCOUNTS FORM --> 

                <div class="container py-3">
                    <div class="mx-auto border shadow p-4" style="width: 800px">
                            <p class="text-muted"><center>Click update after changing any information</center></p>

                            <?php
                                $id = $_GET['id'];
                                $query = "SELECT * FROM `pow` WHERE id = $id LIMIT 1";
                                $result = mysqli_query($connection, $query);
                                $row = mysqli_fetch_assoc($result);
                            ?>

                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <input type="hidden" name="update_id" id="update_id">

                                        <div>
                                            <label class="form-label">Date Visited:</label>
                                            <input type="date" class="form-control" name="datevisited" placeholder="Enter date visited" value = "<?php echo $row['datevisited'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Barangay Name:</label>
                                            <input type="text" class="form-control" name="barangayname" placeholder="Enter barangay name" value = "<?php echo $row['barangayname'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Title of the Program:</label>
                                            <input type="text" class="form-control" name="titleofprogram" placeholder="Enter title of program" value = "<?php echo $row['titleofprogram'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Budget:</label>
                                            <input type="text" class="form-control" name="budget" placeholder="Enter budget" value = "<?php echo $row['budget'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Requested by:</label>
                                            <input type="text" class="form-control" name="requestedby" placeholder="Enter requestor's name" value = "<?php echo $row['requestedby'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">POW:</label>
                                            <input type="text" class="form-control" name="pow" placeholder="Enter pow" value = "<?php echo $row['pow'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">DED:</label>
                                            <input type="text" class="form-control" name="ded" placeholder="Enter ded" value = "<?php echo $row['ded'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Date Claimed:</label>
                                            <input type="date" class="form-control" name="dateclaimed" placeholder="Enter date claimed" value = "<?php echo $row['dateclaimed'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Claimed by:</label>
                                            <input type="text" class="form-control" name="claimedby" placeholder="Enter claimant's name" value = "<?php echo $row['claimedby'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Status:</label>
                                            <input type="text" class="form-control" name="status" placeholder="Enter status" value = "<?php echo $row['status'] ?>">
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Update</button>
                                            <a class="btn btn-secondary btn-block" href="pow.php">Cancel</a>
                                        </div>

                                    </div>

                                        <?php
                                            if(isset($_POST['submit'])){
                                                $datevisited = $_POST['datevisited'];
                                                $barangayname = $_POST['barangayname'];
                                                $titleofprogram = $_POST['titleofprogram'];
                                                $budget = $_POST['budget'];
                                                $requestedby = $_POST['requestedby'];
                                                $pow = $_POST['pow'];
                                                $ded = $_POST['ded'];
                                                $dateclaimed = $_POST['dateclaimed'];
                                                $claimedby = $_POST['claimedby'];
                                                $status = $_POST['status'];

                                                  $query = "UPDATE `pow` SET datevisited = '$datevisited', barangayname = '$barangayname', titleofprogram = '$titleofprogram', budget = '$budget', requestedby = '$requestedby', pow = '$pow', ded = '$ded', dateclaimed = '$dateclaimed', claimedby = '$claimedby', status = '$status' WHERE id = '$id'";

                                                    $result = mysqli_query($connection, $query);

                                                    }
                                        ?>
                                    </div>
                                </form>
                            </div>
                        </br>
                </div>

<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>

