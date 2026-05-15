<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['search_text']) || $_REQUEST['search_text']=='') {
    header('location: index.php');
    exit;
}

$search_text_raw = strip_tags($_REQUEST['search_text']);
$search_text = '%'.$search_text_raw.'%';
?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
?>

<div class="page-banner">
    <div class="inner" style="background-color:#EFE6DC;height:80px;">
        <h1 style="color:black;padding-top:20px;">
            Search By: <?php echo $search_text_raw; ?>
        </h1>
    </div>
</div>

<div class="page">
<div class="container">
<div class="row">
<div class="col-md-12">
<div class="product product-cat">
<div class="row">

<?php
/* ===== PAGINATION LOGIC ===== */
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = ($page < 1) ? 1 : $page;
$start = ($page - 1) * $limit;

$statement = $pdo->prepare("SELECT COUNT(*) FROM tbl_product WHERE p_is_active=? AND p_name LIKE ?");
$statement->execute([1,$search_text]);
$total_pages = $statement->fetchColumn();

$lastpage = ceil($total_pages / $limit);
$prev = $page - 1;
$next = $page + 1;

$statement = $pdo->prepare(
    "SELECT * FROM tbl_product 
     WHERE p_is_active=? AND p_name LIKE ?
     LIMIT $start,$limit"
);
$statement->execute([1,$search_text]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if(!$total_pages): ?>
    <span style="color:red;font-size:18px;">No result found</span>
<?php else: ?>

<?php foreach ($result as $row): ?>
<div class="col-md-3 item item-search-result">
    <div class="inner">
        <div class="thumb">
            <div class="photo" style="background-image:url(assets/uploads/<?php echo $row['p_featured_photo']; ?>);"></div>
        </div>
        <div class="text">
            <h3>
                <a href="product.php?id=<?php echo $row['p_id']; ?>">
                    <?php echo $row['p_name']; ?>
                </a>
            </h3>
            <h4>
                $<?php echo $row['p_current_price']; ?>
                <?php if($row['p_old_price']!=''): ?>
                    <del>$<?php echo $row['p_old_price']; ?></del>
                <?php endif; ?>
            </h4>

            <?php if($row['p_qty']==0): ?>
                <div class="out-of-stock"><div class="inner">Out Of Stock</div></div>
            <?php else: ?>
                <p><a href="product.php?id=<?php echo $row['p_id']; ?>">Add to Cart</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="clear"></div>

<!-- ===== IMAGE STYLE PAGINATION ===== -->
<?php if($lastpage > 1): ?>
<div class="custom-pagination-wrap">
    <ul class="custom-pagination">

        <li class="<?= ($page<=1)?'disabled':'' ?>">
            <a href="<?= ($page>1)? BASE_URL.'search-result.php?search_text='.$search_text_raw.'&page='.$prev:'#' ?>">«</a>
        </li>

        <?php for($i=1;$i<=$lastpage;$i++): ?>
            <li class="<?= ($page==$i)?'active':'' ?>">
                <a href="<?= BASE_URL.'search-result.php?search_text='.$search_text_raw.'&page='.$i ?>">
                    <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>

        <li class="<?= ($page>=$lastpage)?'disabled':'' ?>">
            <a href="<?= ($page<$lastpage)? BASE_URL.'search-result.php?search_text='.$search_text_raw.'&page='.$next:'#' ?>">»</a>
        </li>

    </ul>
</div>
<?php endif; ?>

<?php endif; ?>

</div>
</div>
</div>
</div>
</div>
</div>

<style>
/* ==== PRODUCT GRID FIX ==== */
.product-cat>.row{display:flex;flex-wrap:wrap}
.item-search-result{display:flex}
.item-search-result .inner{width:100%;border:1px solid #eee;background:#fff;display:flex;flex-direction:column}
.item-search-result .thumb{height:260px;overflow:hidden}
.item-search-result .thumb .photo{height:100%;background-size:cover;background-position:center}
.item-search-result .text{padding:15px;display:flex;flex-direction:column}
.item-search-result .text h3{font-size:14px;min-height:42px}
.item-search-result .text p{margin-top:auto}
.item-search-result .text p a{background:#96796D;color:#fff;padding:10px 0;text-align:center;display:block}

/* ==== PAGINATION IMAGE STYLE ==== */
/* FORCE PAGINATION TO GO FULL WIDTH & DOWN */
.custom-pagination-wrap{
    flex: 0 0 100%;
    max-width: 100%;
    width: 100%;
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

.custom-pagination{display:flex;padding:0;margin:0}
.custom-pagination li{list-style:none}
.custom-pagination li a{
    width:42px;height:42px;
    display:flex;align-items:center;justify-content:center;
    border:1px solid #e5e5e5;
    color:#555;text-decoration:none;
    background:#fff;margin-left:-1px
}
.custom-pagination li:first-child a{border-radius:4px 0 0 4px}
.custom-pagination li:last-child a{border-radius:0 4px 4px 0}
.custom-pagination li.active a{background:#96796D;color:#fff;border-color:#96796D}
.custom-pagination li.disabled a{color:#bbb;pointer-events:none;background:#f9f9f9}

/* ==== GRID FIX ==== */
.product-cat > .row{
    display: flex;
    flex-wrap: wrap;
}

/* ==== COLUMN ==== */
.item-search-result{
    display: flex;
}

/* ==== CARD ==== */
.item-search-result .inner{
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%;              /* IMPORTANT */
    border: 1px solid #eee;
    background: #fff;
}

/* ==== IMAGE SAME HEIGHT ==== */
.item-search-result .thumb{
    height: 260px;
    overflow: hidden;
}

.item-search-result .thumb .photo{
    height: 100%;
    background-size: cover;
    background-position: center;
}

/* ==== CONTENT FLEX ==== */
.item-search-result .text{
    display: flex;
    flex-direction: column;
    flex: 1;                   /* IMPORTANT */
    padding: 15px;
}

/* ==== TITLE SAME HEIGHT ==== */
.item-search-result .text h3{
    font-size: 14px;
    line-height: 1.4;
    min-height: 42px;          /* 2 lines */
    overflow: hidden;
}

/* ==== PRICE ==== */
.item-search-result .text h4{
    margin: 8px 0;
}

/* ==== PUSH BUTTON DOWN ==== */
.item-search-result .text p,
.out-of-stock{
    margin-top: auto;          /* MAGIC LINE */
}

/* ==== ADD TO CART SAME SIZE ==== */
.item-search-result .text p a{
    display: block;
    width: 100%;
    padding: 10px 0;
    text-align: center;
    background-color: #96796D;
    color: #fff;
    border-radius: 3px;
    transition: 0.3s;
}

.item-search-result .text p a:hover{
    background-color: #7f6157;
}

</style>

<?php require_once('footer.php'); ?>
