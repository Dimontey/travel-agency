<?php
session_start();
?>

<!DOCTYPE html>
<html lang="uk">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Бронювання успішне</title>

<style>

body{
font-family:Arial,sans-serif;
background:#f5f7fa;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.success-card{
background:white;
padding:50px;
border-radius:20px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,.08);
max-width:600px;
width:100%;
}

.success-icon{
font-size:70px;
color:#22c55e;
margin-bottom:20px;
}

.success-title{
font-size:36px;
font-weight:700;
margin-bottom:15px;
}

.success-text{
font-size:18px;
color:#64748b;
margin-bottom:30px;
}

.success-btn{
display:inline-block;
padding:15px 35px;
background:#1e88e5;
color:white;
text-decoration:none;
border-radius:12px;
font-weight:600;
}

</style>

</head>
<body>

<div class="success-card">

<div class="success-icon">
✅
</div>

<h1 class="success-title">
Бронювання створено
</h1>

<p class="success-text">
Ваша заявка успішно відправлена.
Очікуйте підтвердження бронювання.
</p>

<a href="cabinet.php" class="success-btn">
Перейти в кабінет
</a>

</div>

</body>
</html>