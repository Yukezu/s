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

$query = "DELETE FROM tbltransaction WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $data->id);

if($stmt->execute()){
    http_response_code(200);
    echo json_encode(array("message" => "Transaction was deleted."));
} else {
    http_response_code(503);
    echo json_encode(array("message" => "Unable to delete transaction."));
}
?>