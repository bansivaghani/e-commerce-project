<?php require_once('header.php'); ?>

<?php
if(!isset($_SESSION['customer'])) {
    header("location: login.php");
    exit;
}

if(!isset($_GET['pid'])){
    header("location: customer-order.php");
    exit;
}

$payment_id = $_GET['pid'];

// Fetch order items
$statement = $pdo->prepare("SELECT * FROM tbl_order WHERE payment_id=?");
$statement->execute([$payment_id]);
$items = $statement->fetchAll(PDO::FETCH_ASSOC);

if(!$items){
    echo "<div class='container'><h3>Order not found</h3></div>";
    exit;
}

// Fetch payment details
$statement = $pdo->prepare("
SELECT p.*, c.cust_name, c.cust_email, c.cust_address, c.cust_phone
FROM tbl_payment p
JOIN tbl_customer c ON p.customer_id = c.cust_id
WHERE p.payment_id=?
");
$statement->execute([$payment_id]);
$payment = $statement->fetch(PDO::FETCH_ASSOC);

?>

<style>

.invoice-box{
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    max-width:900px;
    margin:40px auto;
}
.invoice-header{
    display:flex;
    justify-content:space-between;
    border-bottom:2px solid #eee;
    padding-bottom:15px;
}
.invoice-title{font-size:26px;font-weight:bold;}
.invoice-table table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
.invoice-table th,.invoice-table td{
    border:1px solid #ddd;
    padding:10px;
    font-size:14px;
}
.invoice-table th{
    background:#f5f5f5;
}
.invoice-total{
    text-align:right;
    font-size:18px;
    font-weight:bold;
    margin-top:20px;
}
.invoice-actions{text-align:center;margin-top:25px;}
</style>

<div class="invoice-box" id="invoice">

<div class="invoice-header">
    <div>
        <div class="invoice-title"><img src="assets/uploads/logo.png" style="height:100px;width:100px"></div>
        <p>Payment ID: <?= $payment_id ?></p>
        <p>Date: <?= date('d M Y', strtotime($payment['payment_date'])); ?></p>
    </div>
    <div>
        <strong>One Stop Solution</strong><br>
        Email: support@ecommercephp.com
    </div>
</div>

<h4>Customer Details</h4>
<p>Name: <?= $payment['cust_name']; ?></p>
<p>Email: <?= $payment['cust_email']; ?></p>
<p>Address: <?= $payment['cust_address']; ?></p>
<p>Phone: <?= $payment['cust_phone']; ?></p>


<div class="invoice-table">
<table>
<thead>
<tr>
<th>Product</th>
<th>Size</th>
<th>Color</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>
</thead>
<tbody>

<?php
$grand_total = 0;
foreach($items as $row):
    $unit_price = round($payment['paid_amount'] / $row['quantity']); 
    $line_total = $unit_price * $row['quantity'];
    $grand_total += $line_total;
?>
<tr>
    <td><?= $row['product_name']; ?></td>
    <td><?= $row['size']; ?></td>
    <td><?= $row['color']; ?></td>
    <td><?= $row['quantity']; ?></td>
    <td>₹<?= $unit_price; ?></td>
    <td>₹<?= $line_total; ?></td>
</tr>
<?php endforeach; ?>


</tbody>
</table>
</div>

<div class="invoice-total">
Grand Total: ₹<?= $grand_total; ?>
</div>

<div class="invoice-actions">
<!--<button onclick="window.print()" class="btn btn-success">Print Invoice</button>-->
<button onclick="downloadPDF()" class="btn btn-primary">Download PDF</button>
</div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF(){
    const element = document.getElementById('invoice');
    html2pdf().from(element).save("Invoice_<?= $payment_id ?>.pdf");
}
</script>

<?php require_once('footer.php'); ?>
