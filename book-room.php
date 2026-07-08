<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: auth/login.php");
    exit();
}

include 'includes/db.php';

if (!isset($_GET['room_id'])) {

    header("Location: search-hotels.php");
    exit();
}

$room_id = (int)$_GET['room_id'];

$room_query = pg_query_params(
    $conn,
    "SELECT *
     FROM rooms
     WHERE id = $1",
    [$room_id]
);

$room = pg_fetch_assoc($room_query);

if (!$room) {

    die("Номер не знайдено");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = (int)$_POST['guests'];

    $days =
        (strtotime($check_out) - strtotime($check_in))
        / 86400;

    if ($days <= 0) {

        $error = "Невірно вказані дати";

    } else {

        $total_price =
            $days * $room['price_per_night'];

        pg_query_params(
            $conn,
            "INSERT INTO hotel_bookings
            (
                user_id,
                room_id,
                check_in,
                check_out,
                guests,
                total_price,
                status
            )
            VALUES
            (
                $1,$2,$3,$4,$5,$6,$7
            )",
            [
                $_SESSION['user_id'],
                $room_id,
                $check_in,
                $check_out,
                $guests,
                $total_price,
                'pending'
            ]
        );

        header("Location: booking-success.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Бронювання номера</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f5f7fa;
}

.booking-section{
max-width:900px;
margin:80px auto;
padding:0 20px;
}

.booking-card{
background:#fff;
border-radius:20px;
padding:40px;
box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.booking-title{
font-size:38px;
font-weight:700;
margin-bottom:30px;
color:#0f2747;
}

.room-info{
background:#f8fafc;
border-radius:16px;
padding:25px;
margin-bottom:30px;
}

.room-info h3{
font-size:28px;
margin-bottom:10px;
}

.room-price{
font-size:24px;
font-weight:700;
color:#1e88e5;
}

.form-group{
margin-bottom:20px;
}

.form-group label{
display:block;
margin-bottom:8px;
font-weight:600;
}

.form-group input,
.form-group select{
width:100%;
height:56px;
padding:0 15px;
border:1px solid #dce3ea;
border-radius:12px;
font-size:16px;
}

.booking-btn{
width:100%;
height:60px;
border:none;
border-radius:14px;
background:#1e88e5;
color:white;
font-size:18px;
font-weight:600;
cursor:pointer;
}

.booking-btn:hover{
background:#1677d2;
}

.error{
background:#ffe6e6;
color:#d8000c;
padding:15px;
border-radius:10px;
margin-bottom:20px;
}

.booking-total{
    margin:25px 0;
    padding:20px;
    background:#f8fafc;
    border-radius:14px;
    font-size:22px;
    font-weight:600;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

#totalPrice{
    color:#1e88e5;
    font-size:30px;
    font-weight:700;
}

</style>

</head>
<body>

<section class="booking-section">

<div class="booking-card">

<h1 class="booking-title">
Бронювання номера
</h1>

<div class="room-info">

<h3>
<?= htmlspecialchars($room['room_type']) ?>
</h3>

<div class="room-price">
$<?= $room['price_per_night'] ?> / ніч
</div>

<p>
Максимум гостей:
<?= $room['capacity'] ?>
</p>

<p>
Вільних номерів:
<?= $room['available_rooms'] ?>
</p>

</div>

<?php if($error): ?>

<div class="error">
<?= $error ?>
</div>

<?php endif; ?>

<form method="POST">

<div class="form-group">

<label>Дата заїзду</label>

<input
type="date"
name="check_in"
id="check_in"
required>

</div>

<div class="form-group">

<label>Дата виїзду</label>

<input
type="date"
name="check_out"
id="check_out"
required>

</div>

<div class="form-group">

<label>Кількість гостей</label>

<select name="guests">

<?php
for($i=1;$i<=$room['capacity'];$i++):
?>

<option value="<?= $i ?>">
<?= $i ?>
</option>

<?php endfor; ?>

</select>

</div>

<div class="booking-total">

    Загальна вартість:

    <span id="totalPrice">
        $0
    </span>

</div>

    <button
        type="submit"
        class="booking-btn">

        Підтвердити бронювання

    </button>

</form>

</div>

</section>

<script>

const pricePerNight =
<?= $room['price_per_night'] ?>;

const checkIn =
document.getElementById('check_in');

const checkOut =
document.getElementById('check_out');

const totalPrice =
document.getElementById('totalPrice');

function calculatePrice()
{
    if(
        !checkIn.value ||
        !checkOut.value
    ){
        totalPrice.textContent = '$0';
        return;
    }

    const start =
    new Date(checkIn.value);

    const end =
    new Date(checkOut.value);

    const diff =
    end - start;

    const nights =
    diff / (1000 * 60 * 60 * 24);

    if(nights > 0)
    {
        totalPrice.textContent =
        '$' +
        (nights * pricePerNight);
    }
    else
    {
        totalPrice.textContent =
        '$0';
    }
}

checkIn.addEventListener(
    'change',
    calculatePrice
);

checkOut.addEventListener(
    'change',
    calculatePrice
);

</script>

</body>
</html>