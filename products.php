<?php
include "admin/class/at-class.php";
$page_title = "Products";

if(isset($_GET["cid"]))
{
   $cid =$_GET["cid"];
    $search_cat = "and category_id='{$cid}'";
}
else{
    $search_cat ="";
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

    <title><?php echo $page_title;?> | <?php echo $project_title;?></title>

      <?php include 'themepart/header-script.php'; ?>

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
                    <div id="content" class="col-md-8 col-sm-12 col-xs-12 pull-right">
<!--                        <div class="shop-top row clearfix">
                            <div class="title-area pull-left">
                                <p>Showing 1–9 of 23 results</p>
                            </div> /.pull-right 
                            <div class="pull-right">
                                <select class="selectpicker" data-style="btn-primary">
                                    <option value="menu_order" >Default sorting</option>
                                    <option value="popularity" >Sort by popularity</option>
                                    <option value="rating" >Sort by average rating</option>
                                    <option value="date" >Sort by newness</option>
                                    <option value="price" >Sort by price: low to high</option>
                                    <option value="price-desc" >Sort by price: high to low</option> 
                                </select>           
                            </div> /.pull-right 
                        </div> end shop top -->

                        <div class="blog-wrapper">
                            <div class="row module-wrapper shop-layout text-center">
                                
                                <?php 
                                $query_product = mysqli_query($conn,"SELECT * FROM `tbl_product_master` where is_delete='0' and is_active='1' $search_cat")or die(mysqli_error($conn));
                                
                               $count = mysqli_num_rows($query_product);
                               if($count>0)
                               {
                                   
                           
                                
                                
                                while($row_product = mysqli_fetch_array($query_product)){


                                    $query_bid = mysqli_query($conn,"SELECT * FROM `tbl_bidding` where product_id='{$row_product["product_id"]}' and is_winner='1' ");
                                    $count_bid=mysqli_num_rows($query_bid);
                                    if($count_bid>0)
                                    {
                                        $live="closed";
                                    }
                                    else{
                                    $live="live";
                                    }


                                    $query_seller = mysqli_query($conn,"select * from tbl_user_master where user_id='{$row_product["user_id"]}'");
                                    $row_seller = mysqli_fetch_array($query_seller);
                                ?>
                                   <div class="col-md-6 col-sm-6 shop-item">
                                    <div class="entry">
                                        <img class="img-responsive" src="upload/<?php echo $row_product["product_image_path"];?>" style="width: 328px;height: 328px;" alt="">
                                        <div class="magnifier">
                                            <div class="buttons">
<!--                                                <a class="st" rel="bookmark" href="sh"><span class="fa fa-shopping-cart"></span></a>-->
                                                <a class="st" rel="bookmark" href="product-detail.php?pid=<?php echo $row_product["product_id"];?>"><span class="fa fa-link"></span></a>
                                            </div>
                                        </div><!-- end magnifier -->
                                    </div><!-- end entry -->
                                    <h4><a href="product-detail.php?pid=<?php echo $row_product["product_id"];?>"><?php echo $row_product["product_title"];?></a></h4>
                                    <!-- <small><i class="fa fa-rupee"></i> <?php echo $row_product["product_price"];?></small> -->
                                    <small><i class="fa fa-user"></i> <?php echo $row_seller["user_name"];?></small>
                                    <small > Auction <?php echo $live;?></small>
<!--                                    <div class="rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-o"></i>
                                        <span>(12)</span>
                                    </div>-->
                                </div><!-- end shop_item -->
                               <?php }}else{
                                   echo "<h1>No Record Found</h1>";
                               }?>
                                
                          

                            </div><!-- end row -->
                        </div><!-- end blog-wrapper -->

<!--                        <hr class="invis">-->

<!--                        <nav class="pagi clearfix text-center">
                            <ul class="pagination">
                                <li><a href="#">1</a></li>
                                <li><a href="#">2</a></li>
                                <li><a href="#">3</a></li>
                                <li><a href="#">4</a></li>
                                <li><a href="#">5</a></li>
                            </ul>
                        </nav>-->
                    </div><!-- end content -->

                    <div id="sidebar" class="col-md-4 col-sm-12 col-xs-12">

<!--                        <div class="widget">
                            <div class="widget-title">
                                <h4>Recent posts</h4>
                                <hr>
                            </div> end title 

                            <div class="recent-post-widget">
                                <ul class="recent-posts">
                                    <li>
                                        <p><a href="blog-single-1.html" title=""><img src="upload/blog_01.jpg" alt="" class="alignleft">How to find best garden party?</a></p>
                                        <span>12 May 2014</span>
                                    </li>
                                    <li>
                                        <p><a href="blog-single-1.html" title=""><img src="upload/blog_02.jpg" alt="" class="alignleft">What About Your New Website?</a></p>
                                        <span>06 May 2014</span>
                                    </li>
                                    <li>
                                        <p><a href="blog-single-1.html" title=""><img src="upload/blog_03.jpg" alt="" class="alignleft">We Will Help You About Your Pool Health</a></p>
                                        <span>06 May 2014</span>
                                    </li>
                                </ul> end latest-tweet 
                            </div> end twitter-widget 
                        </div> end widget -->

                        <div class="widget">
                            <div class="widget-title">
                                <h4>Categories</h4>
                                <hr>
                            </div><!-- end title -->

                            <div class="cats-widget">
                                <ul>
                                    <?php 
                                    $query_category = mysqli_query($conn,"SELECT * FROM `tbl_category`")or die(mysqli_error($conn));
                                    
                                    while($row_category = mysqli_fetch_array($query_category))
                                    {
                                    ?>
                                    <li><a href="products.php?cid=<?php echo $row_category["category_id"];?>" title=""><?php echo $row_category["category_name"];?></a></li>
                                    <?php }?>
                     
                                </ul><!-- end latest-tweet -->
                            </div><!-- end twitter-widget -->
                        </div><!-- end widget -->


                  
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

</body>


</html>