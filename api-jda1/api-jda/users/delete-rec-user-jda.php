<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$dataJDA = json_decode(file_get_contents("php://input"));

$queryJDA = "DELETE FROM tbluser WHERE id = ?";
$stmtJDA = $dbJDA->prepare($queryJDA);
$stmtJDA->bindParam(1, $dataJDA->id);

if($stmtJDA->execute()){
    http_response_code(200);
    echo json_encode(array("message" => "User was deleted."));
} else {
    http_response_code(503);
    echo json_encode(array("message" => "Unable to delete user."));
}
?>