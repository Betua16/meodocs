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
                </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- DATA DISPLAY IN TABLE -->  
<?php
    if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];

        echo '<div class="alert-warning alert-dismmissable fade show" role="alert">
        '.$msg.'
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-lable="Close"></button>
        </div>';
    }
?>
<div class="container">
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

            $query = "select * from accounts   ORDER BY id DESC";

            $result = mysqli_query($connection, $query);

            if(!$result){
                die("query failed!".mysqli_error());
            }

            else{
                while($row = mysqli_fetch_assoc($result)){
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
        ?>
    </tbody>
</table>
</div>  



<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>

