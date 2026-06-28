<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../objects/transaction.php';

$database = new Database();
$db = $database->getConnection();

$transaction = new Transaction($db);

$keywords = isset($_GET["s"]) ? $_GET["s"] : "";

$stmt = $transaction->search($keywords);
$num = $stmt->rowCount();

if($num > 0){
    $transaction_arr = array();
    $transaction_arr["records"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);

        $transaction_item = array(
            "Transaction_ID"  => $Transaction_ID,
            "Transaction_No"  => $Transaction_No,
            "Customer_No"     => $Customer_No,
            "Last_Name"       => $Last_Name,
            "First_Name"      => $First_Name,
            "Middle_Name"     => $Middle_Name,
            "Product_Name"    => $Product_Name,
            "Product_Price"   => $Product_Price,
            "Quantity"        => $Quantity,
            "Total_Amount"    => $Total_Amount
        );

        array_push($transaction_arr["records"], $transaction_item);
    }

    http_response_code(200);
    echo json_encode($transaction_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No Transactions found."));
}
?>