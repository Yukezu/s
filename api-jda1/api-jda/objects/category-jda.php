<?php
class CategoryJDA{
    // database connection and table name
    private $conn;

    // object properties
    public $idJDA;
    public $nameJDA;
    public $descriptionJDA;
    public $createdJDA;

    // constructor with $db as database connection
    public function __construct($db){
        $this->conn = $db;
    }

    // read all categories
    function readAllJDA(){
        $query = "SELECT id, name, description, created
                  FROM categories
                  ORDER BY created DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // read one category
    function readOneJDA(){
        $query = "SELECT id, name, description, created
                  FROM categories
                  WHERE id = ?
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->idJDA);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->nameJDA        = $row['name'];
        $this->descriptionJDA = $row['description'];
        $this->createdJDA     = $row['created'];
    }

    // create category
    function createJDA(){
        $query = "INSERT INTO categories
                  SET name=:name, description=:description, created=:created";

        $stmt = $this->conn->prepare($query);

        $this->nameJDA        = htmlspecialchars(strip_tags($this->nameJDA));
        $this->descriptionJDA = htmlspecialchars(strip_tags($this->descriptionJDA));
        $this->createdJDA     = htmlspecialchars(strip_tags($this->createdJDA));

        $stmt->bindParam(":name", $this->nameJDA);
        $stmt->bindParam(":description", $this->descriptionJDA);
        $stmt->bindParam(":created", $this->createdJDA);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // update category
    function updateJDA(){
        $query = "UPDATE categories
                  SET name=:name, description=:description
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->nameJDA        = htmlspecialchars(strip_tags($this->nameJDA));
        $this->descriptionJDA = htmlspecialchars(strip_tags($this->descriptionJDA));
        $this->idJDA          = htmlspecialchars(strip_tags($this->idJDA));

        $stmt->bindParam(":name", $this->nameJDA);
        $stmt->bindParam(":description", $this->descriptionJDA);
        $stmt->bindParam(":id", $this->idJDA);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // delete category
    function deleteJDA(){
        $query = "DELETE FROM categories WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->idJDA);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // read paging
    function readPagingJDA($from_recordJDA, $records_per_pageJDA){
        $query = "SELECT id, name, description, created
                  FROM categories
                  ORDER BY created DESC
                  LIMIT ?, ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $from_recordJDA, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_pageJDA, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // count all
    function countJDA(){
        $query = "SELECT COUNT(*) as total_rowsJDA FROM categories";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_rowsJDA'];
    }

    // search
    function searchJDA($keywordsJDA){
        $query = "SELECT id, name, description, created
                  FROM categories
                  WHERE name LIKE ? OR description LIKE ?
                  ORDER BY created DESC";

        $stmt = $this->conn->prepare($query);
        $keywordsJDA = "%{$keywordsJDA}%";
        $stmt->bindParam(1, $keywordsJDA);
        $stmt->bindParam(2, $keywordsJDA);
        $stmt->execute();

        return $stmt;
    }
}
?>