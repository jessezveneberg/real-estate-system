<?php
// Подключение к базе данных
include_once 'database.php';
connectDB();

// Получение всех договоров из базы данных
$sql = "SELECT * FROM contracts";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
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
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        td {
            font-size: 14px;
            color: #555;
        }

        td:first-child, th:first-child {
            width: 5%;
        }

        td:nth-child(2), th:nth-child(2) {
            width: 15%;
        }

        td:nth-child(3), th:nth-child(3) {
            width: 20%;
        }

        td:nth-child(4), th:nth-child(4) {
            width: 25%;
        }

        td:nth-child(5), th:nth-child(5) {
            width: 15%;
        }

        td:last-child, th:last-child {
            width: 10%;
        }

        @media only screen and (max-width: 768px) {
            table {
                width: 100%;
            }
        }
        </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Перегляд Договорів</title>
</head>
<body>

<h2>Перегляд Договорів</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Apartment ID</th>
        <th>Ім'я</th>
        <th>Email</th>
        <th>Дата створення</th>
        <th>Term ID</th>
    </tr>
    <?php
    // Запрос для получения текстового типа договора для каждого term_id
    $sql_terms = "SELECT * FROM contract_terms";
    $result_terms = $conn->query($sql_terms);
    $term_text_mapping = array();
    while ($row_term = $result_terms->fetch_assoc()) {
        $term_text_mapping[$row_term['id']] = $row_term['term_text'];
    }

    // Вывод данных о договорах в виде таблицы
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["apartment_id"] . "</td>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["created_at"] . "</td>";
            echo "<td>" . $term_text_mapping[$row["term_id"]] . "</td>"; // Заменяем term_id на соответствующий текстовый тип договора
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>Немає договорів</td></tr>";
    }
    ?>
</table>

</body>
</html>

<?php
// Закрытие соединения с базой данных
$conn->close();
?>
