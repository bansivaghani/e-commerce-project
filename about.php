 <?php require_once('header.php'); ?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $about_title = $row['about_title'];
    $about_content = $row['about_content'];
    // $about_banner = $row['about_banner']; // Remove dynamic banner
}
?>

<style>
/* Remove extra space from header */
.navbar,
.header,
.header-area,
.menu-area,
.main-menu {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

/* About Banner */
.blog-banner {
    background-image: url('assets/uploads/blog_p.png'); /* image path change karjo */
    height: 300px;
    background-size: cover;
    background-position: center;
    position: relative;
}

.blog-banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.30); /* 25% dark */
    display: flex;
    align-items: center;
    justify-content: center;
}

.blog-banner-overlay h1 {
    color: #fff;
    font-size: 48px;
    font-weight: bold;
    text-transform: uppercase;
   
}

.blog-image img{
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 6px;
}

/* About content spacing */
.page {
    padding-top: 40px;
}

/* Highlight section */
.about-highlight {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 50px;
}

.highlight-box {
    flex: 1 1 250px;
    padding: 25px;
    border-radius: 10px;
    background: #f8f8f8;
    text-align: center;
    transition: transform 0.3s;
}

.highlight-box:hover {
    transform: translateY(-5px);
}

.highlight-box i {
    font-size: 40px;
    color: #ff9900;
    margin-bottom: 15px;
}

.highlight-box h4 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
}

.highlight-box p {
    font-size: 14px;
    color: #555;
}
</style>


<!-- Banner with static photo -->
<div class="blog-banner">
    <div class="blog-banner-overlay">
        <h1>About US</h1>
    </div>
</div>


<!-- <img src="assets/uploads/about2.png" alt="About Banner" style="width:100%; height:700px;padding-top: -70px; object-fit:cover;"> -->

<!-- About Content -->
<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <p>
                    <?php echo $about_content; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Highlights Section -->
<div class="about-highlight mt-5">
    <div class="highlight-box">
        <i class="fa fa-shipping-fast"></i>
        <h4>Fast Delivery</h4>
        <p>Get your products delivered quickly and safely, anywhere in the country.</p>
    </div>
    <div class="highlight-box">
        <i class="fa fa-tags"></i>
        <h4>Best Prices</h4>
        <p>We offer the best prices on high-quality products for all our customers.</p>
    </div>
    <div class="highlight-box">
        <i class="fa fa-headset"></i>
        <h4>24/7 Support</h4>
        <p>Our customer service is always available to help you with your queries.</p>
    </div>
</div>

<?php require_once('footer.php'); ?>
