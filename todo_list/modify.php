<?php
require("class/note.php");
$modify = new Note();

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $id = $_GET["id"];
    if ($id !== "") {
        $deleteNote = $modify->delete($id);
        header("location:index.php");
    } else {
        echo "unable to delete";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $id = $_POST["id"];

    if ($title !== "" && $content !== "" && $id !== "") {
        $update = $modify->update($id, $title, $content);
        header("location:index.php");
    } else {
        echo "unable to connect";
    }
}
