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
    <link rel="stylesheet" href="assets/css/contacts.css">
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
                <a href="offers.php">Акції</a>
                <a href="contacts.php" class="active">Контакти</a>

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

    <!-- HERO -->

    <section class="contacts-hero">

        <div class="container">

            <div class="contacts-hero-content">

                <h1 class="contacts-title">
                    Зв'яжіться з нами
                </h1>

                <p class="contacts-subtitle">
                    Маєте запитання? Ми тут, щоб допомогти вам спланувати ідеальну
                    подорож
                </p>

            </div>

        </div>

    </section>

    <!-- CONTACT INFO -->

    <section class="contacts-info">

        <div class="container">

            <div class="contacts-grid">

                <!-- CARD 1 -->

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="fa-solid fa-phone"></i>

                    </div>

                    <h3 class="contact-card-title">
                        Телефон
                    </h3>

                    <p class="contact-card-text">
                        Зателефонуйте нам
                    </p>

                    <a href="tel:+15551234567" class="contact-link">
                        +1 (555) 123-4567
                    </a>

                </div>

                <!-- CARD 2 -->

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="fa-regular fa-envelope"></i>

                    </div>

                    <h3 class="contact-card-title">
                        Електронна пошта
                    </h3>

                    <p class="contact-card-text">
                        Напишіть нам
                    </p>

                    <a href="mailto:info@oceanway.travel" class="contact-link">
                        info@oceanway.travel
                    </a>

                </div>

                <!-- CARD 3 -->

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="fa-regular fa-clock"></i>

                    </div>

                    <h3 class="contact-card-title">
                        Робочі години
                    </h3>

                    <p class="contact-card-text">
                        Понеділок - П'ятниця
                    </p>

                    <span class="contact-link">
                        9:00 - 18:00
                    </span>

                </div>

            </div>

        </div>

    </section>

    <section class="contact-details">
        <div class="container">

            <div class="contact-details-grid">

                <!-- LEFT -->

                <div class="contact-form-card">

                    <h2 class="contact-block-title">
                        Надішліть нам повідомлення
                    </h2>

                    <form class="contact-form">

                        <div class="contact-form-row">

                            <div class="contact-form-group">
                                <label>Ім'я *</label>

                                <input
                                    type="text"
                                    placeholder=""
                                >
                            </div>

                            <div class="contact-form-group">
                                <label>Прізвище *</label>

                                <input
                                    type="text"
                                    placeholder=""
                                >
                            </div>

                        </div>

                        <div class="contact-form-group">
                            <label>Електронна адреса *</label>

                            <input
                                type="email"
                                placeholder=""
                            >
                        </div>

                        <div class="contact-form-group">
                            <label>Номер телефону</label>

                            <input
                                type="text"
                                placeholder=""
                            >
                        </div>

                        <div class="contact-form-group">
                            <label>Тема *</label>

                            <select>
                                <option>
                                    Оберіть тему
                                </option>

                                <option>
                                    Бронювання туру
                                </option>

                                <option>
                                    Питання щодо оплати
                                </option>

                                <option>
                                    Підтримка
                                </option>
                            </select>
                        </div>

                        <div class="contact-form-group">
                            <label>Повідомлення *</label>

                            <textarea
                                placeholder="Розкажіть, як ми можемо вам допомогти..."
                            ></textarea>
                        </div>

                        <button class="contact-submit-btn">
                            <i class="fa-regular fa-paper-plane"></i>

                            Надіслати повідомлення
                        </button>

                    </form>

                </div>

                <!-- RIGHT -->

                <div class="contact-info-wrapper">

                    <div class="office-card">

                        <h2 class="contact-block-title">
                            Наш офіс
                        </h2>

                        <div class="office-info-list">

                            <!-- ITEM -->

                            <div class="office-info-item">

                                <div class="office-info-icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>

                                <div>
                                    <h4>Головний офіс</h4>

                                    <p>
                                        123 Ocean Boulevard
                                    </p>

                                    <p>
                                        Маямі, FL 33139
                                    </p>

                                    <p>
                                        США
                                    </p>
                                </div>

                            </div>

                            <!-- ITEM -->

                            <div class="office-info-item">

                                <div class="office-info-icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>

                                <div>
                                    <h4>Телефон</h4>

                                    <p>
                                        Основний:
                                        +1 (555) 123-4567
                                    </p>

                                    <p>
                                        Підтримка:
                                        +1 (555) 123-4568
                                    </p>
                                </div>

                            </div>

                            <!-- ITEM -->

                            <div class="office-info-item">

                                <div class="office-info-icon">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>

                                <div>
                                    <h4>Електронна пошта</h4>

                                    <p>
                                        Загальні запити:
                                        info@oceanway.travel
                                    </p>

                                    <p>
                                        Підтримка:
                                        support@oceanway.travel
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- MAP -->

                    <div class="contact-map">
                        <iframe
                            src="https://www.google.com/maps?q=Miami&output=embed"
                            loading="lazy"
                            allowfullscreen>
                        </iframe>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="faq-section">

        <div class="container">

            <div class="faq-card">

                <h2 class="faq-title">
                    Часті запитання
                </h2>

                <div class="faq-list">

                    <!-- ITEM -->

                    <div class="faq-item">

                        <h3 class="faq-question">
                            Як швидко ви відповісте?
                        </h3>

                        <p class="faq-answer">
                            Зазвичай ми відповідаємо протягом 24 годин у робочі дні.
                        </p>

                    </div>

                    <!-- ITEM -->

                    <div class="faq-item">

                        <h3 class="faq-question">
                            Чи можу я замовити індивідуальний тур?
                        </h3>

                        <p class="faq-answer">
                            Звичайно! Оберіть "Запит на індивідуальний тур" і
                            розкажіть нам про напрямок вашої мрії.
                        </p>

                    </div>

                    <!-- ITEM -->

                    <div class="faq-item">

                        <h3 class="faq-question">
                            Чи надаєте ви групові знижки?
                        </h3>

                        <p class="faq-answer">
                            Так, зв'яжіться з нами для спеціальних цін
                            на групи від 10 осіб.
                        </p>

                    </div>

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