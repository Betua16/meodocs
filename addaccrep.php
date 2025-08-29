<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');


            if(isset($_POST['submit'])){
                $datevisited = $_POST['datevisited'];
                $barangayname = $_POST['barangayname'];
                $titleofprogram = $_POST['titleofprogram'];
                $budget = $_POST['budget'];
                $requestedby = $_POST['requestedby'];
                $claimedby = $_POST['claimedby'];
                $dateclaimed = $_POST['dateclaimed'];
                $status = $_POST['status'];

                  $query = "INSERT INTO `accrep` (`id`, `datevisited`, `barangayname`, `titleofprogram`, `budget`, `requestedby`, `claimedby`, `dateclaimed`, `status`) VALUES (NULL, '$datevisited', '$barangayname', '$titleofprogram', '$budget', '$requestedby', '$claimedby', '$dateclaimed', '$status')";

                    $result = mysqli_query($connection, $query);
                    
                    } 
?>

  <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class = "box1">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800"><b>ADD NEW ACCOMPLISHMENT REPORT SECTION</b></h1>
                    </div>

<!-- ################################################################################################################################ -->
<!-- ADDING OF ACOMPLISHMENT REPORT FORM --> 

                <div class="container py-3">
                    <div class="mx-auto border shadow p-4" style="width: 800px">
                            <p class="text-muted"><center>Complete the form below to add a new accomplishment report</center></p>

                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <div>
                                            <label class="form-label">Date Visited:</label>
                                            <input type="date" class="form-control" name="datevisited" placeholder="Enter date visited" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Barangay Name:</label>
                                            <input type="text" class="form-control" name="barangayname" placeholder="Enter barangay name" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Title of the Program:</label>
                                            <input type="text" class="form-control" name="titleofprogram" placeholder="Enter title of program" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Budget:</label>
                                            <input type="text" class="form-control" name="budget" placeholder="Enter budget " required>
                                        </div>

                                        <div>
                                            <label class="form-label">Requested by:</label>
                                            <input type="text" class="form-control" name="requestedby" placeholder="Enter requested by" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Claimed by:</label>
                                            <input type="text" class="form-control" name="claimedby" placeholder="Enter claimant's name" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Date Claimed:</label>
                                            <input type="date" class="form-control" name="dateclaimed" placeholder="Enter date claimed" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Status:</label>
                                            <input type="text" class="form-control" name="status" placeholder="Enter status" required>
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Save</button>
                                            <a class="btn btn-secondary btn-block" href="accrep.php">Back</a>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </br>
                    </div>
                </div>

<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>

