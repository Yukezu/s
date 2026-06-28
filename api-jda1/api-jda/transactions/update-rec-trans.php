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
    !empty($data->Transaction_ID) &&
    !empty($data->Transaction_No) &&
    !empty($data->Customer_No) &&
    !empty($data->Product_ID) &&
    !empty($data->Quantity) &&
    !empty($data->Total_Amount)
){
    $query = "UPDATE tbltransaction SET
                Transaction_No=:transNo,
                Customer_No=:custNo,
                Product_ID=:prodID,
                Quantity=:qty,
                Total_Amount=:totAmount
              WHERE id=:id";

    $stmt = $db->prepare($query);

    $id          = htmlspecialchars(strip_tags($data->Transaction_ID));
    $transNo     = htmlspecialchars(strip_tags($data->Transaction_No));
    $custNo      = htmlspecialchars(strip_tags($data->Customer_No));
    $prodID      = htmlspecialchars(strip_tags($data->Product_ID));
    $qty         = htmlspecialchars(strip_tags($data->Quantity));
    $totAmount   = htmlspecialchars(strip_tags($data->Total_Amount));

    $stmt->bindParam(":id",        $id);
    $stmt->bindParam(":transNo",   $transNo);
    $stmt->bindParam(":custNo",    $custNo);
    $stmt->bindParam(":prodID",    $prodID);
    $stmt->bindParam(":qty",       $qty);
    $stmt->bindParam(":totAmount", $totAmount);

    if($stmt->execute()){
        http_response_code(200);
        echo json_encode(array("message" => "Transaction was updated."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update transaction."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to update transaction. Data is incomplete."));
}
?>