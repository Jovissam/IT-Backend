<?php
class connection
{

    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "todolist";

    private $connection;

    public function __construct()
    {
        $this->connect();
    }

    private function connect()
    {
        $conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        if ($conn->connect_error) {
            die("unable to connect");
        } else {
            // echo "all good";
            $this->connection = $conn;
        }
    }

    protected function getdbconnect()
    {
        return $this->connection;
    }
}
