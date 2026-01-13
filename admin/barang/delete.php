<?php
include "../../config.php";

$kode = $_GET['kode'];
$error = "";

if (!empty($kode)) {
    session_start();
    $api_key = $_SESSION[$API_KEY];

    $url = $BASE_API_URL . "barang/" . $kode . "/";
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE"); // Menentukan metode HTTP DELETE
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Token ' . $api_key
    ]);

    // Eksekusi dan ambil status code
    $response = curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error = "Gagal menghubungi server API: " . curl_error($ch);
    } else {
        if ($status_code == 204) {
            header("Location: main.php");
            exit;
        } else {
            $error = "Gagal menghapus barang (Status: $status_code) = $response";
        }
    }
    $ch = null;
} else {
    $error = "Perlu parameter wajib";
}
echo $error;
