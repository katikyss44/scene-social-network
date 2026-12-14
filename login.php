<?php
session_start();

require_once __DIR__ . '/includes/db.php';

$error = '';
$email = '';

// Создаём защитный токен
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(
        openssl_random_pseudo_bytes(32)
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Проверяем защитный токен
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Ошибка проверки формы. Обновите страницу.';
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверная почта или пароль.';
    }

    elseif ($password === '') {
        $error = 'Неверная почта или пароль.';
    }

    else {

        // Ищем пользователя по email
        $stmt = $conn->prepare(
            "SELECT id, username, email, password_hash, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        if (!$stmt) {
            $error = 'Не удалось выполнить запрос.';
        } else {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $stmt->bind_result(
                $userId,
                $username,
                $userEmail,
                $passwordHash,
                $userRole
            );

            if ($stmt->fetch()) {

                // Проверяем пароль
                if (password_verify($password, $passwordHash)) {

                    // Обновляем идентификатор сессии
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $userId;
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $userEmail;
                    $_SESSION['role'] = $userRole;

                    // Новый токен после входа
                    $_SESSION['csrf_token'] = bin2hex(
                        openssl_random_pseudo_bytes(32)
                    );

                    $stmt->close();

                    // Перенаправляем по роли
                    if ($userRole === 'admin') {
                        header('Location: /admin.php');
                    } else {
                        header('Location: /index.html');
                    }

                    exit;

                } else {
                    $error = 'Неверная почта или пароль.';
                }

            } else {
                $error = 'Неверная почта или пароль.';
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Авторизация — SCENE</title>
    <meta name="robots" content="noindex, follow">
    <meta name="description" content="Войдите в социальную сеть Scene, чтобы пользоваться возможностями своего аккаунта.">

    <link rel="stylesheet" href="/assets/styles/index.css">
    <link rel="stylesheet" href="/assets/styles/main.css">
    <link rel="stylesheet" href="/assets/styles/login.css">

    <link rel="shortcut icon"
          href="/assets/imgs/logo-icon.ico"
          type="image/x-icon">
</head>

<body>

<section class="login-page">

    <div class="login-card"
         role="main"
         aria-labelledby="login-title">

        <header class="login-header">

            <h1 id="login-title">С возвращением</h1>

            <p class="subtitle">
                Войдите в свой аккаунт
            </p>

        </header>

        <div class="socials" aria-hidden="false">

            <a href="#"
               class="btn btn-google"
               role="button"
               rel="noopener noreferrer">

                <img src="/assets/imgs/google.png"
                     class="btn-icon"
                     alt="Google logo">

                <span class="btn-text">
                    Продолжить с Google
                </span>

            </a>

        </div>

        <div class="divider" aria-hidden="true">
            <span>или</span>
        </div>

        <form action="" method="post" class="auth-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $_SESSION['csrf_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
            >

            <label class="field">

                <span class="label-text">Почта</span>

                <input
                    class="input"
                    type="email"
                    name="email"
                    placeholder="you@example.com"
                    value="<?php echo htmlspecialchars(
                        $email,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>"
                    required
                    maxlength="190"
                >

            </label>

            <label class="field">

                <span class="label-text">Пароль</span>

                <div class="field-row">

                    <input
                        class="input"
                        name="password"
                        placeholder="••••••••"
                        required
                        type="password"
                    >

                    <img src="/assets/imgs/views.png"
                         alt=""
                         class="input-img">

                </div>

            </label>

            <?php if ($error !== ''): ?>

                <p class="error" role="alert">
                    <?php echo htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </p>

            <?php endif; ?>

            <button type="submit" class="btn-primary">
                Войти
            </button>

        </form>

        <footer class="signup-line">

            <p>
                Нет аккаунта?
                <a href="/register.php" class="link">Создать</a>
            </p>

        </footer>

    </div>

</section>

</body>
</html>