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
                        <h1 class="h5 mb-0 text-gray-800"><b>EDIT ANNUAL INSPECTION SECTION</b></h1>
                    </div>


<!-- ################################################################################################################################ -->
<!-- ADDING OF ACCOUNTS FORM --> 

                <div class="container py-3">
                    <div class="mx-auto border shadow p-4" style="width: 800px">
                            <p class="text-muted"><center>Complete the form below to add a new annual inspection</center></p>

                            <?php
                                $id = $_GET['id'];
                                $query = "SELECT * FROM `cai` WHERE id = $id LIMIT 1";
                                $result = mysqli_query($connection, $query);
                                $row = mysqli_fetch_assoc($result);
                            ?>

                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <div>
                                            <label class="form-label">Business Name:</label>
                                            <input type="text" class="form-control" name="businessname" placeholder="Enter business name" value="<?php echo $row['businessname']?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Name of Owner:</label>
                                            <input type="text" class="form-control" name="ownername" placeholder="Enter owner name" value="<?php echo $row['ownername'] ?>">
                                        </div>

                                        <di>
                                            <label class="form-label">Address:</label>
                                            <input type="text" class="form-control" name="address" placeholder="Enter address" value="<?php echo $row['address'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">OR Number:</label>
                                            <input type="text" class="form-control" name="ornumber" placeholder="Enter or number" value="<?php echo $row['ornumber'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">OR Date:</label>
                                            <input type="date" class="form-control" name="ordate" placeholder="Enter or date" value="<?php echo $row['ordate'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Date Released:</label>
                                            <input type="date" class="form-control" name="datereleased" placeholder="Enter date released" value="<?php echo $row['datereleased'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Remarks:</label>
                                            <input type="text" class="form-control" name="remarks" placeholder="Enter remarks" value="<?php echo $row['remarks'] ?>">
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Save</button>
                                            <a class="btn btn-secondary btn-block" href="cai.php">Back</a>
                                        </div>

                                    </div>
                                    <?php
                                        if(isset($_POST['submit'])){
                                            $businessname = $_POST['businessname'];
                                            $ownername = $_POST['ownername'];
                                            $address = $_POST['address'];
                                            $ornumber = $_POST['ornumber'];
                                            $ordate = $_POST['ordate'];
                                            $datereleased = $_POST['datereleased'];
                                            $remarks = $_POST['remarks'];


                                              $query = "UPDATE `cai` SET businessname = '$businessname', ownername = '$ownername', address = '$address', ornumber = '$ornumber', ordate = '$ordate', datereleased = '$datereleased', remarks = '$remarks' WHERE id = '$id'";

                                                $result = mysqli_query($connection, $query);

                                                echo "<meta http-equiv='refresh' content='0; url=cai.php'>";
                                                }
                                    ?> 
                                </form>
                            </div>
                        </br>
                    </di>
                </div>

<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>

