<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');


                 if(isset($_POST['submit'])){
                $businessname = $_POST['businessname'];
                $ownername = $_POST['ownername'];
                $address = $_POST['address'];
                $ornumber = $_POST['ornumber'];
                $ordate = $_POST['ordate'];
                $datereleased = $_POST['datereleased'];
                $remarks = $_POST['remarks'];

                  $query = "INSERT INTO `cai`(`id`, `businessname`, `ownername`, `address`, `ornumber`, `ordate`, `datereleased`, `remarks`) VALUES (NULL, '$businessname', '$ownername', '$address', '$ornumber', '$ordate', '$datereleased', '$remarks')";

                    $result = mysqli_query($connection, $query);

                        if ($result) {
                            
                        }

                        else {
                            echo "Failed:  " .mysqli_error($connection);
                        }
                    }
?>

  <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class = "box1">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800"><b>ADD NEW ANNUAL INSPECTION SECTION</b></h1>
                    </div>

<!-- ################################################################################################################################ -->
<!-- ADDING OF ACCOUNTS FORM --> 

                <div class="container py-3">
                    <div class="mx-auto border shadow p-4" style="width: 800px">
                            <p class="text-muted"><center>Complete the form below to add a new annual inspection</center></p>

                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <div>
                                            <label class="form-label">Business Name:</label>
                                            <input type="text" class="form-control" name="businessname" placeholder="Enter business name" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Name of Owner:</label>
                                            <input type="text" class="form-control" name="ownername" placeholder="Enter owner name" required>
                                        </div>

                                        <di>
                                            <label class="form-label">Address:</label>
                                            <input type="text" class="form-control" name="address" placeholder="Enter address" required>
                                        </div>

                                        <div>
                                            <label class="form-label">OR Number:</label>
                                            <input type="text" class="form-control" name="ornumber" placeholder="Enter or number" required>
                                        </div>

                                        <div>
                                            <label class="form-label">OR Date:</label>
                                            <input type="date" class="form-control" name="ordate" placeholder="Enter or date" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Date Released:</label>
                                            <input type="date" class="form-control" name="datereleased" placeholder="Enter date released" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Remarks:</label>
                                            <input type="text" class="form-control" name="remarks" placeholder="Enter remarks" required>
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Save</button>
                                            <a class="btn btn-secondary btn-block" href="cai.php">Back</a>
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

