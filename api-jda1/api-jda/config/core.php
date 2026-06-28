<?php
// show error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);
 
// home page url
// SMARTERASP CLOUD (deployment) — jerome123-001-site1.btempurl.com
$home_url = "http://jerome123-001-site1.btempurl.com/";

// LOCALHOST (PC/Laptop)
 $home_url="http://localhost/module5-files/api-jda/";
 
// page is the current page, if there's nothing set, default is page 1
$page = isset($_GET['page']) ? $_GET['page'] : 1;
 
// set number of records per page
$records_per_page = 5;
 
// calculate for the query LIMIT clause
$from_record_num = ($records_per_page * $page) - $records_per_page;
?>