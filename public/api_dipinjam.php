<?php
header('Content-Type: application/json');

/* TOKEN ADMIN — PAKAI TOKEN YANG SAMA DENGAN DASHBOARD */
$token = 'ISI_TOKEN_ADMIN_VALID_DI_SINI';

$ch = curl_init("https://ustiventory.dwirr.com/api/pengajuan/?status=disetujui");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$response = curl_exec($ch);
$http     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http !== 200) {
    echo json_encode([
        'results' => [],
        'error'   => 'Gagal ambil data pengajuan'
    ]);
    exit;
}

echo $response;
