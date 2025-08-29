<?php
include('includes/header.php');
include('includes/navbar.php');
include ('includes/dbcon.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="box1">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h5 mb-0 text-gray-800"><b>FILE UPLOAD SECTION</b></h1>
            <button class="btn btn-dark" type="button" data-toggle="modal" data-target="#uploadfilemodal"><i class="fa fa-fw fa-upload"></i> | Add File to Upload</button>
        </div>
    </div>
</div>
<!-- End of Main Content -->

<?php
    if ($_SERVER['REQUEST_METHOD'] == "POST"){
        //Check if a file was uploaded without errors
        if (isset($_FILES['file']) && ($_FILES['file']['name'])){
    $target_dir = "uploads/"; //Change this to the desired directory for upladed file
    $target_file = $target_dir . basename($_FILES['file']['name']);
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    //Check if the file is allowed (you can modify this to allow specific file types
    $allowed_types = array("pdf", "doc", "docx", "xls", "xlsx", "zip", "jpg", "jpeg", "png");
    if (!in_array($file_type, $allowed_types)){
        echo "Sorry, only PDF, DOC, DOCS, XLS, XLSX, ZIP, JPG, JPEG, and PNG files are allowed.";
        } else {
            //Move the uploaded file to the specified directory
            if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)){
                //file upload success, now store information in the database
                $filename = $_FILES['file']['name'];
                $filesize = $_FILES['file']['size'];
                $filetype = $_FILES['file']['type'];


                //Insert the file information into the database
                $sql = "INSERT INTO uploadfile (filename, filesize, filetype) VALUES ('$filename', '$filesize', '$filetype')";

                if ($connection -> query($sql) === TRUE){
                    echo "The file" .basename($_FILES['file']['name']), "has been uploaded and the information has been stored in the database";
                } else{
                    echo "Sorry, file isn't uploaded!";
                }
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    }
    } 

?>

    <!-- Modal -->
    <form method="POST" enctype="multipart/form-data">
        <div class="modal fade" id="uploadfilemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">File Upload Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <label for="file" class="form-label">Select File</label>
                        <input type="file" class="form-control" name="file" id="file">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="submit" class="btn btn-success">Uplad File</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

<!-- ################################################################################################################################ -->

<div class="card-body">
    <form action="filteruploadfilebysearchdata.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Enter data to Search</label>
                    <input type="text" name="searchdata" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by File Name)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>

                    &nbsp;&nbsp;&nbsp;
                    <a href="uploadfile.php" type="submit" class="btn btn-danger">Clear</a>
                </div>
            </div>
        </div>
    </form>
</div>            


<!-- DATA DISPLAY IN TABLE -->   
<div class="container">
      <table class="table table-hover table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th><center>File Name</center></th>
                <th><center>Action</center></th>
            </tr>
        </thead>
    <tbody>

        <?php 

            $filename = $_GET['searchdata'];

            $query = "select * from uploadfile WHERE CONCAT(filename) LIKE '%$filename%' ";

            $result = mysqli_query($connection, $query);

            if(!$result){
                 ?>
                    <tr>
                        <td colspan="2">No record found</td>
                    </tr>
                <?php
            }
            else{
                while($row = mysqli_fetch_assoc($result)){
                    $file_path = "uploads/" . $row['filename'];
                    ?>
                        <tr>
                            <td><center><?php echo $row['filename']; ?></center></td>
                            <td><a href="<?php echo $file_path; ?>" class="btn btn-primary" download><i class="fa fa-fw fa-download"></i> | Download</a></td>
                        </tr> 
                    <?php
                }
            }
        ?>
    </tbody>
</table>
</div> 
</div>

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>