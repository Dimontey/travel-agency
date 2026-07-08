<?php

session_start();

include_once __DIR__ . '/../includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {

        $error = "Паролі не співпадають";

    } else {

        $check = pg_query_params(
            $conn,
            "SELECT id FROM users WHERE email = $1",
            [$email]
        );

        if (pg_num_rows($check) > 0) {

            $error = "Користувач вже існує";

        } else {

            pg_query_params(
    $conn,
    "INSERT INTO users
    (
        first_name,
        last_name,
        email,
        password,
        phone
    )
    VALUES
    (
        $1,$2,$3,$4,$5
    )",
    [
        $first_name,
        $last_name,
        $email,
        $password,
        $phone
    ]
);

            $success = "Реєстрація успішна";

            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Реєстрація | OceanWay Travel</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/auth.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>
<body>


<!-- REGISTER -->

<section class="auth-section">

    <div class="auth-card">

        <div class="auth-header">

            <h1>Створення акаунту</h1>

            <p>
                Зареєструйтеся для бронювання турів
            </p>

        </div>

        <?php if($error): ?>

<div class="auth-error">
    <?= $error ?>
</div>

<?php endif; ?>

<?php if($success): ?>

<div class="auth-success">
    <?= $success ?>
</div>

<?php endif; ?>

        <form action="#" method="POST" class="auth-form">

            <div class="form-group">

                <label>Ім'я</label>

                <input
                    type="text"
                    name="first_name"
                    placeholder="Введіть ім'я"
                    required
                >

            </div>

            <div class="form-group">

                <label>Прізвище</label>

                <input
                    type="text"
                    name="last_name"
                    placeholder="Введіть прізвище"
                    required
                >

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Введіть email"
                    required
                >

            </div>

            <div class="form-group">

                <label>Телефон</label>

                <input
                    type="tel"
                    name="phone"
                    placeholder="+380..."
                    required
                >

            </div>

            <div class="form-group">

                <label>Пароль</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Введіть пароль"
                    required
                >

            </div>

            <div class="form-group">

                <label>Підтвердження пароля</label>

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Повторіть пароль"
                    required
                >

            </div>

            <button type="submit" class="auth-btn">

                Зареєструватися

            </button>

        </form>

        <div class="auth-footer">

            <p>
                Вже маєте акаунт?
                <a href="login.php">
                    Увійти
                </a>
            </p>

        </div>

    </div>

</section>

</body>
</html>