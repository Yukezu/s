<?php
class Database{

    // specify your own database credentials
    // LOCALHOST (PC/Laptop) — uncomment these for local testing
    // private $host = "127.0.0.1";
    // private $db_name = "api_db_jda";
    // private $username = "root";
    // private $password = "";

    // SMARTERASP CLOUD (deployment)
    // jerome123-001-site1.btempurl.com
    private $host     = "mysql1002.site4now.net";
    private $db_name  = "db_acb3a1_dbjda";
    private $username = "acb3a1_dbjda";
    private $password = "jerome072905";

    public $conn;

    public function getConnection(){
        $this->conn = null;

        try{
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        }catch(PDOException $exception){
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
