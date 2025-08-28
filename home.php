<?php
session_start(); // початок сесії
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <title>Головна</title>
    <meta charset="UTF-8">
    <meta name="description" content="Шаблон Аркади - Архітектура">
    <meta name="keywords" content="аркада, архітектура, односторінковий, креативний, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Іконка сайту -->
    <link href="img/favicon.ico" rel="shortcut icon"/>

    <!-- Шрифти Google -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">

    <!-- Таблиці стилів -->
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/font-awesome.min.css"/>
    <link rel="stylesheet" href="css/animate.css"/>
    <link rel="stylesheet" href="css/owl.carousel.css"/>
    <link rel="stylesheet" href="css/style.css"/>
    <style>
    /* Додаткові стилі для оформлення секцій */
    .header-area {
        background-color: #1f1f1f; /* Темний фон для шапки */
        padding: 20px;
    }
    .content {
        padding: 50px 0;
        text-align: center;
        background-color: #121212; /* Темний фон для контенту */
        color: #fff; /* Білий текст для контрасту */
    }
    .logout-button, .search-button, .add-apartment-button, .view-contracts-button {
        display: block;
        margin: 20px auto;
        background-color: #28a745; /* Темно-зелений фон для кнопок */
        color: #fff;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
    }
    .logout-button {
        background-color: #007bff; /* Синій фон для кнопки виходу */
    }
    .footer-section {
        background-color: #1f1f1f; /* Темний фон футера */
        color: #fff;
        padding: 50px 0;
    }
    .footer-section h2 {
        color: #fff;
    }
    .footer-section ul {
        list-style-type: none;
        padding: 0;
    }
    .footer-section ul li {
        margin-bottom: 10px;
    }
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        background-color: #121212; /* Темний фон для всього сайту */
        color: #fff; /* Білий текст для всього сайту */
    }
    .wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    .content {
        flex: 1;
    }
    .nav-menu ul {
        background-color: #1f1f1f; /* Темний фон меню навігації */
    }
    .nav-menu ul li a {
        color: #fff; /* Білий текст для меню навігації */
    }
    .nav-menu ul li a:hover {
        color: #28a745; /* Зелений текст при наведенні */
    }
</style>
</head>
<body>
<div class="wrapper">
    <header class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <a href="index.php" class="logo-area">
                        <img src="img/logo.png" alt="">
                    </a>
                </div>
                <div class="col-md-6 text-right">
                    <div class="nav-switch">
                        <i class="fa fa-bars"></i>
                    </div>
                </div>
            </div>
        </div>
        <nav class="nav-menu">
            <ul>
                <li class="active"><a href="index.php">Головна</a></li>
            </ul>
        </nav>
    </header>

    <section class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Ласкаво просимо на головну сторінку</h1>
                    <?php
                    include_once 'database.php';
                    connectDB();

                    // Перевірка, чи користувач авторизований
                    if (isset($_SESSION['user_id'])) {
                        $user_id = $_SESSION['user_id'];
                        $sql = "SELECT * FROM users WHERE user_id = '$user_id'";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            echo "<p>Ім'я користувача: " . $row['username'] . "</p>";
                            echo "<p>Email: " . $row['email'] . "</p>";
                            echo "<p>Створено: " . $row['created_at'] . "</p>";
                            echo "<a href='edit_profile.php' class='edit-button'>Редагувати</a>";
                            
                            // Перевірка типу користувача
                            if ($row['user_type'] === 'landlord') {
                                // Покажемо кнопку "Додати квартиру" тільки для орендодавця
                                echo "<a href='add_apartments.php' class='add-apartment-button'>Додати квартиру</a>";
                            } else {
                                // Якщо не орендодавець, не показуємо цю кнопку
                                echo "<p>Ви не маєте доступу до функції додавання квартири.</p>";
                            }
                        } else {
                            echo "Дані користувача не знайдені!";
                        }
                    } else {
                        echo "Ви не увійшли в систему!";
                    }

                    $conn->close();
                    ?>
                    <a href="logout.php" class="logout-button">Вийти</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h2>Зв'яжіться з нами</h2>
                    <ul>
                        <li>Головна вулиця, 23, Нью-Йорк</li>
                        <li>+546 990221 123</li>
                        <li>contact@industryalinc.com</li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/jquery-2.1.4.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/isotope.pkgd.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.owl-filter.js"></script>
    <script src="js/magnific-popup.min.js"></script>
    <script src="js/circle-progress.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
