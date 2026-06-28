<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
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
    !empty($dataJDA->name) &&
    !empty($dataJDA->description)
){
    // set category property values
    $categoryJDA->nameJDA        = $dataJDA->name;
    $categoryJDA->descriptionJDA = $dataJDA->description;
    $categoryJDA->createdJDA     = date('Y-m-d H:i:s');

    // create the category
    if($categoryJDA->createJDA()){
        http_response_code(201);
        echo json_encode(array("message" => "Category was created."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create category."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create category. Data is incomplete."));
}
?>