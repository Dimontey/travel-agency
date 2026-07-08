<?php

$conn = pg_connect("
    host=localhost
    port=5432
    dbname=db_diplom_arina
    user=postgres
    password=1111
");

if (!$conn) {
    die("Помилка підключення до БД");
}
?>