<?php 
include ('includes/header.php');
include ('includes/navbar.php');
include ('includes/dbcon.php');



                if(isset($_POST['submit'])){
                    $nameofowner = $_POST['nameofowner'];
                    $birthday = $_POST['birthday'];

                      $query = "INSERT INTO `business_owners` (`id`, `nameofowner`, `birthday`) VALUES (NULL, '$nameofowner', '$birthday')";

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
                        <h1 class="h5 mb-0 text-gray-800"><b>BUSINESS OWNER'S SECTION</b></h1>

                    </div>


<!-- ################################################################################################################################ -->
 <div class="container py-3">
     <div class="mx-auto border shadow p-4" style="width: 400px">
        <h2 class="text-center mb-4">Register Business Owner</h2>
         </hr>

         <form method="POST">
            <div class="mb-3">
             <div class="form-label">Name of Owner</div>
             <input class="form-control" name="username" value="" required>  
            </div>
             
             <div class="mb-3">
             <div class="form-label">Birthday</div>
             <input type="date" class="form-control" name="password" value="" required>  
            </div>

            <div class="row mb-3">
                <div class="col d-grid">
                    <button type="submit" class="btn btn-primary btn-block" center>Save</button>
                    <a class="btn btn-danger btn-block" href="businessowners.php">Cancel</a>
                </div>
            </div>
         </form>
     </div>
 </div>  



<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>

