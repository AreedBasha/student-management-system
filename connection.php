<?php

$conn = mysqli_connect("localhost", "root", "", "student_project");

if (!$conn) {
    die("Connection failed");
}

mysqli_set_charset($conn, "utf8mb4");


?>