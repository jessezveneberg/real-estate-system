<?php
session_start(); // Початок сесії

if (!isset($_SESSION['user_id'])) {
    // Якщо користувач не увійшов у систему, перенаправити його на сторінку входу
    header("Location: login.php");
    exit();
}

// Підключення до бази даних
include_once 'database.php';
connectDB();

// Перевірка, чи була відправлена форма
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Отримання даних з форми
    $category_id = $_POST['category_id'];
    $city_id = $_POST['city_id'];
    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $bedrooms = $_POST['bedrooms'];
    $bathrooms = $_POST['bathrooms'];
    $area = $_POST['area'];

    // Завантаження зображення
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile,PATHINFO_EXTENSION));
    
    // Перевірка, чи файл є зображенням
    if(isset($_POST["submit"])) {
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            echo "<script>alert('Файл не є зображенням.');</script>";
            $uploadOk = 0;
        }
    }
    // Перевірка розміру файлу
    if ($_FILES["image"]["size"] > 500000) {
        echo "<script>alert('Вибачте, ваш файл занадто великий.');</script>";
        $uploadOk = 0;
    }
    // Перевірка формату файлу
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        echo "<script>alert('Вибачте, тільки файли JPG, JPEG, PNG & GIF дозволені.');</script>";
        $uploadOk = 0;
    }
    // Перевірка, чи відбулось завантаження файлу
    if ($uploadOk == 0) {
        echo "<script>alert('Вибачте, ваш файл не був завантажений.');</script>";
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            echo "<script>alert('Файл ". basename( $_FILES["image"]["name"]). " був успішно завантажений.');</script>";
        } else {
            echo "<script>alert('Виникла помилка під час завантаження вашого файлу.');</script>";
        }
    }

    // Підготовка та виконання SQL-запиту для додавання квартири до бази даних
    $sql = "INSERT INTO apartments (category_id, city_id, user_id, address, description, price, bedrooms, bathrooms, area, image_path) 
            VALUES ('$category_id', '$city_id', '$user_id', '$address', '$description', '$price', '$bedrooms', '$bathrooms', '$area', '$targetFile')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Квартиру успішно додано!');</script>";
    } else {
        echo "<script>alert('Помилка: " . $sql . "<br>" . $conn->error . "');</script>";
    }
}

// Запит до бази даних для отримання списку категорій
$sql = "SELECT category_id, category_name FROM categories";
$result = $conn->query($sql);
$categories = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
// Запит до бази даних для отримання списку міст
$sql = "SELECT city_id, city_name FROM cities";
$result = $conn->query($sql);
$cities = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row;
    }
}
// Закриття з'єднання з базою даних
$conn->close();
?>


<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додати квартиру</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
        }
        form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select,
        input[type="text"],
        textarea,
        input[type="file"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background: transparent;
            background-image: url('data:image/svg+xml;utf8,<svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill="#333" d="M10 12a1 1 0 00-.707.293l-4 4a1 1 0 001.414 1.414l3.293-3.293 3.293 3.293a1 1 0 001.414-1.414l-4-4A1 1 0 0010 12z"/><path fill="#333" d="M10 3a1 1 0 00-1 1v7a1 1 0 102 0V4a1 1 0 00-1-1z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 12px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Додати квартиру</h2>
    <form action="add_apartments.php" method="post" enctype="multipart/form-data">
        <label for="category_id">Категорія:</label>
        <select name="category_id" id="category_id" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['category_id']; ?>"><?php echo $category['category_name']; ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label for="city_id">Місто:</label>
<select name="city_id" id="city_id" required>
    <?php foreach ($cities as $city): ?>
        <option value="<?php echo $city['city_id']; ?>"><?php echo $city['city_name']; ?></option>
    <?php endforeach; ?>
</select><br><br>

        <label for="address">Адреса:</label>
        <input type="text" name="address" id="address" required><br><br>
        <label for="description">Опис:</label><br>
        <textarea name="description" id="description" rows="4" cols="50" required></textarea><br><br>
        <label for="price">Ціна:</label>
        <input type="text" name="price" id="price" required><br><br>
        <label for="bedrooms">Кількість спалень:</label>
<select name="bedrooms" id="bedrooms" required>
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
    <option value="5">5</option>
    <!-- Додайте більше опцій за потребою -->
</select><br><br>

      
        <label for="bathrooms">Кількість ванних кімнат:</label>
<select name="bathrooms" id="bathrooms" required>
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
   
 
</select><br><br>
        <label for="area">Площа:</label>
        <input type="text" name="area" id="area" required><br><br>
        <label for="image">Зображення:</label>
        <input type="file" name="image" id="image" required><br><br>
        <input type="submit" value="Додати квартиру" name="submit">
    </form>
</body>
</html>

