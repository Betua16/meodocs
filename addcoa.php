<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');


                if(isset($_POST['submit'])){
                $name = $_POST['name'];
                $entityname = $_POST['entityname'];
                $dateappeared = $_POST['dateappeared'];
                $purposeofappearance = $_POST['purposeofappearance'];
                $dateissued = $_POST['dateissued'];
                $remarks = $_POST['remarks'];

                  $query = "INSERT INTO `coa`(`id`, `name`, `entityname`, `dateappeared`, `purposeofappearance`, `dateissued`, `remarks`) VALUES (NULL, '$name', '$entityname', '$dateappeared', '$purposeofappearance', '$dateissued', '$remarks')";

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
                            <p class="text-muted"><center>Complete the form below to add a new appearance</center></p>
                            
                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <div>
                                            <label class="form-label">Name:</label>
                                            <input type="text" class="form-control" name="name" placeholder="Enter name" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Entity Name:</label>
                                            <input type="text" class="form-control" name="entityname" placeholder="Enter entity name" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Date Appeared:</label>
                                            <input type="date" class="form-control" name="dateappeared" placeholder="Enter date of dateappeared" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Purpose of Appearance:</label>
                                            <input type="text" class="form-control" name="purposeofappearance" placeholder="Enter purpose of appearance" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Date Issued:</label>
                                            <input type="date" class="form-control" name="dateissued" placeholder="Enter date issued" required>
                                        </div>

                                        <div>
                                            <label class="form-label">Remark/s:</label>
                                            <input type="text" class="form-control" name="remarks" placeholder="Enter remarks" required>
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Save</button>
                                            <a class="btn btn-secondary btn-block" href="coa.php">Back</a>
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

