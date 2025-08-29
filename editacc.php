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
                        <h1 class="h5 mb-0 text-gray-800"><b>EDIT ACCOUNTS INFORMATION SECTION</b></h1>
                    </div>

<!-- ################################################################################################################################ -->
<!-- ADDING OF ACCOUNTS FORM --> 

                <div class="container py-3">
                    <div class="mx-auto border shadow p-4" style="width: 800px">
                            <p class="text-muted"><center>Click update after changing any information</center></p>

                            <?php
                                $id = $_GET['id'];
                                $query = "SELECT * FROM `accounts` WHERE id = $id LIMIT 1";
                                $result = mysqli_query($connection, $query);
                                $row = mysqli_fetch_assoc($result);
                            ?>

                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <input type="hidden" name="update_id" id="update_id">

                                        <div class="col">
                                            <label class="form-label">First Name:</label>
                                            <input type="text" class="form-control" name="firstname" placeholder="Enter firstname" value = "<?php echo $row['firstname'] ?>">
                                        </div>

                                        <div class="col">
                                            <label class="form-label">Middle Name:</label>
                                            <input type="text" class="form-control" name="middlename" placeholder="Enter middlename" value = "<?php echo $row['middlename'] ?>">
                                        </div>

                                        <div class="col">
                                            <label class="form-label">Last Name:</label>
                                            <input type="text" class="form-control" name="lastname" placeholder="Enter lastname" value = "<?php echo $row['lastname'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Job Specification:</label>
                                            <input type="text" class="form-control" name="jobspecification" placeholder="Enter job specification" value = "<?php echo $row['jobspecification'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Username:</label>
                                            <input type="text" class="form-control" name="username" placeholder="Enter username" value = "<?php echo $row['username'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Password:</label>
                                            <input type="text" class="form-control" name="password" placeholder="Enter password" value = "<?php echo $row['password'] ?>">
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Update</button>
                                            <a class="btn btn-secondary btn-block" href="accounts.php">Cancel</a>
                                        </div>

                                    </div>

                                    <?php
                                        if(isset($_POST['submit'])){
                                            $firstname = $_POST['firstname'];
                                            $middlename = $_POST['middlename'];
                                            $lastname = $_POST['lastname'];
                                            $jobspecification = $_POST['jobspecification'];
                                            $username = $_POST['username'];
                                            $password = $_POST['password'];

                                              $query = "UPDATE `accounts` SET firstname = '$firstname', middlename = '$middlename', lastname = '$lastname', jobspecification = '$jobspecification', username = '$username', password = '$password' WHERE id = '$id'";

                                                $result = mysqli_query($connection, $query);
                                        }    

                                     ?>
                                </form>
                            </div>
                        </br>
                    </div>
                </div>

<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>

