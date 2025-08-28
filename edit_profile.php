<?php
session_start(); // Початок сесії
include_once 'database.php';
connectDB();

// Перевірка, чи користувач авторизований
if (!isset($_SESSION['user_id'])) {
    // Якщо користувач не авторизований, перенаправте його на сторінку входу
    header("Location: login.php");
    exit;
}

// Перевірка, чи отримані дані з форми
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Отримання даних з форми
    $username = $_POST['username'];
    $password = $_POST['password'];
    $user_id = $_SESSION['user_id'];

    // Хешування паролю
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Підготовка та виконання запиту для оновлення даних користувача
    $sql = "UPDATE users SET username='$username', password_hash='$hashed_password' WHERE user_id='$user_id'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Профіль успішно оновлено');</script>";
    } else {
        echo "Помилка оновлення профілю: " . $conn->error;
    }
}

// Закриття з'єднання з базою даних
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Відредагувати профіль</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 400px;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Відредагувати профіль</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="username">Логін:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Зберегти зміни</button>
        </form>
        <a href="home.php">Повернутися на головну</a>
    </div>
</body>
</html>
