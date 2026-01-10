<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$barang = @file_get_contents("https://ustiventory.dwirr.com/api/barang/");
$pengajuan = @file_get_contents("http://localhost/ustiventory/public/api_pengajuan_disetujui.php");

echo json_encode([
  "barang" => json_decode($barang, true),
  "pengajuan" => json_decode($pengajuan, true)
]);
