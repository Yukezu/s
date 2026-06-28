<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once '../config/database.php';
include_once '../objects/category-JDA.php';

// instantiate database and category object
$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$categoryJDA = new CategoryJDA($dbJDA);

// set ID property of record to read
$categoryJDA->idJDA = isset($_GET['id']) ? $_GET['id'] : die();

// read the details of category
$categoryJDA->readOneJDA();

if($categoryJDA->nameJDA != null){
    $category_arrJDA = array(
        "id"          => $categoryJDA->idJDA,
        "name"        => $categoryJDA->nameJDA,
        "description" => $categoryJDA->descriptionJDA,
        "created"     => $categoryJDA->createdJDA
    );

    http_response_code(200);
    echo json_encode($category_arrJDA);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Category does not exist."));
}
?>