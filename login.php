<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['sabt'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $db->prepare("SELECT id, name, email, password FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']]];
            header("Location: index.php");
            exit;
        } else {
            $error = 'ایمیل یا رمز عبور اشتباه است';

        }
    } else {
        $error = 'لطفاً همه فیلدها را پر کنید';
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود — Dev Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sign.css">
</head>

<body>
    <div class="auth-page">

        <div class="auth-card">

            <div class="auth-logo">
                <div class="auth-logo-icon">DP</div>
                <h2>Dev Panel</h2>
                <p>خوش برگشتی 👋</p>
            </div>

            <?php if ($error): ?>
                <div class="auth-error"><i class="fas fa-circle-exclamation"></i><?= $error ?></div>
            <?php endif; ?>

            <form method="post" class="auth-form">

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
                        <input type="password" name="password" placeholder="••••••••" required
                            autocomplete="current-password">
                    </div>
                </div>

                <button type="submit" name="sabt" class="auth-btn">
                    <i class="fas fa-arrow-right-to-bracket"></i>ورود
                </button>

            </form>

            <p class="auth-switch">
                حساب نداری؟ <a href="register.php">ثبت نام کن</a>
            </p>

        </div>

    </div>
</body>

</html>