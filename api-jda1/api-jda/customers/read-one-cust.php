<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header('Content-Type: application/json');

include_once '../config/database.php';
include_once '../objects/customer.php';

$database = new Database();
$db = $database->getConnection();

$customer = new Customer($db);

$customer->Customer_No = isset($_GET['id']) ? $_GET['id'] : die();

$customer->readOne();

if($customer->Customer_No != null){
    $customer_arr = array(
        "Customer_No"  => $customer->Customer_No,
        "Last_Name"    => $customer->Last_Name,
        "First_Name"   => $customer->First_Name,
        "Middle_Name"  => $customer->Middle_Name
    );

    http_response_code(200);
    echo json_encode($customer_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Customer does not exist."));
}
?>