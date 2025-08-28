<?php
session_start(); // початок сесії
include_once 'database.php';

// Підключення до бази даних
connectDB();

// Отримання даних з форми
$username = $_POST['username'];
$password = $_POST['password'];
$user_type = $_POST['user_type']; // Отримання типу користувача з форми

// Підготовка запиту для отримання користувача з бази даних за логіном
$sql = "SELECT * FROM users WHERE username = '$username' AND user_type = '$user_type'"; // Перевіряємо тип користувача
$result = $conn->query($sql);

// Перевірка, чи існує користувач з таким логіном і типом
if ($result->num_rows > 0) {
    // Отримання рядка з результатом запиту
    $row = $result->fetch_assoc();
    // Перевірка, чи пароль введено вірно
    if (password_verify($password, $row['password_hash'])) {
        // Авторизація успішна
        echo "<script>alert('Успішна авторизація!');</script>";
        
        // Зберігаємо інформацію про користувача в сесії
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_type'] = $row['user_type']; // Зберігаємо тип користувача
        
        // Перенаправлення на домашню сторінку
        echo "<script>window.location.href = 'home.php';</script>";
        exit(); // Зупиняємо виконання скрипту, щоб перенаправлення відбулося
    } else {
        // Пароль введено невірно
        echo "<script>alert('Неправильний пароль!');</script>";
    }
} else {
    // Користувача з таким логіном і типом не знайдено
    echo "<script>alert('Користувача не знайдено!');</script>";
    echo "<script>window.location.href = 'index.php';</script>"; // Перенаправлення на index.php
}

// Закриття з'єднання з базою даних
$conn->close();
?>
