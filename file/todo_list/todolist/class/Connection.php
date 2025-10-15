<?php

class Connection
{
    private $host = 'localhost';
    private $user = 'root';
    private $password = '12345';
    private $db = 'todolist';

    private $connection;

    public function __construct()
    {
        $this->connect();
    }
    private function connect()
    {
        $con = new mysqli($this->host, $this->user, $this->password, $this->db);
        if ($con->connect_error) {
            die("Unable to connect");
        } else {
            // echo "Connect successfully";
            $this->connection = $con;
        }
    }

    protected function getConnection()
    {
        return $this->connection;
    }
}
