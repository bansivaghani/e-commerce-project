
<?php require_once('header.php'); ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>One Stop Solution-Cart</title>

<link rel="icon" type="image/png" href="assets/uploads/main-logo.png">

</head>
<body>
    <style type="text/css">
    .page-banner {
    position: relative;
    width: 100%;
    height: 200px; /* adjust height as needed */
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
}

.page-banner .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4); /* semi-transparent overlay */
}

.page-banner-inner {
    position: relative; /* ensures content is above overlay */
    z-index: 2;
    text-align: center;
    color: white; /* text color */
}

.page-banner-inner h1 {
    margin: 0;
    font-size: 36px; /* adjust font size */
    font-weight: 600;
}

</style>
</head>
<body>

</body>
</html><?php require_once('header.php'); ?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $banner_cart = $row['banner_cart'];
}
?>

<?php
$error_message = '';
if(isset($_POST['form1'])) {

    $i = 0;
    $statement = $pdo->prepare("SELECT * FROM tbl_product");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach ($result as $row) {
        $i++;
        $table_product_id[$i] = $row['p_id'];
        $table_quantity[$i] = $row['p_qty'];
    }

    $i=0;
    foreach($_POST['product_id'] as $val) {
        $i++;
        $arr1[$i] = $val;
    }
    $i=0;
    foreach($_POST['quantity'] as $val) {
        $i++;
        $arr2[$i] = $val;
    }
    $i=0;
    foreach($_POST['product_name'] as $val) {
        $i++;
        $arr3[$i] = $val;
    }
    
    $allow_update = 1;
    for($i=1;$i<=count($arr1);$i++) {
        for($j=1;$j<=count($table_product_id);$j++) {
            if($arr1[$i] == $table_product_id[$j]) {
                $temp_index = $j;
                break;
            }
        }
        if($table_quantity[$temp_index] < $arr2[$i]) {
            $allow_update = 0;
            $error_message .= '"'.$arr2[$i].'" items are not available for "'.$arr3[$i].'"\n';
        } else {
            $_SESSION['cart_p_qty'][$i] = $arr2[$i];
        }
    }
    $error_message .= '\nOther items quantity are updated successfully!';
    ?>
    
    <?php if($allow_update == 0): ?>
        <script>alert('<?php echo $error_message; ?>');</script>
    <?php else: ?>
        <script>alert('All Items Quantity Update is Successful!');</script>
    <?php endif; ?>
    <?php

}
?>

<div class="page-banner" >
  
    <div class="page-banner-inner" style="background-color:#EFE6DC;height: 80px;width: 1500px;">
        <h1 style="color:black;padding-top: 20px"><?php echo LANG_VALUE_18; ?></h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <?php if(!isset($_SESSION['cart_p_id'])): ?>
                    <?php echo '<h2 class="text-center">Cart is Empty!!</h2></br>'; ?>
                    <?php echo '<h4 class="text-center">Add products to the cart in order to view it here.</h4>'; ?>
                <?php else: ?>
                <form action="" method="post">
                    <?php $csrf->echoInputField(); ?>
                <div class="cart">
                    <table class="table table-responsive table-hover table-bordered">
                        <tr>
                            <th>#</th>
                            <th><?php echo LANG_VALUE_8; ?></th>
                            <th><?php echo LANG_VALUE_47; ?></th>
                            <th><?php echo LANG_VALUE_157; ?></th>
                            <th><?php echo LANG_VALUE_158; ?></th>
                            <th><?php echo LANG_VALUE_159; ?></th>
                            <th><?php echo LANG_VALUE_55; ?></th>
                            <th class="text-right"><?php echo LANG_VALUE_82; ?></th>
                            <th class="text-center" style="width: 100px;"><?php echo LANG_VALUE_83; ?></th>
                        </tr>

                        <?php
                        $table_total_price = 0;

                        $i=0;
                        foreach($_SESSION['cart_p_id'] as $key => $value) { $i++; $arr_cart_p_id[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_size_id'] as $key => $value) { $i++; $arr_cart_size_id[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_size_name'] as $key => $value) { $i++; $arr_cart_size_name[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_color_id'] as $key => $value) { $i++; $arr_cart_color_id[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_color_name'] as $key => $value) { $i++; $arr_cart_color_name[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_p_qty'] as $key => $value) { $i++; $arr_cart_p_qty[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_p_current_price'] as $key => $value) { $i++; $arr_cart_p_current_price[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_p_name'] as $key => $value) { $i++; $arr_cart_p_name[$i]=$value; }
                        $i=0;
                        foreach($_SESSION['cart_p_featured_photo'] as $key => $value) { $i++; $arr_cart_p_featured_photo[$i]=$value; }

                        for($i=1;$i<=count($arr_cart_p_id);$i++):
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><img src="assets/uploads/<?php echo $arr_cart_p_featured_photo[$i]; ?>" alt="" style="width:50px;"></td>
                            <td><?php echo $arr_cart_p_name[$i]; ?></td>
                            <td><?php echo $arr_cart_size_name[$i]; ?></td>
                            <td><?php echo $arr_cart_color_name[$i]; ?></td>
                            <td>
<?php
// Get offer info from product table
$statement = $pdo->prepare("SELECT offer_type, offer_value, p_current_price, p_old_price FROM tbl_product WHERE p_id=?");
$statement->execute(array($arr_cart_p_id[$i]));
$row_offer = $statement->fetch(PDO::FETCH_ASSOC);

$mrp = $row_offer['p_old_price'];
$current_price = $row_offer['p_current_price'];

$final_price = $current_price;
$discount_text = '';

if($row_offer['offer_type']=="percent" && $row_offer['offer_value']>0){
    $final_price = round($current_price - ($current_price * $row_offer['offer_value'] / 100));
    $discount_text = '-'.$row_offer['offer_value'].'%';
}

?>

<?php if($discount_text!=''): ?>
    <span style="color:red;font-weight:bold;margin-right:5px;"><?php echo $discount_text; ?></span>
<?php endif; ?>

<span><?php echo LANG_VALUE_1.$final_price; ?></span>

<?php if($discount_text!=''): ?>
    <del style="margin-left:5px;color:#777;"><?php echo LANG_VALUE_1.$current_price; ?></del>
<?php endif; ?>



                            </td>
                            <td>
                                <input type="hidden" name="product_id[]" value="<?php echo $arr_cart_p_id[$i]; ?>">
                                <input type="hidden" name="product_name[]" value="<?php echo $arr_cart_p_name[$i]; ?>">
                                <input type="number" class="input-text qty text" step="1" min="1" max="" name="quantity[]" value="<?php echo $arr_cart_p_qty[$i]; ?>" title="Qty" size="4" pattern="[0-9]*" inputmode="numeric">
                            </td>
                            <td class="text-right">
                                <?php
                                $row_total_price = $final_price * $arr_cart_p_qty[$i];
                                $table_total_price += $row_total_price;
                                ?>
                                <?php echo LANG_VALUE_1.$row_total_price; ?>
                            </td>
                            <td class="text-center">
                                <a onclick="return confirm('Are you sure want to delete?');" href="cart-item-delete.php?id=<?php echo $arr_cart_p_id[$i]; ?>&size=<?php echo $arr_cart_size_id[$i]; ?>&color=<?php echo $arr_cart_color_id[$i]; ?>"><i class="fa fa-trash" style="color:red;"></i></a>
                            </td>
                        </tr>
                        <?php endfor; ?>

                        <tr>
                            <th colspan="7" class="total-text">Total</th>
                            <th class="total-amount"><?php echo LANG_VALUE_1.$table_total_price; ?></th>
                            <th></th>
                        </tr>
                    </table> 
                </div>

                <div class="cart-buttons">
                    <ul>
                        <li><input type="submit" value="<?php echo LANG_VALUE_20; ?>" class="btn btn-primary"  style="background-color:#96796D;"name="form1"></li>
                        <li><a href="index.php" class="btn btn-primary"  style="background-color:#96796D;"><?php echo LANG_VALUE_85; ?></a></li>
                        <li><a href="checkout.php" class="btn btn-primary" style="background-color:#96796D;"><?php echo LANG_VALUE_23; ?></a></li>
                    </ul>
                </div>
                </form>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
