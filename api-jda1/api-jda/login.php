<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'config/database.php';
include_once 'objects/user.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->User_Name) &&
    !empty($data->Password)
){
    $user->User_Name = $data->User_Name;
    $user->Password = $data->Password;

    if($user->userExist()){
        http_response_code(201);
        echo json_encode(array(
            "message"    => "Log-In Successful",
            "User_Name"  => $user->User_Name,
            "First_Name" => $user->First_Name,
            "Last_Name"  => $user->Last_Name
        ));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Log-In Failed!"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to log-in. Data is incomplete."));
}
?>