<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: pages/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Dashboard BI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style/login.css">
</head>

<body>

<div class="login-container">

    <div class="login-left">

        <div class="circle circle-one"></div>
        <div class="circle circle-two"></div>

        <div class="floating-card card-one">
            <h4>4.03</h4>
            <span>Avg Rating</span>
        </div>

        <div class="floating-card card-two">
            <h4>15+</h4>
            <span>Brands</span>
        </div>

        <div class="left-content">

            <div class="visual-card">
                <h3>430+</h3>
                <span>Smartwatch Products</span>
            </div>

            <h1>Fitness Tracker<br>Analytics Dashboard</h1>

            <p>
                Analyze smartwatch products, compare prices,
                track ratings, and discover top-performing brands
                through one smart dashboard.
            </p>

        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <div class="title">Welcome Back</div>
            <div class="subtitle">Your dashboard is ready</div>

            <?php if(isset($_GET['error'])) { ?>
                <div class="alert alert-danger">Username atau Password salah!</div>
            <?php } ?>

            <form action="proses_login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••" required>
                </div>

                <button type="submit" class="btn btn-primary btn-login">Login</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>