<?php

include 'includes/db.php';

$tour_id = $_GET['tour_id'] ?? 0;

$tour = pg_query_params(
    $conn,
    "
    SELECT *
    FROM tours
    WHERE id = $1
    ",
    [$tour_id]
);

$tour = pg_fetch_assoc($tour);

$hotels = pg_query_params(
    $conn,
    "
    SELECT *
    FROM hotels
    WHERE tour_id = $1
    ORDER BY stars DESC
    ",
    [$tour_id]
);

?>

<!DOCTYPE html>
<html lang="uk">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?= htmlspecialchars($tour['title']) ?>
</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.hotels-page{
    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
}

.page-header{
    margin-bottom:40px;
}

.page-title{
    font-size:42px;
    font-weight:700;
    margin-bottom:10px;
}

.page-subtitle{
    color:#6b7280;
    font-size:18px;
}

.hotels-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fill,minmax(350px,1fr));
    gap:30px;
}

.hotel-card{
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
    transition:.3s;
}

.hotel-card:hover{
    transform:translateY(-6px);
}

.hotel-image{
    width:100%;
    height:240px;
    object-fit:cover;
}

.hotel-content{
    padding:24px;
}

.hotel-name{
    font-size:26px;
    font-weight:700;
    margin-bottom:10px;
}

.hotel-location{
    color:#6b7280;
    margin-bottom:12px;
}

.hotel-stars{
    color:#f5b301;
    font-size:18px;
    margin-bottom:15px;
}

.hotel-description{
    color:#666;
    line-height:1.6;
    margin-bottom:20px;
}

.hotel-btn{
    display:inline-block;
    padding:12px 24px;
    background:#0d8ce9;
    color:#fff;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
}

.hotel-btn:hover{
    background:#0877c7;
}

.no-hotels{
    background:#fff;
    padding:40px;
    border-radius:16px;
    text-align:center;
    font-size:18px;
}

.back-btn{
    display:inline-block;
    margin-bottom:25px;
    color:#0d8ce9;
    text-decoration:none;
    font-weight:600;
}

</style>

</head>

<body>

<div class="hotels-page">

    <a href="tours.php" class="back-btn">
        ← Назад до турів
    </a>

    <div class="page-header">

        <h1 class="page-title">
            <?= htmlspecialchars($tour['title']) ?>
        </h1>

        <p class="page-subtitle">
            Доступні готелі для цього туру
        </p>

    </div>

    <?php if(pg_num_rows($hotels) > 0): ?>

        <div class="hotels-grid">

            <?php while($hotel = pg_fetch_assoc($hotels)): ?>

                <div class="hotel-card">

                    <img
                        src="<?= htmlspecialchars($hotel['image']) ?>"
                        alt="<?= htmlspecialchars($hotel['hotel_name']) ?>"
                        class="hotel-image"
                    >

                    <div class="hotel-content">

                        <div class="hotel-name">
                            <?= htmlspecialchars($hotel['hotel_name']) ?>
                        </div>

                        <div class="hotel-location">
                            <?= htmlspecialchars($hotel['city']) ?>,
                            <?= htmlspecialchars($hotel['country']) ?>
                        </div>

                        <div class="hotel-stars">
                            <?= str_repeat('★', (int)$hotel['stars']) ?>
                        </div>

                        <div class="hotel-description">
                            <?= htmlspecialchars($hotel['description']) ?>
                        </div>

                        <a
                            href="hotel.php?id=<?= $hotel['id'] ?>"
                            class="hotel-btn"
                        >
                            Переглянути номери
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="no-hotels">

            Для цього туру поки що не додано жодного готелю.

        </div>

    <?php endif; ?>

</div>

</body>
</html>