<?php
$password = $_POST["password"];

if ($password == "12345") {
    session_start();
    $students = $_POST["username"];
    $_SESSION["students"][] = $students;
    echo json_encode([
        "status" => "confirmed"
    ]);
} else {
    echo json_encode([
        "status" => "data cannot be dded"
    ]);
}