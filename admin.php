<?php

session_start();

require_once __DIR__ . '/includes/db.php';

// Проверяем, авторизован ли пользователь

if (

    !isset($_SESSION['user_id']) ||

    !isset($_SESSION['role']) ||

    $_SESSION['role'] !== 'admin'

) {

    header('Location: /login.php');

    exit;

}

// Безопасный вывод текста

function escapeText($value) {

    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

}

// Получаем количество пользователей

$totalUsers = 0;

$countResult = $conn->query("SELECT COUNT(*) AS total FROM users");

if ($countResult) {

    $countRow = $countResult->fetch_assoc();

    $totalUsers = (int)$countRow['total'];

    $countResult->free();

}

// Получаем количество администраторов

$totalAdmins = 0;

$adminResult = $conn->query(

    "SELECT COUNT(*) AS total FROM users WHERE role = 'admin'"

);

if ($adminResult) {

    $adminRow = $adminResult->fetch_assoc();

    $totalAdmins = (int)$adminRow['total'];

    $adminResult->free();

}

// Получаем последних зарегистрированных пользователей

$recentUsers = array();

$recentResult = $conn->query(

    "SELECT username, email, created_at

     FROM users

     ORDER BY created_at DESC

     LIMIT 5"

);

if ($recentResult) {

    while ($row = $recentResult->fetch_assoc()) {

        $recentUsers[] = $row;

    }

    $recentResult->free();

}

?>

<!DOCTYPE html>

<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Панель администратора — SCENE</title>

    <link rel="stylesheet" href="/assets/styles/index.css">

    <link rel="stylesheet" href="/assets/styles/main.css">

    <link rel="stylesheet" href="/assets/styles/header.css">

    <link rel="stylesheet" href="/assets/styles/footer.css">

    <link rel="stylesheet" href="/assets/styles/admin.css">

    <link rel="shortcut icon"

          href="/assets/imgs/logo-icon.ico"

          type="image/x-icon">

</head>

<body>

<div class="page">

    <!-- ШАПКА — общая структура остальных страниц SCENE -->

    <header class="layout-header wrapper">

        <a href="/" class="logo-link" aria-label="Home">

            <img src="/assets/imgs/logo.png" alt="SCENE" class="logo">

        </a>

        <div class="layout__actions">

            <span class="admin-header-name">

                <?php echo escapeText($_SESSION['username']); ?>

            </span>

            <div class="menu">

                <input type="checkbox"

                       id="burger-checkbox"

                       class="burger-checkbox">

                <label for="burger-checkbox"

                       class="overlay"

                       aria-hidden="true">

                </label>

                <label for="burger-checkbox"

                       class="burger"

                       role="button"

                       aria-label="Открыть меню"

                       tabindex="0">

                    <span class="burger__lines" aria-hidden="true"></span>

                </label>

                <div class="menu-list"

                     role="dialog"

                     aria-label="Меню">

                    <div class="sidebar-user">

                        <img src="/assets/imgs/avatar.png"

                             alt="Аватар пользователя"

                             class="sidebar-user__avatar">

                        <p class="sidebar-user__name">

                            <?php echo escapeText($_SESSION['username']); ?>

                        </p>

                        <p class="sidebar-user__email">

                            <?php

                            echo escapeText(

                                isset($_SESSION['email'])

                                    ? $_SESSION['email']

                                    : ''

                            );

                            ?>

                        </p>

                    </div>

                    <nav class="sidebar-menu" aria-label="Навигация">

                        <ul class="sidebar-menu__list">

                            <li class="sidebar-menu__item">

                                <a href="/index.html" class="sidebar-menu__link">

                                    <img src="/assets/imgs/news_feed.png"

                                         class="sidebar-menu__icon"

                                         alt="">

                                    <span class="sidebar-menu__text">Лента</span>

                                </a>

                            </li>

                            <li class="sidebar-menu__item">

                                <a href="/chats.html" class="sidebar-menu__link">

                                    <img src="/assets/imgs/message.png"

                                         class="sidebar-menu__icon"

                                         alt="">

                                    <span class="sidebar-menu__text">Сообщения</span>

                                </a>

                            </li>

                            <li class="sidebar-menu__item">

                                <a href="/friends.html" class="sidebar-menu__link">

                                    <img src="/assets/imgs/friends.png"

                                         class="sidebar-menu__icon"

                                         alt="">

                                    <span class="sidebar-menu__text">Друзья</span>

                                </a>

                            </li>

                            <li class="sidebar-menu__item">

                                <a href="/forums.html" class="sidebar-menu__link">

                                    <img src="/assets/imgs/forums.png"

                                         class="sidebar-menu__icon"

                                         alt="">

                                    <span class="sidebar-menu__text">Форумы</span>

                                </a>

                            </li>

                            <li class="sidebar-menu__item">

                                <a href="/settings.html" class="sidebar-menu__link">

                                    <img src="/assets/imgs/settings.png"

                                         class="sidebar-menu__icon"

                                         alt="">

                                    <span class="sidebar-menu__text">Настройки</span>

                                </a>

                            </li>

                            <li class="sidebar-menu__item">

                                <a href="/admin.php"

                                   class="sidebar-menu__link sidebar-menu__link--active">

                                    <span class="sidebar-menu__text">

                                        Панель администратора

                                    </span>

                                </a>

                            </li>

                            <li class="sidebar-menu__item">

                                <a href="/logout.php" class="sidebar-menu__link">

                                    <span class="sidebar-menu__text">Выйти</span>

                                </a>

                            </li>

                        </ul>

                    </nav>

                </div>

            </div>

        </div>

    </header>

    <!-- ОСНОВНОЕ СОДЕРЖИМОЕ АДМИН-ПАНЕЛИ -->

    <main class="admin-main wrapper">

        <header class="admin-topbar">

            <div>

                <p class="topbar-caption">ПАНЕЛЬ УПРАВЛЕНИЯ</p>

                <h1>Обзор</h1>

            </div>

            <div class="admin-profile">

                <div class="profile-avatar">

                    <?php

                    echo escapeText(

                        strtoupper(substr($_SESSION['username'], 0, 1))

                    );

                    ?>

                </div>

                <div class="profile-info">

                    <strong>

                        <?php echo escapeText($_SESSION['username']); ?>

                    </strong>

                    <span>Администратор</span>

                </div>

            </div>

        </header>

        <section class="welcome-section">

            <h2>Добро пожаловать!</h2>

            <p>

                Здесь ты можешь управлять социальной сетью SCENE.

            </p>

        </section>

        <section class="stats-grid">

            <article class="stat-card">

                <div class="stat-icon users-icon">♙</div>

                <p>Всего пользователей</p>

                <h2><?php echo $totalUsers; ?></h2>

                <span>Зарегистрировано в системе</span>

            </article>

            <article class="stat-card">

                <div class="stat-icon admins-icon">♔</div>

                <p>Администраторы</p>

                <h2><?php echo $totalAdmins; ?></h2>

                <span>Аккаунты с правами администратора</span>

            </article>

            <article class="stat-card">

                <div class="stat-icon activity-icon">◷</div>

                <p>Последние регистрации</p>

                <h2><?php echo count($recentUsers); ?></h2>

                <span>Последние записи в базе данных</span>

            </article>

        </section>

        <section class="admin-content-card" id="activity">

            <div class="section-heading">

                <div>

                    <h2>Последние регистрации</h2>

                    <p>Недавно созданные аккаунты SCENE</p>

                </div>

                <span class="section-label">ПОСЛЕДНИЕ 5</span>

            </div>

            <div class="table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>Пользователь</th>

                            <th>Электронная почта</th>

                            <th>Дата регистрации</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($recentUsers) > 0): ?>

                        <?php foreach ($recentUsers as $user): ?>

                            <tr>

                                <td>

                                    <strong>

                                        <?php

                                        echo escapeText($user['username']);

                                        ?>

                                    </strong>

                                </td>

                                <td>

                                    <?php

                                    echo escapeText($user['email']);

                                    ?>

                                </td>

                                <td>

                                    <?php

                                    echo escapeText(

                                        date(

                                            'd.m.Y H:i',

                                            strtotime($user['created_at'])

                                        )

                                    );

                                    ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="3" class="empty-message">

                                Пока нет зарегистрированных пользователей.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- ПОДВАЛ — общая структура остальных страниц SCENE -->

    <footer class="footer wrapper"

            role="contentinfo"

            aria-label="Footer">

        <div class="footer-container">

            <div class="brand">

                <a href="/" class="logo-link" aria-label="Home">

                    <img src="/assets/imgs/logo.png"

                         alt="logo"

                         class="logo">

                </a>

                <p class="brand-desc">

                    Социальная платформа — делитесь идеями,

                    общайтесь и находите друзей.

                </p>

            </div>

            <div class="nav"

                 role="navigation"

                 aria-label="Footer navigation">

                <div class="nav-group">

                    <ul class="nav-list">

                        <li>

                            <a href="/index.html" class="nav-link">Лента</a>

                        </li>

                        <li>

                            <a href="/forums.html" class="nav-link">Форумы</a>

                        </li>

                        <li>

                            <a href="/create-post.html" class="nav-link">

                                Создать пост

                            </a>

                        </li>

                    </ul>

                </div>

                <div class="nav-group">

                    <ul class="nav-list">

                        <li>

                            <a href="/chats.html" class="nav-link">Сообщения</a>

                        </li>

                        <li>

                            <a href="/friends.html" class="nav-link">Друзья</a>

                        </li>

                        <li>

                            <a href="/settings.html" class="nav-link">

                                Настройки

                            </a>

                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <div class="footer-bottom">

            <div class="legal">

                © <span id="footer-year"></span>

                Все права защищены 2026

            </div>

        </div>

    </footer>

</div>

<script>

    document.getElementById('footer-year').textContent =

        new Date().getFullYear();

</script>

</body>

</html>