<?php
session_start();

require_once __DIR__ . '/includes/db.php';

$error = '';
$success = '';

// Создаём защитный токен формы
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(
        openssl_random_pseudo_bytes(32)
    );
}

$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Проверяем CSRF-токен
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Ошибка проверки формы. Обнови страницу и попробуй снова.';
    }

    // Проверяем имя
    elseif (
        !preg_match("/^[\p{L}][\p{L}\s'-]{1,99}$/u", $name)
    ) {
        $error = 'Проверь правильность имени.';
    }

    // Проверяем email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введи правильный адрес электронной почты.';
    }

    // Проверяем пароль
    elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Пароль должен содержать от 8 символов.';
    }

    // Проверяем согласие с условиями
    elseif (!isset($_POST['terms'])) {
        $error = 'Необходимо принять условия использования.';
    }

    else {

        // Проверяем, существует ли такой email
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        if (!$check) {
            $error = 'Не удалось выполнить запрос.';
        } else {

            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = 'Аккаунт с такой почтой уже существует.';
            } else {

                // Создаём защищённый хеш пароля
                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Сохраняем пользователя
                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (username, email, password_hash)
                    VALUES (?, ?, ?)"
                );

                if (!$stmt) {
                    $error = 'Не удалось создать запрос.';
                } else {

                    $stmt->bind_param(
                        "sss",
                        $name,
                        $email,
                        $passwordHash
                    );

                    if ($stmt->execute()) {
                        $success = 'Аккаунт успешно создан! Теперь можно войти.';

                        $name = '';
                        $email = '';

                        // Обновляем защитный токен
                        $_SESSION['csrf_token'] = bin2hex(
                            openssl_random_pseudo_bytes(32)
                        );
                    } else {
                        $error = 'Не удалось создать аккаунт.';
                    }

                    $stmt->close();
                }
            }

            $check->close();
        }
    }
}
?>

<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Зарегистрируйтесь в социальной сети Scene и создайте свой аккаунт.">

    <title>Регистрация</title>
    <meta name="robots" content="noindex, follow">

    <link rel="stylesheet" href="/assets/styles/main.css">
    <link rel="stylesheet" href="/assets/styles/index.css">
    <link rel="stylesheet" href="/assets/styles/register.css">

    <link rel="shortcut icon"
          href="/assets/imgs/logo-icon.ico"
          type="image/x-icon">
</head>

<body>

<section class="register-page">

    <div class="register-card"
         role="main"
         aria-labelledby="register-title">

        <header class="register-header">
            <h1 id="register-title">Создание аккаунта</h1>

            <p class="subtitle">
                Присоединяйтесь — это займёт всего минуту
            </p>
        </header>

        <div class="socials">
            <a class="btn btn-google" href="#">
                <img src="/assets/imgs/google.png"
                     class="btn-icon"
                     alt="Google">

                <span class="btn-text">
                    Продолжить с Google
                </span>
            </a>
        </div>

        <div class="divider">
            <span>или</span>
        </div>

        <form class="auth-form" method="post" action="">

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

                <span class="label-text">Имя</span>

                <input
                    class="input"
                    type="text"
                    name="name"
                    placeholder="Иван Иванов"
                    value="<?php echo htmlspecialchars(
                        $name,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>"
                    required
                    maxlength="100"
                >

            </label>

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
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        minlength="8"
                    >

                    <img
                        src="/assets/imgs/views.png"
                        alt=""
                        class="input-img"
                    >

                </div>

            </label>

            <label class="checkbox">

                <input
                    type="checkbox"
                    name="terms"
                    required
                >

                <span>
                    Я согласен с
                    <a class="link" href="#">
                        условиями использования
                    </a>
                </span>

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

            <?php if ($success !== ''): ?>

                <p class="success" role="status">
                    <?php echo htmlspecialchars(
                        $success,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </p>

            <?php endif; ?>

            <button type="submit" class="btn-primary">
                Создать аккаунт
            </button>

        </form>

        <footer class="signup-line">

            <p>
                Уже есть аккаунт?
                <a class="link" href="login.html">Войти</a>
            </p>

        </footer>

    </div>

</section>

</body>
</html>