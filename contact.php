<?php 
error_reporting(0);
require_once('header.php'); 

// Initialize messages
$error_message = '';
$success_message = '';

/* FETCH PAGE INFO */
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $contact_title = $row['contact_title'];
    $contact_banner = $row['contact_banner'];
}

/* FETCH SETTINGS */
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $contact_map_iframe = $row['contact_map_iframe'];
    $contact_email = $row['contact_email'];
    $contact_phone = $row['contact_phone'];
    $contact_address = $row['contact_address'];
    $receive_email = $row['receive_email'];
    $receive_email_subject = $row['receive_email_subject'];
    $receive_email_thank_you_message = $row['receive_email_thank_you_message'];
}

/* FORM SUBMIT */
if(isset($_POST['form_contact']))
{
    $valid = 1;

    if(empty($_POST['visitor_name'])){
        $valid = 0;
        $error_message .= "Please enter your name.\n";
    }

    if(empty($_POST['visitor_phone'])){
        $valid = 0;
        $error_message .= "Please enter your phone number.\n";
    }

    if(empty($_POST['visitor_email'])){
        $valid = 0;
        $error_message .= "Please enter your email address.\n";
    } else {
        if(!filter_var($_POST['visitor_email'], FILTER_VALIDATE_EMAIL)){
            $valid = 0;
            $error_message .= "Please enter a valid email address.\n";
        }
    }

    if(empty($_POST['visitor_message'])){
        $valid = 0;
        $error_message .= "Please enter your message.\n";
    }

    if($valid == 1){
        $visitor_name = strip_tags($_POST['visitor_name']);
        $visitor_email = filter_var($_POST['visitor_email'], FILTER_SANITIZE_EMAIL);
        $visitor_phone = strip_tags($_POST['visitor_phone']);
        $visitor_message = strip_tags($_POST['visitor_message']);

        $stmt = $pdo->prepare("INSERT INTO tbl_contact (name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$visitor_name, $visitor_email, $visitor_phone, $visitor_message]);

        $success_message = $receive_email_thank_you_message;
    }
}
?>

<style>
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
    background: rgba(0, 0, 0, 0.30); /* dark overlay */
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
</style>

<div class="blog-banner">
    <div class="blog-banner-overlay">
        <h1>Contact Us</h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">            
            <div class="col-md-12">
                <h3>Contact Form</h3>
                <div class="row cform">
                    <div class="col-md-8">
                        <div class="well well-sm">

                            <?php
                            if($error_message != '') {
                                echo "<script>alert('".$error_message."')</script>";
                            }
                            if($success_message != '') {
                                echo "<script>alert('".$success_message."')</script>";
                            }
                            ?>

                            <form action="" method="post">
                                <?php $csrf->echoInputField(); ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input type="text" class="form-control" name="visitor_name" placeholder="Enter name">
                                        </div>
                                        <div class="form-group">
                                            <label>Email Address</label>
                                            <input type="email" class="form-control" name="visitor_email" placeholder="Enter email address">
                                        </div>
                                        <div class="form-group">
                                            <label>Phone Number</label>
                                            <input type="text" class="form-control" name="visitor_phone" placeholder="Enter phone number">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Message</label>
                                            <textarea name="visitor_message" class="form-control" rows="9" placeholder="Enter message"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <input type="submit" value="Send Message" class="btn btn-primary pull-right" name="form_contact">
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <legend><span class="glyphicon glyphicon-globe"></span> Our office</legend>
                        <address><?php echo nl2br($contact_address); ?></address>
                        <address><strong>Phone:</strong><br><span><?php echo $contact_phone; ?></span></address>
                        <address><strong>Email:</strong><br><a href="mailto:<?php echo $contact_email; ?>"><span><?php echo $contact_email; ?></span></a></address>
                    </div>
                </div>

                <h3>Find Us On Map</h3>
                <?php echo $contact_map_iframe; ?>

            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
