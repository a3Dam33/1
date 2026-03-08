<?php
session_start();

$errors = [];
$storedUser = 'admin';
$storedPass = 'secret';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    if ($user === $storedUser && $pass === $storedPass) {
        $_SESSION['user'] = $user;
        header('Location: dashboard.php');
        exit;
    }

    $errors[] = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f7f7f7; }
        .card { max-width: 320px; margin: 0 auto; padding: 24px; background: white; border-radius: 12px; box-shadow: 0 14px 40px rgba(0,0,0,.1); }
        h1 { margin-top: 0; font-size: 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 6px; }
        button { width: 100%; padding: 10px; margin-top: 18px; border: none; border-radius: 6px; background: #0097e6; color: white; cursor: pointer; font-size: 15px; }
        .error { color: #c0392b; margin: 12px 0 0; }
        .meta { font-size: 12px; color: #555; margin-top: 18px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>تسجيل الدخول</h1>

        <?php if (!empty($errors)): ?>
            <div class="error"><?php echo htmlspecialchars($errors[0]); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label for="username">اسم المستخدم</label>
            <input id="username" name="username" type="text" required autofocus>

            <label for="password">كلمة المرور</label>
            <input id="password" name="password" type="password" required>

            <button type="submit">دخول</button>
        </form>

        <div class="meta">جرب: admin / secret</div>
    </div>
</body>
</html>
