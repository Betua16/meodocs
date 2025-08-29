<?php
include('includes/header.php');
include ('includes/scripts.php');
include ('includes/dbcon.php');
?>


<div class="container">

<!-- Check if form is submitted -->
<?php 
  
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Check if form is submitted 
        $username = $connection -> real_escape_string($username);
        $password = $connection -> real_escape_string($password);

        // Query the databse 
        $query = "SELECT * FROM `accounts` WHERE username ='$username' AND password = '$password'";
        $result = $connection -> query($query);

        if ($result->num_rows == 1) {

            echo "<meta http-equiv='refresh' content='0; url=cai.php'>";
               
            }else{
                   
                 }
    }
?>

 <div class="container py-5">
     <div class="mx-auto border shadow p-4" style="width: 400px">
         <h2 class="text-center mb-4">Login</h2>
         </hr>

         <form method="POST">
            <div class="mb-3">
             <div class="form-label">Username</div>
             <input class="form-control" name="username" value="" required>  
            </div>
             
             <div class="mb-3">
             <div class="form-label">Password</div>
             <input class="form-control" type= "password" name="password" value="" required>  
            </div>

            <div class="row mb-3">
                <div class="col d-grid">
                    <button type="submit" class="btn btn-primary btn-block" center>Log in</button>
                </div>
            </div>
         </form>
     </div>
 </div>  

 <!-- /.container-fluid -->  

<?php
include ('includes/footer.php');
?>