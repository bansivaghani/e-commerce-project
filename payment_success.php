<?php require_once('header.php'); ?>

<style>
.payment-success-box {
    background: #ffffff;
    border-radius: 10px;
    padding: 40px;
    margin-top: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    text-align: center;
    width: 1000px;
}
.payment-success-icon {
    font-size: 70px;
    color: #28a745;
    margin-bottom: 20px;
}
.payment-success-box h2 {
    font-weight: 600;
    margin-bottom: 10px;
}
.payment-success-box p {
    color: #6c757d;
    font-size: 16px;
    margin-bottom: 30px;
}
.payment-btns a {
    margin: 5px;
}
</style>

<div class="page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="payment-success-box">
                    <div class="payment-success-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>

                    <h2>Payment Successful!</h2>

                    <p>
                        Thank you for your purchase 🎉 <br>
                        Your payment has been processed successfully and your order is now confirmed.
                    </p>

                    <div class="payment-btns">
                        <a href="dashboard.php" class="btn btn-success btn-lg">
                            <i class="fa fa-user"></i> My Dashboard
                        </a>

                        <a href="index.php" class="btn btn-outline-primary btn-lg">
                            <i class="fa fa-shopping-cart"></i> Continue Shopping
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
