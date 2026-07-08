<?php

session_start();

include 'includes/db.php';

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit();
}

$hotel_id = (int)$_GET['id'];

$hotel_query = pg_query_params(
    $conn,
    "SELECT * FROM hotels WHERE id = $1",
    [$hotel_id]
);

if (pg_num_rows($hotel_query) == 0) {

    die("Готель не знайдено");
}

$hotel = pg_fetch_assoc($hotel_query);

$rooms_query = pg_query_params(
    $conn,
    "SELECT * FROM rooms
     WHERE hotel_id = $1
     ORDER BY price_per_night ASC",
    [$hotel_id]
);

?>

<!DOCTYPE html>
<html lang="uk">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?= $hotel['hotel_name'] ?>
</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.hotel-page{

    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
}

.hotel-header{

    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    margin-bottom:60px;
}

.hotel-image{

    width:100%;
    height:450px;
    object-fit:cover;
    border-radius:18px;
}

.hotel-info h1{

    font-size:42px;
    margin-bottom:15px;
}

.hotel-location{

    font-size:20px;
    color:#666;
    margin-bottom:15px;
}

.hotel-stars{

    color:#f5b301;
    font-size:24px;
    margin-bottom:25px;
}

.hotel-description{

    color:#555;
    line-height:1.8;
    font-size:17px;
}

.rooms-title{

    font-size:34px;
    margin-bottom:25px;
}

.rooms-grid{

    display:grid;
    gap:25px;
}

.room-card{

    background:white;
    border-radius:18px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,.06);

    display:flex;
    justify-content:space-between;
    align-items:center;
}

.room-info h3{

    font-size:24px;
    margin-bottom:10px;
}

.room-info p{

    color:#666;
    margin-bottom:6px;
}

.room-price{

    font-size:28px;
    font-weight:700;
    color:#0d8ce9;
}

.book-btn{

    display:inline-block;

    background:#0d8ce9;
    color:white;

    text-decoration:none;

    padding:14px 30px;

    border-radius:10px;

    font-weight:600;

    margin-top:15px;
}

.book-btn:hover{

    background:#0877c7;
}

</style>

</head>

<body>

<div class="hotel-page">

    <div class="hotel-header">

        <img
            src="<?= htmlspecialchars($hotel['image']) ?>"
            class="hotel-image"
            alt="<?= htmlspecialchars($hotel['hotel_name']) ?>"
        >

        <div class="hotel-info">

            <h1>
                <?= htmlspecialchars($hotel['hotel_name']) ?>
            </h1>

            <div class="hotel-location">

                <?= htmlspecialchars($hotel['city']) ?>,
                <?= htmlspecialchars($hotel['country']) ?>

            </div>

            <div class="hotel-stars">

                <?= str_repeat('★', $hotel['stars']) ?>

            </div>

            <div class="hotel-description">

                <?= htmlspecialchars($hotel['description']) ?>

            </div>

        </div>

    </div>

    <h2 class="rooms-title">

        Доступні номери

    </h2>

    <div class="rooms-grid">

        <?php while($room = pg_fetch_assoc($rooms_query)): ?>

            <div class="room-card">

                <div class="room-info">

                    <h3>

                        <?= $room['room_type'] ?>

                    </h3>

                    <p>

                        Максимум гостей:
                        <?= $room['capacity'] ?>

                    </p>

                    <p>

                        Вільних номерів:
                        <?= $room['available_rooms'] ?>

                    </p>

                </div>

                <div>

                    <div class="room-price">

                        $<?= $room['price_per_night'] ?>

                        <span style="font-size:16px;">
                            / ніч
                        </span>

                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>

                        <a
                            href="book-room.php?room_id=<?= $room['id'] ?>"
                            class="book-btn"
                        >
                            Забронювати
                        </a>

                    <?php else: ?>

                        <a
                            href="auth/login.php"
                            class="book-btn"
                        >
                            Забронювати
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

</div>

</body>

</html>