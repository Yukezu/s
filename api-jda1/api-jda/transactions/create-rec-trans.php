<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../objects/transaction.php';

$database = new Database();
$db = $database->getConnection();

$transaction = new Transaction($db);

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->Transaction_No) &&
    !empty($data->Customer_No) &&
    !empty($data->Product_ID) &&
    !empty($data->Quantity) &&
    !empty($data->Total_Amount)
){
    $transaction->Transaction_No = $data->Transaction_No;
    $transaction->Customer_No    = $data->Customer_No;
    $transaction->Product_ID     = $data->Product_ID;
    $transaction->Quantity       = $data->Quantity;
    $transaction->Total_Amount   = $data->Total_Amount;

    if($transaction->create()){
        http_response_code(201);
        echo json_encode(array("message" => "Transaction was created."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create Transaction."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create Transaction. Data is incomplete."));
}
?>