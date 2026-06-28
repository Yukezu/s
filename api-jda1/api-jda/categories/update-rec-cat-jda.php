<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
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

// make sure data is not empty
if(
    !empty($dataJDA->id) &&
    !empty($dataJDA->name) &&
    !empty($dataJDA->description)
){
    // set category property values
    $categoryJDA->idJDA          = $dataJDA->id;
    $categoryJDA->nameJDA        = $dataJDA->name;
    $categoryJDA->descriptionJDA = $dataJDA->description;

    // update the category
    if($categoryJDA->updateJDA()){
        http_response_code(200);
        echo json_encode(array("message" => "Category was updated."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update category."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to update category. Data is incomplete."));
}
?>