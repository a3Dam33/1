<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>مرحبا</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f7f7f7; }
        .card { max-width: 480px; margin: 0 auto; padding: 24px; background: white; border-radius: 12px; box-shadow: 0 14px 40px rgba(0,0,0,.1); }
        h1 { margin-top: 0; }
        a { display: inline-block; margin-top: 16px; color: #0097e6; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1>مرحباً، <?php echo htmlspecialchars($user); ?>!</h1>
        <p>أنت الآن مسجل دخولك.</p>
        <a href="logout.php">تسجيل خروج</a>
    </div>
</body>
</html>
