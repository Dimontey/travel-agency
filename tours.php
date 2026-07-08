<?php
session_start();

include 'includes/db.php';

$search = $_GET['search'] ?? '';

$categories = $_GET['category'] ?? [];

$sql = "
SELECT *
FROM tours
WHERE 1=1
";

$params = [];
$count = 1;

if(!empty($search)){

    $sql .= "
    AND (
        title ILIKE $" . $count . "
        OR country ILIKE $" . $count . "
        OR category ILIKE $" . $count . "
    )
    ";

    $params[] = "%{$search}%";
    $count++;
}

if(!empty($categories)){

    $placeholders = [];

    foreach($categories as $category){

        $placeholders[] = '$' . $count;

        $params[] = $category;

        $count++;
    }

    $sql .= "
    AND category IN (
        " . implode(',', $placeholders) . "
    )
    ";
}
  

$sql .= " ORDER BY id DESC";

if(count($params) > 0){

    $tours = pg_query_params(
        $conn,
        $sql,
        $params
    );

}else{

    $tours = pg_query(
        $conn,
        $sql
    );
}

?>

<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OceanWay Travel</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/media.css">
    <link rel="stylesheet" href="assets/css/tours.css">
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
                <a href="tours.php" class="active">Тури</a>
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

        </div>

    </header>

    <section class="tours-hero">

        <div class="container">

            <div class="tours-hero-content">

                <h1 class="tours-title">
                    Наші тури
                </h1>

                <p class="tours-subtitle">
                    Знайдіть свою ідеальну подорож з нашої колекції 8 дивовижних турів
                </p>

            </div>

        </div>

    </section>

<section class="tours-section">

    <div class="container">

        <!-- TOOLBAR -->

        <form method="GET">
            <div class="tours-toolbar">

                <div class="tours-search">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($search) ?>"
                        placeholder="Пошук турів або напрямків..."
                    >

                    <button type="submit">
                        Пошук
                    </button>

                </div>

                <select class="tours-sort">

                    <option>
                        Найпопулярніші
                    </option>

                </select>

            </div>
        </form>

        <!-- LAYOUT -->

        <div class="tours-layout">

            <!-- SIDEBAR -->
            <form method="GET">
                <aside class="tours-sidebar">

                    <h3 class="sidebar-title">
                        Фільтри
                    </h3>

                    <!-- CATEGORIES -->

                    <div class="filter-group">

                        <h4 class="filter-label">
                            Категорії
                        </h4>

                        <label class="checkbox-item">
                            <input type="checkbox" name="category[]" value="Пляжний">
                            <span>Пляжний</span>
                        </label>

                        <label class="checkbox-item">
                            <input type="checkbox" name="category[]" value="Пригодницький">
                            <span>Пригодницький</span>
                        </label>

                        <label class="checkbox-item">
                            <input type="checkbox" name="category[]" value="Культурний">
                            <span>Культурний</span>
                        </label>

                        <label class="checkbox-item">
                            <input type="checkbox" name="category[]" value="Дикі тварини">
                            <span>Дикі тварини</span>
                        </label>

                        <label class="checkbox-item">
                            <input type="checkbox" name="category[]" value="Розкішний">
                            <span>Розкішний</span>
                        </label>

                        <label class="checkbox-item">
                            <input type="checkbox" name="category[]" value="Круїз">
                            <span>Круїз</span>
                        </label>

                    </div>

                    <!-- PRICE -->

                    <div class="filter-group">

                        <h4 class="filter-label">
                            Діапазон цін
                        </h4>

                        <select class="sidebar-select">

                            <option>
                                Всі ціни
                            </option>

                        </select>

                    </div>

                    <a href="tours.php" class="clear-filters-btn">
                        Очистити всі фільтри
                    </a>

                    <button
                        type="submit"
                        class="clear-filters-btn"
                        style="
                        background:#0d8ce9;
                        color:#fff;
                        border:none;
                        cursor:pointer;
                        ">
                        Застосувати фільтри
                    </button>

                </aside>
            </form>

            <!-- CONTENT -->

            <div class="tours-content">

                <p class="tours-count">
                    Показано <?= pg_num_rows($tours) ?> турів
                </p>

                <div class="tours-grid">

                   <?php while($tour = pg_fetch_assoc($tours)): ?>

<div class="tour-card">

    <div class="tour-image-wrapper">

        <img
            src="<?= htmlspecialchars($tour['image']) ?>"
            alt=""
            class="tour-image"
        >

        <?php if($tour['discount'] > 0): ?>

        <div class="tour-badge">
            -<?= $tour['discount'] ?>%
        </div>

        <?php endif; ?>

        <div class="tour-category">
            <?= htmlspecialchars($tour['category']) ?>
        </div>

    </div>

    <div class="tour-content">

        <p class="tour-location">
            <?= htmlspecialchars($tour['country']) ?>
        </p>

        <h3 class="tour-title">
            <?= htmlspecialchars($tour['title']) ?>
        </h3>

        <p class="tour-description">
            <?= htmlspecialchars($tour['description']) ?>
        </p>

        <div class="tour-info">

            <span>
                <i class="fa-regular fa-clock"></i>
                <?= $tour['duration_days'] ?> днів
            </span>

            <span>
                <i class="fa-solid fa-users"></i>
                Макс <?= $tour['max_people'] ?>
            </span>

            <span>
                <?= htmlspecialchars($tour['difficulty']) ?>
            </span>

        </div>

        <div class="tour-bottom">

            <div class="tour-price-box">

    <span class="tour-price">
        $<?= $tour['price'] ?>
    </span>

    <?php if($tour['old_price'] > 0): ?>

    <span class="tour-old-price">
        $<?= $tour['old_price'] ?>
    </span>

    <?php endif; ?>

</div>

            <div class="tour-rating">

                <i class="fa-solid fa-star"></i>

                <span>
                    <?= $tour['rating'] ?>
                    (<?= $tour['reviews_count'] ?>)
                </span>

            </div>

        </div>

        <a
            href="hotels.php?tour_id=<?= $tour['id'] ?>"
            class="tour-details-btn"
        >
            Переглянути готелі
        </a>

    </div>

</div>

<?php endwhile; ?>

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