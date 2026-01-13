<?php
include "config.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];
    $status = $_POST['status'];
    $mulai = $_POST['mulai'];
    $selesai = $_POST['selesai'];
    $keperluan = isset($_POST['keperluan']) ? $_POST['keperluan'] : "";

    $barang_diajukan = array();
    $total_item = $_POST['total-item'];
    for ($i = 0; $i < $total_item; $i++) {
        array_push($barang_diajukan, [
            "barang" => $_POST["kode-item-" . $i],
            "jumlah_pinjam" => $_POST["qty-item-" . $i]
        ]);
    }

    $data = [
        "nama_peminjam" => $nama,
        "email_peminjam" => $email,
        "no_hp_peminjam" => $hp,
        "status_peminjam" => $status,
        "waktu_mulai_rencana" => $mulai,
        "waktu_selesai_rencana" => $selesai,
        "keperluan" => $keperluan,
        "barang_diajukan" => $barang_diajukan
    ];

    $json_data = json_encode($data);
    $url = $BASE_API_URL . "pengajuan/";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Tangkap respon sebagai string
    curl_setopt($ch, CURLOPT_POST, true);           // Gunakan metode POST
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data); // Masukkan payload JSON
    curl_setopt($ch, CURLOPT_HTTPHEADER, [          // Set Header HTTP
        'Content-Type: application/json',
    ]);

    $response = curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Ambil status code secara langsung

    // Cek jika ada error pada koneksi cURL (bukan error API)
    if (curl_errno($ch)) {
        $error = "Koneksi ke server gagal: " . curl_error($ch);
    } else {
        if ($status_code == 201) {
            header("Location: success.php");
            exit;
        } else {
            $error = "Terjadi kesalahan (Status: $status_code) = $response";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengajuan Pinjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="assets/logo192.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <?php if (!empty($error)): ?>
        <div id="error-dialog" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-md">
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-lg flex items-start justify-between">
                <div class="flex">
                    <div class="py-1">
                        <svg class="fill-current h-6 w-6 text-red-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold">Terjadi Kesalahan</p>
                        <p class="text-sm"><?php echo $error; ?></p>
                    </div>
                </div>
                <button onclick="document.getElementById('error-dialog').remove()" class="text-red-500 hover:text-red-900">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <div class="min-h-screen flex flex-col">
        <header class="bg-white border-b border-gray-200 p-4 flex items-center">
            <a href="keranjang.php">
                <button class="text-gray-600 hover:text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </button>
            </a>
            <h1 class="ml-4 text-2xl font-bold text-gray-900">Formulir Pengajuan Pinjaman</h1>
        </header>

        <main class="flex-grow container mx-auto p-6">
            <form action="" method="POST" class="flex flex-col lg:flex-row gap-8">
                <div class="flex-grow bg-white p-6 rounded-lg shadow-sm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" required class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nama lengkap anda">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email USTI</label>
                            <input type="email" id="email" name="email" required class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="contoh@usti.ac.id">
                        </div>
                        <div>
                            <label for="hp" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP Aktif</label>
                            <input type="tel" id="hp" name="hp" required class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="081234567890">
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Peminjam</label>
                            <select id="status" name="status" required class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 appearance-none bg-white">
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="dosen/staf">Dosen / Staf</option>
                            </select>
                        </div>
                        <div>
                            <label for="mulai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai Rencana</label>
                            <input type="datetime-local" id="mulai" name="mulai" required class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-gray-500">
                        </div>
                        <div>
                            <label for="selesai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai Rencana</label>
                            <input type="datetime-local" id="selesai" name="selesai" required class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-gray-500">
                        </div>
                    </div>
                    <div class="mb-6">
                        <label for="keperluan" class="block text-sm font-medium text-gray-700 mb-1">Keperluan Peminjaman</label>
                        <textarea id="keperluan" name="keperluan" rows="4" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Jelaskan keperluan peminjaman di sini..."></textarea>
                    </div>
                    <div class="flex justify-end space-x-4">
                        <a href="keranjang.php" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400">Batal</a>
                        <input type="submit" value="Kirim Pengajuan" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"></input>
                    </div>
                </div>

                <div class="w-full lg:w-1/3 bg-white p-6 rounded-lg shadow-sm h-fit">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Barang yang Diajukan</h3>
                    <div id="daftar-barang" class="space-y-4">
                    </div>
                </div>
            </form>
        </main>
    </div>

    <script>
        const CART_KEY = 'usti_cart';

        function getCart() {
            return JSON.parse(localStorage.getItem(CART_KEY)) || [];
        }

        async function updateDaftarBarang() {
            const cart = getCart();
            const container = document.getElementById("daftar-barang");

            if (cart.length === 0) {
                container.innerHTML = '<p class="p-4 text-center text-gray-500">Belum Ada Barang yang Dipilih</p>';
                return;
            }

            container.innerHTML = '<p class="p-4 text-center text-gray-500">Memuat data...</p>';

            const htmlPromises = cart.map(async (item, index) => {
                try {
                    const response = await fetch(`https://ustiventory.dwirr.com/api/barang/${item.kode}`);
                    if (!response.ok) throw new Error("Gagal mengambil data");

                    const item_data = await response.json();

                    return `
                            <div class="flex items-start space-x-4">
                                <img src="${item_data.gambar}" alt="${item_data.nama}" class="w-16 h-16 rounded-md object-cover">
                                <div>
                                    <h4 class="font-medium text-gray-900">${item_data.nama}</h4>
                                    <p class="text-sm text-gray-500">Kode: ${item.kode}</p>
                                    <p class="text-sm text-gray-500">Jumlah: ${item.qty}</p>
                                </div>
                                <input type="hidden" name="kode-item-${index}" value="${item.kode}"></input>
                                <input type="hidden" name="qty-item-${index}" value="${item.qty}"></input>
                            </div>`;
                } catch (err) {
                    return `<div class="p-4 text-red-500">Gagal memuat item: ${item.kode}</div>`;
                }
            });

            const htmlResults = await Promise.all(htmlPromises);
            container.innerHTML = htmlResults.join('');

            const total_item = cart.length;
            container.innerHTML += `<input type="hidden" name="total-item" value="${total_item}"></input>`;

        }

        document.addEventListener("DOMContentLoaded", () => updateDaftarBarang());
    </script>
</body>

</html>