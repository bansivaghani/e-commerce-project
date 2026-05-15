<?php require_once('header.php'); ?>

<?php
$error_message = '';
$success_message = '';

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $banner_login = $row['banner_login'];
}

if(isset($_POST['form1'])) {

    if(empty($_POST['cust_email']) || empty($_POST['cust_password'])) {
        $error_message = LANG_VALUE_132.'<br>';
    } else {

        $cust_email = strip_tags($_POST['cust_email']);
        $cust_password = strip_tags($_POST['cust_password']);

        $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=?");
        $statement->execute([$cust_email]);
        $total = $statement->rowCount();
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if($total == 0) {
            $error_message .= LANG_VALUE_133.'<br>';
        } else {

            if(password_verify($cust_password, $row['cust_password']) || $row['cust_password'] === md5($cust_password)) {

                if($row['cust_status'] == 0) {
                    $error_message .= LANG_VALUE_148.'<br>';
                } else {
                    $_SESSION['customer'] = $row;
                    header("location: dashboard.php");
                    exit;
                }

            } else {
                $error_message .= LANG_VALUE_139.'<br>';
            }
        }
    }
}
?>

<style>
/* ===== LOGIN WRAPPER ===== */
.login-page {
    min-height: calc(100vh - 120px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f2f5fb;
    padding-top: 20px;
    padding-bottom: 20px;
}

/* ===== CARD ===== */
.login-box {
    width: 900px;
    background: #fff;
    display: flex;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

/* ===== LEFT IMAGE ===== */
.login-left {
    width: 50%;
    background: linear-gradient(135deg,#3f51b5,#5c6bc0);
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-left img {
    width: 100%;

}

/* ===== RIGHT FORM ===== */
.login-right {
    width: 50%;
    padding: 50px;
}

.login-right h2 {
    font-weight: 700;
    margin-bottom: 30px;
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

.login-btn {
    width: 100%;
    background: #96796D;
    border: none;
    color: #fff;
    padding: 12px;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
}

.login-btn:hover {
    background: #EFE6DC;
     color: black;
}

.login-links {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    margin-bottom: 20px;
}

.login-links a {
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

/* ===== RESPONSIVE ===== */
@media(max-width: 900px) {
    .login-box {
        flex-direction: column;
        width: 95%;
    }
    .login-left,
    .login-right {
        width: 100%;
    }
    .login-left {
        padding: 30px;
    }
}
</style>

<div class="login-page">

    <div class="login-box">

        <!-- LEFT IMAGE -->
        <div class="login-left">
            <!-- replace image if you want -->
            <img src="assets/uploads/login_f1.png" alt="Login Image">
        </div>

        <!-- RIGHT FORM -->
        <div class="login-right">

            <h2>USER LOGIN</h2>

            <?php
            if($error_message != '') {
                echo "<div class='alert-box'>".$error_message."</div>";
            }
            if($success_message != '') {
                echo "<div class='alert-box'>".$success_message."</div>";
            }
            ?>

            <form method="post">
                <?php $csrf->echoInputField(); ?>

                <div class="form-group">
                    <input type="email" name="cust_email" class="form-control" placeholder="Username / Email" required>
                </div>

                <div class="form-group">
                    <input type="password" name="cust_password" class="form-control" placeholder="Password" required>
                </div>

                <div class="login-links">
                    <label>
                        <input type="checkbox"> Remember
                    </label>
                    <a href="forget-password.php">Forgot password?</a>
                </div>

                <button type="submit" name="form1" class="login-btn">
                    LOGIN
                </button>

            </form>

        </div>

    </div>

</div>

<?php require_once('footer.php'); ?>
