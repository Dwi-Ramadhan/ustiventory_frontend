<?php
session_start();

if (!isset($_SESSION['token'])) {
    http_response_code(401);
    echo "UNAUTHORIZED";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['kode'])) {
    http_response_code(400);
    echo "INVALID";
    exit;
}

$token = $_SESSION['token'];
$kode = trim($_POST['kode']);

$ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "DELETE",
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http === 204) {
    echo "OK";
} else {
    http_response_code(500);
    echo "FAILED";
}
