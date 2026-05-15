
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff0f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .logout-container {
            text-align: center;
            padding: 30px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-login {
            background-color: #E91E63;
            color: #fff;
        }

        .btn-close {
            background-color: #fff;
            color: #E91E63;
            border: 2px solid #E91E63;
        }

        .illustration {
            margin-top: 30px;
        }

        .illustration img {
            max-width: 200px;
        }
    </style>
</head>
<body>

<div class="logout-container">
    <h1>Log Out</h1>
    <p>You are logged out.</p>
    <a href="login.php" class="btn btn-login">Log In</a>
    <a href="logout1.php" class="btn btn-login">Log In</a>
    <button class="btn btn-close" onclick="window.close()">Close app</button>

    <div class="illustration">
        <img src="58f5af02-16e6-40a3-b58c-dbe9fae11842.png" alt="Logout Illustration">
    </div>
</div>

</body>
</html>
