<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$dataJDA = json_decode(file_get_contents("php://input"));

if(
    !empty($dataJDA->id) &&
    !empty($dataJDA->User_Name) &&
    !empty($dataJDA->Last_Name) &&
    !empty($dataJDA->First_Name)
){
    $queryJDA = "UPDATE tbluser SET
                    User_Name=:user_name,
                    Last_Name=:last_name,
                    First_Name=:first_name,
                    Middle_Name=:middle_name,
                    Gender=:gender,
                    Email_Address=:email,
                    User_Type_Id=:user_type_id
                  WHERE id=:id";

    $stmtJDA = $dbJDA->prepare($queryJDA);

    $idJDA          = htmlspecialchars(strip_tags($dataJDA->id));
    $user_nameJDA   = htmlspecialchars(strip_tags($dataJDA->User_Name));
    $last_nameJDA   = htmlspecialchars(strip_tags($dataJDA->Last_Name));
    $first_nameJDA  = htmlspecialchars(strip_tags($dataJDA->First_Name));
    $middle_nameJDA = htmlspecialchars(strip_tags($dataJDA->Middle_Name));
    $genderJDA      = htmlspecialchars(strip_tags($dataJDA->Gender));
    $emailJDA       = htmlspecialchars(strip_tags($dataJDA->Email_Address));
    $user_type_idJDA= htmlspecialchars(strip_tags($dataJDA->User_Type_Id));

    $stmtJDA->bindParam(":id",           $idJDA);
    $stmtJDA->bindParam(":user_name",    $user_nameJDA);
    $stmtJDA->bindParam(":last_name",    $last_nameJDA);
    $stmtJDA->bindParam(":first_name",   $first_nameJDA);
    $stmtJDA->bindParam(":middle_name",  $middle_nameJDA);
    $stmtJDA->bindParam(":gender",       $genderJDA);
    $stmtJDA->bindParam(":email",        $emailJDA);
    $stmtJDA->bindParam(":user_type_id", $user_type_idJDA);

    if($stmtJDA->execute()){
        http_response_code(200);
        echo json_encode(array("message" => "User was updated."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update user."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to update user. Data is incomplete."));
}
?>