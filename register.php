<?php
include_once 'database.php';

// Підключення до бази даних
connectDB();

// Отримання даних з форми
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$user_type = $_POST['user_type']; // Отримуємо тип користувача (landlord або tenant)

// Хешування паролю
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Підготовка запиту для вставки нового користувача
$sql = "INSERT INTO users (username, password_hash, email, user_type, created_at) 
        VALUES ('$username', '$passwordHash', '$email', '$user_type', NOW())";

// Виконання запиту
if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Акаунт створено');</script>";
    echo "<script>window.location.href = 'index.php';</script>"; // Перенаправлення на home.php
} else {
    echo "<script>alert('Помилка: " . $conn->error . "');</script>";
}

// Закриття з'єднання з базою даних
$conn->close();
?>
