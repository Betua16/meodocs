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
                        <h1 class="h5 mb-0 text-gray-800"><b>ACCOMPLISHMENT REPORT SECTION</b></h1>
                    <a class="btn btn-dark" href="addaccrep.php"><i class="fa fa-fw fa-table"></i> | New Accomplishment Report</a>
                    </div>


<!-- ################################################################################################################################ --> 


<div class="card-body">
    <form action="filteraccreptbydate.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by Month)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card-body">
    <form action="filteraccreptbysearchdata.php" method="GET">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Enter data to Search</label>
                    <input type="text" name="searchdata" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label><i>(by Search Data)</i></label> <br>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </div>
    </form>
</div>            

<div class="container">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th hidden><center>ID</center></th>
                <th><center>Date Visited</center></th>
                <th><center>Barangay Name</center></th>
                <th><center>Title of the Program</center></th>
                <th><center>Budget</center></th>
                <th><center>Requested by</center></th>
                <th><center>Claimed by</center></th>
                <th><center>Date Claimed</center></th>
                <th><center>Status</center></th>
                <th><center>Action</center></th>
            </tr>
        </thead>
    <tbody>

        <?php 

            $query = "select * from accrep ORDER BY id DESC";

            $result = mysqli_query($connection, $query);

            if(!$result){
                die("query failed!".mysqli_error());
            }

            else{
                while($row = mysqli_fetch_assoc($result)){
                    ?>


                <tr>
                    <td hidden><center><?php echo $row['id']; ?></center></td>
                    <td><center><?php echo $row['datevisited']; ?></center></td>
                    <td><center><?php echo $row['barangayname']; ?></center></td>
                    <td><center><?php echo $row['titleofprogram']; ?></center></td>
                    <td><center><?php echo $row['budget']; ?></center></td>
                    <td><center><?php echo $row['requestedby']; ?></center></td>
                    <td><center><?php echo $row['claimedby']; ?></center></td>
                    <td><center><?php echo $row['dateclaimed']; ?></center></td>
                    <td><center><?php echo $row['status']; ?></center></td>
                    <td>
                        <a href="editaccrep.php?id=<?php echo $row['id']; ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5 me-3"></i></a>
                        <a href="deleteaccrep.php?id=<?php echo $row['id'] ?>" class="link-dark"><i class="fa-solid fa-trash fs-5"></i></a>
                    </td>
                </tr> 
                    <?php
                }
            }
        ?>
    </tbody>
</table>

</div>
        
<script type="text/javascript">
    $(document).ready(funnction(){
        $("#fetchval").on('change', function(){
            var value = $(this).val();

            $.ajax({
                url: "fetch.php",
                type: "POST",
                data: 'request=' + value;
                beforeSend:function(){
                    $(".container").html("<span>Working...</span");
                },
                success:function(data){
                    $(".container").html(data);
                }
            })
        });
    });
</script>

                    
<?php
include ('includes/scripts.php');
include ('includes/footer.php');
?>



