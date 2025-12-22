<?php
class Database
{
 public $username;
 private $password;
 private $conn;
 private $host = "localhost";
 private $dbname = "oop";
 function __construct($username,$password)
 {
$this->username=$username;
$this->password=$password;
 $this->connect();
 }


 private function connect() {
    try {
        $this->conn = new PDO(
            "mysql:host={$this->host};dbname={$this->dbname}",
            $this->username,
            $this->password
        );
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}
public function getConnection() {
    return $this->conn;
}




}

$db = new Database("root","");
 $connection=$db->getConnection();

