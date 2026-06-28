<?php
// API Health Check - JDA
header("Content-Type: text/html; charset=UTF-8");

$base_url = "http://localhost/module5-files/api-jda/";

$endpoints = array(
    // Products
    array("name" => "Read All Products",    "url" => $base_url . "products/read-all-prod.php",                "method" => "GET"),
    array("name" => "Read One Product",     "url" => $base_url . "products/read-one-prod.php?id=1",           "method" => "GET"),

    // Categories
    array("name" => "Read All Categories",  "url" => $base_url . "categories/read-all-cat-jda.php",           "method" => "GET"),
    array("name" => "Read One Category",    "url" => $base_url . "categories/read-one-cat-jda.php?id=1",       "method" => "GET"),
    array("name" => "Search Categories",    "url" => $base_url . "categories/search-rec-cat-jda.php?keywords=fash", "method" => "GET"),

    // Customers
    array("name" => "Read One Customer",    "url" => $base_url . "customers/read-one-cust.php?id=001",        "method" => "GET"),

    // Users
    array("name" => "Read All Users",       "url" => $base_url . "users/read-all-user-jda.php",               "method" => "GET"),

    // User Types
    array("name" => "Read All User Types",  "url" => $base_url . "user-type/read-all-usertype-jda.php",       "method" => "GET"),

    // Transactions
    array("name" => "Read All Transactions","url" => $base_url . "transactions/read-all-trans.php",            "method" => "GET"),
    array("name" => "Read Paging Trans",    "url" => $base_url . "transactions/read-paging-trans.php?page=1&records_per_page=5", "method" => "GET"),
);

echo "<!DOCTYPE html><html><head><title>JDA API Health Check</title>";
echo "<style>
    body{font-family:Arial;padding:20px;background:#f5f5f5;}
    h1{color:#1e3c72;}
    table{border-collapse:collapse;width:100%;background:white;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
    th{background:#1e3c72;color:white;padding:12px;text-align:left;}
    td{padding:10px;border-bottom:1px solid #ddd;}
    .ok{color:green;font-weight:bold;}
    .fail{color:red;font-weight:bold;}
    .info{background:#fffacd;}
</style></head><body>";

echo "<h1>🩺 JDA API Health Check</h1>";
echo "<p class='info'>Base URL: <strong>" . $base_url . "</strong></p>";
echo "<table>";
echo "<tr><th>#</th><th>Endpoint</th><th>Status</th><th>HTTP Code</th><th>Response Length</th></tr>";

$pass = 0;
$fail = 0;
$i = 1;

foreach($endpoints as $ep){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $ep['url']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    $status_class = ($http_code == 200) ? "ok" : "fail";
    $status_text = ($http_code == 200) ? "✅ OK" : "❌ FAIL";

    if($http_code == 200) $pass++;
    else $fail++;

    echo "<tr>";
    echo "<td>" . $i++ . "</td>";
    echo "<td>" . $ep['name'] . "<br><small>" . str_replace($base_url, "", $ep['url']) . "</small></td>";
    echo "<td class='" . $status_class . "'>" . $status_text . "</td>";
    echo "<td>" . $http_code . "</td>";
    echo "<td>" . strlen($response) . " bytes</td>";
    echo "</tr>";
}

echo "</table>";
echo "<h2>📊 Summary</h2>";
echo "<p><strong class='ok'>Passed:</strong> " . $pass . " / " . count($endpoints) . "</p>";
echo "<p><strong class='fail'>Failed:</strong> " . $fail . " / " . count($endpoints) . "</p>";

if($fail == 0){
    echo "<p style='color:green;font-size:20px;'><strong>🎉 ALL APIS ARE WORKING!</strong></p>";
} else {
    echo "<p style='color:red;'><strong>⚠️ Some APIs failed. Check:</strong></p>";
    echo "<ul>";
    echo "<li>Are file names matching exactly (case-sensitive)?</li>";
    echo "<li>Is MySQL running?</li>";
    echo "<li>Does the database exist?</li>";
    echo "<li>Are database credentials correct in config/database.php?</li>";
    echo "</ul>";
}

echo "</body></html>";
?>