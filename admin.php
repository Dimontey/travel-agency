<?php

session_start();

include 'includes/db.php';

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    &&
    isset($_POST['booking_id'])
) {

    pg_query_params(
        $conn,
        "
        UPDATE hotel_bookings
        SET status = $1
        WHERE id = $2
        ",
        [
            $_POST['status'],
            $_POST['booking_id']
        ]
    );

    header("Location: admin.php");
    exit();
}

if(
    !isset($_SESSION['role'])
    ||
    $_SESSION['role'] != 'admin'
){
    header("Location: admin-login.php");
    exit();
}

$bookings = pg_query(
    $conn,
    "
    SELECT
        hb.*,
        u.first_name,
        u.last_name,
        h.hotel_name,
        r.room_type
    FROM hotel_bookings hb
    JOIN users u
        ON u.id = hb.user_id
    JOIN rooms r
        ON r.id = hb.room_id
    JOIN hotels h
        ON h.id = r.hotel_id
    ORDER BY hb.created_at DESC
    "
);

$lastBookings = pg_query(
    $conn,
    "
    SELECT
        hb.*,
        h.hotel_name
    FROM hotel_bookings hb
    JOIN rooms r
        ON r.id = hb.room_id
    JOIN hotels h
        ON h.id = r.hotel_id
    ORDER BY hb.created_at DESC
    LIMIT 5
    "
);

$totalBookings = pg_fetch_result(
    pg_query(
        $conn,
        "SELECT COUNT(*) FROM hotel_bookings"
    ),
    0,
    0
);

$confirmedBookings = pg_fetch_result(
    pg_query(
        $conn,
        "
        SELECT COUNT(*)
        FROM hotel_bookings
        WHERE status='confirmed'
        "
    ),
    0,
    0
);

$totalRevenue = pg_fetch_result(
    pg_query(
        $conn,
        "
        SELECT COALESCE(SUM(total_price),0)
        FROM hotel_bookings
        WHERE status='confirmed'
        "
    ),
    0,
    0
);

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
    <link rel="stylesheet" href="assets/css/admin.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

        <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css"
    rel="stylesheet"/>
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
                <a href="contacts.php">Контакти</a>

            </nav>

            <div class="header-actions">

               

                <a href="logout.php" class="profile-menu-item logout">

                    <i class="fa-solid fa-arrow-right-from-bracket"></i>

                    Вийти

                </a>

            </div>

        </div>

    </header>


    <!-- ADMIN HERO -->

    <section class="admin-hero">

        <div class="container">

            <div class="admin-hero-content">

                <h1 class="admin-title">
                    Панель адміністратора
                </h1>

                <p class="admin-subtitle">
                    Керуйте операціями вашого туристичного агентства
                </p>

            </div>

        </div>

    </section>

    <!-- ADMIN STATS -->

    <section class="admin-section">

        <div class="container">

            <div class="admin-stats-grid">

                <div class="admin-stat-card">

                    <div class="admin-stat-top">

                        <div class="admin-stat-icon blue">
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>

                        <span class="admin-stat-badge green">
                            +12%
                        </span>

                    </div>

                    <h3 class="admin-stat-value">
                        $<?= number_format($totalRevenue,0,'.',' ') ?>
                    </h3>

                    <p class="admin-stat-label">
                        Загальний дохід
                    </p>

                </div>

                <div class="admin-stat-card">

                    <div class="admin-stat-top">

                        <div class="admin-stat-icon cyan">
                            <i class="fa-regular fa-calendar"></i>
                        </div>

                        <span class="admin-stat-badge green">
                            +8%
                        </span>

                    </div>

                    <h3 class="admin-stat-value">
                        <?= $totalBookings ?>
                    </h3>

                    <p class="admin-stat-label">
                        Всього бронювань
                    </p>

                </div>

                <div class="admin-stat-card">

                    <div class="admin-stat-top">

                        <div class="admin-stat-icon green">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>

                        <span class="admin-stat-badge green">
                            Active
                        </span>

                    </div>

                    <h3 class="admin-stat-value">
                        <?= $totalBookings ?>
                    </h3>

                    <p class="admin-stat-label">
                        Підтверджені бронювання
                    </p>

                </div>

                <div class="admin-stat-card">

                    <div class="admin-stat-top">

                        <div class="admin-stat-icon orange">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <span class="admin-stat-badge blue">
                            Live
                        </span>

                    </div>

                    <h3 class="admin-stat-value">
                        8
                    </h3>

                    <p class="admin-stat-label">
                        Активні тури
                    </p>

                </div>

            </div>

        </div>

    </section>

    <section class="admin-nav-section">
        <div class="container">

            <div class="admin-nav">
                <button class="admin-nav-link active" data-tab="overview">Огляд</button>
                <button class="admin-nav-link" data-tab="tours">Управління турами</button>
                <button class="admin-nav-link" data-tab="bookings">Бронювання</button>
                <button class="admin-nav-link" data-tab="clients">Клієнти</button>
            </div>

        </div>
    </section>




    <section class="admin-details-section">
        <div class="container">

            <div class="admin-tab-content active" id="overview">

                <div class="admin-details-grid">

                    <!-- Останні бронювання -->

                    <div class="admin-details-card">

                        <h2 class="admin-details-title">
                            Останні бронювання
                        </h2>

                        <div class="admin-bookings-list">

                            <?php while($booking = pg_fetch_assoc($lastBookings)): ?>

                                <div class="admin-booking-item">

                                    <div>

                                        <h3>
                                            <?= $booking['hotel_name'] ?>
                                        </h3>

                                        <span>
                                            #<?= $booking['id'] ?>
                                            •
                                            <?= $booking['created_at'] ?>
                                        </span>

                                    </div>

                                    <div class="admin-booking-right">

                                        <strong>
                                            $<?= $booking['total_price'] ?>
                                        </strong>

                                        <?php if($booking['status'] == 'confirmed'): ?>

                                            <span class="booking-status confirmed">
                                                підтверджено
                                            </span>

                                        <?php elseif($booking['status'] == 'pending'): ?>

                                            <span class="booking-status pending">
                                                в очікуванні
                                            </span>

                                        <?php else: ?>

                                            <span class="booking-status cancelled">
                                                скасовано
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            <?php endwhile; ?>

                            </div>

                        </div>

                    <!-- Популярні тури -->

                    <div class="admin-details-card">

                        <h2 class="admin-details-title">
                            Популярні тури
                        </h2>

                        <div class="popular-tours-list">

                            <div class="popular-tour-item">

                                <div class="popular-tour-left">
                                    <img src="assets/images/tour-1.jpg" alt="Tour">

                                    <div>
                                        <h3>Європейська культурна подорож</h3>
                                        <span>Париж, Рим, Барселона • Культурний</span>
                                    </div>
                                </div>

                                <div class="popular-tour-rating">
                                    ⭐ 4.7
                                    <span>312 відгуків</span>
                                </div>

                            </div>

                            <div class="popular-tour-item">

                                <div class="popular-tour-left">
                                    <img src="assets/images/tour-2.jpg" alt="Tour">

                                    <div>
                                        <h3>Відкриття Токіо та Кіото</h3>
                                        <span>Японія • Культурний</span>
                                    </div>
                                </div>

                                <div class="popular-tour-rating">
                                    ⭐ 4.8
                                    <span>267 відгуків</span>
                                </div>

                            </div>

                            <div class="popular-tour-item">

                                <div class="popular-tour-left">
                                    <img src="assets/images/tour-3.jpg" alt="Tour">

                                    <div>
                                        <h3>Тропічний райський відпочинок</h3>
                                        <span>Мальдіви • Пляжний</span>
                                    </div>
                                </div>

                                <div class="popular-tour-rating">
                                    ⭐ 4.9
                                    <span>234 відгуків</span>
                                </div>

                            </div>

                            <div class="popular-tour-item">

                                <div class="popular-tour-left">
                                    <img src="assets/images/tour-4.jpg" alt="Tour">

                                    <div>
                                        <h3>Середземноморський круїз</h3>
                                        <span>Грецькі острови • Круїз</span>
                                    </div>
                                </div>

                                <div class="popular-tour-rating">
                                    ⭐ 4.7
                                    <span>201 відгуків</span>
                                </div>

                            </div>

                            <div class="popular-tour-item">

                                <div class="popular-tour-left">
                                    <img src="assets/images/tour-5.jpg" alt="Tour">

                                    <div>
                                        <h3>Альпійський пригодницький трек</h3>
                                        <span>Швейцарські Альпи • Пригодницький</span>
                                    </div>
                                </div>

                                <div class="popular-tour-rating">
                                    ⭐ 4.8
                                    <span>189 відгуків</span>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

             
            </div>

            <div class="admin-tab-content" id="tours">

                <div class="admin-table-section">

                    <div class="admin-table-top">

                        <h2 class="admin-table-title">
                            Управління турами
                        </h2>

                        <button class="admin-add-tour-btn">
                            <i class="fa-solid fa-plus"></i>
                            Додати новий тур
                        </button>

                    </div>

                    <div class="admin-tours-table">

                        <!-- HEADER -->

                        <div class="admin-tours-head">

                            <span>Тур</span>
                            <span>Категорія</span>
                            <span>Ціна</span>
                            <span>Рейтинг</span>
                            <span>Статус</span>
                            <span>Дії</span>

                        </div>

                        <!-- ITEM -->

                        <div class="admin-tour-row">

                            <div class="admin-tour-info">

                                <img src="assets/images/tour-1.jpg" alt="Tour">

                                <div>
                                    <h3>Європейська культурна подорож</h3>
                                    <p>Париж, Рим, Барселона</p>
                                </div>

                            </div>

                            <span class="admin-tour-category">
                                Культурний
                            </span>

                            <strong class="admin-tour-price">
                                $4199
                            </strong>

                            <div class="admin-tour-rating">
                                ⭐ 4.7
                            </div>

                            <span class="admin-tour-status active">
                                Активний
                            </span>

                            <div class="admin-tour-actions">

                                <button class="admin-tour-action edit">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>

                                <button class="admin-tour-action delete">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>

                            </div>

                        </div>

                        <!-- ITEM -->

                        <div class="admin-tour-row">

                            <div class="admin-tour-info">

                                <img src="assets/images/tour-2.jpg" alt="Tour">

                                <div>
                                    <h3>Відкриття Токіо та Кіото</h3>
                                    <p>Японія</p>
                                </div>

                            </div>

                            <span class="admin-tour-category">
                                Культурний
                            </span>

                            <strong class="admin-tour-price">
                                $2899
                            </strong>

                            <div class="admin-tour-rating">
                                ⭐ 4.8
                            </div>

                            <span class="admin-tour-status active">
                                Активний
                            </span>

                            <div class="admin-tour-actions">

                                <button class="admin-tour-action edit">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>

                                <button class="admin-tour-action delete">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>

                            </div>

                        </div>

                        <!-- ITEM -->

                        <div class="admin-tour-row">

                            <div class="admin-tour-info">

                                <img src="assets/images/tour-3.jpg" alt="Tour">

                                <div>
                                    <h3>Тропічний райський відпочинок</h3>
                                    <p>Мальдіви</p>
                                </div>

                            </div>

                            <span class="admin-tour-category">
                                Пляжний
                            </span>

                            <strong class="admin-tour-price">
                                $2499
                            </strong>

                            <div class="admin-tour-rating">
                                ⭐ 4.9
                            </div>

                            <span class="admin-tour-status active">
                                Активний
                            </span>

                            <div class="admin-tour-actions">

                                <button class="admin-tour-action edit">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>

                                <button class="admin-tour-action delete">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>

                            </div>

                        </div>

                        <!-- ITEM -->

                        <div class="admin-tour-row">

                            <div class="admin-tour-info">

                                <img src="assets/images/tour-4.jpg" alt="Tour">

                                <div>
                                    <h3>Середземноморський круїз</h3>
                                    <p>Грецькі острови</p>
                                </div>

                            </div>

                            <span class="admin-tour-category">
                                Круїз
                            </span>

                            <strong class="admin-tour-price">
                                $3799
                            </strong>

                            <div class="admin-tour-rating">
                                ⭐ 4.7
                            </div>

                            <span class="admin-tour-status active">
                                Активний
                            </span>

                            <div class="admin-tour-actions">

                                <button class="admin-tour-action edit">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>

                                <button class="admin-tour-action delete">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="admin-tab-content" id="bookings">

                    <div class="admin-table-section">

                        <div class="admin-table-top">

                            <h2 class="admin-table-title">
                                Бронювання готелів
                            </h2>

                        </div>

                        <table class="admin-bookings-table">

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Клієнт</th>
                                    <th>Готель</th>
                                    <th>Номер</th>
                                    <th>Заїзд</th>
                                    <th>Виїзд</th>
                                    <th>Гостей</th>
                                    <th>Сума</th>
                                    <th>Статус</th>
                                </tr>

                            </thead>

                            <tbody>

                            <?php while($booking = pg_fetch_assoc($bookings)): ?>

                                <tr>

                                    <td>#<?= $booking['id'] ?></td>

                                    <td>
                                        <?= $booking['first_name'] ?>
                                        <?= $booking['last_name'] ?>
                                    </td>

                                    <td>
                                        <?= $booking['hotel_name'] ?>
                                    </td>

                                    <td>
                                        <?= $booking['room_type'] ?>
                                    </td>

                                    <td>
                                        <?= $booking['check_in'] ?>
                                    </td>

                                    <td>
                                        <?= $booking['check_out'] ?>
                                    </td>

                                    <td>
                                        <?= $booking['guests'] ?>
                                    </td>

                                    <td>
                                        $<?= $booking['total_price'] ?>
                                    </td>

                                    <td>

                                        <form method="POST">

                                            <input
                                                type="hidden"
                                                name="booking_id"
                                                value="<?= $booking['id'] ?>"
                                            >

                                            <select name="status">

                                                <option value="pending"
                                                <?= $booking['status']=='pending' ? 'selected' : '' ?>>
                                                    Pending
                                                </option>

                                                <option value="confirmed"
                                                <?= $booking['status']=='confirmed' ? 'selected' : '' ?>>
                                                    Confirmed
                                                </option>

                                                <option value="cancelled"
                                                <?= $booking['status']=='cancelled' ? 'selected' : '' ?>>
                                                    Cancelled
                                                </option>

                                            </select>

                                            <button type="submit">
                                                Зберегти
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                            </tbody>

                        </table>

                    </div>

            </div>



            <div class="admin-tab-content" id="clients">

                <!-- TOP -->

                <div class="admin-table-top">

                    <h2 class="admin-table-title">
                        Управління клієнтами
                    </h2>

                  

                </div>

                <!-- STATS -->

                <div class="clients-stats-grid">

                    <!-- CARD -->

                    <div class="client-stat-card">

                        <div class="client-stat-icon blue">
                            <i class="ri-group-line"></i>
                        </div>

                        <h3>
                            1,234
                        </h3>

                        <p>
                            Всього клієнтів
                        </p>

                    </div>

                    <!-- CARD -->

                    <div class="client-stat-card">

                        <div class="client-stat-icon green">
                            <i class="ri-user-add-line"></i>
                        </div>

                        <h3>
                            89
                        </h3>

                        <p>
                            Нових цього місяця
                        </p>

                    </div>

                    <!-- CARD -->

                    <div class="client-stat-card">

                        <div class="client-stat-icon orange">
                            <i class="ri-line-chart-line"></i>
                        </div>

                        <h3>
                            4.8
                        </h3>

                        <p>
                            Сер. задоволеність
                        </p>

                    </div>

                </div>

                <!-- MAIN CARD -->

                <div class="clients-management-card">

                    <div class="clients-management-icon">
                        <i class="ri-team-line"></i>
                    </div>

                    <h3>
                        Функції управління клієнтами
                    </h3>

                    <p>
                        Переглядайте та керуйте базою даних клієнтів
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


<script>

    const tabs = document.querySelectorAll('.admin-nav-link');
    const contents = document.querySelectorAll('.admin-tab-content');

    tabs.forEach(tab => {

        tab.addEventListener('click', () => {

            tabs.forEach(item => {
                item.classList.remove('active');
            });

            contents.forEach(content => {
                content.classList.remove('active');
            });

            tab.classList.add('active');

            const target = tab.dataset.tab;

            document.getElementById(target).classList.add('active');

        });

    });

</script>

</body>

</html>