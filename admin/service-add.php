<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Service";
$list_link = "service-list.php";
$add_link = "service-add.php";
$table = "tbl_services";
if (isset($_POST['submit'])) {
    $area_name = mysqli_real_escape_string($conn, $_POST['service_name']);
     $cost_id = mysqli_real_escape_string($conn, $_POST['cost_id']);
     $service_duration = mysqli_real_escape_string($conn, $_POST['service_duration']);

 
    $query_check = mysqli_query($conn, "select lower(service_name) from $table where service_name=lower('{$area_name}')") or die(mysqli_error($conn));

  $count = mysqli_num_rows($query_check);
  
  if($count>0)
  {
         echo "<script>alert('$page_title Name Already Exist');window.location='$add_link';</script>";
  }
else{
    $queryins = mysqli_query($conn, "insert into $table(service_name,cost_id,service_duration)values('{$area_name}','{$cost_id}','{$service_duration}')") or die(mysqli_error($conn));

    if ($queryins) {
     
          echo "<script>alert('Your Record Added Successfully');window.location='$add_link';</script>";
    } else {
        
            echo "<script>alert('Your Record Not Insert');window.location='$add_link';</script>";
    }
}
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add <?php echo $page_title;?> | <?php echo $project_title;?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

   <?php
include 'themepart/header-script.php';
?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <?php
include 'themepart/top-header.php';
?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
   <?php
include 'themepart/sidebar.php';
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><?php echo $page_title;?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo $home_page;?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?php echo $list_link;?>">List <?php echo $page_title;?></a></li>
              <li class="breadcrumb-item active">Add <?php echo $page_title;?></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-12">
            <!-- general form elements disabled -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Add <?php echo $page_title;?></h3>
              </div>
                <form role="form" id="service-add" method="post" action="#">
              <!-- /.card-header -->
              <div class="card-body">
              
                  <div class="row">
                      <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service Name</label>
                        <input type="text" name="service_name" onkeyup ="Validatestring(this)" class="form-control" placeholder="Enter Service Name" required="">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service Duration</label>
                        <input type="time" name="service_duration"  class="form-control" placeholder="Enter Service Duration" required="">
                      </div>
                    </div>
                      
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Cost</label>
                        <select  name="cost_id"  class="form-control select2bs4"  required="">
                            <option value="">-Select-</option>
                            <?php $query_city = mysqli_query($conn,"select * from tbl_cost")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_city)){
                            ?>
                            <option value="<?php echo $row["cost_id"];?>"><?php echo $row["cost_amount"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                    
                  </div>
                   
                  
                
                  
              
                    
              </div>
              <div class="card-footer">
                  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                  <a href="<?php echo $list_link;?>" class="btn btn-info">View</a>
<!--                  <button type="submit" class="btn btn-default">Cancel</button>-->
                </div>
              <!-- /.card-body -->
                </form>
            </div>
            <!-- /.card -->
            <!-- general form elements disabled -->

            <!-- /.card -->
          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include'themepart/footer.php';?>


</div>
<!-- ./wrapper -->


<?php include'themepart/footer-script.php';?>

     <script>
              $(document).ready(function () {

                // validate signup form on keyup and submit
                $("#service-add").validate({
                    rules: {
                        cost_id: {
                            required: true,
                           

                        },
                        service_name: {
                            required: true


                        },service_duration: {
                            required: true


                        }
                      

                    },
                    messages: {
                        cost_id: {
                            required: "Please Select Cost"

                        },
                        service_name: {
                            required: "Please Enter Service"

                        },service_duration: {
                            required: "Please Enter Service Duration"

                        }
                        

                    }
                });

            });
            </script>
             
<!--<script type="text/javascript">
$(document).ready(function () {
  bsCustomFileInput.init();
});
</script>-->
</body>
</html>
