<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Contact Us";
$list_link = "contactus-list.php";
$add_link = "contactus-add.php";
$table = "tbl_contactus";
if (isset($_POST['submit'])) {
    $contact_name = mysqli_real_escape_string($conn, $_POST['contact_name']);
    $contact_email = mysqli_real_escape_string($conn, $_POST['contact_email']);
    $contact_mobile = mysqli_real_escape_string($conn, $_POST['contact_mobile']);
    $contact_message = mysqli_real_escape_string($conn, $_POST['contact_message']);
  

 
//    $query_check = mysqli_query($conn, "select lower(contact_name) from $table where contact_name=lower('{$contact_name}')") or die(mysqli_error($conn));
//
//  $count = mysqli_num_rows($query_check);
//  
//  if($count>0)
//  {
//         echo "<script>alert('City Name Already Exist');window.location='$add_link';</script>";
//  }
//else{
    $queryins = mysqli_query($conn, "insert into $table(`contact_name`, `contact_email`, `contact_mobile`, `contact_message`)values('{$contact_name}','{$contact_email}','{$contact_mobile}','{$contact_message}')") or die(mysqli_error($conn));

    if ($queryins) {
     
          echo "<script>alert('Your Record Added Successfully');window.location='$add_link';</script>";
    } else {
        
            echo "<script>alert('Your Record Not Insert');window.location='$add_link';</script>";
    }
//}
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
                <form role="form" id="contactus-add" method="post" action="#">
              <!-- /.card-header -->
              <div class="card-body">
              
                  <div class="row">
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="contact_name" onkeyup ="Validatestring(this)" class="form-control" placeholder="Enter Name" required="">
                      </div>
                    </div>
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="contact_email"  class="form-control" placeholder="Enter Email" required="">
                      </div>
                    </div>
                         <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Mobile</label>
                        <input type="text" name="contact_mobile" maxlength="10" onkeyup ="Validate(this)"  class="form-control" placeholder="Enter Mobile" required="">
                      </div>
                    </div>
                      
                      <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Message</label>
                        <textarea  name="contact_message"  class="form-control" placeholder="Enter Message"></textarea>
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
                $("#contactus-add").validate({
                    rules: {
                        contact_name: {
                            required: true,
                            minlength:2,

                        },
                       contact_email: {
                            required: true,
                            email:true

                        },
                            contact_mobile: {
                            required: true,
                            minlength: 10,
                            maxlength: 10
                        },
                          contact_message: {
                            required: true
                       

                        }
                     

                    },
                    messages: {
                        contact_name: {
                            required: "Please Enter Name",

                        },
                          contact_email: {
                            required: "Please Enter Email",
                            email: "Invalid Email address"

                        },
                           contact_mobile: {
                            required: "Please Enter Your Mobile no.",
                            minlength: "Enter Your 10 digit Mobile no. only",
                            maxlength: "Enter Your 10 digit Mobile no. only",
                        },
                         contact_message: {
                            required: "Please Enter Message",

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
