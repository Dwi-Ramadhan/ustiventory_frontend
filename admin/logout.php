<?php
include "../config.php";

session_start();

if (isset($_SESSION[$API_KEY])) {
    $api_key = $_SESSION[$API_KEY];

    $ch = curl_init($BASE_API_URL . "auth/logout/");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Token $api_key"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error = "Gagal menghubungi server API: " . curl_error($ch);
    } else {
        if ($status_code == 200) {
            session_destroy();
            header("Location: /login.php");
            exit;
        } else {
            $error = "Gagal logout (Status: $status_code) = $response";
        }
    }
    $ch = null;
    echo $error;
} else {
    session_destroy();
    header("Location: /login.php");
}
