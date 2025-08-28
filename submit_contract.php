<?php
 include_once 'database.php';
connectDB();

 $apartment_id = $_POST['apartment_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$term_text = $_POST['terms'];  
$sql_term_id = "SELECT id FROM contract_terms WHERE term_text = ?";
$stmt = $conn->prepare($sql_term_id);
$stmt->bind_param("s", $term_text);
$stmt->execute();
$result = $stmt->get_result();

 if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $term_id = $row['id'];

     $sql_insert = "INSERT INTO contracts (apartment_id, name, email, term_id) VALUES (?, ?, ?, ?)";

     $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("isss", $apartment_id, $name, $email, $term_id);
    $stmt_insert->execute();

     if ($stmt_insert->affected_rows > 0) {
        echo '<script>alert("Договір успішно збережений.");</script>';
 header("Location: solds.php");
exit;  
    } else {
        echo '<script>alert("Помилка при збереженні договору:);</script> "' . $conn->error;
    }

     $stmt_insert->close();
} else {
    echo '<script>alert("Помилка: Такий договір не існує.");</script>';
}

 $stmt->close();
$conn->close();

?>
