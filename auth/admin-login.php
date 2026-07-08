<?php

session_start();
include_once __DIR__ . '/../includes/db.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $result = pg_query_params(
        $conn,
        "SELECT * FROM users
         WHERE email = $1
         AND role = 'admin'",
        [$email]
    );

    if(pg_num_rows($result) > 0){

        $user = pg_fetch_assoc($result);

       if (
    $password === $user['password']
){

            $_SESSION['admin_id'] =
            $user['id'];

            $_SESSION['admin_name'] =
            $user['first_name'];

            $_SESSION['role'] =
            'admin';

            header("Location: ../admin.php");
            exit();
        }
    }

    $error =
    "Невірний логін або пароль";
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Вхід адміністратора | OceanWay Travel</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(
        135deg,
        #0f172a,
        #1e3a8a
    );
}

.admin-login-card{
    width:100%;
    max-width:450px;
    background:#fff;
    border-radius:24px;
    padding:45px;
    box-shadow:
    0 25px 50px rgba(0,0,0,.25);
}

.admin-logo{
    width:85px;
    height:85px;
    margin:0 auto 25px;
    border-radius:22px;
    background:#1e88e5;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:38px;
}

.admin-title{
    text-align:center;
    font-size:34px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:10px;
}

.admin-subtitle{
    text-align:center;
    color:#64748b;
    margin-bottom:35px;
    font-size:16px;
}

.form-group{
    margin-bottom:22px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#334155;
}

.form-group input{
    width:100%;
    height:58px;
    border:1px solid #dbe2ea;
    border-radius:14px;
    padding:0 18px;
    font-size:16px;
    transition:.3s;
}

.form-group input:focus{
    outline:none;
    border-color:#1e88e5;
    box-shadow:
    0 0 0 4px rgba(30,136,229,.15);
}

.admin-btn{
    width:100%;
    height:60px;
    border:none;
    border-radius:14px;
    background:#1e88e5;
    color:#fff;
    font-size:18px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.admin-btn:hover{
    background:#1976d2;
    transform:translateY(-2px);
}

.auth-error{
    background:#fee2e2;
    color:#dc2626;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
    text-align:center;
    font-weight:500;
}

.back-link{
    display:block;
    text-align:center;
    margin-top:20px;
    color:#64748b;
    text-decoration:none;
    transition:.3s;
}

.back-link:hover{
    color:#1e88e5;
}

</style>

</head>
<body>

<div class="admin-login-card">

    <div class="admin-logo">
        <i class="fa-solid fa-shield-halved"></i>
    </div>

    <h1 class="admin-title">
        Admin Panel
    </h1>

    <p class="admin-subtitle">
        Авторизація адміністратора
    </p>

    <?php if($error): ?>

        <div class="auth-error">
            <?= $error ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="form-group">

            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="admin@gmail.com"
                required
            >

        </div>

        <div class="form-group">

            <label>Пароль</label>

            <input
                type="password"
                name="password"
                placeholder="••••••••"
                required
            >

        </div>

        <button
            type="submit"
            class="admin-btn">

            Увійти в панель

        </button>

    </form>

    <a href="../index.php" class="back-link">
        ← Повернутися на головну
    </a>

</div>

</body>
</html>