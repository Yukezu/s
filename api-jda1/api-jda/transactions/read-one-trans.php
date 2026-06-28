<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../objects/transaction.php';

$database = new Database();
$db = $database->getConnection();

$transaction = new Transaction($db);

$transaction->Transaction_ID = isset($_GET['id']) ? $_GET['id'] : die();

$stmt = $transaction->readall();
$num = $stmt->rowCount();

if($num > 0){
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        if($row['Transaction_ID'] == $transaction->Transaction_ID){
            $transaction_arr = array(
                "Transaction_ID"  => $row['Transaction_ID'],
                "Transaction_No"  => $row['Transaction_No'],
                "Customer_No"     => $row['Customer_No'],
                "Last_Name"       => $row['Last_Name'],
                "First_Name"      => $row['First_Name'],
                "Middle_Name"     => $row['Middle_Name'],
                "Product_ID"      => $row['Product_ID'],
                "Product_Name"    => $row['Product_Name'],
                "Product_Price"   => $row['Product_Price'],
                "Quantity"        => $row['Quantity'],
                "Total_Amount"    => $row['Total_Amount']
            );
            http_response_code(200);
            echo json_encode($transaction_arr);
            exit;
        }
    }
    http_response_code(404);
    echo json_encode(array("message" => "Transaction does not exist."));
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No transactions found."));
}
?>