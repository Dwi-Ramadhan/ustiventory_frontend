<?php
include "../../config.php";

session_start();
$api_key = $_SESSION[$API_KEY];
$id = $_GET['id'];
$error = "";
$url = $BASE_API_URL . "pinjaman/$id/";


if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST["catatan"])) {
    $ch = curl_init($url);

    $data = [
        "catatan" => $_POST["catatan"]
    ];
    $json_data = json_encode($data);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Token ' . $api_key
    ]);

    $response = curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error = "Gagal menghubungi server API: " . curl_error($ch);
    } else if ($status_code != 200) {
        $error = "Gagal menyetujui pengajuan (Status: $status_code) = $response";
    }
    $ch = null;
}


$options = [
    'http' => [
        'method' => 'GET',
        'header' => [
            'Authorization: Token ' . $api_key,
            'Content-Type: application/json'
        ]
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

if ($response) {
    $pinjaman = json_decode($response, true);
    $barang_dipinjam = $pinjaman["barang_diajukan"];
    $total_barang = array_sum(array_column($barang_dipinjam, 'jumlah_pinjam'));
} else {
    $error = "Gagal Mengambil Data $response";
}


function format_tanggal($raw_date)
{
    if (empty($raw_date)) return '-';
    $bulanIndo = [
        'January' => 'Januari',
        'February' => 'Februari',
        'March' => 'Maret',
        'April' => 'April',
        'May' => 'Mei',
        'June' => 'Juni',
        'July' => 'Juli',
        'August' => 'Agustus',
        'September' => 'September',
        'October' => 'Oktober',
        'November' => 'November',
        'December' => 'Desember'
    ];
    // Menambahkan offset 7 jam untuk data mentah ISO 8601
    $timestamp = strtotime("+7 hours", strtotime($raw_date));
    $bulan = $bulanIndo[date('F', $timestamp)];
    return date('d', $timestamp) . ' ' . $bulan . ' ' . date('Y, H:i', $timestamp) . ' WIB';
}


$active_page = 'pinjaman';
ob_start();
?>

<?php if (!empty($error)): ?>
    <div id="error-dialog" class="fixed top-8 inset-x-0 flex justify-center z-[100] px-4 pointer-events-none">
        <div class="pointer-events-auto w-full max-w-md bg-white border-l-4 border-red-500 rounded-2xl shadow-[0_25px_50px_-12px_rgba(220,38,38,0.15)] p-4 flex items-start gap-4 animate-in fade-in slide-in-from-top-6 duration-500 ease-out">

            <div class="bg-red-50 p-2.5 rounded-xl shrink-0">
                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            </div>

            <div class="flex-1 pt-0.5">
                <h3 class="text-sm font-bold text-slate-900">Terjadi Kesalahan</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            </div>

            <button onclick="document.getElementById('error-dialog').remove()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-50 transition-all">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
<?php endif; ?>

<div class="mb-10 flex items-center gap-4">
    <a href="main.php" class="p-2.5 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-gray-600">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Detail Peminjaman</h2>
</div>

<div class="space-y-6">

    <div class="bg-white rounded-[2.5rem] border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-8 pt-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-900">Informasi Peminjaman</h3>
            <?php if ($pinjaman['status_pinjaman'] === 'dipinjam'): ?>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-blue-50 text-blue-700 border border-blue-100">
                    <span class="w-1.5 h-1.5 rounded-full mr-2 bg-blue-500"></span> Dipinjam
                </span>
            <?php else: ?>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full mr-2 bg-emerald-500"></span> Selesai
                </span>
            <?php endif; ?>
        </div>

        <div class="p-8 space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center md:text-left">
                <div>
                    <p class="text-xs font-bold text-blue-600 mb-2 uppercase tracking-wider">Peminjam</p>
                    <p class="text-base font-bold text-gray-900 leading-tight"><?= $pinjaman['nama_peminjam'] ?></p>
                    <p class="text-small text-gray-500 font-medium mt-1"><?= $pinjaman['status_peminjam'] ?></p>
                </div>
                <div>
                    <p class="text-xs font-bold text-blue-600 mb-2 uppercase tracking-wider">Kontak</p>
                    <p class="text-base font-bold text-gray-900"><?= $pinjaman['email_peminjam'] ?></p>
                    <p class="text-small text-gray-500 font-medium mt-1"><?= $pinjaman['no_hp_peminjam'] ?></p>
                </div>
                <div>
                    <p class="text-xs font-bold text-blue-600 mb-2 uppercase tracking-wider">Waktu Mulai</p>
                    <p class="text-base font-bold text-gray-900"><?= format_tanggal($pinjaman['waktu_mulai_aktual']) ?></p>
                </div>
                <div>
                    <p class="text-xs font-bold text-blue-600 mb-2 uppercase tracking-wider">Waktu Selesai</p>
                    <p class="text-base font-bold text-gray-900"><?= format_tanggal($pinjaman['waktu_selesai_aktual']) ?></p>
                </div>
            </div>

            <?php if (!empty($pinjaman['keperluan'])): ?>
                <div class="border-t border-gray-50">
                    <h4 class="text-xs font-bold text-blue-600 mb-2 uppercase tracking-wider">Keperluan</h4>
                    <p class="text-sm text-gray-600 leading-relaxed max-w-4xl pb-4">
                        <?= htmlspecialchars($pinjaman['keperluan']) ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100">
            <h3 class="text-xl font-bold text-gray-900">Catatan Admin</h3>
        </div>
        <div class="px-8 pb-8">
            <form method="POST" action="">
                <textarea name="catatan" rows="3" class="w-full p-5 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all resize-none" placeholder="Masukkan catatan administratif di sini..."><?= htmlspecialchars($pinjaman['catatan']) ?></textarea>
                <div class="mt-4 flex justify-end">
                    <button type="submit" class="bg-gray-900 text-white font-bold py-3 px-8 rounded-xl hover:bg-black transition-all text-sm shadow-sm">
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-900">Barang yang Dipinjam</h3>
            <span class="text-sm font-bold text-blue-600 bg-blue-50 px-4 py-1 rounded-full"><span class="pr-1"><?= $total_barang ?></span> Barang</span>
        </div>
        <div class="px-8 pb-8">
            <table class="w-full text-center border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-center w-16">No</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Kode Barang</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Nama Barang</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($barang_dipinjam as $index => $barang): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3 text-sm font-bold text-gray-400"><?= $index + 1 ?></td>
                            <td class="px-6 py-3 text-sm font-bold text-blue-600 uppercase"><?= $barang['barang'] ?></td>
                            <td class="px-6 py-3 text-sm font-bold text-gray-900"><?= $barang['nama_barang'] ?></td>
                            <td class="px-6 py-3 text-sm font-bold text-gray-900"><?= $barang['jumlah_pinjam'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
include '../layout.php';
?>