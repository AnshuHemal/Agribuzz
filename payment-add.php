<?php
include "admin/class/at-class.php";
include "themepart/session-check.php";
$page_title = "Add Payment";

if (isset($_POST["register"])) {

    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $payment_amount = mysqli_real_escape_string($conn, $_POST['payment_amount']);
    $bidding_id = mysqli_real_escape_string($conn, $_POST['bidding_id']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $seller_id = mysqli_real_escape_string($conn, $_POST['seller_id']);
    



        $queryins = mysqli_query($conn, "INSERT INTO `tbl_bidding_payment`(`bidding_id`,`seller_id`,`user_id`, `payment_method`, `payment_amount`) VALUES ('{$bidding_id}','{$seller_id}','{$user_id}','{$payment_method}','{$payment_amount}')") or die(mysqli_error($conn));

        if ($queryins) {

            $query_update = mysqli_query($conn,"UPDATE `tbl_bidding` SET `is_payment`='1' WHERE `bidding_id`='{$bidding_id}'");

            echo "<script>alert('Your payment added successfully');window.location='my-bidding-list.php';</script>";
        } else {
            echo "<script>alert('Your payment not added');window.location='my-bidding-list.php';</script>";
        }
    
}
?>
<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">

    <title><?php echo $page_title; ?> | <?php echo $project_title; ?></title>

    <?php include 'themepart/header-script.php'; ?>
<style>
    .bank,.card{
        display:none;
    }
</style>
</head>

<body>

    <?php include 'themepart/loader.php'; ?>

    <div id="wrapper">
        <?php include 'themepart/topbar.php'; ?>

        <?php include 'themepart/header.php'; ?>

        <div class="page-title grey">
            <div class="container">
                <div class="title-area text-center">
                    <h2><?php echo $page_title; ?></h2>
                    <div class="bread">
                        <ol class="breadcrumb">
                            <li><a href="<?php echo $user_home_page; ?>">Home</a></li>
                            <li class="active"><?php echo $page_title; ?></li>
                        </ol>
                    </div><!-- end bread -->
                </div><!-- /.pull-right -->
            </div>
        </div><!-- end page-title -->

        <section class="section white">
            <div class="container">
                <!--                <div class="row">
                    <div id="content" class="col-md-12">
                    <div class="notfound text-center">
                        <h1>404 - Page Not Found</h1>

                        <blockquote>The page you are looking for no longer exists. Perhaps you can return back to the site's homepage and see if you can find what you are looking for. Or, you can try finding it with the information below.</blockquote>

                        <a href="index-2.html" class="btn btn-primary">Back to Home</a>
                    </div>
                    </div>
                </div>-->
                <div class="row">

                    <form action="#" id="regiter-form" method="post" class="form-horizontal" name="myform">
                        <div class="form-group">
                            <input type="hidden" name="user_id" value="<?php echo $user_id;?>">
                            <input type="hidden" name="bidding_id" value="<?php echo $_GET["id"];?>">
                            <input type="hidden" name="seller_id" value="<?php echo $_GET["seller_id"];?>">
                            <input type="hidden" name="payment_amount" value="<?php echo $_GET["amount"];?>">
                            
                            <label class="col-sm-5 control-label">Full Name *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="user_name" value="<?php echo $user_name;?>" onkeyup="Validatestring(this)" class='required' required readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-5 control-label">Email Address *</label>
                            <div class="col-sm-4">
                                <input type="email" class="form-control" name="user_email" value="<?php echo $user_email;?>" class='required' required readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-5 control-label">Amount *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="user_name" value="<?php echo $_GET["amount"];?>" onkeyup="Validatestring(this)" class='required' required readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-5 control-label">Payment Method *</label>
                            <div class="col-sm-4">
                                <select class="form-control" name="payment_method" id="payment_method" onchange="payment_change()">
                                    <option value="">Select</option>
                                    <option value="Bank">Bank</option>
                                    <option value="Card">Card</option>


                                </select>
                               
                            </div>

                        </div>


                        <div class="form-group bank">
                            <label class="col-sm-5 control-label">Bank Name *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="bank_name" class='required' required>
                            </div>
                        </div>

                        <div class="form-group bank">
                            <label class="col-sm-5 control-label">Bank Holder Name *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="bank_holder_name" class='required' required>
                            </div>
                        </div>
                        <div class="form-group bank">
                            <label class="col-sm-5 control-label">IFSC Code *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="ifsc_code" class='required' required>
                            </div>
                        </div>

                        <div class="form-group card">
                            <label class="col-sm-5 control-label">Card Holder Name *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="card_holder_name" class='required' required>
                            </div>
                        </div>
                        <div class="form-group card">
                            <label class="col-sm-5 control-label">Card Number *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="card_number" class='required' onkeyup="this.value=this.value.replace(/[^0-9]/g,'');" required>
                            </div>
                        </div>
                        <div class="form-group card">
                            <label class="col-sm-5 control-label">CVV *</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="cvv_number" class='required' onkeyup="this.value=this.value.replace(/[^0-9]/g,'');" required>
                            </div>
                        </div>

                        <div class="form-group card">
                            <label class="col-sm-5 control-label">Valid until month *</label>
                            <div class="col-sm-4">
                                <select class="form-control" name="month" id="month">
                                    <option value="">Select</option>
                                    <option value="Jan">Jan</option>
                            <option value="Fab">Fab</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="Jun">Jun</option>
                            <option value="July">July</option>
                            <option value="Aug">Aug</option>
                            <option value="Sept">Sept</option>
                            <option value="Nov">Nov</option>
                            <option value="Dec">Dec</option>

                                </select>

                            </div>

                        </div>

                        <div class="form-group card">
                            <label class="col-sm-5 control-label">Valid until year *</label>
                            <div class="col-sm-4">
                                <select class="form-control" name="year" id="year">
                                    <option value="">Select</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                    <option value="2021">2021</option>
                                    
                                    


                                </select>

                            </div>

                        </div>
                        <div class="form-group">
                        <label class="col-sm-5 control-label"></label>
                        <div class="col-sm-4">
                        <br>
                                <input type="submit" name="register" class="btn btn-primary btn-lg" value="Add Payment">
</div>
</div>


                    </form>
                    <br>
                    <br>

                </div>


            </div><!-- end container -->
        </section><!-- end section -->

        <?php
        include 'themepart/footer.php';
        ?>
    </div><!-- end wrapper -->

    <?php
    include 'themepart/footer-script.php';
    ?>
    <script>
        //            var jq = $.noConflict();

        $(document).ready(function() {

            // validate signup form on keyup and submit
            $("#regiter-form").validate({
                rules: {
                    
                    payment_method: {
                    required: true,
                },
                    bank_name: {
                    required: true,
                },
                bank_holder_name: {
                    required: true,
                },
                ifsc_code: {
                    required: true,
                    minlength: 14,
                    maxlength: 14
                },
                card_holder_name: {
                    required: true,
                },
                card_number: {
                    required: true,
                    minlength: 16,
                    maxlength: 16
                },
                cvv_number: {
                    required: true,
                    minlength: 3,
                    maxlength: 3
                },
                month: {
                    required: true,
                },
                year: {
                    required: true,
                },


                },
                messages: {
                    
                    payment_method: {
                    required: "Please Select Payment Method",
                },
                    bank_name: {
                    required: "Please Enter Bank Name",
                },
                bank_holder_name: {
                    required: "Please Enter Bank Holder Name",
                },
                ifsc_code: {
                    required: "Please Enter IFSC Code",
                },
                card_holder_name: {
                    required: "Please Enter Card Holder Name",
                },
                card_number: {
                    required: "Please Enter Card Number",
                },
                cvv_number: {
                    required: "Please Enter CVV Number",
                },
                month: {
                    required: "Please Select Month",
                },
                year: {
                    required: "Please Select Year",
                },

                }
            });

        });

        function payment_change()
        {
            var payment_method=$("#payment_method").val();
            if(payment_method !='')
            {
                if(payment_method=="Bank")
                {
                    $(".bank").show(500);    
                    $(".card").hide(500);
                }
                else{
                    $(".bank").hide(500);    
                    $(".card").show(500);
                }
            }
            else{
                $(".bank").hide(500);
                $(".card").hide(500);
            }
        }
    </script>
</body>


</html>