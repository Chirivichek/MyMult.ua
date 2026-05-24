<?php
$conn = mysqli_connect('localhost', 'admin', 'admin', 'movies_db');
if (!$conn) {
    die("Помилка підключення до бази даних: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>