<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "User";
$list_link = "user-list.php";
$add_link = "user-add.php";
$table = "tbl_user_master";
$primary_key = "user_id";

$editid = $_GET['eid'];


if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
    $area_id = mysqli_real_escape_string($conn, $_POST['area_id']);

    
     $query_check = mysqli_query($conn, "select lower(user_email) from $table where user_email=lower('{$user_email}') and NOT $primary_key = '{$id}'") or die(mysqli_error($conn));

  $count = mysqli_num_rows($query_check);
  
  if($count>0)
  {
         echo "<script>alert('Email Already Exist');window.location='$list_link';</script>";
  }
    else{
            $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
      $user_gender = mysqli_real_escape_string($conn, $_POST['user_gender']);
       $user_mobile = mysqli_real_escape_string($conn, $_POST['user_mobile']);
       $user_password = mysqli_real_escape_string($conn, $_POST['user_password']);
       $user_address = mysqli_real_escape_string($conn, $_POST['user_address']);
       $area_id = mysqli_real_escape_string($conn, $_POST['area_id']);
             //product image name
      $cphoto = $_FILES['user_photo']['name'];
   $path = 'images/user/';
   $time = time();
   $destination = $path.$time.basename($cphoto);
   

    //product image name
    $cimg = $time.basename($cphoto);
   
    
    //product img name
    $cust_photo  =$_POST["cust_photo"];
        
       if($cphoto=='')
    {
           $cimg =$cust_photo;
       } 
       else{
                if($cust_photo!=='')
     {
      if(file_exists('images/user/'.$cust_photo))
              
                                      {
          if($cust_photo == "noimage.png")
          {
              
          }else{
          
                                          unlink('images/user/'.$cust_photo);
          }
                                      }
     }                               
                                 $cimg =$cimg;
     
       move_uploaded_file($_FILES['user_photo']['tmp_name'], $destination);
       }
        
    
    
    $queryupdate = mysqli_query($conn, "update $table set user_name='{$user_name}',user_gender='{$user_gender}',user_email='{$user_email}',user_mobile='{$user_mobile}',user_password='{$user_password}',user_address='{$user_address}',area_id='{$area_id}',user_photo='{$cimg}' where $primary_key='{$id}'") or die(mysqli_error($conn));



    if ($queryupdate) {
echo "<script>alert('Your Record Updated Successfully');window.location='$list_link';</script>";
       
    }
    else{
        echo "<script>alert('Your Record Not Update');window.location='$list_link';</script>";
              
            }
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
                <form role="form" id="user-edit" method="post" action="#" enctype="multipart/form-data">
              <!-- /.card-header -->
              <div class="card-body">
               <div class="row">
                       <input type="hidden" class="form-control" name="user_id"  value="<?php echo $row_list['user_id']; ?>"  required>
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Username</label>
                        <input type="text"  name="user_name" onkeyup ="Validatestring(this)" value="<?php echo $row_list['user_name']; ?>" class="form-control" placeholder="Enter Username" required="">
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Gender</label>
                        <select  name="user_gender"  class="form-control" required="">
                            <option value="<?php echo $row_list['user_gender']; ?>"><?php echo $row_list['user_gender']; ?></option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                          
                        </select>
                      </div>
                    </div>
                      
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="user_email" value="<?php echo $row_list['user_email']; ?>" class="form-control" placeholder="Enter Email" required="">
                      </div>
                    </div>
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Mobile</label>
                        <input type="text" maxlength="10"  name="user_mobile" value="<?php echo $row_list['user_mobile']; ?>" onkeyup ="Validate(this)"  class="form-control" placeholder="Enter Mobile" required="">
                      </div>
                    </div>
                      
                       
                    
                  </div>
     
                        <div class="row">
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Address</label>
                        <textarea  name="user_address"  class="form-control" placeholder="Enter Address"><?php echo $row_list['user_address']; ?></textarea>
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Area</label>
                        <select  name="area_id"  class="form-control" required="">
                            
                            <?php $query_area = mysqli_query($conn,"select * from tbl_area")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_area)){
                                 if($row['area_id'] == $row_list['area_id'])
                                {
                                    $selected  = "selected";
                                }
                                else{
                                    $selected ="";
                                }
                            ?>
                            
                            <option value="<?php echo $row["area_id"];?>" <?php echo $selected;?>><?php echo $row["area_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="user_password" value="<?php echo $row_list['user_password']; ?>"  class="form-control" placeholder="Enter Password" required="">
                      </div>
                    </div>
                      
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="user_photo"  class="form-control"  accept="image/*">
          
          
                        <input type="hidden" name="cust_photo" value="<?php echo $row_list['user_photo'];?>">
                      </div>
                    </div>
                      
                            
                            
                  </div>
                  <div class="row">
                        
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        
             <a href="images/user/<?php echo $row_list['user_photo'];?>" target="_blank"><img src="images/user/<?php echo $row_list['user_photo']; ?>" style="width: 100px;height: 100px;"></a>
                   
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
                $("#user-edit").validate({
                    rules: {
                        
                         user_name: {
                            required: true,
                            minlength:2

                        },
                         user_gender: {
                            required: true
                       
                        },
                        user_email: {
                            required: true,
                            email:true

                        },
                         user_mobile: {
                            required: true,
                            minlength: 10,
                            maxlength: 10
                        },
                        
                         user_password: {
                            required: true,
                             minlength: 6

                        },
                         user_address: {
                            required: true
                       
                        },
                        area_id: {
                            required: true
                       
                        }
                      
                        
                        
                        
                     

                    },
                    messages: {
                        user_name: {
                            required: "Please Enter Username"

                        },
                          user_gender: {
                            required: "Please Select Gender"

                        },
                           user_email: {
                            required: "Please Enter Email",
                            email: "Invalid Email address"

                        },
                           user_mobile: {
                            required: "Please Enter Your Mobile no.",
                            minlength: "Enter Your 10 digit Mobile no. only",
                            maxlength: "Enter Your 10 digit Mobile no. only",
                        },
                         user_password: {
                            required: "Please Enter Password",
                           minlength: "Your password must be at least 6 characters long"

                        },
                           user_address: {
                            required: "Please Enter Address"

                        },
                          area_id: {
                            required: "Please Select Area"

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
