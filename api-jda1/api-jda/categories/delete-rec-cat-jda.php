<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// include database and object files
include_once '../config/database.php';
include_once '../objects/category-JDA.php';

// instantiate database and category object
$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$categoryJDA = new CategoryJDA($dbJDA);

// get posted data
$dataJDA = json_decode(file_get_contents("php://input"));

// set ID property of record to delete
$categoryJDA->idJDA = $dataJDA->id;

// delete the category
if($categoryJDA->deleteJDA()){
    http_response_code(200);
    echo json_encode(array("message" => "Category was deleted."));
} else {
    http_response_code(503);
    echo json_encode(array("message" => "Unable to delete category."));
}
?>