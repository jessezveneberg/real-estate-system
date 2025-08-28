<?php
session_start(); // Початок сесії

// Завершення сесії
session_unset();
session_destroy();

// Перенаправлення на головну сторінку після виходу
header("Location: index.php");
exit();
?>
