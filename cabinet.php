<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}


include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$future_count = pg_fetch_result(
    pg_query_params(
        $conn,
        "
        SELECT COUNT(*)
        FROM hotel_bookings
        WHERE user_id = $1
        AND check_out >= CURRENT_DATE
        ",
        [$_SESSION['user_id']]
    ),
    0,
    0
);

$past_count = pg_fetch_result(
    pg_query_params(
        $conn,
        "
        SELECT COUNT(*)
        FROM hotel_bookings
        WHERE user_id = $1
        AND check_out < CURRENT_DATE
        ",
        [$_SESSION['user_id']]
    ),
    0,
    0
);

$user_query = pg_query_params(
    $conn,
    "SELECT * FROM users WHERE id = $1",
    [$user_id]
);

$user = pg_fetch_assoc($user_query);

$first_name = $user['first_name'];
$last_name = $user['last_name'];
$email = $user['email'];

$avatar =
    strtoupper(substr($first_name, 0, 1)) .
    strtoupper(substr($last_name, 0, 1));


    $bookings = pg_query_params(
    $conn,
    "
    SELECT
        hb.*,
        h.hotel_name,
        h.image,
        r.room_type
    FROM hotel_bookings hb
    JOIN rooms r
        ON r.id = hb.room_id
    JOIN hotels h
        ON h.id = r.hotel_id
    WHERE hb.user_id = $1
    ORDER BY hb.created_at DESC
    ",
    [$_SESSION['user_id']]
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
                <a href="contacts.php">Контакти</a>

            </nav>

            <div class="header-actions">

                <a href="#" class="profile-link" class="active">

                    <i class="fa-regular fa-user"></i>

                    <span>
                         <?= htmlspecialchars($first_name) ?>
                    </span>

                </a>

                <a href="logout.php" class="profile-menu-item logout">

                    <i class="fa-solid fa-arrow-right-from-bracket"></i>

                    Вийти

                </a>

            </div>

        </div>

    </header>

    <!-- PROFILE HERO -->

<section class="profile-hero">

    <div class="container">

        <div class="profile-hero-content">

            <h1 class="profile-title">
                Особистий кабінет
            </h1>

            <p class="profile-subtitle">
                Керуйте вашими бронюваннями та налаштуваннями облікового запису
            </p>

        </div>

    </div>

</section>

<!-- PROFILE -->

<section class="profile-section">

    <div class="container">

        <div class="profile-layout">

            <!-- SIDEBAR -->

            <aside class="profile-sidebar">

                <div class="profile-user">

                    <div class="profile-avatar">
                        О
                    </div>

                    <div>

                        <h3 class="profile-user-name">
                            <?= htmlspecialchars($first_name . ' ' . $last_name) ?>
                        </h3>

                        <p class="profile-user-email">
                            <?= htmlspecialchars($email) ?>
                        </p>

                    </div>

                </div>

                <div class="profile-divider"></div>

                <nav class="profile-menu">

                    <a href="cabinet.php" class="profile-menu-item active">

                        <i class="fa-regular fa-calendar"></i>

                        Мої бронювання

                    </a>

                    <a href="profile.php" class="profile-menu-item">

                        <i class="fa-regular fa-user"></i>

                        Профіль

                    </a>

                    <a href="payment.php" class="profile-menu-item">

                        <i class="fa-regular fa-credit-card"></i>

                        Способи оплати

                    </a>

                    <a href="#" class="profile-menu-item">

                        <i class="fa-solid fa-gear"></i>

                        Налаштування

                    </a>

                    <a href="#" class="profile-menu-item logout">

                        <i class="fa-solid fa-arrow-right-from-bracket"></i>

                        Вийти

                    </a>

                </nav>

            </aside>

            <!-- CONTENT -->

            <div class="profile-content">

                <div class="profile-bookings-card">

                    <h2 class="profile-bookings-title">
                        Мої бронювання
                    </h2>

                    <!-- TABS -->

                    <div class="profile-tabs">

    <button
        class="profile-tab tab-btn active"
        onclick="showTab('future')"
        type="button"
    >
        Майбутні (<?= $future_count ?>)
    </button>

    <button
        class="profile-tab tab-btn"
        onclick="showTab('past')"
        type="button"
    >
        Минулі (<?= $past_count ?>)
    </button>

</div>

                    <div id="futureBookings">

                  <?php if(pg_num_rows($bookings) > 0): ?>

    <?php while($booking = pg_fetch_assoc($bookings)): ?>

    <div class="booking-card">

        <img
            src="<?= htmlspecialchars($booking['image']) ?>"
            alt=""
            class="booking-image"
        >

        <div class="booking-content">

            <div class="booking-top">

                <div>

                    <h3 class="booking-title">
                        <?= htmlspecialchars($booking['hotel_name']) ?>
                    </h3>

                    <p class="booking-id">
                        Номер: <?= htmlspecialchars($booking['room_type']) ?>
                    </p>

                </div>

                <div class="booking-status <?= $booking['status'] ?>">

                    <?= strtoupper($booking['status']) ?>

                </div>

            </div>

            <div class="booking-info-grid">

                <div>

                    <span class="booking-label">
                        Заїзд
                    </span>

                    <strong>
                        <?= $booking['check_in'] ?>
                    </strong>

                </div>

                <div>

                    <span class="booking-label">
                        Виїзд
                    </span>

                    <strong>
                        <?= $booking['check_out'] ?>
                    </strong>

                </div>

                <div>

                    <span class="booking-label">
                        Гостей
                    </span>

                    <strong>
                        <?= $booking['guests'] ?>
                    </strong>

                </div>

                <div>

                    <span class="booking-label">
                        Загальна сума
                    </span>

                    <strong>
                        $<?= $booking['total_price'] ?>
                    </strong>

                </div>

            </div>

        </div>

    </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="booking-card">

        <div class="booking-content">

            <h3>
                У вас поки немає бронювань
            </h3>

        </div>

    </div>

<?php endif; ?>

</div>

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

<script>

function showTab(type){

    const future =
    document.getElementById(
        'futureBookings'
    );

    const past =
    document.getElementById(
        'pastBookings'
    );

    const buttons =
    document.querySelectorAll(
        '.tab-btn'
    );

    buttons.forEach(btn =>
        btn.classList.remove('active')
    );

    if(type === 'future'){

        future.style.display = 'block';
        past.style.display = 'none';

        buttons[0].classList.add('active');

    }else{

        future.style.display = 'none';
        past.style.display = 'block';

        buttons[1].classList.add('active');
    }
}

</script>

</body>

</html>