<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Gardner";
$list_link = "gardner-list.php";
$add_link = "gardner-add.php";
$table = "tbl_gardner";
$primary_key = "gardner_id";

$editid = $_GET['eid'];


if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['gardner_id']);
    $gardner_title = mysqli_real_escape_string($conn, $_POST['gardner_name']);
   

          $gardner_area = mysqli_real_escape_string($conn, $_POST['gardner_area']);
      $contact = mysqli_real_escape_string($conn, $_POST['contact_no']);
       $service_id = mysqli_real_escape_string($conn, $_POST['service_id']);

     //folder insert gardnerimage
   $cphoto = $_FILES['image']['name'];

   
   $path = 'images/gardner/';
   $time = time();
   $destination = $path.$time.basename($cphoto);
   

    //gardner image name
    $cimg = $time.basename($cphoto);
   
    
    //gardner img name
    $cust_photo  = $_POST["cust_photo"];
        
       if($cphoto=='')
    {
           $cimg =$cust_photo;
       } 
       else{
                if($cust_photo!=='')
     {
      if(file_exists('images/gardner/'.$cust_photo))
              
                                      {
          if($cust_photo == "noimage.png")
          {
              
          }else{
          
                                          unlink('images/gardner/'.$cust_photo);
          }
                                      }
     }                               
                                 $cimg =$cimg;
     
       move_uploaded_file($_FILES['image']['tmp_name'], $destination);
       }
        
    
    
    $queryupdate = mysqli_query($conn, "update $table set gardner_name='{$gardner_title}',gardner_area='{$gardner_area}',contact_no='{$contact}',service_id='{$service_id}',image='{$cimg}' where $primary_key='{$id}'") or die(mysqli_error($conn));



    if ($queryupdate) {
echo "<script>alert('Your Record Updated Successfully');window.location='$list_link';</script>";
       
    }
    else{
        echo "<script>alert('Your Record Not Update');window.location='$list_link';</script>";
              
            }
    
}


if (!isset($_GET['eid']) || empty($_GET['eid'])) {
    header("location:$list_link");
}

$query_list = mysqli_query($conn, "select * from $table  where $primary_key='{$editid}'")or die(mysqli_error($conn));
$row_list = mysqli_fetch_array($query_list);


?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Edit <?php echo $page_title;?> | <?php echo $project_title;?></title>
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
              <li class="breadcrumb-item active">Edit <?php echo $page_title;?></li>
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
                <h3 class="card-title">Edit <?php echo $page_title;?></h3>
              </div>
                <form role="form" id="gardner-edit" method="post" action="#" enctype="multipart/form-data">
              <!-- /.card-header -->
              <div class="card-body">
              
                  <div class="row">
                   
                      <!-- text input -->
                          <input type="hidden" class="form-control" name="gardner_id"  value="<?php echo $row_list['gardner_id']; ?>"  required>
                      <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Gardner Name</label>
                        <input type="text" name="gardner_name" onkeyup ="Validatestring(this)"  value="<?php echo $row_list['gardner_name']; ?>" class="form-control" placeholder="Enter Gardner Name" required="">
                      </div>
                    </div>
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Service</label>
                        <select name="service_id" id="service_id" class="form-control" required="">
                           <?php $query_category = mysqli_query($conn,"select * from tbl_services")or die(mysqli_error($conn));
                        
                            while($row_cat= mysqli_fetch_array($query_category)){
                                if($row_cat['service_id'] == $row_list['service_id'])
                                {
                                    $selected2  = "selected";
                                }
                                else{
                                    $selected2 ="";
                                }
                            ?>
							   <option value="<?php echo $row_cat["service_id"];?>" <?php echo $selected2;?>><?php echo $row_cat["service_name"];?></option>
							  <?php }?>
                          
                        </select>
                      </div>
                    </div>

                      <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Contact</label>
                        <input type="text"  name="contact_no" maxlength="10" onkeyup ="Validate(this)"  class="form-control" value="<?php echo $row_list['contact_no']; ?>" placeholder="Enter Contact No" required="">
                      </div>
                    </div>
                      
                                            <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Area</label>
						<select name="gardner_area" id="gardner_area" class="form-control" required="">
                           <?php $query_category2 = mysqli_query($conn,"select * from tbl_area")or die(mysqli_error($conn));
                        
                            while($row_cat= mysqli_fetch_array($query_category2)){
                                if($row_cat['area_id'] == $row_list['gardner_area'])
                                {
                                    $selected2  = "selected";
                                }
                                else{
                                    $selected2 ="";
                                }
                            ?>
							   <option value="<?php echo $row_cat["area_id"];?>" <?php echo $selected2;?>><?php echo $row_cat["area_name"];?></option>
							  <?php }?>
                          
                        </select>
                       
                      </div>
                    </div>
                      
                    
                      
                    
                  </div>
                  <div class="row">
                         
                      
                          <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image"  class="form-control"  accept="image/*">
          
          
                        <input type="hidden" name="cust_photo" value="<?php echo $row_list['image'];?>">
                      </div>
                    </div>
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        
             <a href="images/gardner/<?php echo $row_list['image'];?>" target="_blank"><img src="images/gardner/<?php echo $row_list['image']; ?>" style="width: 100px;height: 100px;"></a>
                   
                      </div>
                    </div>
                      
                      
                     
                      
                  </div>
                  
                
                  
              
                    
              </div>
              <div class="card-footer">
                  <button type="submit" name="update" class="btn btn-primary">Update</button>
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
                $("#gardner-edit").validate({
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
