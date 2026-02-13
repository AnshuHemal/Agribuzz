<?php
include "admin/class/at-class.php";
$page_title = "Product Detail";
if(isset($_POST["submit"]))
{
     $product_id = mysqli_real_escape_string($conn ,$_POST['product_id']);
      $user_id = mysqli_real_escape_string($conn ,$_POST['user_id']);
    $query = mysqli_query($conn,"SELECT * FROM `tbl_feedback` where product_id='{$product_id}' and user_id='{$user_id}'")or die(mysqli_error($conn));
    $count = mysqli_num_rows($query);
    if($count>0)
    {
         echo "<script>window.location='products.php';alert('Your Feedback Already Exist');</script>";
    }
    else{
     
      $user_rating = mysqli_real_escape_string($conn ,$_POST['user_rating']);
      $feedback_msg = mysqli_real_escape_string($conn ,$_POST['feedback_msg']);
      $feedback_date = date("d-m-Y");
   
      
   $query_feedback = mysqli_query($conn,"INSERT INTO `tbl_feedback`(`product_id`, `user_id`, `feedback_date`, `user_rating`, `feedback_msg`) VALUES ('{$product_id}','{$user_id}','{$feedback_date}','{$user_rating}','{$feedback_msg}')")or die(mysqli_error($conn));
   
         if ($query_feedback) {
        
           echo "<script>window.location='products.php';alert('Your Feedback Added Successfully');</script>";
                 }
    }
}
if (!isset($_GET['pid']) || empty($_GET['pid'])) {
    header("location:products.php");
}
$editid = $_GET['pid'];

$query_product = mysqli_query($conn, "select * from tbl_product_master  where product_id='{$editid}'")or die(mysqli_error($conn));
$row_product = mysqli_fetch_array($query_product);


$query_category = mysqli_query($conn, "select * from tbl_category  where category_id='{$row_product["category_id"]}'")or die(mysqli_error($conn));
$row_category_23 = mysqli_fetch_array($query_category);

$query_seller = mysqli_query($conn, "select * from tbl_user_master  where user_id='{$row_product["user_id"]}'")or die(mysqli_error($conn));
$row_seller = mysqli_fetch_array($query_seller);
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

    <title><?php echo $page_title;?> | <?php echo $project_title;?></title>

   <?php include 'themepart/header-script.php'; ?>

    <link rel="stylesheet" type="text/css" href="css/prettyPhoto.css">

</head>
<body>  

          <?php include 'themepart/loader.php'; ?>

    <div id="wrapper">
      <?php include 'themepart/topbar.php'; ?>

        <?php include 'themepart/header.php'; ?>

        <div class="page-title grey">
            <div class="container">
                <div class="title-area text-center">
                    <h2><?php echo $page_title;?></h2>
                    <div class="bread">
                        <ol class="breadcrumb">
                            <li><a href="<?php echo $user_home_page;?>">Home</a></li>
                            <li class="active"><?php echo $page_title;?></li>
                        </ol>
                    </div><!-- end bread -->
                </div><!-- /.pull-right -->
            </div>
        </div><!-- end page-title -->

        <section class="section white">
            <div class="container">
                <div class="row">
                    <div id="content" class="col-md-10 col-md-offset-1 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-sm-5 col-xs-12">
                                <div class="product-images">
                                     <a data-rel="prettyPhoto" href="upload/<?php echo $row_product["product_image_path"];?>" title="">
                                         <img class="img-polaroid" src="upload/<?php echo $row_product["product_image_path"];?>" style="width: 374px;height: 374px" alt="" />
                                     </a>
                                    <ul class="thumbnail">
                                        <?php
                                        $query_product_photo = mysqli_query($conn,"SELECT * FROM `tbl_product_photo` where product_id='{$editid}' order by product_photo_id desc  limit 3")or die(mysqli_error($conn));
                                        while($row_photo =mysqli_fetch_array($query_product_photo))
                                        {
                                        ?>
                                        <!-- <li> <a data-rel="prettyPhoto[gallery]" href="upload/<?php echo $row_photo["photo_path"];?>" title=""><img class="img-thumbnail" src="upload/<?php echo $row_photo["photo_path"];?>" style="width: 107px;height: 107px;" alt="" /></a></li> -->
                                        <?php }?>
                                       <!-- <li> <a data-rel="prettyPhoto[gallery]" href="upload/shop_04.jpg" title=""><img class="img-thumbnail"  src="upload/shop_03.jpg" style="width: 107px;height: 107px;" alt="" /></a></li>
                                        <li> <a data-rel="prettyPhoto[gallery]" href="upload/shop_01.jpg" title=""><img class="img-thumbnail"  src="upload/shop_04.jpg" style="width: 107px;height: 107px;" alt="" /></a></li> -->
                                    </ul>
                                </div>
                            </div><!-- end col -->
                            <div class="col-md-7 col-sm-7 col-xs-12">
                                <div class="shop-desc">
                                    <h3><?php echo $row_product["product_title"];?> </h3>
                                    <small><i class="fa fa-rupee"></i> <?php echo $row_product["product_price"];?></small>
<!--                                    <div class="rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>-->
                                   

                                    <div class="shopmeta">
                                        <span><strong>Category:</strong> <a href="#"><?php echo $row_category_23["category_name"];?></a></span>
                                        <span><strong>Seller Name:</strong> <a href="#"><?php echo $row_seller["user_name"];?></a></span>
                                        <span><strong>Seller Mobile No:</strong> <a href="#"><?php echo $row_seller["user_mobile"];?></a></span>
                                        <span><strong>Seller Email:</strong> <a href="#"><?php echo $row_seller["user_email"];?></a></span>
                                        <span><strong>QTY:</strong> <a href="#"><?php echo $row_product["product_quantity"];?></a></span>
                                        <span><strong>Address:-</strong> <a href="#">Ahmedabad</a></span>
                                      
                                    </div><!-- end shopmeta -->
                                    <?php 

                                            $query_bidder_winner = mysqli_query($conn,"SELECT * FROM `tbl_bidding` WHERE `product_id`='{$editid}' and is_winner='1'");
                                            $count_winner=mysqli_num_rows($query_bidder_winner);
                                            if($count_winner>0)
                                            {
                                                $row_winner=mysqli_fetch_array($query_bidder_winner);
                                                $query_winner = mysqli_query($conn,"SELECT * FROM `tbl_user_master` where user_id='{$row_winner["user_id"]}'");
                                                $row_user_winner=mysqli_fetch_array($query_winner);
                                                ?>
                                            <table class="table" style="margin-top:15px;">
                                                <thead>
                                                    <th>Winner Name</th>
                                                    <th>Bidding Price</th>
                                                    <?php 
                                                        if(isset($_SESSION["userid"]))
                                                        {
                                                        if($row_winner["user_id"]==$_SESSION["userid"])
                                                        {
                                                            if($row_winner["is_payment"]=="0")
                                                            {
                                                        ?>
                                                    <th>Action</th>
                                                    <?php } } } ?>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                        <?php echo $row_user_winner["user_name"];?>
                                                    </td>
                                                    <td>
                                                    <?php echo $row_winner["bidding_price"];?>
                                                        </td>
                                                        <?php 
                                                        if(isset($_SESSION["userid"]))
                                                        {
                                                        if($row_winner["user_id"]==$_SESSION["userid"])
                                                        {
                                                            if($row_winner["is_payment"]=="0")
                                                            {
                                                        ?>
                                                        <td>
                                                        <a href="payment-add.php?id=<?php echo $row_winner["bidding_id"];?>&amount=<?php echo $row_winner["bidding_price"];?>&seller_id=<?php echo $row_winner["seller_id"];?>" class="btn btn-primary" style="margin:0px;">Payment</a>
                                                        </td>
                                                        <?php } } } ?>
                                                </tr>
                                                </tbody>
                                            </table>
                                                <?php 

                                            }
                                            else{

                                          


                                     if(isset($_SESSION["userid"]))
                                     {
                                    ?>
                                 <a href="bidding-add.php?id=<?php echo $row_product["product_id"];?>" class="btn btn-primary">Add Bidding</a>
                      <?php }  else {?>
                  
                                    <a href="login.php" class="btn btn-primary">First Login</a>
                                    <?php } }?>
                                    <?php 
                                    
                                    $query_bid_prod = mysqli_query($conn,"SELECT * FROM `tbl_bidding` WHERE `product_id`='{$editid}'");
                                    $count_bid=mysqli_num_rows($query_bid_prod);
                                    if($count_bid>0)
                                    {
                                        $query_max_bid = mysqli_query($conn,"SELECT MAX(bidding_price) as bidding_price FROM `tbl_bidding` WHERE `product_id`='{$editid}'");
                                        $row_max_bidding = mysqli_fetch_array($query_max_bid);
                                    ?>
                                    <table class="table" style="margin-top:15px;">
                                        <thead>
                                            <tr>
                                                <th colspan="2">Highest Bidding</th>
                                                
                                                <th><?php echo $row_max_bidding["bidding_price"];?></th>
                                            </tr>
                                            <tr>
                                            <th>Srno</th>
                                            <th>Username</th>
                                            <th>Bidding Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $j=1;
                                            while($row_bid = mysqli_fetch_array($query_bid_prod))
                                            {
                                               
                                               
                                               $query_user_data = mysqli_query($conn,"SELECT * FROM `tbl_user_master` where  user_id='{$row_bid["user_id"]}'");
                                               $get_user = mysqli_fetch_array($query_user_data);
                                            ?>
                                            <tr>
                                                <td><?php echo $j++;?></td>
                                                <td><?php echo $get_user["user_name"];?></td>
                                                <td><?php echo $row_bid["bidding_price"];?></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                    <?php } ?>
<!--                                    <a href="#" class="btn btn-primary">Add to Cart</a>-->

<!--                                    <div class="addwish">
                                        <a href="shop-wishlist.html"><i class="fa fa-heart-o"></i> Add to Wishlist</a>
                                    </div>-->
<!-- end addw -->
                                    

                                </div><!-- end desc -->
                            </div><!-- end col -->
                        </div><!-- end row -->

                        <hr class="invis">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="service-style-1">
                                    <div class="tabbed-widget">
                                        <ul class="nav nav-tabs">
                                            <li class="active"><a data-toggle="tab" href="#home">Descriptions</a></li>
                                            <li><a data-toggle="tab" href="#menu1">Reviews</a></li>
<!--                                            <li><a data-toggle="tab" href="#menu2">Extras</a></li>-->
                                        </ul>

                                        <div class="tab-content">
                                            <div id="home" class="tab-pane fade in active">
<!--                                                <p><img src="upload/shop_01.jpg" class="alignleft" alt=""> Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut</p>
                                                <br>-->
                                                <p><?php echo $row_product["product_details"];?></p>
                                            </div>
                                            <div id="menu1" class="tab-pane fade">
                                                <div id="reviews" class="feedbacks">
                                                    <div>
                                                        <div class="well">
                                                                                                          <?php
                                $query_feed = mysqli_query($conn,"SELECT * FROM `tbl_feedback` where product_id='{$editid}'")or die(mysqli_error($conn));
                                $count1=mysqli_num_rows($query_feed);
                                if($count1>0)
                                {
                                    
                                   while($row_feed = mysqli_fetch_array($query_feed)){
                                    
                                    $query_customer = mysqli_query($conn,"SELECT * FROM `tbl_user_master` where user_id='{$row_feed["user_id"]}'")or die(mysqli_error($conn));
                                     $row_customer = mysqli_fetch_array($query_customer);
                                ?> 
                                                            <div class="media">
                                                                <div class="media-left">
                                                                    <a href="#">
                                                                        <img class="media-object" src="admin/images/user/<?php echo $row_customer["user_photo"];?>" style="width: 100px;height: 100px" alt="Generic placeholder image">
                                                                    </a>
                                                                </div>
                                                                <div class="media-body">
                                                                    <h4 class="media-heading"><?php echo $row_customer["user_name"];?></h4>
                                                                    <div class="time-comment clearfix">
                                                                        <small class="pull-left"><?php echo date("d-m-Y",strtotime($row_feed["feedback_date"]));?></small>
                                                                        <br><br>
                                                                     <div class="rating">
                                                                         <?php
                                        for($x=0;$x<$row_feed["user_rating"];$x++)
                                        {
                                            
                                        ?> 
                                         <i class="fa fa-star" style="color:orange;"></i>
                                        <?php }?>
                                
                                    </div>
<!--                                                                        <a class="pull-right btn btn-primary btn-xs">Reply</a>-->
                                                                    </div><!-- end time-comment -->
                                                                    <p>Crop Quality Is Good. Also Transportation Facility Provide By Farmer IS Good</p>
                                                                </div>
                                                            </div><!-- end media -->

                                 <?php } }else{
                                    echo "No Feedback Found";
                                }?>

                                                            
                                                            <?php if(isset($_SESSION["userid"]))
{
    ?>
                                                            <div class="widget-title">
                                                                <h4>Give Feedback</h4>
                                                                <hr>
                                                            </div>
                                                            <div class="commentform">
                                                                <form method="post" action="#">
                                                                 <input type="hidden" name="user_id" value="<?php echo $_SESSION["userid"];?>">
                                                            <input type="hidden" name="product_id" value="<?php echo $editid;?>">
                                                            <input type="hidden" name="feedback_date" value="<?php echo date("Y-m-d");?>">
                                                                 
                                                                    <select class="form-control" name="user_rating" required=""><option value="" >-Select Rating-</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                    </select>
                                                            <textarea name="feedback_msg" class="form-control" placeholder="Enter Message" required=""></textarea>
                                                                    <input type="submit" name="submit" value="Submit" class="btn btn-primary" />
                                                                </form>
                                                            </div>
                                                            <?php }?>
                                                            <!-- end newsletter -->
                                                        </div><!-- end well -->
                                                    </div><!-- end collapse -->
                                                </div><!-- end reviews -->
                                            </div>
                                            <div id="menu2" class="tab-pane fade">
                                                <p><img src="upload/shop_02.jpg" class="alignleft" alt=""> Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut</p>
                                                <br>
                                                <p>labore et dolore magna aliqua. amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor dipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
                                            </div>
                                        </div>
                                    </div><!-- end tabbed-widget -->
                                </div><!-- end service-style-1 -->
                            </div><!-- end col -->
                        </div><!-- end row -->

                        <hr class="invis">

                        <div class="general-title text-left">
                            <h4>Related Items</h4>
                            <p class="lead">Listed below our awesome shop items!</p>
                        </div><!-- end general title -->

                        <div class="row module-wrapper shop-layout text-center">
                            <?php 
                                $query_product_1 = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where is_delete='0' and is_active='1' limit 3")or die(mysqli_error($conn));
                                    while($row_product_1 = mysqli_fetch_array($query_product_1)){
                                ?>
                                      <div class="col-md-4 col-sm-4 shop-item">
                                <div class="entry">
                                    <img class="img-responsive" src="upload/<?php echo $row_product_1["product_image_path"];?>" style="width: 295px;height: 295px;" alt="">
                                    <div class="magnifier">
                                        <div class="buttons">
<!--                                            <a class="st" rel="bookmark" href="shop-checkout.html"><span class="fa fa-shopping-cart"></span></a>-->
                                               <a class="st" rel="bookmark" href="product-detail.php?pid=<?php echo $row_product_1["product_id"];?>"><span class="fa fa-link"></span></a>
                                        </div>
                                    </div><!-- end magnifier -->
                                </div><!-- end entry -->
                                <h4><a href="product-detail.php?pid=<?php echo $row_product_1["product_id"];?>"><?php echo $row_product_1["product_title"];?></a></h4>
                                <small><i class="fa fa-rupee"></i> <?php echo $row_product_1["product_price"];?></small>
<!--                                <div class="rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star-o"></i>
                                    <span>(12)</span>
                                </div>-->
                            </div><!-- end shop_item -->
                                    <?php }?>
 
                        </div><!-- end row -->
                    </div><!-- end content -->
                </div><!-- end row -->
            </div><!-- end container -->
        </section><!-- end section -->

        <?php
      include 'themepart/footer.php';
      ?>
    </div><!-- end wrapper -->
  <?php
      include 'themepart/footer-script.php';
      ?>


    <script src="js/jquery.prettyPhoto.js"></script>
    <script type="text/javascript">
        (function($) {
        "use strict";
        jQuery('a[data-gal]').each(function() {
        jQuery(this).attr('rel', jQuery(this).data('gal')); });     
        jQuery("a[data-rel^='prettyPhoto']").prettyPhoto({animationSpeed:'slow',theme:'light_square',slideshow:true,overlay_gallery: true,social_tools:false,deeplinking:false});
        })(jQuery);
    </script>

</body>


</html>