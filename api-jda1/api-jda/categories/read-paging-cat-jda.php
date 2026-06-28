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

// read paging will be here
// query categories
$stmtJDA = $categoryJDA->readAllJDA();
$numJDA = $stmtJDA->rowCount();

// paging variables
$pageJDA = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_pageJDA = isset($_GET['records_per_page']) ? (int)$_GET['records_per_page'] : 5;

$from_recordJDA = ($records_per_pageJDA * $pageJDA) - $records_per_pageJDA;

// read categories with paging
$stmtJDA = $categoryJDA->readPagingJDA($from_recordJDA, $records_per_pageJDA);
$numJDA = $stmtJDA->rowCount();

$categories_arrJDA = array();
$categories_arrJDA["records"] = array();
$categories_arrJDA["paging"] = array();

if($numJDA > 0){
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

    $total_rowsJDA = $categoryJDA->countJDA();
    $page_urlJDA = "http://localhost/module5-files/api-JDA/categories/read-paging-cat-JDA.php?";
    $pagingJDA = array(
        "first"         => $page_urlJDA . "page=1&records_per_page=" . $records_per_pageJDA,
        "last"          => $page_urlJDA . "page=" . ceil($total_rowsJDA / $records_per_pageJDA) . "&records_per_page=" . $records_per_pageJDA,
        "previous"      => $page_urlJDA . "page=" . max(1, $pageJDA - 1) . "&records_per_page=" . $records_per_pageJDA,
        "next"          => $page_urlJDA . "page=" . min(ceil($total_rowsJDA / $records_per_pageJDA), $pageJDA + 1) . "&records_per_page=" . $records_per_pageJDA,
        "current_page"  => $pageJDA,
        "records_per_page" => $records_per_pageJDA,
        "total_records" => $total_rowsJDA,
        "total_pages"   => ceil($total_rowsJDA / $records_per_pageJDA)
    );
    $categories_arrJDA["paging"] = $pagingJDA;

    http_response_code(200);
    echo json_encode($categories_arrJDA);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No categories found."));
}
?>