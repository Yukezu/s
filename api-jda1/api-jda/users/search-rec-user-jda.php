<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$keywordsJDA = isset($_GET["s"]) ? $_GET["s"] : "";

$queryJDA = "SELECT u.id, u.User_Name, u.Last_Name, u.First_Name, u.Middle_Name, u.Gender,
                    u.Email_Address, u.User_Type_Id, ut.Name as User_Type_Name
             FROM tbluser u
             LEFT JOIN tblusertype ut ON u.User_Type_Id = ut.id
             WHERE u.User_Name LIKE ? OR u.Last_Name LIKE ? OR u.First_Name LIKE ? OR u.Email_Address LIKE ?
             ORDER BY u.id DESC";

$stmtJDA = $dbJDA->prepare($queryJDA);
$searchJDA = "%{$keywordsJDA}%";
$stmtJDA->bindParam(1, $searchJDA);
$stmtJDA->bindParam(2, $searchJDA);
$stmtJDA->bindParam(3, $searchJDA);
$stmtJDA->bindParam(4, $searchJDA);
$stmtJDA->execute();
$numJDA = $stmtJDA->rowCount();

if($numJDA > 0){
    $users_arrJDA = array();
    $users_arrJDA["records"] = array();

    while ($rowJDA = $stmtJDA->fetch(PDO::FETCH_ASSOC)){
        $user_itemJDA = array(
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
        array_push($users_arrJDA["records"], $user_itemJDA);
    }

    http_response_code(200);
    echo json_encode($users_arrJDA);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No users found."));
}
?>