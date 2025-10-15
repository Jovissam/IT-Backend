<?php
require("connection.php");

class Note extends connection
{
    function query($stmt)
    {
        $result = $this->getdbconnect()->query($stmt);
        return $result;
    }
    // getting all notes
    public function allnote()
    {
        $stmt = "SELECT * FROM notes";
        return $this->query($stmt);
    }

    // veiwing a note
    public function view($id)
    {
        $stmt = "SELECT * FROM notes where id = $id ";
        return $this->query($stmt);
    }

    // adding a note
    public function add($title, $content)
    {
        $title = mysqli_real_escape_string($this->getdbconnect(), $title);
        $content = mysqli_real_escape_string($this->getdbconnect(), $content);
        $time = date("Y-m-d h:i:s");
        $stmt = "INSERT INTO notes (create_time, title, content)";
        $stmt .= "VALUES ('$time', '$title', '$content')";
        return $this->query($stmt);
    }
    // deleting a note
    public function delete($id) {
        $stmt = "DELETE FROM notes WHERE id =$id";
        return $this->query($stmt);
    }
    // updating a note
    public function update($id, $title, $content){
        $stmt = "UPDATE notes SET title='$title', content='$content' WHERE id=$id";
        return $this->query($stmt);
    }
}
