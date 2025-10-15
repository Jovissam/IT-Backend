<?php
require("Connection.php");
class Note extends Connection
{
    private function result($stmt)
    {
        $result = $this->getConnection()->query($stmt);
        return $result;
    }
    // This will get us all notes
    public function all()
    {
        $stmt = "SELECT * FROM notes";
        return $this->result($stmt);
    }
    // This will get us one note
    public function get($id)
    {
        $stmt = "SELECT * FROM notes WHERE id = $id";
        return $this->result($stmt);
    }
    // This will save a note for us
    public function save($title, $content)
    {
        $title = mysqli_real_escape_string($this->getConnection(), $title);
        $content = mysqli_real_escape_string($this->getConnection(), $content);
        $time = date('Y-m-d h:i:s');
        $stmt = "INSERT INTO notes (title, content, create_time)";
        $stmt .= "VALUES ('$title', '$content', '$time')";
        return $this->result($stmt);
    }
}
