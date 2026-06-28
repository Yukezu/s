<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$databaseJDA = new Database();
$dbJDA = $databaseJDA->getConnection();

$pageJDA = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_pageJDA = isset($_GET['records_per_page']) ? (int)$_GET['records_per_page'] : 5;
$from_recordJDA = ($records_per_pageJDA * $pageJDA) - $records_per_pageJDA;

$queryJDA = "SELECT u.id, u.User_Name, u.Last_Name, u.First_Name, u.Middle_Name, u.Gender,
                    u.Email_Address, u.User_Type_Id, ut.Name as User_Type_Name
             FROM tbluser u
             LEFT JOIN tblusertype ut ON u.User_Type_Id = ut.id
             ORDER BY u.id ASC LIMIT ?, ?";

$stmtJDA = $dbJDA->prepare($queryJDA);
$stmtJDA->bindParam(1, $from_recordJDA, PDO::PARAM_INT);
$stmtJDA->bindParam(2, $records_per_pageJDA, PDO::PARAM_INT);
$stmtJDA->execute();
$numJDA = $stmtJDA->rowCount();

if($numJDA > 0){
    $users_arrJDA = array();
    $users_arrJDA["records"] = array();
    $users_arrJDA["paging"] = array();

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

    $total_rowsJDA = $numJDA;
    $total_pagesJDA = ceil($total_rowsJDA / $records_per_pageJDA);

    $users_arrJDA["paging"] = array(
        "first"            => "http://jerome123-001-site1.btempurl.com/users/read-paging-user-jda.php?page=1&records_per_page=" . $records_per_pageJDA,
        "previous"         => "http://jerome123-001-site1.btempurl.com/users/read-paging-user-jda.php?page=" . max(1, $pageJDA - 1) . "&records_per_page=" . $records_per_pageJDA,
        "next"             => "http://jerome123-001-site1.btempurl.com/users/read-paging-user-jda.php?page=" . min($total_pagesJDA, $pageJDA + 1) . "&records_per_page=" . $records_per_pageJDA,
        "last"             => "http://jerome123-001-site1.btempurl.com/users/read-paging-user-jda.php?page=" . $total_pagesJDA . "&records_per_page=" . $records_per_pageJDA,
        "current_page"     => $pageJDA,
        "records_per_page" => $records_per_pageJDA,
        "total_records"    => $total_rowsJDA,
        "total_pages"      => $total_pagesJDA
    );

    http_response_code(200);
    echo json_encode($users_arrJDA);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No users found."));
}
?>