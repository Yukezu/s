<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$user_idJDA = isset($_GET['id']) ? $_GET['id'] : die();

$queryJDA = "SELECT u.id, u.User_Name, u.Last_Name, u.First_Name, u.Middle_Name, u.Gender,
                    u.Email_Address, u.User_Type_Id, ut.Name as User_Type_Name
             FROM tbluser u
             LEFT JOIN tblusertype ut ON u.User_Type_Id = ut.id
             WHERE u.id = ?
             LIMIT 0,1";

$stmtJDA = $dbJDA->prepare($queryJDA);
$stmtJDA->bindParam(1, $user_idJDA);
$stmtJDA->execute();

$rowJDA = $stmtJDA->fetch(PDO::FETCH_ASSOC);

if($rowJDA){
    $user_arrJDA = array(
        "id"             => $rowJDA['id'],
        "User_Name"      => $rowJDA['User_Name'],
        "Last_Name"      => $rowJDA['Last_Name'],
        "First_Name"     => $rowJDA['First_Name'],
        "Middle_Name"    => $rowJDA['Middle_Name'],
        "Gender"         => $rowJDA['Gender'],
        "Email_Address"  => $rowJDA['Email_Address'],
        "User_Type_Id"   => $rowJDA['User_Type_Id'],
        "User_Type_Name" => $rowJDA['User_Type_Name']
    );

    http_response_code(200);
    echo json_encode($user_arrJDA);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "User does not exist."));
}
?>