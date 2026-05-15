
<style>/* =========================
   FULL FOOTER BACKGROUND
========================= */
.home-newsletter{
    background-color: #EFE6DC !important; /* banner jevu beige */
    color: #3E2F25;
}

/* Footer text & links */
.home-newsletter,
.home-newsletter a,
.home-newsletter span,
.home-newsletter li,
.home-newsletter strong{
    color:#3E2F25 !important;
}

/* Footer links hover */
.home-newsletter a:hover{
    color:#96796d !important;
    text-decoration: underline;
}

/* =========================
   NEWSLETTER SECTION
========================= */
.news-latter{
    background: transparent;
}

/* Email input */
.home-newsletter input.form-control{
    border-radius: 4px;
    border:1px solid #d6c4bc;
}

/* Subscribe button */
.home-newsletter .btn-theme{
    background-color:#96796d !important;
    color:#ffffff !important;
    border:none;
}

.home-newsletter .btn-theme:hover{
    background-color:#7f6157 !important;
}

/* =========================
   FOOTER LINKS AREA
========================= */
.footer-links{
    margin-top:40px;
}

.footer-links ul li strong{
    color:#96796d !important;
}

/* =========================
   FOOTER BOTTOM BAR
========================= */
.footer-bottom{
    background-color:#C0AA73 !important; /* thodu dark contrast */
    padding:15px 0;
}

.footer-bottom,
.footer-bottom .copyright{
    color:#ffffff !important;
    text-align:center;
}

/* =========================
   SCROLL TO TOP BUTTON
========================= */
.scrollup{
    background:#96796d !important;
    b
</style>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row)
{
	$footer_about = $row['footer_about'];
	$contact_email = $row['contact_email'];
	$contact_phone = $row['contact_phone'];
	$contact_address = $row['contact_address'];
	$footer_copyright = $row['footer_copyright'];
	$total_recent_post_footer = $row['total_recent_post_footer'];
    $total_popular_post_footer = $row['total_popular_post_footer'];
    $newsletter_on_off = $row['newsletter_on_off'];
    $before_body = $row['before_body'];
}
?>


<?php if($newsletter_on_off == 1): ?>
<section class="home-newsletter">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="single">
					<?php
			if(isset($_POST['form_subscribe']))
			{

				if(empty($_POST['email_subscribe'])) 
			    {
			        $valid = 0;
			        $error_message1 .= LANG_VALUE_131;
			    }
			    else
			    {
			    	if (filter_var($_POST['email_subscribe'], FILTER_VALIDATE_EMAIL) === false)
				    {
				        $valid = 0;
				        $error_message1 .= LANG_VALUE_134;
				    }
				    else
				    {
				    	$statement = $pdo->prepare("SELECT * FROM tbl_subscriber WHERE subs_email=?");
				    	$statement->execute(array($_POST['email_subscribe']));
				    	$total = $statement->rowCount();							
				    	if($total)
				    	{
				    		$valid = 0;
				        	$error_message1 .= LANG_VALUE_147;
				    	}
				    	else
				    	{
				    		// Sending email to the requested subscriber for email confirmation
				    		// Getting activation key to send via email. also it will be saved to database until user click on the activation link.
				    		$key = md5(uniqid(rand(), true));

				    		// Getting current date
				    		$current_date = date('Y-m-d');

				    		// Getting current date and time
				    		$current_date_time = date('Y-m-d H:i:s');

				    		// Inserting data into the database
				    		$statement = $pdo->prepare("INSERT INTO tbl_subscriber (subs_email,subs_date,subs_date_time,subs_hash,subs_active) VALUES (?,?,?,?,?)");
				    		$statement->execute(array($_POST['email_subscribe'],$current_date,$current_date_time,$key,0));

				    		// Sending Confirmation Email
				    		$to = $_POST['email_subscribe'];
							$subject = 'Subscriber Email Confirmation';
							
							// Getting the url of the verification link
							$verification_url = BASE_URL.'verify.php?email='.$to.'&key='.$key;

							$message = '
Thanks for your interest to subscribe our newsletter!<br><br>
Please click this link to confirm your subscription:
					'.$verification_url.'<br><br>
This link will be active only for 24 hours.
					';

							$headers = 'From: ' . $contact_email . "\r\n" .
								   'Reply-To: ' . $contact_email . "\r\n" .
								   'X-Mailer: PHP/' . phpversion() . "\r\n" . 
								   "MIME-Version: 1.0\r\n" . 
								   "Content-Type: text/html; charset=ISO-8859-1\r\n";

							// Sending the email
							mail($to, $subject, $message, $headers);

							$success_message1 = LANG_VALUE_136;
				    	}
				    }
			    }
			}
			if($error_message1 != '') {
				echo "<script>alert('".$error_message1."')</script>";
			}
			if($success_message1 != '') {
				echo "<script>alert('".$success_message1."')</script>";
			}
			?>
				<form action="" method="post">
					<div class="news-latter">
						<div class="news-latter-content">
							<i class="fa-regular fa-envelope" style="color: black;"></i>
							<span>New To One Stop Solution? <br> Subscribe to our newsletter to get our updates on our latest offers!</span>
						</div>
						<div>
							<?php $csrf->echoInputField(); ?>
							<div class="input-group">
								<input type="email" class="form-control" placeholder="<?php echo LANG_VALUE_95; ?>" name="email_subscribe">
								<span class="input-group-btn">
								<button class="btn btn-theme" type="submit" name="form_subscribe"><?php echo LANG_VALUE_92; ?></button>
								</span>
							</div>
						</div>
					</div>
				</div>
				</form>
				<div class="footer-links">
					<div class="certified-company"><img src="./Image/certificate.png" alt="Certified Company" style="width:160px;"></div>
					<div class="links-list">
						<?php
							$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE id=1");
							$statement->execute();
							$result = $statement->fetchAll(PDO::FETCH_ASSOC);		
							foreach ($result as $row) {
								$about_title = $row['about_title'];
								$faq_title = $row['faq_title'];
								$contact_title = $row['contact_title'];
							}
						?>
						<ul>
							<li><strong>SHOP</strong></li>
							<li><a href="./product-category.php?id=1&type=top-category">Mens</li>
							<li><a href="./product-category.php?id=2&type=top-category">Womens</li>
							<li><a href="./product-category.php?id=3&type=top-category">Kids</li>
						</ul>
						<ul>
							<li><strong>HELP</strong></li>
							<li><a href="faq.php"><?php echo $faq_title; ?></a></li>
							<li><a href="oss-help.php">Returns</a></li>
							<li><a href="oss-help.php">Shipping</a></li>
							
						</ul>
						<ul>
							<li><strong>COMPANY</strong></li>
							<li><a href="about.php"><?php echo $about_title; ?></a></li>
							<li><a href="blog.php">Blog</a></li>
							<li><a href="contact.php">Contact Us</a></li>
							
						</ul>
					</div>
				</div>

				<div class="payment-methods text-right"><img src="./Image/New-Payment-logo.png" alt="New Payment Methods"></div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>




<div class="footer-bottom">
	<div class="container">
		<div class="row">
			<div class="col-md-12 copyright">
				
				<?php echo $footer_copyright; ?>		
			</div>
		</div>
	</div>
</div>


<a href="#" class="scrollup">
	<i class="fa fa-angle-up"></i>
</a>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $stripe_public_key = $row['stripe_public_key'];
    $stripe_secret_key = $row['stripe_secret_key'];
}
?>

<script src="assets/js/jquery-2.2.4.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="https://js.stripe.com/v2/"></script>
<script src="assets/js/megamenu.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/owl.animate.js"></script>
<script src="assets/js/jquery.bxslider.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/rating.js"></script>
<script src="assets/js/jquery.touchSwipe.min.js"></script>
<script src="assets/js/bootstrap-touch-slider.js"></script>
<script src="assets/js/select2.full.min.js"></script>
<script src="assets/js/custom.js"></script>
<script>
	function confirmDelete()
	{
	    return confirm("Sure you want to delete this data?");
	}
	$(document).ready(function () {
		advFieldsStatus = $('#advFieldsStatus').val();

		$('#paypal_form').hide();
		$('#stripe_form').hide();
		$('#bank_form').hide();

        $('#advFieldsStatus').on('change',function() {
            advFieldsStatus = $('#advFieldsStatus').val();
            if ( advFieldsStatus == '' ) {
            	$('#paypal_form').hide();
				$('#stripe_form').hide();
				$('#bank_form').hide();
            } else if ( advFieldsStatus == 'PayPal' ) {
               	$('#paypal_form').show();
				$('#stripe_form').hide();
				$('#bank_form').hide();
            } else if ( advFieldsStatus == 'Stripe' ) {
               	$('#paypal_form').hide();
				$('#stripe_form').show();
				$('#bank_form').hide();
            } else if ( advFieldsStatus == 'Bank Deposit' ) {
            	$('#paypal_form').hide();
				$('#stripe_form').hide();
				$('#bank_form').show();
            }
        });
	});


	$(document).on('submit', '#stripe_form', function () {
        // createToken returns immediately - the supplied callback submits the form if there are no errors
        $('#submit-button').prop("disabled", true);
        $("#msg-container").hide();
        Stripe.card.createToken({
            number: $('.card-number').val(),
            cvc: $('.card-cvc').val(),
            exp_month: $('.card-expiry-month').val(),
            exp_year: $('.card-expiry-year').val()
            // name: $('.card-holder-name').val()
        }, stripeResponseHandler);
        return false;
    });
    Stripe.setPublishableKey('<?php echo $stripe_public_key; ?>');
    function stripeResponseHandler(status, response) {
        if (response.error) {
            $('#submit-button').prop("disabled", false);
            $("#msg-container").html('<div style="color: red;border: 1px solid;margin: 10px 0px;padding: 5px;"><strong>Error:</strong> ' + response.error.message + '</div>');
            $("#msg-container").show();
        } else {
            var form$ = $("#stripe_form");
            var token = response['id'];
            form$.append("<input type='hidden' name='stripeToken' value='" + token + "' />");
            form$.get(0).submit();
        }
    }
</script>
<?php echo $before_body; ?>
<!--<script type="text/javascript">
window.$crisp=[];
window.CRISP_WEBSITE_ID="84376e48-13af-4376-817f-91f9a1aa5317";
(function(){
d=document;s=d.createElement("script");
s.src="https://client.crisp.chat/l.js";
s.async=1;
d.getElementsByTagName("head")[0].appendChild(s);
})();
</script>-->
<!--<a href="https://wa.me/919999999999?text=Hello%20I%20need%20help" 
   class="whatsapp-float" 
   target="_blank">
   <i class="fa fa-whatsapp"></i>
</a>

<style>
.whatsapp-float {
    position: fixed;
    bottom: 25px;
    right: 25px;
    background: #25D366;
    color: #fff;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    z-index: 9999;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    text-decoration:none;
}

.whatsapp-float:hover {
    background:#1ebe5d;
    color:#fff;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->


</body>
</html>