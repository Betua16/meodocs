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
                        <h1 class="h5 mb-0 text-gray-800"><b>EDIT APPEARANCE INFORMATION SECTION</b></h1>
                    </div>
<!-- ################################################################################################################################ -->
<!-- ADDING OF ACCOUNTS FORM --> 

                <div class="container py-3">
                    <div class="mx-auto border shadow p-4" style="width: 800px">
                            <p class="text-muted"><center>Click update after changing any information</center></p>

                            <?php
                                $id = $_GET['id'];
                                $query = "SELECT * FROM `coa` WHERE id = $id LIMIT 1";
                                $result = mysqli_query($connection, $query);
                                $row = mysqli_fetch_assoc($result);
                            ?>

                            <div class="container d-flex justify-content-center">
                                <form action="" method="post" style="width:50vw; min-width: 300px;">
                                    <div class="row">

                                        <input type="hidden" name="update_id" id="update_id">

                                        <div>
                                            <label class="form-label">Name:</label>
                                            <input type="text" class="form-control" name="name" placeholder="Enter name" value = "<?php echo $row['name'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Entity Name:</label>
                                            <input type="text" class="form-control" name="entityname" placeholder="Enter entityname" value = "<?php echo $row['entityname'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Date Appeared:</label>
                                            <input type="date" class="form-control" name="dateappeared" placeholder="Enter date appeared" value = "<?php echo $row['dateappeared'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Purpose of Appearance:</label>
                                            <input type="text" class="form-control" name="purposeofappearance" placeholder="Enter Purpose of Appearance" value = "<?php echo $row['purposeofappearance'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Date Issued:</label>
                                            <input type="date" class="form-control" name="dateissued" placeholder="Enter date issued" value = "<?php echo $row['dateissued'] ?>">
                                        </div>

                                        <div>
                                            <label class="form-label">Remark/s:</label>
                                            <input type="text" class="form-control" name="remarks" placeholder="Enter remarks" value = "<?php echo $row['remarks'] ?>">
                                        </div>

                                        <div>
                                            <br>
                                            <button type="submit" class="btn btn-success btn-block" name="submit">Update</button>
                                            <a class="btn btn-secondary btn-block" href="coa.php">Cancel</a>
                                        </div>

                                    </div>

                                    <?php
                                        if(isset($_POST['submit'])){
                                            $name = $_POST['name'];
                                            $entityname = $_POST['entityname'];
                                            $dateappeared = $_POST['dateappeared'];
                                            $purposeofappearance = $_POST['purposeofappearance'];
                                            $dateissued = $_POST['dateissued'];
                                            $remarks = $_POST['remarks'];


                                              $query = "UPDATE `coa` SET name = '$name', entityname = '$entityname', dateappeared = '$dateappeared', purposeofappearance = '$purposeofappearance', dateissued = '$dateissued', remarks = '$remarks' WHERE id = '$id'";

                                                $result = mysqli_query($connection, $query);

                                                echo "<meta http-equiv='refresh' content='0; url=coa.php'>";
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