<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Booking";
$list_link = "booking-list.php";
$add_link = "booking-add.php";
$table = "tbl_booking_master";
if (isset($_POST['submit'])) {
    $booking_date = mysqli_real_escape_string($conn, $_POST['booking_date']);
    $booking_status = mysqli_real_escape_string($conn, $_POST['booking_status']);
    $service_master_id = mysqli_real_escape_string($conn, $_POST['service_master_id']);
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $service_charge = mysqli_real_escape_string($conn, $_POST['service_charge']);
    $service_date_time = mysqli_real_escape_string($conn, $_POST['service_date_time']);
    $service_address = mysqli_real_escape_string($conn, $_POST['service_address']);
     

 
    $queryins = mysqli_query($conn, "insert into $table(`booking_date`, `booking_status`, `service_master_id`, `user_id`, `service_charge`, `service_date_time`, `service_address`)values('{$booking_date}','{$booking_status}','{$service_master_id}','{$user_id}','{$service_charge}','{$service_date_time}','{$service_address}')") or die(mysqli_error($conn));

    if ($queryins) {
     
          echo "<script>alert('Your Record Added Successfully');window.location='$add_link';</script>";
    } else {
        
            echo "<script>alert('Your Record Not Insert');window.location='$add_link';</script>";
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
                <form role="form" id="booking-add" method="post" action="#">
              <!-- /.card-header -->
              <div class="card-body">
              
                  <div class="row">
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Booking Date</label>
                        <input type="date" name="booking_date" class="form-control" placeholder="Enter Area" required="">
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service</label>
                        <select  name="service_master_id"  class="form-control" required="">
                            <option value="">-Select-</option>
                            <?php $query_service = mysqli_query($conn,"select * from tbl_service_master")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_service)){
                            ?>
                            <option value="<?php echo $row["service_master_id"];?>"><?php echo $row["service_master_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>User</label>
                        <select  name="user_id"  class="form-control" required="">
                            <option value="">-Select-</option>
                            <?php $query_user = mysqli_query($conn,"select * from tbl_user_master")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_user)){
                            ?>
                            <option value="<?php echo $row["user_id"];?>"><?php echo $row["user_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                    
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Status</label>
                        <select  name="booking_status"  class="form-control" required="">
                            <option value="">-Select-</option>
                           
                           <option value="Pending">Pending</option>
                                                                    <option value="Accepted">Accepted</option>
                                                                    <option value="Delivered">Delivered</option>
                                                                      <option value="Completed">Completed</option>
                                                                      <option value="Cancelled">Cancelled</option>
                         
                        </select>
                      </div>
                    </div>
                      
                      
                      
                      
                  </div>
                  
                  <div class="row">
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service Charge</label>
                        <input type="number" name="service_charge" class="form-control" placeholder="Enter Service Charge" required="">
                      </div>
                    </div>
                      
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service DateTime</label>
                        <input type="datetime-local" name="service_date_time" class="form-control" placeholder="Enter Service Charge" required="">
                      </div>
                    </div>
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service Address</label>
                        <textarea name="service_address" class="form-control" placeholder="Enter Service Address" required=""></textarea>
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
                $("#booking-add").validate({
                    rules: {
                        booking_date: {
                            required: true
                        },
                        booking_status: {
                            required: true
                         },
                         service_master_id: {
                            required: true
                         },
                         user_id: {
                            required: true
                         },
                         service_charge: {
                            required: true
                         },
                         service_date_time: {
                            required: true
                         },
                         service_address: {
                            required: true
                         }
                      

                    },
                    messages: {
                        booking_date: {
                            required: "Please Enter Area"

                        },
                        booking_status: {
                            required: "Please Select Status"

                        },
                          service_master_id: {
                            required: "Please Select Service"

                        },
                          user_id: {
                            required: "Please Select User"

                        },
                          service_charge: {
                            required: "Please Select Service Charge"

                        },
                          service_date_time: {
                            required: "Please Select Date Time"

                        },
                        service_address: {
                            required: "Please Select Address"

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
