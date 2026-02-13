<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "Feedback";
$list_link = "feedback-list.php";
$add_link = "feedback-add.php";
$table = "tbl_feedback";
$primary_key = "feedback_id";

$editid = $_GET['eid'];


if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['feedback_id']);
    $feedback_name = mysqli_real_escape_string($conn, $_POST['feedback_name']);
    $feedback_msg = mysqli_real_escape_string($conn, $_POST['feedback_msg']);
    $feedback_date = mysqli_real_escape_string($conn, $_POST['feedback_date']);
    $user_rating = mysqli_real_escape_string($conn, $_POST['user_rating']);
     $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    
//     $query_check = mysqli_query($conn, "select lower(feedback_name) from $table where feedback_name=lower('{$feedback_name}') and NOT $primary_key = '{$id}'") or die(mysqli_error($conn));
//
//  $count = mysqli_num_rows($query_check);
//  
//  if($count>0)
//  {
//         echo "<script>alert('Area Name Already Exist');window.location='$list_link';</script>";
//  }
//    else{
    
    
    
    $queryupdate = mysqli_query($conn, "update $table set `feedback_name`='{$feedback_name}', `feedback_msg`='{$feedback_msg}', `feedback_date`='{$feedback_date}', `user_rating`='{$user_rating}', `user_id`='{$user_id}' where $primary_key='{$id}'") or die(mysqli_error($conn));



    if ($queryupdate) {
echo "<script>alert('Your Record Updated Successfully');window.location='$list_link';</script>";
       
    }
    else{
        echo "<script>alert('Your Record Not Update');window.location='$list_link';</script>";
              
            }
//    }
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
                <form role="form" id="feedback-edit" method="post" action="#">
              <!-- /.card-header -->
              <div class="card-body">
              
                        <div class="row">
                    <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                             <input type="hidden" class="form-control" name="feedback_id"  value="<?php echo $row_list['feedback_id']; ?>"  required>
                        <label>Name</label>
                        <input type="text" name="feedback_name" onkeyup ="Validatestring(this)" value="<?php echo $row_list['feedback_name']; ?>" class="form-control" placeholder="Enter Name" required="">
                      </div>
                    </div>
                      
                      
                      
                      <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="feedback_date" value="<?php echo date('Y-m-d', strtotime($row_list['feedback_date'])); ?>" class="form-control" required="">
                      </div>
                    </div>
                      
                         <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>User</label>
                        <select  name="user_id"  class="form-control" placeholder="Enter Area" required="">
                          
                            <?php $query_user = mysqli_query($conn,"select * from tbl_user_master")or die(mysqli_error($conn));
                            while($row= mysqli_fetch_array($query_user)){
                                  if($row['user_id'] == $row_list['user_id'])
                                {
                                    $selected  = "selected";
                                }
                                else{
                                    $selected ="";
                                }
                            ?>
                            <option value="<?php echo $row["user_id"];?>" <?php echo $selected;?>><?php echo $row["user_name"];?></option>
                            <?php }?>
                        </select>
                      </div>
                    </div>
                        <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Rating</label>
                        <select name="user_rating"  class="form-control" placeholder="Enter Area" required="">
                            <option value="<?php echo $row_list["user_rating"];?>"><?php echo $row_list["user_rating"];?></option>
                          
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            
                        </select>
                      </div>
                    </div>
                      
                       <div class="col-sm-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Message</label>
                        <textarea  name="feedback_msg"  class="form-control" placeholder="Enter Message"><?php echo $row_list["feedback_msg"];?></textarea>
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
                $("#feedback-edit").validate({
                    rules: {
                        feedback_name: {
                            required: true,
                            minlength:2,

                        },
                        feedback_msg: {
                            required: true


                        },
                        feedback_date: {
                            required: true


                        },
                        user_rating: {
                            required: true


                        },
                        user_id: {
                            required: true


                        }
                      

                    },
                    messages: {
                        feedback_name: {
                            required: "Please Enter Name"

                        },
                        feedback_msg: {
                            required: "Please Enter Message"

                        },
                        feedback_date: {
                            required: "Please Select Date"

                        },
                        user_rating: {
                            required: "Please Select Rating"

                        },
                        user_id: {
                            required: "Please Select User"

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
