<?php
session_start();

$students = $_SESSION["students"];

echo json_encode([
    "status" => "confirmed",
    "data" => $students
]);