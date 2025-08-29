<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');


                if(isset($_POST['submit'])){
                    $firstname = $_POST['firstname'];
                    $middlename = $_POST['middlename'];
                    $lastname = $_POST['lastname'];
                    $jobspecification = $_POST['jobspecification'];
                    $username = $_POST['username'];
                    $password = $_POST['password'];

                      $query = "INSERT INTO `accounts`(`id`, `firstname`, `middlename`, `lastname`, `jobspecification`, `username`, `password`) VALUES (NULL, '$firstname', '$middlename', '$lastname', '$jobspecification', '$username', '$password')";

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
                        <h1 class="h5 mb-0 text-gray-800"><b>ADD NEW ACCOUNTS SECTION</b></h1>
                    </div>

<!-- ################################################################################################################################ -->
<!-- ADDING OF ACCOUNTS FORM --> 

                <div class="container py-3">
                    <div class="mx-auto border shadow p-4" style="width: 800px">
                            <p class="text-muted"><center>Complete the form below to add a new user</center></p>

                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <div class="col">
                                            <label class="form-label">First Name:</label>
                                            <input type="text" class="form-control" name="firstname" placeholder="Enter firstname" required>
                                        </div>

                                        <div class="col">
                                            <label class="form-label">Middle Name:</label>
                                            <input type="text" class="form-control" name="middlename" placeholder="Enter middlename" required>
                                        </div>

                                        <div class="col">
                                            <label class="form-label">Last Name:</label>
                                            <input type="text" class="form-control" name="lastname" placeholder="Enter lastname" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Job Specification:</label>
                                            <input type="text" class="form-control" name="jobspecification" placeholder="Enter job specification" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Username:</label>
                                            <input type="text" class="form-control" name="username" placeholder="Enter username" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Password:</label>
                                            <input type="text" class="form-control" name="password" placeholder="Enter password" required>
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Save</button>
                                            <a class="btn btn-secondary btn-block" href="accounts.php">Back</a>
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

