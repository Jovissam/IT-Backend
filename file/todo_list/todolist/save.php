<?php
require("class/Note.php");
$title = $_POST['title'];
$content = $_POST['content'];
if ($title != '' && $content != '') {
    $note = new Note();
    if ($note->save($title, $content)) {
        return header("location:index.php");
    } else {
        echo "Unable to save note";
    }
} else {
    echo "Content and title cannot be empty";
}
