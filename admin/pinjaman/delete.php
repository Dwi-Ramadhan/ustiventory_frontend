<?php
include "../../config.php";

$id = $_GET['id'];
$return_to = $_GET['return-to'];
$error = "";

if (!empty($id)) {
    session_start();
    $api_key = $_SESSION[$API_KEY];

    $url = $BASE_API_URL . "pinjaman/" . $id . "/";
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Token ' . $api_key
    ]);

    $response = curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error = "Gagal menghubungi server API: " . curl_error($ch);
    } else {
        if ($status_code == 204) {
            header("Location: " . $return_to);
            exit;
        } else {
            $error = "Gagal menghapus data pinjaman (Status: $status_code) = $response";
        }
    }
    $ch = null;
} else {
    $error = "Perlu parameter wajib";
}
echo $error;
