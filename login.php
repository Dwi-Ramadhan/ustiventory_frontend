<?php
session_start();
$_SESSION['token'] = $token_dari_api;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.html");
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

$url = "https://ustiventory.dwirr.com/api/auth/login/";

$data = json_encode([
    "username" => $username,
    "password" => $password
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => $data
]);

$response = curl_exec($ch);

if ($response === false) {
    die("cURL Error: " . curl_error($ch));
}

curl_close($ch);

$result = json_decode($response, true);

if (isset($result['key'])) {
    $_SESSION['token'] = $result['key'];
    $_SESSION['login'] = true; // 🔐 FLAG LOGIN
    header("Location: admin/dashboard.php");
    exit;
}

header("Location: login.html?error=1");
exit;


