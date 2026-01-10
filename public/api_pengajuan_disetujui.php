<?php

$token = "1785511cabfbdaf8e283d2b05c9896282a187367";

$ch = curl_init("https://ustiventory.dwirr.com/api/pengajuan/?status=disetujui");

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token",
        "Accept: application/json"
    ]
]);

$result = curl_exec($ch);

header('Content-Type: application/json');

echo $result;
