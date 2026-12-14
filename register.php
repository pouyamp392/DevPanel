<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error   = '';
$success = '';

if (isset($_POST['sabt'])) {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (!$name || !$email || !$password) {
        $error = 'لطفاً همه فیلدها را پر کنید';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'ایمیل معتبر نیست';
    } elseif (strlen($password) < 6) {
        $error = 'رمز عبور باید حداقل ۶ کاراکتر باشد';
    } else {
        // check duplicate email
        $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $error = 'این ایمیل قبلاً ثبت شده است';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
            $stmt->execute([':name'=>$name, ':email'=>$email, ':password'=>$hash]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت نام — Dev Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sign.css">
</head>
<body>
<div class="auth-page">

    <div class="auth-card">

        <div class="auth-logo">
            <div class="auth-logo-icon">DP</div>
            <h2>Dev Panel</h2>
            <p>بیا عضو بشو 🚀</p>
        </div>

        <?php if ($error): ?>
            <div class="auth-error"><i class="fas fa-circle-exclamation"></i><?= $error ?></div>
        <?php endif; ?>

        <form method="post" class="auth-form">

            <div class="auth-field">
                <label>نام</label>
                <div class="field-wrap">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="اسمت چیه؟" required autocomplete="name">
                </div>
            </div>

            <div class="auth-field">
                <label>ایمیل</label>
                <div class="field-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="example@mail.com" required autocomplete="email">
                </div>
            </div>

            <div class="auth-field">
                <label>رمز عبور</label>
                <div class="field-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="حداقل ۶ کاراکتر" required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" name="sabt" class="auth-btn">
                <i class="fas fa-user-plus"></i>ثبت نام
            </button>

        </form>

        <p class="auth-switch">
            قبلاً ثبت نام کردی؟ <a href="login.php">وارد شو</a>
        </p>

    </div>

</div>
</body>
</html>