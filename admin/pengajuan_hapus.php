<?php
session_start();

/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID pengajuan tidak ditemukan";
    exit;
}

$token = $_SESSION['token'];
$id    = $_GET['id'];

$url = "https://ustiventory.dwirr.com/api/pengajuan/" . urlencode($id) . "/";

/* =========================
   REQUEST DELETE
========================= */
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST  => "DELETE",
    CURLOPT_HTTPHEADER     => [
        "Authorization: Token $token"
    ]
]);

$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

/* =========================
   HASIL
========================= */
if ($http_code == 204) {

    http_response_code(204); // sukses, tidak ada konten
    exit;
} else {
    http_response_code($http_code);
    echo $response;
}

