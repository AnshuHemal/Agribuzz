<?php
include 'class/at-class.php';
include 'class/session-check.php';
$page_title = "FAQ";
$list_link = "faq-list.php";
$add_link = "faq-add.php";
$table = "tbl_faq";
$primary_key = "faq_id";

$editid = $_GET['eid'];


if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['faq_id']);
    $faq_question = mysqli_real_escape_string($conn, $_POST['faq_question']);
     $faq_answer = mysqli_real_escape_string($conn, $_POST['faq_answer']);

    
//     $query_check = mysqli_query($conn, "select lower(faq_question) from $table where faq_question=lower('{$faq_question}') and NOT $primary_key = '{$id}'") or die(mysqli_error($conn));
//
//  $count = mysqli_num_rows($query_check);
//  
//  if($count>0)
//  {
//         echo "<script>alert('City Name Already Exist');window.location='$list_link';</script>";
//  }
//    else{
    
    
    
    $queryupdate = mysqli_query($conn, "update $table set faq_question='{$faq_question}',faq_answer='{$faq_answer}' where $primary_key='{$id}'") or die(mysqli_error($conn));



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
                <form role="form" id="faq-edit" method="post" action="#">
              <!-- /.card-header -->
              <div class="card-body">
              
              
                  <input type="hidden" class="form-control" name="faq_id"  value="<?php echo $row_list['faq_id']; ?>"  required>
                   <div class="row">
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Question</label>
                        <textarea  name="faq_question" class="form-control" placeholder="Enter Question" required=""><?php echo $row_list['faq_question']; ?></textarea>
                      </div>
                    </div>
                      
                       <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Answer</label>
                        <textarea  name="faq_answer" class="form-control" placeholder="Enter Answer" required=""><?php echo $row_list['faq_answer']; ?></textarea>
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
                $("#faq-edit").validate({
                    rules: {
                        faq_question: {
                            required: true
                       
                        },
                        faq_answer: {
                            required: true
                       
                        }
                        
                     

                    },
                    messages: {
                        faq_question: {
                            required: "Please Enter Question"

                        },
                        faq_answer: {
                            required: "Please Enter Answer"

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
