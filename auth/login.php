<?php

session_start();

include_once __DIR__ . '/../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $result = pg_query_params(
        $conn,
        "SELECT * FROM users WHERE email = $1",
        [$email]
    );

    if (pg_num_rows($result) == 1) {

        $user = pg_fetch_assoc($result);

        if ($password === $user['password']) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../profile.php");
            exit();

        } else {

            $error = "Невірний пароль";
        }

    } else {

        $error = "Користувача не знайдено";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Вхід | OceanWay Travel</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/auth.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>
<body>

<!-- LOGIN -->

<section class="auth-section">

    <div class="auth-card">

        <div class="auth-header">

            <h1>Вхід в акаунт</h1>

            <p>
                Увійдіть у свій особистий кабінет
            </p>

        </div>

        <?php if($error): ?>

        <div class="auth-error">
            <?= $error ?>
        </div>

        <?php endif; ?>

        <form action="#" method="POST" class="auth-form">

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

                <label>Пароль</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Введіть пароль"
                    required
                >

            </div>

            <button type="submit" class="auth-btn">

                Увійти

            </button>

        </form>

        <div class="auth-footer">

            <p>
                Немає акаунту?
                <a href="register.php">
                    Зареєструватися
                </a>
            </p>

        </div>

    </div>

</section>

</body>
</html>