<?php require_once('header.php'); ?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row)
{
    $cta_title = $row['cta_title'];
    $cta_content = $row['cta_content'];
    $cta_read_more_text = $row['cta_read_more_text'];
    $cta_read_more_url = $row['cta_read_more_url'];
    $cta_photo = $row['cta_photo'];
    $featured_product_title = $row['featured_product_title'];
    $featured_product_subtitle = $row['featured_product_subtitle'];
    $latest_product_title = $row['latest_product_title'];
    $latest_product_subtitle = $row['latest_product_subtitle'];
    $popular_product_title = $row['popular_product_title'];
    $popular_product_subtitle = $row['popular_product_subtitle'];
    $total_featured_product_home = $row['total_featured_product_home'];
    $total_latest_product_home = $row['total_latest_product_home'];
    $total_popular_product_home = $row['total_popular_product_home'];
    $home_service_on_off = $row['home_service_on_off'];
    $home_welcome_on_off = $row['home_welcome_on_off'];
    $home_featured_product_on_off = $row['home_featured_product_on_off'];
    $home_latest_product_on_off = $row['home_latest_product_on_off'];
    $home_popular_product_on_off = $row['home_popular_product_on_off'];
    $blog_title = $row['blog_title'];
    $blog_subtitle = $row['blog_subtitle'];
}


?>
<style>.offer-badge{
 position:absolute;
 top:10px;
 left:10px;
 background:#96796d;
 color:white;
 padding:5px 12px;
 font-size:12px;
 border-radius:20px;
 z-index:5;
}</style>
<div id="bootstrap-touch-slider" class="carousel bs-slider fade control-round indicators-line" data-ride="carousel" data-pause="hover" data-interval="false" >

    <!-- Indicators -->
    <ol class="carousel-indicators">
        <?php
        $i=0;
        $statement = $pdo->prepare("SELECT * FROM tbl_slider");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($result as $row) {            
            ?>
            <li data-target="#bootstrap-touch-slider" data-slide-to="<?php echo $i; ?>" <?php if($i==0) {echo 'class="active"';} ?>></li>
            <?php
            $i++;
        }
        ?>
    </ol>

    <!-- Wrapper For Slides -->
    <div class="carousel-inner" role="listbox">

        <?php
        $i=0;
        $statement = $pdo->prepare("SELECT * FROM tbl_slider");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($result as $row) {            
            ?>
            <div class="item <?php if($i==0) {echo 'active';} ?>" style="background-image:url(assets/uploads/<?php echo $row['photo']; ?>);">
               <!-- <div class="bs-slider-overlay"></div>-->
                <div class="container">
                    <div class="row">
                        <div class="slide-text <?php if($row['position'] == 'Left') {echo 'slide_style_left';} elseif($row['position'] == 'Center') {echo 'slide_style_center';} elseif($row['position'] == 'Right') {echo 'slide_style_right';} ?>">
                            <h1 data-animation="animated <?php if($row['position'] == 'Left') {echo 'zoomInLeft';} elseif($row['position'] == 'Center') {echo 'flipInX';} elseif($row['position'] == 'Right') {echo 'zoomInRight';} ?>"><?php echo $row['heading']; ?></h1>
                            <p data-animation="animated <?php if($row['position'] == 'Left') {echo 'fadeInLeft';} elseif($row['position'] == 'Center') {echo 'fadeInDown';} elseif($row['position'] == 'Right') {echo 'fadeInRight';} ?>"><?php echo nl2br($row['content']); ?></p>
                            <!--<a href="<?php echo $row['button_url']; ?>" target="_blank"  class="btn btn-primary" data-animation="animated <?php if($row['position'] == 'Left') {echo 'fadeInLeft';} elseif($row['position'] == 'Center') {echo 'fadeInDown';} elseif($row['position'] == 'Right') {echo 'fadeInRight';} ?>"><?php echo $row['button_text']; ?></a>-->
                        </div>
                    </div>
                </div>
            </div>
            <?php
            $i++;
        }
        ?>
    </div>

    <!-- Slider Left Control -->
    <a class="left carousel-control" href="#bootstrap-touch-slider" role="button" data-slide="prev">
        <span class="fa fa-angle-left" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>

    <!-- Slider Right Control -->
    <a class="right carousel-control" href="#bootstrap-touch-slider" role="button" data-slide="next">
        <span class="fa fa-angle-right" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>

</div>
<style>.collection-section {
    padding: 60px 0;
}

.collection-box {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    height: 280px;   /* 🔥 SAME HEIGHT FOR ALL */
    margin-bottom: 25px;
}

.collection-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;   /* 🔥 IMAGE AUTO CROP */
}

.collection-content {
    position: absolute;
    top: 50%;
    left: 40px;
    transform: translateY(-50%);
    max-width: 60%;
}

.collection-content span {
    font-size: 14px;
    color: #555;
}

.collection-content h2 {
    font-size: 30px;
    font-weight: 700;
    margin: 8px 0 15px;
}

.collection-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #f28c52;
    color: #fff;
    font-weight: 600;
    border-radius: 5px;
    text-decoration: none;
}

.collection-btn:hover {
    background: #000;
    color: #fff;
}.collection-box::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.35);
    opacity: 0;
    transition: 0.4s;
}

.collection-box:hover::after {
    opacity: 1;
}

.collection-box img {
    transition: transform 0.6s ease;
}

.collection-box:hover img {
    transform: scale(1.1);
}

.collection-content {
    z-index: 2;
}

.collection-btn {
    transition: 0.3s;
     background-color: #96796d
}

.collection-box:hover .collection-btn {
    background: #fff;
    color: #000;
}
.collection-box.large {
    height: 300px;
}

.collection-box.small {
    height: 180px;
}

.collection-content h2 {
    font-size: 26px;
}

.collection-box.small .collection-content h2 {
    font-size: 20px;
}



</style>

<div class="collection-section fade-in slide-right">
    <div class="container">
        <center><h2>OUR CATEGORIES</h2></center><br>

        <!-- ROW 1 : 2 BIG -->
        <div class="row">
            <div class="col-md-6">
                <div class="collection-box large">
                    <img src="assets/uploads/g.jpeg">
                    <div class="collection-content">
                        <span>SAVE 40%</span>
                        <h2>WOMEN</h2>
                        <a href="product-category.php?id=2&type=top-category" class="collection-btn">SHOP NOW →</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="collection-box large">
                    <img src="assets/uploads/male.jpeg">
                    <div class="collection-content">
                        <span>SAVE 30%</span>
                        <h2>MEN</h2>
                        <a href="product-category.php?id=1&type=top-category" class="collection-btn">SHOP NOW →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 2 : 3 SMALL -->
        <div class="row">
            <div class="col-md-4">
                <div class="collection-box small">
                    <img src="assets/uploads/kids.jpeg">
                    <div class="collection-content">
                        <span>10% OFF</span>
                        <h2>KIDS</h2>
                        <a href="product-category.php?id=3&type=top-category" class="collection-btn">SHOP →</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="collection-box small">
                    <img src="assets/uploads/ele.jpeg">
                    <div class="collection-content">
                        <span>20% OFF</span>
                        <h2>ELECTRONICS</h2>
                        <a href="product-category.php?id=4&type=top-category" class="collection-btn">SHOP →</a>
                    </div>
                </div>
            </div>

            <!-- 5th BOX (Best Deal / Repeat / Offer) -->
            <div class="col-md-4">
                <div class="collection-box small">
                    <img src="assets/uploads/hou.jpg">
                    <div class="collection-content">
                        <span>25% OFF</span>
                        <h2>HOUSEHOLD</h2>
                        <a href="product-category.php?id=5&type=top-category" class="collection-btn">SHOP →</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?php if($home_service_on_off == 1): ?>
<div class="service bg-gray slide-left">
    <div class="container">
        <div class="row">
            <?php
                $statement = $pdo->prepare("SELECT * FROM tbl_service");
                $statement->execute();
                $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                foreach ($result as $row) {
                    ?>
                    <div class="col-md-4">
                        <div class="item">
                            <div class="photo"><img src="assets/uploads/<?php echo $row['photo']; ?>" width="150px" alt="<?php echo $row['title']; ?>"></div>
                            <h3><?php echo $row['title']; ?></h3>
                            <p>
                                <?php echo nl2br($row['content']); ?>
                            </p>
                        </div>
                    </div>
                    <?php
                }
            ?>
        </div>
    </div>
</div>
<style>
    .product .text p a{
    background-color:#96796d !important;
}
.product .text p a:hover{
    background-color:#7f6157 !important;
}

</style>
<?php endif; ?>

<?php if($home_featured_product_on_off == 1): ?>
<div class="product pt_70 pb_70 fade-in zoom-in">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="headline">
                    <h2><?php echo $featured_product_title; ?></h2>
                    <h3><?php echo $featured_product_subtitle; ?></h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">

                <div class="product-carousel">
                    
                    <?php
                    $statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_is_featured=? AND p_is_active=? LIMIT ".$total_featured_product_home);
                    $statement->execute(array(1,1));
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                    foreach ($result as $row) {
                        ?>
                        <div class="item">
                            <div class="thumb">
                                <div class="photo" style="background-image:url(assets/uploads/<?php echo $row['p_featured_photo']; ?>);"></div>
                                <div class="overlay"></div>

                                <?php if($row['offer_type'] != ""): ?>
                                <div class="offer-badge"><?php echo $row['offer_label']; ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="text">
                                <h3><a href="product.php?id=<?php echo $row['p_id']; ?>"><?php echo $row['p_name']; ?></a></h3>
<?php
$mrp = $row['p_old_price'];
$current_price = $row['p_current_price'];
$final_price = $current_price;

if($row['offer_type']=="percent" && $row['offer_value']>0){
    $final_price = round($current_price - ($current_price * $row['offer_value'] / 100));
}
?>

<h4>
    ₹<?php echo $final_price; ?>

    <?php if($row['offer_value']>0): ?>
        <del>₹<?php echo $current_price; ?></del>
    <?php endif; ?>
</h4>

                                </h4>

                                <div class="rating">
                                    <?php
                                    $t_rating = 0;
                                    $statement1 = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=?");
                                    $statement1->execute(array($row['p_id']));
                                    $tot_rating = $statement1->rowCount();
                                    if($tot_rating == 0) {
                                        $avg_rating = 0;
                                    } else {
                                        $result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($result1 as $row1) {
                                            $t_rating += $row1['rating'];
                                        }
                                        $avg_rating = $t_rating / $tot_rating;
                                    }

                                    if($avg_rating == 0){
                                        echo '';
                                    } elseif($avg_rating == 1.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star-half-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>';
                                    } elseif($avg_rating == 2.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>';
                                    } elseif($avg_rating == 3.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-o"></i><i class="fa fa-star-o"></i>';
                                    } elseif($avg_rating == 4.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-o"></i>';
                                    } else {
                                        for($i=1;$i<=5;$i++){
                                            echo ($i <= $avg_rating) ? '<i class="fa fa-star"></i>' : '<i class="fa fa-star-o"></i>';
                                        }
                                    }
                                    ?>
                                </div>

                                <?php if($row['p_qty'] == 0): ?>
                                    <div class="out-of-stock">
                                        <div class="inner">Out Of Stock</div>
                                    </div>
                                <?php else: ?>
                                    <p><a href="product.php?id=<?php echo $row['p_id']; ?>"><i class="fa fa-shopping-cart"></i> Add to Cart</a></p>
                                <?php endif; ?>

                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<style>
/* Parallax Banner Section */
/* ===== PARALLAX BANNER ===== */
.pet-parallax {
    position: relative;
    overflow: hidden;
}

/* Banner height control */
.full-banner.parallax {
    background-attachment: fixed;
    background-size: cover;
    background-position: center;
    height: 300px;
    display: flex;
    align-items: center;
     width:100%;
    overflow:hidden;
}

/* COMMON TEXT */
.banner-contain {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: all 0.9s ease;
}

/* RIGHT TEXT (GIRL) */
.p-right .banner-contain {
    right: 8%;
    text-align: left;
    transform: translate(50px, -50%);
}

/* LEFT TEXT (BOY) */
.p-left .banner-contain {
    left: 8%;
    text-align: left;
    transform: translate(-50px, -50%);
}

/* TEXT APPEAR */
.banner-contain.visible {
    opacity: 1;
    transform: translate(0, -50%);
}

/* FONT STYLE (IMAGE JEVA) */
.banner-contain h2 {
    font-size: 72px;
    color: #e85a8b;
    margin: 0;
    font-weight: 700;
}

.banner-contain h3 {
    font-size: 34px;
    color: #111;
    letter-spacing: 2px;
    margin: 10px 0 5px;
}

.banner-contain h4 {
    font-size: 14px;
    letter-spacing: 3px;
    color: #444;
}

/* MOBILE SAFE */
@media(max-width:768px){
    .banner-contain {
        left: 30px !important;
        right: auto !important;
        text-align: left;
    }
}

</style>



<section class="p-0 pet-parallax">
    <div class="full-banner section-space parallax p-right"
         style="background-image: url('assets/uploads/g13.jpg');">
        <div class="banner-contain">
            <h2>2026</h2>
            <h3>FASHION TRENDS</h3>
            <h4>SPECIAL OFFER</h4>
        </div>
    </div>
</section>

<section class="p-0 pet-parallax">
    <div class="full-banner section-space parallax p-left"
         style="background-image: url('assets/uploads/b1.jpg');">
        <div class="banner-contain">
            <h2>2026</h2>
            <h3>FASHION TRENDS</h3>
            <h4>SPECIAL OFFER</h4>
        </div>
    </div>
</section>


<script>
// Text Animation on Scroll
function animateBanners() {
    const banners = document.querySelectorAll('.banner-contain');
    banners.forEach(banner => {
        const rect = banner.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
            banner.classList.add('visible');
        }
    });
}

window.addEventListener('scroll', animateBanners);
window.addEventListener('load', animateBanners);
</script>



<?php if($home_latest_product_on_off == 1): ?> 
<div class="product pt_70 pb_30 fade-in zoom-in">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="headline">
                    <h2><?php echo $latest_product_title; ?></h2>
                    <h3><?php echo $latest_product_subtitle; ?></h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="product-carousel">

                    <?php
                    $statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_is_active=? ORDER BY p_id DESC LIMIT ".$total_latest_product_home);
                    $statement->execute(array(1));
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                    foreach ($result as $row) {
                        ?>
                        <div class="item">
                            <div class="thumb">
                                <div class="photo" style="background-image:url(assets/uploads/<?php echo $row['p_featured_photo']; ?>);"></div>
                                <div class="overlay"></div>

                                <?php if($row['offer_type'] != ""): ?>
                                <div class="offer-badge"><?php echo $row['offer_label']; ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="text">
                                <h3><a href="product.php?id=<?php echo $row['p_id']; ?>"><?php echo $row['p_name']; ?></a></h3>
<?php
$mrp = $row['p_old_price'];
$current_price = $row['p_current_price'];
$final_price = $current_price;

if($row['offer_type']=="percent" && $row['offer_value']>0){
    $final_price = round($current_price - ($current_price * $row['offer_value'] / 100));
}
?>

<h4>
    ₹<?php echo $final_price; ?>

    <?php if($row['offer_value']>0): ?>
        <del>₹<?php echo $current_price; ?></del>
    <?php endif; ?>
</h4>


                                <div class="rating">
                                    <?php
                                    $t_rating = 0;
                                    $statement1 = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=?");
                                    $statement1->execute(array($row['p_id']));
                                    $tot_rating = $statement1->rowCount();
                                    if($tot_rating == 0) {
                                        $avg_rating = 0;
                                    } else {
                                        $result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($result1 as $row1) {
                                            $t_rating += $row1['rating'];
                                        }
                                        $avg_rating = $t_rating / $tot_rating;
                                    }

                                    if($avg_rating == 0){
                                        echo '';
                                    } elseif($avg_rating == 1.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star-half-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>';
                                    } elseif($avg_rating == 2.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>';
                                    } elseif($avg_rating == 3.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-o"></i><i class="fa fa-star-o"></i>';
                                    } elseif($avg_rating == 4.5){
                                        echo '<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-o"></i>';
                                    } else {
                                        for($i=1;$i<=5;$i++){
                                            echo ($i <= $avg_rating) ? '<i class="fa fa-star"></i>' : '<i class="fa fa-star-o"></i>';
                                        }
                                    }
                                    ?>
                                </div>

                                <?php if($row['p_qty'] == 0): ?>
                                    <div class="out-of-stock">
                                        <div class="inner">Out Of Stock</div>
                                    </div>
                                <?php else: ?>
                                    <p><a href="product.php?id=<?php echo $row['p_id']; ?>"><i class="fa fa-shopping-cart"></i> Add to Cart</a></p>
                                <?php endif; ?>

                            </div>
                        </div>
                        <?php
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<section class="bg-gray section-b-space fade-in rotate-in">
    <div class="category-wrapper">

        <button class="cat-arrow prev" onclick="moveSlide(-1)">&#10094;</button>
        <button class="cat-arrow next" onclick="moveSlide(1)">&#10095;</button>

        <div class="category-slider" id="catSlider">

            <!-- ITEM 1 -->
            <div class="cat-item">
                <a href="product-category.php?id=33&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e2.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/f1.png)"></div>
                    </div>
                    <h4>Top Wear</h4>
                </a>
            </div>

            <!-- ITEM 2 -->
            <div class="cat-item">
                <a href="product-category.php?id=9&type=mid-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e7.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/m1.png)"></div>
                    </div>
                    <h4>Shirt</h4>
                </a>
            </div>

            <!-- ITEM 3 -->
            <div class="cat-item">
                <a href="search-result.php?_csrf=b05e692c2e10b1910d1466188b534aac&search_text=sunglasses">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e8.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/gk.png)"></div>
                    </div>
                    <h4>Goggles</h4>
                </a>
            </div>

            <!-- ITEM 4 -->
            <div class="cat-item">
                <a href="product-category.php?id=39&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e5.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/per1.png)"></div>
                    </div>
                    <h4>Fragrance</h4>
                </a>
            </div>

            <!-- ITEM 5 -->
            <div class="cat-item">
                <a href="product-category.php?id=14&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e3.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/fm.png)"></div>
                    </div>
                    <h4>Sports / Active</h4>
                </a>
            </div>
               <div class="cat-item">
                <a href="product-category.php?id=60&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e6.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/bags.png)"></div>
                    </div>
                    <h4>Bags</h4>
                </a>
            </div>
             <!-- ITEM 2 -->
            <div class="cat-item">
                <a href="search-result.php?_csrf=b05e692c2e10b1910d1466188b534aac&search_text=SHOES">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e2.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/gh1.png)"></div>
                    </div>
                    <h4>Footwear</h4>
                </a>
            </div>

          <!-- ITEM 1 -->
            <div class="cat-item">
                <a href="product-category.php?id=33&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e2.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/f1.png)"></div>
                    </div>
                    <h4>Top Wear</h4>
                </a>
            </div>

            <!-- ITEM 2 -->
            <div class="cat-item">
                <a href="product-category.php?id=9&type=mid-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e7.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/m1.png)"></div>
                    </div>
                    <h4>Shirt</h4>
                </a>
            </div>

            <!-- ITEM 3 -->
            <div class="cat-item">
                <a href="search-result.php?_csrf=b05e692c2e10b1910d1466188b534aac&search_text=sunglasses">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e8.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/gk.png)"></div>
                    </div>
                    <h4>Goggles</h4>
                </a>
            </div>

            <!-- ITEM 4 -->
            <div class="cat-item">
                <a href="product-category.php?id=39&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e5.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/per1.png)"></div>
                    </div>
                    <h4>Fragrance</h4>
                </a>
            </div>

            <!-- ITEM 5 -->
            <div class="cat-item">
                <a href="product-category.php?id=14&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e3.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/fm.png)"></div>
                    </div>
                    <h4>Sports / Active</h4>
                </a>
            </div>
               <div class="cat-item">
                <a href="product-category.php?id=60&type=end-category">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e6.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/bags.png)"></div>
                    </div>
                    <h4>Bags</h4>
                </a>
            </div>
             <!-- ITEM 2 -->
            <div class="cat-item">
                <a href="search-result.php?_csrf=b05e692c2e10b1910d1466188b534aac&search_text=SHOES">
                    <div class="pattern-bg" style="--bg:url(assets/uploads/e2.png)">
                        <div class="img-sec" style="background-image:url(assets/uploads/gh1.png)"></div>
                    </div>
                    <h4>Footwear</h4>
                </a>
            </div>

           
        </div>
    </div>
        </section>
<style>
    .section-b-space {
    padding: 60px 0;
    background: #f9f9f9;
}

.category-wrapper {
    position: relative;
    padding: 0 70px;
    overflow: hidden;
      max-width: 100%;
}

.category-slider {
    display: flex;
    gap: 30px;
    transition: transform 0.5s ease;
}

.cat-item {
    min-width: 180px;
    flex-shrink: 0;
    text-align: center;
}

.pattern-bg {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* 🔥 DIFFERENT BACKGROUND IMAGE */
.pattern-bg::before {
    content: "";
    position: absolute;
    inset: -6%;
    border-radius: 50%;
    background-image: var(--bg);
    background-size: cover;
    background-position: center;
    z-index: 1;
    transition: transform 0.6s ease;
}

.img-sec {
     width: 100%;              /* 🔥 image thodi moti */
    height: 100%;
    border-radius: 50%;
    background-size: cover;
    background-position: center bottom; /* 🔥 niche touch jevu */
    position: relative;
    z-index: 2;
    margin-top: 15px;        /* 🔥 image niche push */
    transition: transform 0.6s ease;
}

/* HOVER */
.cat-item:hover .img-sec {
    transform: scale(1.1);
}

.cat-item:hover .pattern-bg::before {
    transform: scale(1.2) rotate(12deg);
}

h4 {
    margin-top: 12px;
    font-weight: 600;
}

/* ARROWS */
.cat-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: none;
    background: #fff;
    font-size: 26px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    cursor: pointer;
    z-index: 9999;
}

.cat-arrow.prev { left: 10px; }
.cat-arrow.next { right: 10px; }

@media(max-width:576px) {
    .pattern-bg {
        width: 120px;
        height: 120px;
    }
    .cat-item {
        min-width: 160px;
    }
}

</style>
<script>
let currentX = 0;
const step = 220;

function moveSlide(dir) {
    const slider = document.getElementById("catSlider");
    const maxScroll = slider.scrollWidth - slider.parentElement.offsetWidth;

    currentX += dir * step;

    if (currentX < 0) currentX = 0;
    if (currentX > maxScroll) currentX = maxScroll;

    slider.style.transform = `translateX(-${currentX}px)`;
}
</script>





<?php if($home_popular_product_on_off == 1): ?>
<div class="product pt_70 pb_70 fade-in slide-right">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="headline">
                    <h2><?php echo $popular_product_title; ?></h2>
                    <h3><?php echo $popular_product_subtitle; ?></h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">

                <div class="product-carousel">

                    <?php
                    $statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_is_active=? ORDER BY p_total_view DESC LIMIT ".$total_popular_product_home);
                    $statement->execute(array(1));
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                    foreach ($result as $row) {
                        ?>
                        <div class="item">
                            <div class="thumb">
                                <div class="photo" style="background-image:url(assets/uploads/<?php echo $row['p_featured_photo']; ?>);"></div>
                                <div class="overlay"></div>
                            </div>
                            <div class="text">
                                <h3><a href="product.php?id=<?php echo $row['p_id']; ?>"><?php echo $row['p_name']; ?></a></h3>
                             <?php
$mrp = $row['p_old_price'];
$current_price = $row['p_current_price'];
$final_price = $current_price;

if($row['offer_type']=="percent" && $row['offer_value']>0){
    $final_price = round($current_price - ($current_price * $row['offer_value'] / 100));
}
?>

<h4>
    ₹<?php echo $final_price; ?>

    <?php if($row['offer_value']>0): ?>
        <del>₹<?php echo $current_price; ?></del>
    <?php endif; ?>
</h4>



                                <div class="rating">
                                    <?php
                                    $t_rating = 0;
                                    $statement1 = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=?");
                                    $statement1->execute(array($row['p_id']));
                                    $tot_rating = $statement1->rowCount();
                                    if($tot_rating == 0) {
                                        $avg_rating = 0;
                                    } else {
                                        $result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($result1 as $row1) {
                                            $t_rating = $t_rating + $row1['rating'];
                                        }
                                        $avg_rating = $t_rating / $tot_rating;
                                    }
                                    ?>
                                    <?php
                                    if($avg_rating == 0) {
                                        echo '';
                                    }
                                    elseif($avg_rating == 1.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    } 
                                    elseif($avg_rating == 2.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    }
                                    elseif($avg_rating == 3.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    }
                                    elseif($avg_rating == 4.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                        ';
                                    }
                                    else {
                                        for($i=1;$i<=5;$i++) {
                                            ?>
                                            <?php if($i>$avg_rating): ?>
                                                <i class="fa fa-star-o"></i>
                                            <?php else: ?>
                                                <i class="fa fa-star"></i>
                                            <?php endif; ?>
                                            <?php
                                        }
                                    }
                                    ?>
                                </div>
                                <?php if($row['p_qty'] == 0): ?>
                                    <div class="out-of-stock">
                                        <div class="inner">
                                            Out Of Stock
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p><a href="product.php?id=<?php echo $row['p_id']; ?>"><i class="fa fa-shopping-cart"></i> Add to Cart</a></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                    ?>

                </div>

            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<style>
    .banner-slider{
  position:relative;
  width:100%;
  height:530px;
  overflow:hidden;
}

.slide{
  position:absolute;
  inset:0;
  background-size:contain;
  background-position:center;
  background-repeat:no-repeat;
  opacity:0;
  transition:opacity 1s ease;
  cursor:pointer;
}

.slide.active{
  opacity:1;
  z-index:1;
}



.offer-content{
  background:rgba(255,255,255,0.6);
  padding:25px;
  border-radius:15px;
  max-width:450px;
}

.offer-content h4{
  font-size:14px;
  background:#fff;
  display:inline-block;
  padding:4px 12px;
  border-radius:20px;
  font-weight:bold;
}

.offer-content h2{
  font-size:30px;
  margin:10px 0;
}

.offer-content p{
  font-size:20px;
}

.offer-content span{
  color:#e6005c;
  font-weight:bold;
  font-size:28px;
}

.shop-btn{
  display:inline-block;
  margin-top:15px;
  background:#e6005c;
  color:white;
  padding:10px 25px;
  border-radius:30px;
  text-decoration:none;
  font-weight:bold;
}

.shop-btn:hover{
  background:#c4004d;
}

/* arrows */
.arrow{
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  font-size:28px;
  color:white;
  background:rgba(0,0,0,0.4);
  padding:10px 15px;
  border-radius:50%;
  cursor:pointer;
  user-select:none;
}
.banner-slider{
  position:relative;
  width:100%;
  height:530px;
  overflow:hidden;
}

.slide{
  position:absolute;
  inset:0;
  background-size:cover;
  background-position:center;
  opacity:0;
  transform:scale(1.05);
  transition:opacity 1s ease, transform 1.2s ease;
}

.slide.active{
  opacity:1;
  transform:scale(1);
  z-index:1;
}
.slider-dots{
  position:absolute;
  bottom:18px;
  left:50%;
  transform:translateX(-50%);
  display:flex;
  gap:12px;
  z-index:10;
}

.slider-dots span{
  width:10px;
  height:10px;
  border-radius:50%;
  background:#bbb;
  cursor:pointer;
  transition:0.4s;
}

.slider-dots span.active{
  width:26px;
  border-radius:20px;
  background:#111;
}


</style>
<section class="banner-slider fade-in zoom-in">

  <div class="slide active" data-link="product-category.php?id=40&type=end-category" style="background-image:url('assets/uploads/b6.jpg');">
    
  </div>

  <div class="slide" data-link="product-category.php?id=64&type=end-category" style="background-image:url('assets/uploads/b8.jpg');">
   
  </div>
<div class="slide" data-link="product-category.php?id=50&type=end-category"style="background-image:url('assets/uploads/b2.png');">
   
  </div>
  <div class="slide" data-link="product-category.php?id=15&type=end-category"style="background-image:url('assets/uploads/b7.png');">
   
  </div>
  <!-- arrows -->
  <div class="slider-dots">
    <span class="active" onclick="goSlide(0)"></span>
    <span onclick="goSlide(1)"></span>
    <span onclick="goSlide(2)"></span>
    <span onclick="goSlide(3)"></span>
  </div>

</section>
<script>let slides = document.querySelectorAll('.slide');
let dots = document.querySelectorAll('.slider-dots span');
let index = 0;
let interval;

function showSlide(i){
  slides.forEach(s => s.classList.remove('active'));
  dots.forEach(d => d.classList.remove('active'));

  slides[i].classList.add('active');
  dots[i].classList.add('active');
  index = i;
}

function goSlide(i){
  showSlide(i);
  restartAutoSlide();
}

function startAutoSlide(){
  interval = setInterval(()=>{
    index = (index + 1) % slides.length;
    showSlide(index);
  }, 4000);
}

function restartAutoSlide(){
  clearInterval(interval);
  startAutoSlide();
}

const banner = document.querySelector('.banner-slider');
banner.addEventListener('mouseenter', ()=> clearInterval(interval));
banner.addEventListener('mouseleave', startAutoSlide);

startAutoSlide();

slides.forEach(slide=>{
  slide.addEventListener('click', ()=>{
    let link = slide.getAttribute('data-link');
    if(link){
      window.location.href = link;
    }
  });
});

</script> 






<style>
   .blog {
    text-align: center;
}

.blog .headline h1 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
    text-align: center;
}

.blog .headline h3 {
    font-size: 16px;
    color: #555;
    text-align: center;
    margin-bottom: 40px;
}

/* Blog Card */
.blog-item {
    background: #fff;
    padding: 15px;
    text-align: center;
}

.blog-item {
    position: relative;
}

.blog-item .photo {
    position: relative;
}

.blog-item .photo::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    opacity: 0;
    transition: 0.4s;
}

.blog-item:hover .photo::after {
    opacity: 1;
}

.blog-item h3 {
    margin-top: 15px;
    font-size: 18px;
    text-align: center;
}

.blog-item p {
    font-size: 14px;
    color: #666;
}

.blog-item a {
    display: inline-block;
    margin-top: 10px;
    color: #007bff;
    transition: 0.3s;
}

.blog-item a:hover {
    color: #000;
    text-decoration: underline;
}



</style>

<div class="blog bg-gray pt_70 pb_70 fade-in silde-right">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="headline">
                    <h2><?php echo $blog_title; ?></h2>
                    <h3><?php echo $blog_subtitle; ?></h3>
                </div>
            </div>
        </div>

        <div class="row">
            <?php
            $statement = $pdo->prepare("SELECT * FROM tbl_blog WHERE status=1 ORDER BY id  LIMIT 3");
            $statement->execute();
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
            foreach ($result as $row):
            ?>
            <div class="col-md-4">
                <div class="blog-carousel">
                <div class="blog-item">
                    <div class="photo">
                        <img src="assets/uploads/<?php echo $row['photo']; ?>" alt="" class="img-responsive">
                    </div>
                    <h3><?php echo $row['title']; ?></h3>
                    <p>
                        <?php echo substr($row['content'],0,120).'...'; ?>
                    </p>
                    <a href="blog.php?id=<?php echo $row['id']; ?>">Read More</a>
                </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
      <!-- Slider Left Control -->
   
</div>

<style>
    .home-intro-section {
    padding: 80px 0;
    background: #ffffff;
}

.intro-image img {
    width: 100%;
    height: 350px;
    border-radius: 8px;
}

.intro-content h1 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 20px;
    color: #222;
}

.intro-content p {
    font-size: 16px;
    color: #555;
    line-height: 1.7;
    margin-bottom: 30px;
}

.intro-btn {
    display: inline-block;
    padding: 12px 30px;
    background: #000;
    color: #fff;
    font-size: 14px;
    text-transform: uppercase;
    transition: 0.3s;
}

.intro-btn:hover {
    background: #444;
    color: #fff;
    text-decoration: none;
}
</style>

<!-- ECOMMERCE INTRO SECTION START -->
<div class="home-intro-section fade-in rotate-in">
    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT IMAGE -->
            <div class="col-md-6">
                <div class="intro-image">
                    <img src="assets/uploads/about2.png" alt="Ecommerce Store" class="img-responsive">
                </div>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="col-md-6">
                <div class="intro-content">
                    <h1> About Us</h1>
                    <p>
                        We provide high-quality products, fast delivery, secure payment
                        and the best online shopping experience. Our platform is built
                        to make your shopping easy, safe and reliable.
                    </br>
                        The interests of our customers are always top priority for us, so we hope you will enjoy our products as much as we enjoy making them available to you.</br>
                        We make sure you get the best quality outfits with hassle free returns and exchanges policy. 

                    </p>
                    <a href="about.php" class="intro-btn" style="background-color:#96796D;">Read More</a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- ECOMMERCE INTRO SECTION END -->


</br>
<style>
.review-section h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 50px;
}

.review-wrapper {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}

.review-box {
     flex: 0 0 23%;
    background: #fafafa;
    padding: 30px;
    border-radius: 10px;
}

.review-box .quote {
    font-size: 45px;
    color: #000;
    margin-bottom: 20px;
}

.review-box p {
    font-size: 15px;
    color: #555;
    line-height: 1.7;
    margin-bottom: 25px;
}

.review-box h4 {
    font-size: 16px;
    font-weight: 600;
    color: #b36b2c;
}
.review-avatar {
    width: 60px;
    height: 60px;
    background: #b36b2c;
    color: #fff;
    font-size: 24px;
    font-weight: bold;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.review-box {
    background: #fff;
    padding: 35px 25px;
    border-radius: 16px;
    text-align: center;
    transition: all 0.4s ease;
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    position: relative;
    overflow: hidden;
}

/* Hover Lift */
.review-box:hover {
    transform: translateY(-12px);
    box-shadow: 0 18px 45px rgba(0,0,0,0.15);
}

/* Avatar Circle Effect */
.review-avatar {
    width: 60px;
    height: 60px;
    background:#96796D;
    color: #fff;
    font-size: 24px;
    font-weight: bold;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    transition: all 0.4s ease;
}

/* Rotate + Glow */
.review-box:hover .review-avatar {
    transform: rotate(360deg) scale(1.1);
    box-shadow: 0 0 20px rgba(255,95,46,0.6);
}

/* Text Smooth Effect */
.review-box p {
    font-size: 15px;
    color: #555;
    transition: color 0.3s ease;
}

.review-box:hover p {
    color: #222;
}

.review-box h4 {
    margin-top: 20px;
    font-weight: 600;
    color: #b36b2c;
}



</style>
<?php
$statement = $pdo->prepare("SELECT * FROM tbl_contact ORDER BY id DESC LIMIT 4");
$statement->execute();
$reviews = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_contact ORDER BY id DESC LIMIT 4");
$statement->execute();
$reviews = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="blog bg-gray pt_70 pb_70 zoom-in">
    <div class="container">
        <h1>CUSTOMER`S REVIEW</h1></br>

        <div class="review-wrapper">
            <?php foreach ($reviews as $row): ?>

                <?php
                $firstName = explode(" ", trim($row['name']))[0];
                $firstLetter = strtoupper(substr($firstName, 0, 1));
                ?>

                <div class="review-box">

                    <!-- Circle Letter -->
                    <div class="review-avatar">
                        <?php echo $firstLetter; ?>
                    </div>

                    <p>
                        <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                    </p>

                    <h4>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </h4>
                </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>
<style>
    body {
    overflow-x: hidden;  /* 🔥 main fix */
}

    .fade-in {
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s ease;
}

.fade-in.visible {
    opacity: 1;
    transform: translateY(0);
}
.slide-left, .slide-right {
    opacity: 0;
    transition: all 0.8s ease;
}
.slide-left {
    transform: translateX(50px);
}
.slide-right {
    transform: translateX(-50px);
}
.slide-left.visible, 
.slide-right.visible {
    opacity: 1;
    transform: translateX(0);
}

.zoom-in {
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.6s ease;
}
.zoom-in.visible {
    opacity: 1;
    transform: scale(1);
}
.rotate-in {
    opacity: 0;
    transform: rotate(-15deg) translateY(30px);
    transition: all 0.7s ease;
}
.rotate-in.visible {
    opacity: 1;
    transform: rotate(0deg) translateY(0);
}




</style>
<style>
    html, body {
    max-width: 100%;
    overflow-x: hidden;
}

    /* Latest product equal card height */
.product-carousel .item{
    height:100%;
}

.product-carousel .item .text{
    display:flex;
    flex-direction:column;
    height:100%;
}

/* Product name fixed 2 lines */
.product-carousel .item .text h3{
    min-height:48px;
    line-height:24px;
}

.product-carousel .item .text h3 a{
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

/* Price spacing */
.product-carousel .item .text h4{
    margin-top:6px;
}

/* Rating spacing */
.product-carousel .item .rating{
    margin-top:6px;
}

/* Add to cart always bottom */
.product-carousel .item .text p{
    margin-top:auto;
}
#bootstrap-touch-slider,
.carousel,
.carousel-inner,
.carousel-inner .item {
    overflow-x: hidden !important;
}


</style>
<script>function animateOnScroll() {
    const elements = document.querySelectorAll('.fade-in, .slide-left, .slide-right, .zoom-in, .rotate-in, .staggered, .flip-in, .banner-contain');
    elements.forEach(el => {
        const rect = el.getBoundingClientRect();
        if(rect.top < window.innerHeight - 100) {
            el.classList.add('visible');
        }
    });
}
window.addEventListener('scroll', animateOnScroll);
window.addEventListener('load', animateOnScroll);
</script>

<?php require_once('footer.php'); ?>