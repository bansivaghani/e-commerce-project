<?php 
require_once('header.php'); 

// Logout logic

unset($_SESSION['customer']);
?>

<style>
/* ===== LOGOUT PAGE ===== */
.logout-page {
    min-height: calc(100vh - 120px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f2f5fb;
    padding: 20px;
}

/* ===== CARD ===== */
.logout-box {
    width: 1000px;
    height: 500px;
    background: #fff;
    display: flex;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

/* ===== LEFT IMAGE ===== */
.logout-left {
    width: 50%;
    background: linear-gradient(135deg,#ff5f6d,#e4144d);
    display: flex;
    align-items: center;
    justify-content: center;
}

.logout-left img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ===== RIGHT CONTENT ===== */
.logout-right {
    width: 50%;
    padding: 60px 50px;
    text-align: center;
}

.logout-right h2 {
    font-weight: 700;
    margin-bottom: 10px;
}

.logout-right p {
    font-size: 14px;
    color: #666;
    margin-bottom: 30px;
}

.logout-btn {
    width: 100%;
    background: #96796D;
    border: none;
    color: #fff;
    padding: 12px;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
    margin-bottom: 15px;
}

.logout-btn:hover {
    background: #EFE6DC;
    color:black;
}

.logout-btn-outline {
    width: 100%;
    background: #fff;
    border: 2px solid #96796D;
    color: #96796D;
    padding: 12px;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
}

.logout-btn-outline:hover {
    background: #EFE6DC;
    color: black;
}

/* ===== RESPONSIVE ===== */
@media(max-width: 900px) {
    .logout-box {
        flex-direction: column;
        width: 95%;
        height: auto;
    }
    .logout-left,
    .logout-right {
        width: 100%;
    }
    .logout-left {
        height: 250px;
    }
}
</style>

<div class="logout-page">

    <div class="logout-box">

        <!-- LEFT IMAGE -->
        <div class="logout-left">
            <img src="assets/uploads/log_f.png" alt="Logged Out">
        </div>

        <!-- RIGHT CONTENT -->
        <div class="logout-right">

            <h2>Log Out</h2>
            <p>You have been successfully logged out of your account.</p>

            <a href="login.php">
                <button class="logout-btn">Log In Again</button>
            </a>

            <button class="logout-btn-outline" onclick="window.location.href='index.php'">
                Go to Home
            </button>

        </div>

    </div>

</div>

<?php require_once('footer.php'); ?>
