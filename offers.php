<?php
session_start();
?>

<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OceanWay Travel</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/media.css">
    <link rel="stylesheet" href="assets/css/offers.css">
     <link rel="stylesheet" href="assets/css/cabinet.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <header class="header">

        <div class="container header-wrapper">

            <a href="#" class="logo">

                <div class="logo-icon">
                    <img src="/assets/images/logo.jpg" alt="">
                </div>

                <div class="logo-text">
                    OceanWay Travel
                </div>

            </a>

            <nav class="nav">

                <a href="index.php">Головна</a>
                <a href="tours.php">Тури</a>
                <a href="offers.php" class="active">Акції</a>
                <a href="contacts.php">Контакти</a>

            </nav>

           <div class="header-actions">

                <?php if(isset($_SESSION['user_id'])): ?>

                   <a
                        href="profile.php"
                        class="profile-link"
                    >
                    <i class="fa-regular fa-user"></i>
                        <?= htmlspecialchars($_SESSION['first_name']) ?>
                    </a>

                    <a href="logout.php" class="profile-menu-item logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        Вийти
                    </a>

                <?php else: ?>

                    <a href="auth/login.php" class="login-link">
                        Вхід
                    </a>

                    <a href="auth/register.php" class="admin-btn">
                        Реєстрація
                    </a>

                    <a href="auth/admin-login.php" class="admin-btn">
                        Адмін
                    </a>

                <?php endif; ?>

                </div>

        </div>

        </div>

    </header>

    <section class="offers-hero">

        <div class="container">

            <div class="offers-hero-content">

                <div class="offers-badge">

                    <i class="fa-solid fa-arrow-trend-down"></i>

                    <span>
                        Обмежені пропозиції
                    </span>

                </div>

                <h1 class="offers-hero-title">
                    Акції
                </h1>

                <p class="offers-hero-text">
                    Не пропустіть ці неймовірні знижки! Бронюйте зараз і заощаджуйте до
                    25% на обраних турах
                </p>

            </div>

        </div>

    </section>

    <section class="offers-list">

        <div class="container">

            <div class="offers-grid-page">

                    <!-- CARD 1 -->
                <a href="hotels.php?tour_id=3" class="offer-card-link"> 
                    <div class="offer-tour-card">

                        <div class="offer-tour-image-wrapper">

                            <img
                                src="assets/images/offer-3.jpg"
                                alt=""
                                class="offer-tour-image">

                            <div class="limited-badge">
                                <i class="fa-regular fa-clock"></i>
                                Обмежена пропозиція
                            </div>

                            <div class="discount-badge">
                                -20%
                            </div>

                            <div class="tour-type-badge">
                                Пляжний
                            </div>

                        </div>

                        <div class="offer-tour-content">

                            <p class="offer-tour-location">
                                Мальдіви
                            </p>

                            <h3 class="offer-tour-title">
                                Тропічний райський відпочинок
                            </h3>

                            <p class="offer-tour-description">
                                Втечте до раю з цим неймовірним відпочинком на Мальдівах.
                                Насолоджуйтесь кришталево чистими...
                            </p>

                            <div class="offer-tour-info">

                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    7 днів
                                </span>

                                <span>
                                    <i class="fa-solid fa-users"></i>
                                    Макс 12
                                </span>

                                <span>
                                    Легкий
                                </span>

                            </div>

                            <div class="offer-tour-rating">

                                <i class="fa-solid fa-star"></i>

                                <span>
                                    4.9
                                </span>

                                <small>
                                    (234 відгуків)
                                </small>

                            </div>

                            <div class="offer-divider"></div>

                            <div class="offer-price-row">

                                <div class="offer-price-box">

                                    <span class="offer-price">
                                        $1999
                                    </span>

                                    <span class="offer-old-price">
                                        $2499
                                    </span>

                                </div>

                            </div>

                            <p class="offer-save">
                                Економія $500 на особу!
                            </p>

                            <p class="offer-note">
                                * Ціна вказана за особу
                            </p>

                        </div>

                    </div>
                </a>
                    <!-- CARD 2 -->
                <a href="hotels.php?tour_id=1" class="offer-card-link">
                    <div class="offer-tour-card">

                        <div class="offer-tour-image-wrapper">

                            <img
                                src="assets/images/popular-3.jpg"
                                alt=""
                                class="offer-tour-image">

                            <div class="limited-badge">
                                <i class="fa-regular fa-clock"></i>
                                Обмежена пропозиція
                            </div>

                            <div class="discount-badge">
                                -15%
                            </div>

                            <div class="tour-type-badge">
                                Культурний
                            </div>

                        </div>

                        <div class="offer-tour-content">

                            <p class="offer-tour-location">
                                Париж, Рим, Барселона
                            </p>

                            <h3 class="offer-tour-title">
                                Європейська культурна подорож
                            </h3>

                            <p class="offer-tour-description">
                                Відкрийте для себе мистецтво, культуру та історію
                                найвідоміших міст Європи в цій комплексній...
                            </p>

                            <div class="offer-tour-info">

                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    14 днів
                                </span>

                                <span>
                                    <i class="fa-solid fa-users"></i>
                                    Макс 20
                                </span>

                                <span>
                                    Легкий
                                </span>

                            </div>

                            <div class="offer-tour-rating">

                                <i class="fa-solid fa-star"></i>

                                <span>
                                    4.7
                                </span>

                                <small>
                                    (312 відгуків)
                                </small>

                            </div>

                            <div class="offer-divider"></div>

                            <div class="offer-price-row">

                                <div class="offer-price-box">

                                    <span class="offer-price">
                                        $3569
                                    </span>

                                    <span class="offer-old-price">
                                        $4199
                                    </span>

                                </div>

                            </div>

                            <p class="offer-save">
                                Економія $630 на особу!
                            </p>

                            <p class="offer-note">
                                * Ціна вказана за особу
                            </p>

                        </div>

                    </div>
                </a>
                    <!-- CARD 3 -->
                <a href="hotels.php?tour_id=3" class="offer-card-link">
                    <div class="offer-tour-card">

                        <div class="offer-tour-image-wrapper">

                            <img
                                src="assets/images/lux-maldives.jpg"
                                alt=""
                                class="offer-tour-image">

                            <div class="limited-badge">
                                <i class="fa-regular fa-clock"></i>
                                Обмежена пропозиція
                            </div>

                            <div class="discount-badge">
                                -25%
                            </div>

                            <div class="tour-type-badge">
                                Розкішний
                            </div>

                        </div>

                        <div class="offer-tour-content">

                            <p class="offer-tour-location">
                                Мальдіви
                            </p>

                            <h3 class="offer-tour-title">
                                Розкішний відпочинок на Мальдівах
                            </h3>

                            <p class="offer-tour-description">
                                Насолоджуйтесь неперевершеною розкішшю в ексклюзивному
                                курорті на Мальдівах з приватними...
                            </p>

                            <div class="offer-tour-info">

                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    5 днів
                                </span>

                                <span>
                                    <i class="fa-solid fa-users"></i>
                                    Макс 2
                                </span>

                                <span>
                                    Легкий
                                </span>

                            </div>

                            <div class="offer-tour-rating">

                                <i class="fa-solid fa-star"></i>

                                <span>
                                    4.9
                                </span>

                                <small>
                                    (98 відгуків)
                                </small>

                            </div>

                            <div class="offer-divider"></div>

                            <div class="offer-price-row">

                                <div class="offer-price-box">

                                    <span class="offer-price">
                                        $2999
                                    </span>

                                    <span class="offer-old-price">
                                        $3999
                                    </span>

                                </div>

                            </div>

                            <p class="offer-save">
                                Економія $1000 на особу!
                            </p>

                            <p class="offer-note">
                                * Ціна вказана за особу
                            </p>

                        </div>

                    </div>
                </a>
                  
                <a href="hotels.php?tour_id=4" class="offer-card-link">
                    <!-- CARD 4 -->
                    <div class="offer-tour-card">

                        <div class="offer-tour-image-wrapper">

                            <img
                                src="assets/images/tour-cruise.jpg"
                                alt=""
                                class="offer-tour-image">

                            <div class="limited-badge">

                                <i class="fa-regular fa-clock"></i>

                                Обмежена пропозиція

                            </div>

                            <div class="discount-badge">
                                -18%
                            </div>

                            <div class="tour-type-badge">
                                Круїз
                            </div>

                        </div>

                        <div class="offer-tour-content">

                            <p class="offer-tour-location">
                                Грецькі острови
                            </p>

                            <h3 class="offer-tour-title">
                                Середземноморський круїз
                            </h3>

                            <p class="offer-tour-description">
                                Попливіть приголомшливими грецькими островами,
                                відкриваючи для себе прекрасні пляжі...
                            </p>

                            <div class="offer-tour-info">

                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    9 днів
                                </span>

                                <span>
                                    <i class="fa-solid fa-users"></i>
                                    Макс 50
                                </span>

                                <span>
                                    Легкий
                                </span>

                            </div>

                            <div class="offer-tour-rating">

                                <i class="fa-solid fa-star"></i>

                                <span>
                                    4.7
                                </span>

                                <small>
                                    (201 відгуків)
                                </small>

                            </div>

                            <div class="offer-divider"></div>

                            <div class="offer-price-row">

                                <div class="offer-price-box">

                                    <span class="offer-price">
                                        $3115
                                    </span>

                                    <span class="offer-old-price">
                                        $3799
                                    </span>

                                </div>

                            </div>

                            <p class="offer-save">
                                Економія $684 на особу!
                            </p>

                            <p class="offer-note">
                                * Ціна вказана за особу
                            </p>

                        </div>

                    </div>
                </a>
            </div>

        </div>

    </section>


    <section class="offers-cta">

        <div class="container">

            <div class="offers-cta-box">

                <h2 class="offers-cta-title">
                    Не можете знайти ідеальну пропозицію?
                </h2>

                <p class="offers-cta-text">
                    Перегляньте нашу повну колекцію турів або зв'яжіться з нами
                    для створення індивідуального пакету
                </p>

                <div class="offers-cta-buttons">

                    <a href="tours.php" class="primary-btn">
                        Переглянути всі тури
                    </a>

                    <a href="contacts.php" class="secondary-btn">
                        Зв'язатися з нами
                    </a>

                </div>

            </div>

        </div>

    </section>

    <section class="offers-benefits">

        <div class="container">

            <div class="offers-benefits-grid">

                <!-- ITEM 1 -->

                <div class="benefit-card">

                    <div class="benefit-icon red-icon">

                        <i class="fa-regular fa-clock"></i>

                    </div>

                    <h3 class="benefit-title">
                        Лише обмежений час
                    </h3>

                    <p class="benefit-text">
                        Ці спеціальні пропозиції не триватимуть довго.
                        Бронюйте зараз, щоб забезпечити свою економію!
                    </p>

                </div>

                <!-- ITEM 2 -->

                <div class="benefit-card">

                    <div class="benefit-icon blue-icon">

                        <i class="fa-solid fa-arrow-trend-down"></i>

                    </div>

                    <h3 class="benefit-title">
                        Гарантія найкращої ціни
                    </h3>

                    <p class="benefit-text">
                        Ми гарантуємо найнижчі ціни. Знайшли дешевше
                        деінде? Ми зрівняємо ціну!
                    </p>

                </div>

                <!-- ITEM 3 -->

                <div class="benefit-card">

                    <div class="benefit-icon green-icon">

                        <i class="fa-solid fa-check"></i>

                    </div>

                    <h3 class="benefit-title">
                        Безкоштовне скасування
                    </h3>

                    <p class="benefit-text">
                        Скасуйте за 48 годин до відправлення для повного
                        повернення коштів на більшості турів
                    </p>

                </div>

            </div>

        </div>

    </section>
 

    <footer class="footer">

        <div class="container">

            <div class="footer-top">

                <!-- LOGO -->

                <div class="footer-column footer-info">

                    <a href="#" class="footer-logo">

                        <div class="footer-logo-icon">
                            <i class="fa-solid fa-plane"></i>
                        </div>

                        <span class="footer-logo-text">
                            OceanWay Travel
                        </span>

                    </a>

                    <p class="footer-description">
                        Ваші ворота до незабутніх подорожей по всьому світу.
                    </p>

                </div>

                <!-- LINKS -->

                <div class="footer-column">

                    <h3 class="footer-title">
                        Швидкі посилання
                    </h3>

                    <ul class="footer-links">

                        <li><a href="#">Всі тури</a></li>
                        <li><a href="#">Акції</a></li>
                        <li><a href="#">Зв'язатися з нами</a></li>

                    </ul>

                </div>

                <!-- SUPPORT -->

                <div class="footer-column">

                    <h3 class="footer-title">
                        Підтримка
                    </h3>

                    <ul class="footer-links">

                        <li><a href="#">Центр допомоги</a></li>
                        <li><a href="#">Умови використання</a></li>
                        <li><a href="#">Політика конфіденційності</a></li>

                    </ul>

                </div>

                <!-- CONTACTS -->

                <div class="footer-column">

                    <h3 class="footer-title">
                        Контакти
                    </h3>

                    <ul class="footer-links">

                        <li>Email: info@oceanway.travel</li>
                        <li>Телефон: +1 (555) 123-4567</li>
                        <li>Години роботи: Пн-Пт 9:00-18:00</li>

                    </ul>

                </div>

            </div>

            <div class="footer-bottom">

                <p>
                    © 2026 OceanWay Travel. Всі права захищені.
                </p>

            </div>

        </div>

    </footer>

</body>

</html>