<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../objects/transaction.php';

$database = new Database();
$db = $database->getConnection();

$transaction = new Transaction($db);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = isset($_GET['records_per_page']) ? (int)$_GET['records_per_page'] : 5;
$from_record_num = ($records_per_page * $page) - $records_per_page;

$stmt = $transaction->readPaging($from_record_num, $records_per_page);
$num = $stmt->rowCount();

if($num > 0){
    $transaction_arr = array();
    $transaction_arr["records"] = array();
    $transaction_arr["paging"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);

        $transaction_item = array(
            "Transaction_ID"  => $Transaction_ID,
            "Transaction_No"  => $Transaction_No,
            "Customer_No"     => $Customer_No,
            "Last_Name"       => $Last_Name,
            "First_Name"      => $First_Name,
            "Middle_Name"     => $Middle_Name,
            "Product_Name"    => $Product_Name,
            "Product_Price"   => $Product_Price,
            "Quantity"        => $Quantity,
            "Total_Amount"    => $Total_Amount
        );

        array_push($transaction_arr["records"], $transaction_item);
    }

    $total_rows = $transaction->count();
    $total_pages = ceil($total_rows / $records_per_page);

    $transaction_arr["paging"] = array(
        "first"            => "http://localhost/module5-files/api-JDA/transactions/read-paging-trans.php?page=1&records_per_page=" . $records_per_page,
        "previous"         => "http://localhost/module5-files/api-JDA/transactions/read-paging-trans.php?page=" . max(1, $page - 1) . "&records_per_page=" . $records_per_page,
        "next"             => "http://localhost/module5-files/api-JDA/transactions/read-paging-trans.php?page=" . min($total_pages, $page + 1) . "&records_per_page=" . $records_per_page,
        "last"             => "http://localhost/module5-files/api-JDA/transactions/read-paging-trans.php?page=" . $total_pages . "&records_per_page=" . $records_per_page,
        "current_page"     => $page,
        "records_per_page" => $records_per_page,
        "total_records"    => $total_rows,
        "total_pages"      => $total_pages
    );

    http_response_code(200);
    echo json_encode($transaction_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No Transactions found."));
}
?>