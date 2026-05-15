<?php
require_once('header.php');

/* ---------------- SEARCH LOGIC ---------------- */
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}
?>

<style>
.blog-banner {
    background-image: url('assets/uploads/blog_p.png');
    height: 300px;
    background-size: cover;
    background-position: center;
    position: relative;
}
.blog-banner-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.30);
    display: flex;
    align-items: center;
    justify-content: center;
}
.blog-banner-overlay h1 {
    color: #fff;
    font-size: 48px;
    font-weight: bold;
}
.single-blog {
    display: flex;
    gap: 20px;
    align-items: flex-start;
}
.blog-image {
 width: 220px;        
    height: 160px;       
    overflow: hidden;
    position: relative;
}
.blog-image img {
      width: 100%;
    height: 100%;
    object-fit: contain;  
    background: #fff;      
    display: block;
    transition: transform 0.45s ease, box-shadow 0.45s ease;
    cursor: pointer;
     transition:
        transform 0.7s cubic-bezier(.25,.8,.25,1),
        box-shadow 0.7s ease,
        filter 0.7s ease;
}
.blog-image img:hover{
    transform: scale(1.25);                 
    filter: brightness(0.9) contrast(1.15); 
    box-shadow:
        0 30px 60px rgba(0,0,0,0.45),
        0 0 0 3px rgba(255,90,138,0.7);      
}
.admin-blog-card:hover img{
    transform:scale(1.1);
}
.blog-image::after{
    content:"";
    position:absolute;
    top:0;
    left:-75%;
    width:50%;
    height:100%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.5),
        transparent
    );
}

.blog-image:hover::after{
    animation: shine 0.9s;
}

@keyframes shine{
    100%{ left:125%; }
}


.blog-content {
    width: 65%;
}
@media(max-width:768px){
    .single-blog{
        flex-direction: column;
    }
    .blog-image,
    .blog-content{
        width:100%;
    }
}
</style>

<div class="blog-banner">
    <div class="blog-banner-overlay">
        <h1>BLOG</h1>
    </div>
</div>

<section class="blog-area pt-60 pb-60">
<div class="container">
<div class="row">

<!-- LEFT BLOG LIST -->
<div class="col-md-8">

<?php
if ($search != '') {
    $statement = $pdo->prepare("
        SELECT * FROM tbl_blog
        WHERE title LIKE ? OR content LIKE ?
        ORDER BY id DESC
    ");
    $statement->execute([
        "%$search%",
        "%$search%"
    ]);
} else {
    $statement = $pdo->prepare("SELECT * FROM tbl_blog ORDER BY id DESC");
    $statement->execute();
}

$blogs = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if(!empty($blogs)): ?>
    <?php foreach($blogs as $row): ?>
        <div class="single-blog mb-40" style="border:1px solid #eee; padding:20px;">

            <div class="blog-image">

                <img src="assets/uploads/<?php echo $row['photo']; ?>">
            </div>

            <div class="blog-content">
                <h3><?php echo $row['title']; ?></h3>

                <p style="color:#777; font-size:14px;">
                    <i class="fa fa-calendar"></i> <?php echo date('d M Y'); ?>
                    &nbsp;&nbsp;
                    <i class="fa fa-user"></i> Admin
                </p>

                <p><?php echo nl2br($row['content']); ?></p>
            </div>

        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No blog posts found.</p>
<?php endif; ?>

</div>

<!-- RIGHT SIDEBAR -->
<div class="col-md-4">

<!-- SEARCH -->
<div class="sidebar-box mb-30">
    <h4>Search Blogs</h4>

    <form method="get" action="">
        <input 
            type="text" 
            name="search" 
            class="form-control" 
            placeholder="Search blogs..."
            value="<?php echo htmlspecialchars($search); ?>"
        >
    </form>

    <?php if($search != ''): ?>
        <a href="blog.php" style="font-size:13px; margin-top:5px; display:inline-block;">
            Clear Search
        </a>
    <?php endif; ?>
</div>

<!-- RECENT POSTS -->
<div class="sidebar-box mb-30">
    <h4>Recent Posts</h4>
    <ul style="list-style:none; padding-left:0;">
        <?php
        $statement = $pdo->prepare("SELECT title FROM tbl_blog ORDER BY id DESC LIMIT 5");
        $statement->execute();
        $recent = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach($recent as $row):
        ?>
        <li style="margin-bottom:10px;">
            <a href="blog.php?search=<?php echo urlencode($row['title']); ?>">
                <?php echo $row['title']; ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</div>

</div>

</div>
</div>
</section>

<?php require_once('footer.php'); ?>
