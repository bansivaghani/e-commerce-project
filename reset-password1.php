<?php require_once('header.php'); ?>

<?php
if (!isset($_SESSION['reset_email'])) {
    header("Location: forget-password.php");
    exit;
}

$error_message = '';
$success_message = '';

if (isset($_POST['form1'])) {
    $new_password = trim($_POST['cust_password']);
    $re_password  = trim($_POST['cust_re_password']);

    if ($new_password == '' || $re_password == '') {
        $error_message = "Password fields cannot be empty.";
    } elseif ($new_password != $re_password) {
        $error_message = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $statement = $pdo->prepare("UPDATE tbl_customer SET cust_password=? WHERE cust_email=?");
        $statement->execute(array($hashed_password, $_SESSION['reset_email']));

        unset($_SESSION['reset_email']);
        $success_message = "Your password has been reset successfully. <a href='login.php'>login here</a>";
    }
}
?>

<style>
/* ===== RESET PAGE ===== */
.reset-page {
    min-height: calc(100vh - 120px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f2f5fb;
    padding: 20px;
}

/* ===== CARD ===== */
.reset-box {
    width: 1000px;
    height: 500px;
    background: #fff;
    display: flex;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

/* ===== LEFT IMAGE ===== */
.reset-left {
    width: 50%;
    background: linear-gradient(135deg,#ff5f6d,#e4144d);
    display: flex;
    align-items: center;
    justify-content: center;
}

.reset-left img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ===== RIGHT FORM ===== */
.reset-right {
    width: 50%;
    padding: 50px;
}

.reset-right h2 {
    font-weight: 700;
    margin-bottom: 15px;
}

.reset-right p {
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

.reset-btn {
    width: 100%;
    background: #96796D;
    border: none;
    color: #fff;
    padding: 12px;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
}

.reset-btn:hover {
    background: #EFE6DC;
    color:black;
}

.alert-box {
    background: #f1f1f1;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    font-size: 14px;
}

/* ===== RESPONSIVE ===== */
@media(max-width: 900px) {
    .reset-box {
        flex-direction: column;
        width: 95%;
    }
    .reset-left,
    .reset-right {
        width: 100%;
    }
    .reset-left {
        height: 250px;
    }
}
</style>

<div class="reset-page">

    <div class="reset-box">

        <!-- LEFT IMAGE -->
        <div class="reset-left">
            <img src="assets/uploads/reset.jpg" alt="Reset Password">
        </div>

        <!-- RIGHT FORM -->
        <div class="reset-right">

            <h2>Reset Password</h2>
            <p>Create a new password for your account.</p>

            <?php
            if ($error_message != '') {
                echo "<div class='alert-box'>".$error_message."</div>";
            }
            if ($success_message != '') {
                echo "<div class='alert-box'>".$success_message."</div>";
            }
            ?>

            <form method="post">

                <div class="form-group">
                    <input type="password"
                           name="cust_password"
                           class="form-control"
                           placeholder="New Password"
                           required>
                </div>

                <div class="form-group">
                    <input type="password"
                           name="cust_re_password"
                           class="form-control"
                           placeholder="Confirm New Password"
                           required>
                </div>

                <button type="submit" name="form1" class="reset-btn">
                    Reset Password
                </button>

            </form>

        </div>

    </div>

</div>

<?php require_once('footer.php'); ?>
