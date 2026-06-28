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

// get keywords
$keywordsJDA = isset($_GET['keywords']) ? $_GET['keywords'] : die();

// query categories
$stmtJDA = $categoryJDA->searchJDA($keywordsJDA);
$numJDA = $stmtJDA->rowCount();

if($numJDA > 0){
    $categories_arrJDA = array();
    $categories_arrJDA["records"] = array();

    while ($rowJDA = $stmtJDA->fetch(PDO::FETCH_ASSOC)){
        extract($rowJDA);
        $category_itemJDA = array(
            "id"          => $id,
            "name"        => $name,
            "description" => $description,
            "created"     => $created
        );
        array_push($categories_arrJDA["records"], $category_itemJDA);
    }

    http_response_code(200);
    echo json_encode($categories_arrJDA);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No categories found."));
}
?>