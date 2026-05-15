<?php require_once('header.php'); ?>

<?php
$error_message = '';
$success_message = '';

if (isset($_POST['form1'])) {
    $cust_email = trim($_POST['cust_email']);
    $cust_phone = trim($_POST['cust_phone']);

    if ($cust_email == '' || $cust_phone == '') {
        $error_message = "All fields are required.";
    } else {
        $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=? AND cust_phone=?");
        $statement->execute(array($cust_email, $cust_phone));
        $total = $statement->rowCount();

        if ($total == 0) {
            $error_message = "Email and Mobile number do not match.";
        } else {
            $_SESSION['reset_email'] = $cust_email;
            header("Location: reset-password1.php");
            exit;
        }
    }
}
?>

<style>
.fp-page {
    min-height: calc(100vh - 120px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f2f5fb;
    padding: -50px;
}

.fp-box {
    width: 1000px;
    height: 500px;
    background: #fff;
    display: flex;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    padding: 0px;
}

.fp-left {
    width: 50%;
    background: linear-gradient(135deg,#ff5f6d,#e4144d);
    display: flex;
    align-items: center;
    justify-content: center;
}

.fp-left img {
    width: 550px;
    height: 100%;
    object-fit: cover;
    padding-left: 15px;
}

.fp-right {
    width: 50%;
    padding: 50px;
}

.fp-right h2 {
    font-weight: 700;
    margin-bottom: 15px;
}

.fp-right p {
    font-size: 14px;
    color: #666;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

.form-control {
    width: 100%;
    height: 42px;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.fp-btn {
    width: 100%;
    background: #96796D;
    border: none;
    color: #fff;
    padding: 12px;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
}

.fp-btn:hover {
    background: #EFE6DC;
    color: black;
}

.fp-back {
    display: block;
    margin-top: 20px;
    font-size: 14px;
    color: #3f51b5;
    text-decoration: none;
}

.alert-box {
    background: #f1f1f1;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    font-size: 14px;
}

@media(max-width: 900px) {
    .fp-box {
        flex-direction: column;
        width: 95%;
    }
    .fp-left,
    .fp-right {
        width: 100%;
    }
    .fp-left {
        height: 250px;
    }
}
</style>

<div class="fp-page">
    <div class="fp-box">

        <div class="fp-left">
            <img src="assets/uploads/for_1.png" alt="Forgot Password">
        </div>

        <div class="fp-right">
            <div class="fp-icon">🔑</div>

            <h2>Forgot Password</h2>
            <p>Enter your registered email address to reset your password.</p>

            <?php
            if($error_message != '') {
                echo "<div class='alert-box'>".$error_message."</div>";
            }
            if($success_message != '') {
                echo "<div class='alert-box'>".$success_message."</div>";
            }
            ?>

            <form method="post">

                <div class="form-group">
                    <input type="email" name="cust_email"
                           class="form-control"
                           placeholder="Email address"
                           required>
                </div>

                <div class="form-group">
                    <input type="text" name="cust_phone"
                           class="form-control"
                           placeholder="Registered Mobile Number"
                           required>
                </div>

                <button type="submit" name="form1" class="fp-btn">
                    Reset Password
                </button>

                <a href="login.php" class="fp-back">
                    ← Back to Login
                </a>

            </form>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
