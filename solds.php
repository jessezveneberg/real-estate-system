<?php
session_start(); // Начало сессии

// Подключение к базе данных
include_once 'database.php';
connectDB();

// Получение данных фильтрации из параметров запроса
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : '';
$city_id = isset($_GET['city_id']) ? $_GET['city_id'] : '';

// Создание представления
$sql_view = "CREATE OR REPLACE VIEW apartments_view AS
SELECT a.apartment_id, a.category_id, c.category_name, a.city_id, ci.city_name, a.user_id, a.address, a.description, a.price, a.bedrooms, a.bathrooms, a.area, a.created_at, a.image_path
FROM apartments a
JOIN categories c ON a.category_id = c.category_id
JOIN cities ci ON a.city_id = ci.city_id";
$conn->query($sql_view);

// Подготовка SQL-запроса с учетом фильтров
$sql = "SELECT * FROM apartments_view WHERE 1";

if (!empty($category_id)) {
    $sql .= " AND category_id = '$category_id'";
}

if (!empty($city_id)) {
    $sql .= " AND city_id = '$city_id'";
}

// Выполнение запроса
$result = $conn->query($sql);
?>
 <!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Neryh Real Estate</title>
    <style>
/* Стили для модальных окон */
.modal {
    display: none; /* Скрыто по умолчанию */
    position: fixed;
    z-index: 9999; /* Устанавливаем высокий z-index */
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4); /* Чтобы было полупрозрачным */
    padding-top: 60px;
}

/* Стили для контента внутри модального окна */
.modal-content {
    background-color: #fefefe;
    margin: 5% auto; /* Отступы сверху и снизу, автоматические отступы по бокам */
    padding: 20px; /* Внутренние отступы */
    border: 1px solid #888; /* Граница вокруг контента */
    width: 80%; /* Ширина контента */
}

/* Кнопка закрытия модального окна */
.close {
    color: #aaa; /* Цвет текста */
    float: right; /* Выравнивание кнопки по правому краю */
    font-size: 28px; /* Размер шрифта */
    font-weight: bold; /* Полужирный шрифт */
}

.close:hover,
.close:focus {
    color: black; /* Цвет текста при наведении курсора или фокусе */
    text-decoration: none; /* Убираем подчеркивание */
    cursor: pointer; /* Курсор в виде указателя */
}
.page-header-section {
    text-align: center;
    padding: 50px 0;
}
.page-header-section h2 {
    color: white; /* Set the text color to white */
    margin-top: -150px; /* Adjust the margin to move the text upwards */
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); /* Optional: adds a subtle shadow to make it stand out */
}


.centered-form {
    background-color: white;  /* Білий фон для форми */
    margin: 0 auto;
    padding: 30px;
    width: 50%;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.centered-form label,
.centered-form select,
.centered-form button {
    display: block;
    width: 100%;
    margin-bottom: 15px;
}

.centered-form select,
.centered-form button {
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

.centered-form button {
    background-color: #4CAF50;
    color: white;
    cursor: pointer;
}

.centered-form button:hover {
    background-color: #45a049;
}
    
        /* Стили для кнопки "Составить договор" */
        .contract-button {
            background-color: #4CAF50; /* Цвет фона */
            border: none; /* Убираем границу */
            color: white; /* Цвет текста */
            padding: 10px 20px; /* Отступы внутри кнопки */
            text-align: center; /* Выравнивание текста по центру */
            text-decoration: none; /* Убираем подчеркивание у ссылок */
            display: inline-block; /* Строчно-блочный элемент */
            font-size: 16px; /* Размер шрифта */
            margin: 4px 2px; /* Внешние отступы */
            cursor: pointer; /* Указатель при наведении */
            border-radius: 8px; /* Закругление углов */
        }
    </style>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/font-awesome.min.css"/>
    <link rel="stylesheet" href="css/animate.css"/>
    <link rel="stylesheet" href="css/owl.carousel.css"/>
    <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
    <header class="header-area">
        <a href="index.php" class="logo-area">
            <img src="img/logo.png" alt="">
        </a>
        <div class="nav-switch">
            <i class="fa fa-bars"></i>
        </div>

        <nav class="nav-menu">
            <ul>
                <li class="active"><a href="index.php">Головна</a></li>
                <li><a href="solds.php">Продажі</a></li>
                <li><a href="#" id="openLoginModal">Авторизація</a></li>
                <li><a href="#" id="openRegisterModal">Реєстрація</a></li>
            </ul>
        </nav>
    </header>

<!-- Login Modal -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeLoginModal">&times;</span>
        <h2>Авторизація</h2>
        <form action="login.php" method="post">
            <label for="username">Логін</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
            
            <!-- Додавання вибору типу користувача на новій стрічці -->
            <label for="user_type">Тип користувача</label><br>
            <div>
                <input type="radio" id="tenant" name="user_type" value="tenant" required>
                <label for="tenant">Орендар</label>
            </div>
            <div>
                <input type="radio" id="landlord" name="user_type" value="landlord" required>
                <label for="landlord">Орендодавець</label>
            </div>
            
            <button type="submit">Авторизація</button>
        </form>
    </div>
</div>



<!-- Register Modal -->
<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeRegisterModal">&times;</span>
        <h2>Реєстрація</h2>
		<form action="register.php" method="post">
    <label for="reg_username">Логін</label>
    <input type="text" id="reg_username" name="username" required>

    <label for="reg_password">Пароль</label>
    <input type="password" id="reg_password" name="password" required>

    <label for="reg_email">Email</label>
    <input type="email" id="reg_email" name="email" required>
 
    <label for="user_type">Тип користувача</label><br>
    <select name="user_type" id="user_type" required>
        <option value="tenant">Орендатор</option>
        <option value="landlord">Орендодатель</option>
    </select>

    <button type="submit">Зареєструватися</button>
</form>
    </div>
</div>
    <!-- Форма договора -->
    <div id="contractModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeContractForm()">&times;</span>
            <h2>Форма договору</h2>
            <form action="submit_contract.php" method="post">
                <!-- Скрытое поле с идентификатором квартиры -->
                <input type="hidden" id="apartmentId" name="apartment_id">
                <!-- Поля для ввода данных договора -->
                <label for="name">Ім'я:</label>
                <input type="text" id="name" name="name" required>
               
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <label for="terms">Умови договору:</label>
            <select id="terms" name="terms" required>
                <?php
                // Подключение к базе данных
                include_once 'database.php';
                connectDB();

                // Запрос условий договора из таблицы contract_terms
                $sql_terms = "SELECT * FROM contract_terms";
                $result_terms = $conn->query($sql_terms);
                while ($row_terms = $result_terms->fetch_assoc()) {
                    echo "<option value='" . $row_terms['term_text'] . "'>" . $row_terms['term_text'] . "</option>";
                }
                ?>
            </select><br>
            <button type="submit">Відправити</button>
             </form>
        </div>
    </div>

    <section class="page-header-section set-bg" data-setbg="img/header-bg-2.jpg">
    <h2>Продаються</h2>
    <form action="solds.php" method="get" class="centered-form">
        <label for="category_id">Оберіть категорію:</label>
        <select name="category_id" id="category_id">
            <option value="">Усі категорії</option>
            <?php
            // Запрос категорій
            $sql_categories = "SELECT * FROM categories";
            $result_categories = $conn->query($sql_categories);
            while ($row_category = $result_categories->fetch_assoc()) {
                echo "<option value='" . $row_category['category_id'] . "'";
                if ($category_id == $row_category['category_id']) {
                    echo " selected";
                }
                echo ">" . $row_category['category_name'] . "</option>";
            }
            ?>
        </select>
        <label for="city_id">Оберіть місто:</label>
        <select name="city_id" id="city_id">
            <option value="">Усі міста</option>
            <?php
            // Запрос міст
            $sql_cities = "SELECT * FROM cities";
            $result_cities = $conn->query($sql_cities);
            while ($row_city = $result_cities->fetch_assoc()) {
                echo "<option value='" . $row_city['city_id'] . "'";
                if ($city_id == $row_city['city_id']) {
                    echo " selected";
                }
                echo ">" . $row_city['city_name'] . "</option>";
            }
            ?>
        </select>
        <button type="submit">Фільтрувати</button>
    </form>
    <hr>
</section>

<section class="page-section spad" style="background-color: #333; color: white;">
    <div class="container">
        <?php
        // Вывод результатов
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Container for each apartment
                echo '<div style="background-color: #fff; color: #333; padding: 20px; margin-bottom: 20px;">';
                echo "<p>Категорія: " . $row['category_name'] . "</p>";
                echo "<p>Місто: " . $row['city_name'] . "</p>";
                if (!empty($row['image_path'])) {
                    echo '<div style="text-align: center;">'; // Center the image
                    echo '<img src="' . $row['image_path'] . '" alt="Apartment Image" style="max-width: 100%; height: auto;">';
                    echo '</div>'; // Close the div that centers the image
                }                    echo '<button class="contract-button" style="display: block; margin: 20px auto;" onclick="openContractForm(' . $row['apartment_id'] . ')">Заключити договір</button>';

                 echo "<hr>";
                echo '</div>'; // Closing apartment container
            }
        } else {
            echo "<p>Немає результатів</p>";
        }
        ?>
    </div>
</section>

<script>
        function contract(apartmentId) {
            // Here you can add the logic for the contract action
            alert('Заключити договір для квартири з ID: ' + apartmentId);
        }
    </script>

	<!-- Footer section start -->
	<footer class="footer-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 footer-text">
                <h2>Зв'яжіться з нами</h2>
                <ul>
                    <li>Головна вул., 23, Нью-Йорк</li>
                    <li>+546 990221 123</li>
                    <li>contact@industryalinc.com</li>
                </ul>
				</div>
				
			</div>
		</div>
	</footer>
	<!-- Footer section end -->

    <script src="js/jquery-2.1.4.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/isotope.pkgd.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.owl-filter.js"></script>
    <script src="js/magnific-popup.min.js"></script>
    <script src="js/circle-progress.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        function contract(apartmentId) {
            // Here you can add the logic for the contract action
            alert('Заключити договір для квартири з ID: ' + apartmentId);
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            var loginModal = document.getElementById("loginModal");
            var registerModal = document.getElementById("registerModal");
            var openLoginModal = document.getElementById("openLoginModal");
            var openRegisterModal = document.getElementById("openRegisterModal");
            var closeLoginModal = document.getElementById("closeLoginModal");
            var closeRegisterModal = document.getElementById("closeRegisterModal");

            openLoginModal.onclick = function() {
                loginModal.style.display = "block";
            }

            openRegisterModal.onclick = function() {
                registerModal.style.display = "block";
            }

            closeLoginModal.onclick = function() {
                loginModal.style.display = "none";
            }

            closeRegisterModal.onclick = function() {
                registerModal.style.display = "none";
            }

            window.onclick = function(event) {
                if (event.target == loginModal) {
                    loginModal.style.display = "none";
                }
                if (event.target == registerModal) {
                    registerModal.style.display = "none";
                }
            }
        });
    </script>

    <script>
        function openContractForm(apartmentId) {
            var contractModal = document.getElementById("contractModal");
            var apartmentIdField = document.getElementById("apartmentId");
            apartmentIdField.value = apartmentId;
            contractModal.style.display = "block";
        }

        function closeContractForm() {
            var contractModal = document.getElementById("contractModal");
            contractModal.style.display = "none";
        }
    </script>
</body>
</html>

<?php
// Закрытие соединения с базой данных
$conn->close();
?>
