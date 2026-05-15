<?php require_once('header.php'); ?>

<?php
// ================= SETTINGS =================
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $banner_product_category = $row['banner_product_category'];
}

// ================= CHECK PARAMS =================
if (!isset($_REQUEST['id']) || !isset($_REQUEST['type'])) {
    header('location:index.php');
    exit;
}

$id   = (int)$_REQUEST['id'];
$type = $_REQUEST['type'];

if ($type!='top-category' && $type!='mid-category' && $type!='end-category') {
    header('location:index.php');
    exit;
}

// ================= LOAD CATEGORIES =================
$top=$top1=$mid=$mid1=$mid2=$end=$end1=$end2=[];

$statement=$pdo->prepare("SELECT * FROM tbl_top_category");
$statement->execute();
foreach($statement->fetchAll(PDO::FETCH_ASSOC) as $row){
    $top[]=$row['tcat_id'];
    $top1[]=$row['tcat_name'];
}

$statement=$pdo->prepare("SELECT * FROM tbl_mid_category");
$statement->execute();
foreach($statement->fetchAll(PDO::FETCH_ASSOC) as $row){
    $mid[]=$row['mcat_id'];
    $mid1[]=$row['mcat_name'];
    $mid2[]=$row['tcat_id'];
}

$statement=$pdo->prepare("SELECT * FROM tbl_end_category");
$statement->execute();
foreach($statement->fetchAll(PDO::FETCH_ASSOC) as $row){
    $end[]=$row['ecat_id'];
    $end1[]=$row['ecat_name'];
    $end2[]=$row['mcat_id'];
}

// ================= FIND FINAL ECAT IDS =================
$final_ecat_ids=[];

if($type=='top-category'){
    if(!in_array($id,$top)){ header('location:index.php'); exit; }
    foreach($top as $k=>$v){ if($v==$id) $title=$top1[$k]; }
    foreach($mid as $k=>$v){
        if($mid2[$k]==$id){
            foreach($end as $kk=>$vv){
                if($end2[$kk]==$v) $final_ecat_ids[]=$vv;
            }
        }
    }
}

if($type=='mid-category'){
    if(!in_array($id,$mid)){ header('location:index.php'); exit; }
    foreach($mid as $k=>$v){ if($v==$id) $title=$mid1[$k]; }
    foreach($end as $k=>$v){ if($end2[$k]==$id) $final_ecat_ids[]=$v; }
}

if($type=='end-category'){
    if(!in_array($id,$end)){ header('location:index.php'); exit; }
    foreach($end as $k=>$v){ if($v==$id) $title=$end1[$k]; }
    $final_ecat_ids[]=$id;
}

// ================= PAGINATION =================
$limit = 9;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page<1) $page=1;
$start = ($page-1)*$limit;

$ecat_ids_string = implode(',', $final_ecat_ids);

$stmt=$pdo->prepare("
    SELECT COUNT(*) FROM tbl_product
    WHERE ecat_id IN ($ecat_ids_string)
    AND p_is_active=1
");
$stmt->execute();
$total_products=$stmt->fetchColumn();
$total_pages=ceil($total_products/$limit);

// ================= FETCH PRODUCTS =================
$statement=$pdo->prepare("
    SELECT * FROM tbl_product
    WHERE ecat_id IN ($ecat_ids_string)
    AND p_is_active=1
    ORDER BY p_id DESC
    LIMIT $start,$limit
");
$statement->execute();
$products=$statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ================= BANNER ================= -->
<div class="page-banner" >
    <div class="inner" style="background-color:#EFE6DC;height: 80px;">
        <h1 class="category-title" style="color:black;padding-top: 20px"><?php echo LANG_VALUE_50.' '.$title; ?></h1>
    </div>
</div>

<!-- ================= PAGE ================= -->
<div class="page">
<div class="container">
<div class="row">

<div class="col-md-3">
<?php require_once('sidebar-category.php'); ?>
</div>

<div class="col-md-9">

<h3><?php echo LANG_VALUE_51; ?> "<?php echo $title; ?>"</h3>

<div class="product product-cat">
<div class="row">

<?php if($total_products==0): ?>
    <div class="pl_15"><?php echo LANG_VALUE_153; ?></div>
<?php else: ?>
<?php foreach($products as $row): ?>
<div class="col-md-4 item item-product-cat">
<div class="inner">
<div class="thumb">
<div class="photo" style="background-image:url(assets/uploads/<?php echo $row['p_featured_photo']; ?>);"></div>
<div class="overlay"></div>
<?php if($row['offer_type']!=""){ ?>
<div class="offer-badge"><?php echo $row['offer_label']; ?></div>
<?php } ?>

</div>

<div class="text">
<h3><a href="product.php?id=<?php echo $row['p_id']; ?>"><?php echo $row['p_name']; ?></a></h3>

<h4>
<?php
$price = $row['p_current_price'];
$final_price = $price;

if($row['offer_type']=="percent"){
   $discount = ($price * $row['offer_value'])/100;
   $final_price = round($price - $discount);
}
?>

<?php if($row['offer_type']=="percent"){ ?>
    <del><?php echo LANG_VALUE_1.$price; ?></del>
    <strong><?php echo LANG_VALUE_1.$final_price; ?></strong>
<?php } else { ?>
    <strong><?php echo LANG_VALUE_1.$price; ?></strong>
<?php } ?>
</h4>


<?php if($row['p_qty']==0): ?>
<div class="out-of-stock"><div class="inner">Out Of Stock</div></div>
<?php else: ?>
<p ><a href="product.php?id=<?php echo $row['p_id']; ?>">
<i class="fa fa-shopping-cart"></i> <?php echo LANG_VALUE_154; ?></a></p>
<?php endif; ?>

</div>
</div>
</div>
<?php endforeach; ?>
<?php endif; ?>

</div>
</div>

<!-- ================= PAGINATION ================= -->
<?php if($total_pages>1): ?>
<div class="pagination-area text-center mt-4">
<ul class="pagination justify-content-center">

<li class="page-item <?php if($page<=1) echo 'disabled'; ?>">
<a class="page-link" href="?id=<?php echo $id; ?>&type=<?php echo $type; ?>&page=<?php echo $page-1; ?>">&laquo;</a>
</li>

<?php for($i=1;$i<=$total_pages;$i++): ?>
<li class="page-item <?php if($page==$i) echo 'active'; ?>">
<a class="page-link" href="?id=<?php echo $id; ?>&type=<?php echo $type; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
</li>
<?php endfor; ?>

<li class="page-item <?php if($page>=$total_pages) echo 'disabled'; ?>">
<a class="page-link" href="?id=<?php echo $id; ?>&type=<?php echo $type; ?>&page=<?php echo $page+1; ?>">&raquo;</a>
</li>

</ul>
</div>
<?php endif; ?>

</div>
</div>
</div>
</div>
<style>/* ===== IMAGE MATCH PAGINATION ===== */
.pagination-area {
    margin-top: 40px;
    padding-right: 30px;
}

.pagination {
    gap: 10px;
}

.pagination .page-item .page-link {
    font-size: 18px;
    padding: 12px 18px;
    border: 1px solid #eee;
    color: #777;
    background-color: #fff;
    font-weight: 500;
    transition: all 0.3s ease;
}

/* Active page (orange box) */
.pagination .page-item.active .page-link {
    background-color: #96796d;   /* image jevo orange */
    border-color: #96796d;
    color: #fff;
}

/* Hover */
.pagination .page-item .page-link:hover {
    background-color: #EFE6DC;
    border-color: #96796D;
    color: black;
}

/* Arrow buttons */
.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
    font-size: 18px;
}

/* Disabled */
.pagination .page-item.disabled .page-link {
    color: #ccc;
    background-color: #fff;
    border-color: #eee;
}
.offer-badge{
 position:absolute;
 top:10px;
 left:10px;
background:#96796D;
 color:white;
 padding:5px 12px;
 font-size:12px;
 border-radius:20px;
 z-index:5;
}
.item-product-cat .inner{
    display:block;
    height:auto;
}


.item-product-cat .text{
    display:block;
}


.item-product-cat .text h3{
    min-height:60px;
}

.item-product-cat .text h4{
    margin-top:10px;
}

.item-product-cat .text p{
    margin-top:15px;
}

/* Description limit */
.item-product-cat .text a,
.item-product-cat .text h3 a{
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}
    .product .text p a{
    background-color:#96796d !important;
}
.product .text p a:hover{
    background-color:#7f6157 !important;
}


</style>

<?php require_once('footer.php'); ?>
