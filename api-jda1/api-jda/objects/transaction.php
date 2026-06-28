<?php
class Transaction{
    private $conn;

    public $Transaction_ID;
    public $Transaction_No;
    public $Customer_No;
    public $Last_Name;
    public $First_Name;
    public $Middle_Name;
    public $Product_ID;
    public $Product_Name;
    public $Product_Price;
    public $Quantity;
    public $Total_Amount;

    public function __construct($db){
        $this->conn = $db;
    }

    // create transaction
    function create(){
        $query = "INSERT INTO tbltransaction
                  SET Transaction_No=:transNo,
                      Customer_No=:custNo,
                      Product_ID=:prodID,
                      Quantity=:qty,
                      Total_Amount=:totAmount";

        $stmt = $this->conn->prepare($query);

        $this->Transaction_No = htmlspecialchars(strip_tags($this->Transaction_No));
        $this->Customer_No    = htmlspecialchars(strip_tags($this->Customer_No));
        $this->Product_ID     = htmlspecialchars(strip_tags($this->Product_ID));
        $this->Quantity       = htmlspecialchars(strip_tags($this->Quantity));
        $this->Total_Amount   = htmlspecialchars(strip_tags($this->Total_Amount));

        $stmt->bindParam(":transNo",   $this->Transaction_No);
        $stmt->bindParam(":custNo",    $this->Customer_No);
        $stmt->bindParam(":prodID",    $this->Product_ID);
        $stmt->bindParam(":qty",       $this->Quantity);
        $stmt->bindParam(":totAmount", $this->Total_Amount);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // read all transactions
    function readall(){
        $query = "SELECT
                    t.id as Transaction_ID,
                    t.Product_ID,
                    Transaction_No,
                    c.Customer_No,
                    Last_Name,
                    First_Name,
                    Middle_Name,
                    p.name as Product_Name,
                    p.price as Product_Price,
                    Quantity,
                    Total_Amount
                  FROM
                    tbltransaction t
                  LEFT JOIN
                    tblcustomer c ON t.Customer_No = c.Customer_No
                  LEFT JOIN
                    products p ON t.Product_ID = p.id";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // read paging
    public function readPaging($from_record_num, $records_per_page){
        $query = "SELECT
                    t.id as Transaction_ID,
                    t.Product_ID,
                    Transaction_No,
                    c.Customer_No,
                    Last_Name,
                    First_Name,
                    Middle_Name,
                    p.name as Product_Name,
                    p.price as Product_Price,
                    Quantity,
                    Total_Amount
                  FROM
                    tbltransaction t
                  LEFT JOIN
                    tblcustomer c ON t.Customer_No = c.Customer_No
                  LEFT JOIN
                    products p ON t.Product_ID = p.id
                  ORDER BY t.id ASC
                  LIMIT ?, ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // count
    public function count(){
        $query = "SELECT COUNT(*) as total_rows FROM tbltransaction";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_rows'];
    }

    // search
    function search($keywords){
        $query = "SELECT
                    t.id as Transaction_ID,
                    t.Product_ID,
                    Transaction_No,
                    c.Customer_No,
                    Last_Name,
                    First_Name,
                    Middle_Name,
                    p.name as Product_Name,
                    p.price as Product_Price,
                    Quantity,
                    Total_Amount
                  FROM
                    tbltransaction t
                  LEFT JOIN
                    tblcustomer c ON t.Customer_No = c.Customer_No
                  LEFT JOIN
                    products p ON t.Product_ID = p.id
                  WHERE
                    Last_Name LIKE ? OR p.name LIKE ? OR Transaction_No LIKE ?
                  ORDER BY
                    t.id DESC";

        $stmt = $this->conn->prepare($query);

        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);

        $stmt->execute();
        return $stmt;
    }
}
?>