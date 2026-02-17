<?php
$conn = mysqli_connect("localhost", "root", "", "document_system");

if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}
?>
