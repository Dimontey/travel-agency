<?php

include 'includes/db.php';

$city = $_GET['city'] ?? '';
$check_in = $_GET['check_in'] ?? '';
$check_out = $_GET['check_out'] ?? '';
$guests = $_GET['guests'] ?? '';
$stars = $_GET['stars'] ?? '';

$sql = "SELECT * FROM hotels WHERE 1=1";
$params = [];
$count = 1;

if (!empty($city)) {

    $sql .= " AND city ILIKE $" . $count;
    $params[] = "%{$city}%";
    $count++;
}

if (!empty($stars)) {

    $sql .= " AND stars = $" . $count;
    $params[] = $stars;
    $count++;
}

if(
    !empty($check_in)
    &&
    !empty($check_out)
){

    $sql .= "
    AND available_from <= $" . $count;

    $params[] = $check_in;
    $count++;

    $sql .= "
    AND available_to >= $" . $count;

    $params[] = $check_out;
    $count++;
}

if (!empty($guests)) {

    $sql .= "
    AND id IN (
        SELECT hotel_id
        FROM rooms
        WHERE capacity >= $" . $count . "
    )";

    $params[] = $guests;
    $count++;
}

$sql .= " ORDER BY stars DESC";

if (!empty($params)) {

    $result = pg_query_params(
        $conn,
        $sql,
        $params
    );

} else {

    $result = pg_query(
        $conn,
        "SELECT * FROM hotels ORDER BY stars DESC"
    );
}

?>

<!DOCTYPE html>
<html lang="uk">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Пошук готелів</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.search-page{
    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
}

.search-title{
    font-size:38px;
    font-weight:700;
    margin-bottom:30px;
}

.search-form{
    background:#fff;
    padding:25px;
    border-radius:16px;
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:15px;
    margin-bottom:40px;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
}

.search-form input,
.search-form select{
    height:52px;
    border:1px solid #ddd;
    border-radius:10px;
    padding:0 15px;
    font-size:15px;
}

.search-form button{
    border:none;
    background:#0d8ce9;
    color:#fff;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
    font-weight:600;
}

.hotels-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fill,minmax(350px,1fr));
    gap:25px;
}

.hotel-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
}

.hotel-image{
    width:100%;
    height:230px;
    object-fit:cover;
}

.hotel-content{
    padding:22px;
}

.hotel-name{
    font-size:24px;
    font-weight:700;
    margin-bottom:10px;
}

.hotel-location{
    color:#6b7280;
    margin-bottom:10px;
}

.hotel-stars{
    color:#f5b301;
    margin-bottom:15px;
    font-size:18px;
}

.hotel-description{
    color:#666;
    line-height:1.6;
    margin-bottom:20px;
}

.hotel-btn{
    display:inline-block;
    background:#0d8ce9;
    color:#fff;
    text-decoration:none;
    padding:12px 24px;
    border-radius:10px;
    font-weight:600;
}

.hotel-btn:hover{
    background:#0877c7;
}

.no-hotels{
    text-align:center;
    background:#fff;
    padding:40px;
    border-radius:16px;
    font-size:18px;
}

</style>

</head>

<body>

<div class="search-page">

    <h1 class="search-title">
        Пошук готелів
    </h1>

    <form method="GET" class="search-form">

        <input
            type="text"
            name="city"
            placeholder="Місто"
            value="<?= htmlspecialchars($city) ?>"
        >

        <input
            type="date"
            name="check_in"
            value="<?= htmlspecialchars($check_in) ?>"
        >

        <input
            type="date"
            name="check_out"
            value="<?= htmlspecialchars($check_out) ?>"
        >

        <select name="guests">

            <option value="">Гостей</option>
            <option value="1">1 гість</option>
            <option value="2">2 гості</option>
            <option value="3">3 гості</option>
            <option value="4">4 гості</option>

        </select>

        <select name="stars">

            <option value="">Усі категорії</option>
            <option value="3">3 ★</option>
            <option value="4">4 ★</option>
            <option value="5">5 ★</option>

        </select>

        <button type="submit">
            Знайти
        </button>

    </form>

    <div class="hotels-grid">

       <?php if(pg_num_rows($result) > 0): ?>

    <?php while($hotel = pg_fetch_assoc($result)): ?>

        <?php

        $showHotel = true;

        if(!empty($check_in) && !empty($check_out)){

            $busyRooms = pg_query_params(
                $conn,
                "
                SELECT hb.id
                FROM hotel_bookings hb
                JOIN rooms r ON r.id = hb.room_id
                WHERE r.hotel_id = $1
                AND hb.status IN ('pending','confirmed')
                AND (
                    hb.check_in <= $3
                    AND hb.check_out >= $2
                )
                ",
                [
                    $hotel['id'],
                    $check_in,
                    $check_out
                ]
            );

            $allRooms = pg_query_params(
                $conn,
                "
                SELECT id
                FROM rooms
                WHERE hotel_id = $1
                ",
                [
                    $hotel['id']
                ]
            );

            if(
                pg_num_rows($allRooms) > 0 &&
                pg_num_rows($busyRooms) >= pg_num_rows($allRooms)
            ){
                $showHotel = false;
            }
        }

        if(!$showHotel){
            continue;
        }

        ?>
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

                        <div style="
                            color:#0d8ce9;
                            font-size:14px;
                            margin-bottom:12px;
                        ">
                            Доступно:
                            <?= date('d.m.Y', strtotime($hotel['available_from'])) ?>
                            -
                            <?= date('d.m.Y', strtotime($hotel['available_to'])) ?>
                        </div>

                        <div class="hotel-stars">
                            <?= str_repeat('★', (int)$hotel['stars']) ?>
                        </div>

                        <div class="hotel-description">
                            <?= htmlspecialchars($hotel['description']) ?>
                        </div>

                        <a
                            href="hotel.php?id=<?= $hotel['id'] ?>
                            &check_in=<?= urlencode($check_in) ?>
                            &check_out=<?= urlencode($check_out) ?>
                            &guests=<?= urlencode($guests) ?>"
                            class="hotel-btn"
                        >
                            Обрати готель
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="no-hotels">
                За вашими критеріями готелів не знайдено.
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>