<?php
require("class/note.php");

$title = $_POST["title"];
$content = $_POST["content"];

if ($title != "" && $content != "") {
    $add = new Note();
    if ($newNote = $add->add($title, $content)) {
        header("location:index.php");
    } else {
        echo "unable to upload";
    }
} else {
    echo "title and content cannot be empty";
}