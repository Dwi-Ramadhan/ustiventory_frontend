<?php
session_start();

if (isset($_SESSION['token'])) {
    $token = $_SESSION['token'];

    $ch = curl_init("https://ustiventory.dwirr.com/api/auth/logout/");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Token $token"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

session_destroy();
header("Location: login.html");
