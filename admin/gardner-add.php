<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Gardner";
$list_link = "gardner-list.php";
$add_link = "gardner-add.php";
$table = "tbl_gardner";
if (isset($_POST['submit'])) {
    $gardner_title = mysqli_real_escape_string($conn, $_POST['gardner_name']);

 
    $query_check = mysqli_query($conn, "select lower(gardner_name) from $table where gardner_name=lower('{$gardner_title}')") or die(mysqli_error($conn));

  $count = mysqli_num_rows($query_check);
  
  if($count>0)
  {
         echo "<script>alert('Gardner Name Already Exist');window.location='$add_link';</script>";
  }
else{
         $gardner_area = mysqli_real_escape_string($conn, $_POST['gardner_area']);
      $contact = mysqli_real_escape_string($conn, $_POST['contact_no']);
       $service_id = mysqli_real_escape_string($conn, $_POST['service_id']);

     //folder insert gardnerimage
   $cphoto = $_FILES['image']['name'];

   
    
    if($cphoto  == "")
    {
       $cimg = "noimage.png"; 
    }
    else{
            $path = 'images/gardner/';
   $time = time();
   $destination = $path.$time.basename($cphoto);
      move_uploaded_file($_FILES['image']['tmp_name'], $destination);
   
   
   //database insert img name
    $cimg = $time.basename($cphoto);
    }
    
    
    $queryins = mysqli_query($conn, "insert into $table(gardner_name,gardner_area,contact_no,service_id,image)values('{$gardner_title}','{$gardner_area}','{$contact}','{$service_id}','{$cimg}')") or die(mysqli_error($conn));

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
                <form role="form" id="gardner-add" method="post" action="#" enctype="multipart/form-data">
              <!-- /.card-header -->
              <div class="card-body">
              
                  <div class="row">
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Gardner Name</label>
                        <input type="text" name="gardner_name" onkeyup ="Validatestring(this)" class="form-control" placeholder="Enter Gardner Name" required="">
                      </div>
                    </div>
                      
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service</label>
                        <select  name="service_id"  class="form-control" required="">
                            <option value="">-Select-</option>
                            <?php $query_category = mysqli_query($conn,"select * from tbl_services")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_category)){
                            ?>
                            <option value="<?php echo $row["service_id"];?>"><?php echo $row["service_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                      
<!--                       <div class="col-sm-3">
                       text input 
                      <div class="form-group">
                        <label>Subcategory</label>
                        <select  name="sub_category_id"  class="form-control" required="">
                            <option value="">-Select-</option>
                            <?php $query_subcategory = mysqli_query($conn,"select * from tbl_sub_category")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_subcategory)){
                            ?>
                            <option value="<?php echo $row["sub_category_id"];?>"><?php echo $row["sub_category_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>-->
                      
                      <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Contact</label>
                        <input type="text"  name="contact_no" maxlength="10" onkeyup ="Validate(this)"  class="form-control" placeholder="Enter Contact No" required="">
                      </div>
                    </div>
                      
                                            <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Area</label>
						<select  name="gardner_area"  class="form-control" required="">
                            <option value="">-Select-</option>
                            <?php $query_category = mysqli_query($conn,"select * from tbl_area")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_category)){
                            ?>
                            <option value="<?php echo $row["area_id"];?>"><?php echo $row["area_name"];?></option>
                            <?php }?>
                        </select>
                       
                      </div>
                    </div>
                      
                    
                      
                    
                  </div>
                   
                  
                  <div class="row">
                      
                             
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label> Image</label>
                        <input type="file" name="image"  class="form-control"  accept="image/*">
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
                $("#gardner-add").validate({
                    rules: {
                        gardner_name: {
                            required: true,
                            minlength:2

                        },
                        service_id: {
                            required: true
                       
                        },
                         gardner_area: {
                            required: true,
                           
                       
                        },
                       
                         contact_no: {
                            required: true,
                            minlength: 10,
                            maxlength: 10
                        }
                        
                        
                     

                    },
                    messages: {
                        gardner_name: {
                            required: "Please Enter Name"

                        },
                          service_id: {
                            required: "Please Select Service"

                        },
                         gardner_area: {
                            required: "Please Enter Area"

                        },
                        
                           contact_no: {
                            required: "Please Enter Your Mobile no.",
                            minlength: "Enter Your 10 digit Mobile no. only",
                            maxlength: "Enter Your 10 digit Mobile no. only",
                        },
                        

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
