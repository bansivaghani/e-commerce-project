
<?php require_once('header.php'); ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>One Stop Solution - Help Center</title>

<link rel="icon" type="image/png" href="assets/uploads/main-logo.png">

</head>
<body>
    <style type="text/css">

/* MAIN CARD */
.auth-wrapper {
    max-width: 1100px;
    margin: 50px auto;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    display: flex;
    overflow: hidden;
}

/* LEFT IMAGE */
.auth-left {
    width: 50%;
    background: #f8f9fd;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: -40px;
}
    
.auth-left,
.auth-right {
    border: none !important;
}




.auth-left img {
    max-width: 100%;
    height: 100%;
}

/* RIGHT FORM */
.auth-right {
    width: 50%;
    padding: 50px;
    

}

.auth-right h2 {
    font-weight: 700;
    margin-bottom: 30px;
}

.form-control {
    height: 45px;
    border-radius: 6px;
}

textarea.form-control {
    height: 70px;
}

/* BUTTON */
.btn-auth {
    background: #96796D;
    color: #fff;
    padding: 12px 35px;
    border-radius: 30px;
    border: none;
    width: 150px;
    height: 40px;
    font-style: bold;
}

.btn-auth:hover {
    background: #EFE6DC;
}

/* MOBILE */
@media(max-width: 991px) {
    .auth-wrapper {
        flex-direction: column;
    }
    .auth-left {
        display: none;
    }
    .auth-right {
        width: 100%;
    }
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
    $banner_registration = $row['banner_registration'];
}
?>

<?php
require 'backend.php';
$emailSender = new EmailSender();

if (isset($_POST['form1'])) {

    $valid = 1;

    if(empty($_POST['cust_name'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_123."<br>";
    }

    if(empty($_POST['cust_email'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_131."<br>";
    } else {
        if (filter_var($_POST['cust_email'], FILTER_VALIDATE_EMAIL) === false) {
            $valid = 0;
            $error_message .= LANG_VALUE_134."<br>";
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=?");
            $statement->execute(array($_POST['cust_email']));
            $total = $statement->rowCount();                            
            if($total) {
                $valid = 0;
                $error_message .= LANG_VALUE_147."<br>";
            }
        }
    }

    if(empty($_POST['cust_phone'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_124."<br>";
    }

    if(empty($_POST['cust_address'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_125."<br>";
    }

    if(empty($_POST['cust_country'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_126."<br>";
    }

    if(empty($_POST['cust_city'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_127."<br>";
    }

    if(empty($_POST['cust_state'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_128."<br>";
    }

    if(empty($_POST['cust_zip'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_129."<br>";
    }

    if( empty($_POST['cust_password']) || empty($_POST['cust_re_password']) ) {
        $valid = 0;
        $error_message .= LANG_VALUE_138."<br>";
    }

    if( !empty($_POST['cust_password']) && !empty($_POST['cust_re_password']) ) {
        if($_POST['cust_password'] != $_POST['cust_re_password']) {
            $valid = 0;
            $error_message .= LANG_VALUE_139."<br>";
        }
    }

    if($valid == 1) {

        $token = md5(time());
        $cust_datetime = date('Y-m-d h:i:s');
        $cust_timestamp = time();

        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_customer (
                                        cust_name,
                                        cust_cname,
                                        cust_email,
                                        cust_phone,
                                        cust_country,
                                        cust_address,
                                        cust_city,
                                        cust_state,
                                        cust_zip,
                                        cust_b_name,
                                        cust_b_cname,
                                        cust_b_phone,
                                        cust_b_country,
                                        cust_b_address,
                                        cust_b_city,
                                        cust_b_state,
                                        cust_b_zip,
                                        cust_s_name,
                                        cust_s_cname,
                                        cust_s_phone,
                                        cust_s_country,
                                        cust_s_address,
                                        cust_s_city,
                                        cust_s_state,
                                        cust_s_zip,
                                        cust_password,
                                        cust_token,
                                        cust_datetime,
                                        cust_timestamp,
                                        cust_status
                                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $statement->execute(array(
                                        strip_tags($_POST['cust_name']),
                                        strip_tags($_POST['cust_cname']),
                                        strip_tags($_POST['cust_email']),
                                        strip_tags($_POST['cust_phone']),
                                        strip_tags($_POST['cust_country']),
                                        strip_tags($_POST['cust_address']),
                                        strip_tags($_POST['cust_city']),
                                        strip_tags($_POST['cust_state']),
                                        strip_tags($_POST['cust_zip']),
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        '',
                                        md5($_POST['cust_password']),
                                        $token,
                                        $cust_datetime,
                                        $cust_timestamp,
                                        0
                                    ));

        // Send email for confirmation of the account
        $to = $_POST['cust_email'];
        
        $subject = LANG_VALUE_150;
        $verify_link = BASE_URL.'verify.php?email='.$to.'&token='.$token;
        $message = '
'.LANG_VALUE_151.'<br><br>

<a href="'.$verify_link.'" class="verify-btn">Verify Email</a>';

        $headers = "From: noreply@" . BASE_URL . "\r\n" .
                   "Reply-To: noreply@" . BASE_URL . "\r\n" .
                   "X-Mailer: PHP/" . phpversion() . "\r\n" . 
                   "MIME-Version: 1.0\r\n" . 
                   "Content-Type: text/html; charset=ISO-8859-1\r\n";
        
        // Sending Email
        // mail($to, $subject, $message, $headers);
        $emailSender->verifyCustomer($message,$to);

        unset($_POST['cust_name']);
        unset($_POST['cust_cname']);
        unset($_POST['cust_email']);
        unset($_POST['cust_phone']);
        unset($_POST['cust_address']);
        unset($_POST['cust_city']);
        unset($_POST['cust_state']);
        unset($_POST['cust_zip']);

        $success_message = LANG_VALUE_152;
    }
}
?>

<!--<div class="page-banner" style="background-color:#444;background-image: url(assets/uploads/<?php echo $banner_registration; ?>);">
    <div class="inner">
        <h1><?php echo LANG_VALUE_16; ?></h1>
    </div>
</div>-->

<div class="page" style="background-color:#f2f5fb;padding: 1px;">
  <div class="auth-wrapper">

    <!-- LEFT ILLUSTRATION -->
    <div class="auth-left">
        <img src="assets/uploads/reg_f2.png" alt="Register">
    </div>

    <!-- RIGHT FORM -->
    <div class="auth-right">

        <h2>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Customer Registration</h2>

        <?php
        if($error_message != '') {
            echo "<div class='error' style='padding:10px;background:#ffecec;margin-bottom:20px;'>".$error_message."</div>";
        }
        if($success_message != '') {
            echo "<div class='success' style='padding:10px;background:#e8ffea;margin-bottom:20px;'>".$success_message."</div>";
        }
        ?>

        <form method="post">
            <?php $csrf->echoInputField(); ?>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Full Name *</label>
                    <input type="text" class="form-control" name="cust_name">
                </div>

                <div class="col-md-6 form-group">
                    <label>Company Name</label>
                    <input type="text" class="form-control" name="cust_cname">
                </div>

                <div class="col-md-6 form-group">
                    <label>Email *</label>
                    <input type="email" class="form-control" name="cust_email">
                </div>

                <div class="col-md-6 form-group">
                    <label>Phone *</label>
                    <input type="text" class="form-control" name="cust_phone">
                </div>

                <div class="col-md-12 form-group">
                    <label>Address *</label>
                    <textarea class="form-control" name="cust_address"></textarea>
                </div>

                <div class="col-md-6 form-group">
                    <label>Country *</label>
                    <select name="cust_country" class="form-control">
                        <option value="">Select Country</option>
                        <?php
                        $statement = $pdo->prepare("SELECT * FROM tbl_country ORDER BY country_name ASC");
                        $statement->execute();
                        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                            echo '<option value="'.$row['country_id'].'">'.$row['country_name'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-6 form-group">
                    <label>City *</label>
                    <input type="text" class="form-control" name="cust_city">
                </div>

                <div class="col-md-6 form-group">
                    <label>State *</label>
                    <input type="text" class="form-control" name="cust_state">
                </div>

                <div class="col-md-6 form-group">
                    <label>Zip *</label>
                    <input type="text" class="form-control" name="cust_zip">
                </div>

                <div class="col-md-6 form-group">
                    <label>Password *</label>
                    <input type="password" class="form-control" name="cust_password">
                </div>

                <div class="col-md-6 form-group">
                    <label>Confirm Password *</label>
                    <input type="password" class="form-control" name="cust_re_password">
                </div>

                <div class="col-md-12 text-center">
                    <input type="submit" class="btn btn-auth" value="REGISTER" name="form1">
                </div>
            </div>
        </form>

    </div>
</div>

</div>

<?php require_once('footer.php'); ?>