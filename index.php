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

            <a href="index.php" class="logo">

                <div class="logo-icon">
                    <img src="/assets/images/logo.jpg" alt="">
                </div>

                <div class="logo-text">
                    OceanWay Travel
                </div>

            </a>

            <nav class="nav">

                <a href="index.php" class="active">Головна</a>
                <a href="tours.php">Тури</a>
                <a href="offers.php">Акції</a>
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

    </header>

    <section class="hero">

        <div class="overlay"></div>

        <div class="container">

            <div class="hero-content">

                <h1 class="hero-title">
                    Відкрий свою наступну <br> подорож
                </h1>

                <p class="hero-subtitle">
                    Досліджуйте найкрасивіші куточки світу разом із професійно організованими турами
                </p>

                <form action="search-hotels.php" method="GET" class="search-form">

                    <div class="search-input-wrapper">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="city"
                            placeholder="Куди ви хочете поїхати?"
                            required>

                    </div>

                        <button type="submit" class="search-btn">
                            Знайти тури
                        </button>

                    </form>

                </form>

            </div>

        </div>

    </section>

    <section class="advantages">

        <div class="container">

            <div class="advantages-wrapper">

                <div class="advantage-item">

                    <div class="advantage-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <h3 class="advantage-title">
                        Понад 300 напрямків
                    </h3>

                    <p class="advantage-text">
                        Досліджуйте дивовижні місця по всьому світу
                    </p>

                </div>

                <div class="advantage-item">

                    <div class="advantage-icon">
                       <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <h3 class="advantage-title">
                        Безпечне бронювання
                    </h3>

                    <p class="advantage-text">
                        Надійна та безпечна обробка платежів
                    </p>

                </div>

                <div class="advantage-item">

                    <div class="advantage-icon">
                        <i class="fa-solid fa-award"></i>
                    </div>

                    <h3 class="advantage-title">
                        Професійні гіди
                    </h3>

                    <p class="advantage-text">
                        Досвідчені та кваліфіковані екскурсоводи
                    </p>

                </div>

            </div>

        </div>

    </section>

    <section class="offers">

        <div class="container">

            <div class="section-top">

                <div>

                    <h2 class="section-title">
                        Акції
                    </h2>

                    <p class="section-subtitle">
                        Обмежені пропозиції, які не варто упускати
                    </p>

                </div>

                <a href="#" class="view-all-btn">

                    Переглянути всі

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

            <div class="offers-grid">

                <a href="hotels.php?tour_id=3" class="offer-card-link">
                    <!-- CARD 1 -->
                    <div class="offer-card" >

                        <div class="offer-image-wrapper">

                            <img
                                src="assets/images/offer-1.jpg"
                                alt=""
                                class="offer-image">

                            <div class="offer-badge">
                                -20%
                            </div>

                        </div>

                        <div class="offer-content">

                            <p class="offer-location">
                                Мальдіви
                            </p>

                            <h3 class="offer-title">
                                Тропічний райський відпочинок
                            </h3>

                            <div class="offer-bottom">

                                <div class="offer-price-box">

                                    <span class="offer-price">
                                        $1999
                                    </span>

                                    <span class="offer-old-price">
                                        $2499
                                    </span>

                                </div>

                                <span class="offer-days">
                                    7 днів
                                </span>

                            </div>

                        </div>

                    </div>
                </a>

                <a href="hotels.php?tour_id=1" class="offer-card-link">
                    <!-- CARD 2 -->
                    <div class="offer-card">

                        <div class="offer-image-wrapper">

                            <img
                                src="assets/images/offer-2.jpg"
                                alt=""
                                class="offer-image">

                            <div class="offer-badge">
                                -15%
                            </div>

                        </div>

                        <div class="offer-content">

                            <p class="offer-location">
                                Париж, Рим, Барселона
                            </p>

                            <h3 class="offer-title">
                                Європейська культурна подорож
                            </h3>

                            <div class="offer-bottom">

                                <div class="offer-price-box">

                                    <span class="offer-price">
                                        $3569
                                    </span>

                                    <span class="offer-old-price">
                                        $4199
                                    </span>

                                </div>

                                <span class="offer-days">
                                    14 днів
                                </span>

                            </div>

                        </div>

                    </div>
                </a>

                <a href="hotels.php?tour_id=3" class="offer-card-link">
                    <!-- CARD 3 -->
                    <div class="offer-card">

                        <div class="offer-image-wrapper">

                            <img
                                src="assets/images/offer-3.jpg"
                                alt=""
                                class="offer-image">

                            <div class="offer-badge">
                                -25%
                            </div>

                        </div>

                        <div class="offer-content">

                            <p class="offer-location">
                                Мальдіви
                            </p>

                            <h3 class="offer-title">
                                Розкішний відпочинок на Мальдівах
                            </h3>

                            <div class="offer-bottom">

                                <div class="offer-price-box">

                                    <span class="offer-price">
                                        $2999
                                    </span>

                                    <span class="offer-old-price">
                                        $3999
                                    </span>

                                </div>

                                <span class="offer-days">
                                    5 днів
                                </span>

                            </div>

                        </div>

                    </div>
                </a>

            </div>

        </div>

    </section>

    <section class="popular-tours">

        <div class="container">

            <div class="popular-top">

                <h2 class="section-title center">
                    Популярні тури
                </h2>

                <p class="section-subtitle center">
                    Відібрані пропозиції для незабутніх подорожей
                </p>

            </div>

            <div class="popular-grid">

                    <!-- CARD 1 -->
                <a href="hotels.php?tour_id=3" class="offer-card-link"> 
                    <div class="popular-card">

                        <div class="popular-image-wrapper">

                            <img
                                src="assets/images/popular-1.jpg"
                                alt=""
                                class="popular-image">

                        </div>

                        <div class="popular-content">

                            <p class="popular-category">
                                Мальдіви • Пляжний
                            </p>

                            <h3 class="popular-title">
                                Тропічний райський відпочинок
                            </h3>

                            <p class="popular-description">
                                Втечете до раю з цим неймовірним досвідом на Мальдівах. Насолоджуйтесь кришталево чистими...
                            </p>

                            <div class="popular-bottom">

                                <span class="popular-price">
                                    $2499
                                </span>

                                <div class="popular-rating">

                                    <i class="fa-solid fa-star"></i>

                                    <span>
                                        4.9
                                    </span>

                                    <small>
                                        (234)
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>
                </a>
                    <!-- CARD 2 -->
                <a href="hotels.php?tour_id=5" class="offer-card-link">
                    <div class="popular-card">

                        <div class="popular-image-wrapper">

                            <img
                                src="assets/images/popular-2.jpg"
                                alt=""
                                class="popular-image">

                        </div>

                        <div class="popular-content">

                            <p class="popular-category">
                                Швейцарські Альпи • Пригодницький
                            </p>

                            <h3 class="popular-title">
                                Альпійський пригодницький трек
                            </h3>

                            <p class="popular-description">
                                Подорожуйте захоплюючими гірськими пейзажами, мальовничими селами та приголомшливими...
                            </p>

                            <div class="popular-bottom">

                                <span class="popular-price">
                                    $3299
                                </span>

                                <div class="popular-rating">

                                    <i class="fa-solid fa-star"></i>

                                    <span>
                                        4.8
                                    </span>

                                    <small>
                                        (189)
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>
                </a>
                    <!-- CARD 3 -->
                <a href="hotels.php?tour_id=1" class="offer-card-link">
                    <div class="popular-card">

                        <div class="popular-image-wrapper">

                            <img
                                src="assets/images/popular-3.jpg"
                                alt=""
                                class="popular-image">

                        </div>

                        <div class="popular-content">

                            <p class="popular-category">
                                Париж, Рим, Барселона • Культурний
                            </p>

                            <h3 class="popular-title">
                                Європейська культурна подорож
                            </h3>

                            <p class="popular-description">
                                Відкрийте для себе мистецтво, культуру та історію найвідоміших міст Європи в цій комплексній...
                            </p>

                            <div class="popular-bottom">

                                <span class="popular-price">
                                    $4199
                                </span>

                                <div class="popular-rating">

                                    <i class="fa-solid fa-star"></i>

                                    <span>
                                        4.7
                                    </span>

                                    <small>
                                        (312)
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>
                </a>
            </div>

            <div class="popular-button-wrapper">

                <a href="#" class="popular-btn">

                    Дослідити всі тури

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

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