<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$queryJDA = "SELECT id, Name, Description FROM tblusertype ORDER BY id ASC";
$stmtJDA = $dbJDA->prepare($queryJDA);
$stmtJDA->execute();
$numJDA = $stmtJDA->rowCount();

if($numJDA > 0){
    $arrJDA = array();
    $arrJDA["records"] = array();
    while ($rowJDA = $stmtJDA->fetch(PDO::FETCH_ASSOC)){
        array_push($arrJDA["records"], $rowJDA);
    }
    http_response_code(200);
    echo json_encode($arrJDA);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No user types found."));
}
?>