<?php
include "../../config.php";

session_start();
$api_key = $_SESSION[$API_KEY];
$id = $_GET['id'];
$error = "";

$url = $BASE_API_URL . "pengajuan/$id/";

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
    $pengajuan = json_decode($response, true);
    $barang_diajukan = $pengajuan["barang_diajukan"];
    $total_barang = array_sum(array_column($barang_diajukan, 'jumlah_pinjam'));
} else {
    $error = "Gagal Mengambil Data $response";
}

// Menentukan warna badge status
$status_badge_class = ($pengajuan['status_pengajuan'] === 'menunggu')
    ? 'bg-amber-100 text-amber-800 border border-amber-200'
    : 'bg-blue-100 text-blue-800 border border-blue-200';


function format_tanggal($raw_date)
{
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

    // Mengonversi string ke timestamp dan menambahkan 7 jam
    // strtotime mampu menangani format ISO 8601 seperti "2026-01-13T06:24:19.200848+07:00"
    $timestamp = strtotime("+7 hours", strtotime($raw_date));

    // Mendapatkan nama bulan dalam bahasa Inggris untuk diterjemahkan
    $bulanInggris = date('F', $timestamp);
    $bulan = $bulanIndo[$bulanInggris];

    // Mengembalikan format: "13 Januari 2026, 13:24 WIB"
    return date('d', $timestamp) . ' ' . $bulan . ' ' . date('Y, H:i', $timestamp) . ' WIB';
}


$active_page = 'pengajuan';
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
    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Detail Pengajuan</h2>
</div>

<div class="space-y-8">

    <div class="bg-white rounded-[2.5rem] border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-8 pt-6 border-b border-gray-100">
            <h3 class="text-xl font-bold text-gray-900">Informasi Pengajuan</h3>
        </div>
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-y-8 gap-x-12">

                <div class="space-y-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Nama Peminjam</p>
                        <p class="text-base font-bold text-gray-900"><?= $pengajuan['nama_peminjam'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Email Peminjam</p>
                        <p class="text-base font-bold text-gray-900"><?= $pengajuan['email_peminjam'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Waktu Mulai Rencana</p>
                        <p class="text-base font-bold text-gray-900"><?= format_tanggal($pengajuan['waktu_mulai_rencana']) ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Waktu Pengajuan Dibuat</p>
                        <p class="text-base font-bold text-gray-900"><?= format_tanggal($pengajuan['waktu_pengajuan_dibuat']) ?></p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Status Peminjam</p>
                        <p class="text-base font-bold text-gray-900"><?= $pengajuan['status_peminjam'] === 'mahasiswa' ? "Mahasiswa" : "Dosen / Staf" ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">No HP Peminjam</p>
                        <p class="text-base font-bold text-gray-900"><?= $pengajuan['no_hp_peminjam'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Waktu Selesai Rencana</p>
                        <p class="text-base font-bold text-gray-900"><?= format_tanggal($pengajuan['waktu_selesai_rencana']) ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-2">Status Pengajuan</p>
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold <?= $status_badge_class ?>">
                            <?= $pengajuan['status_pengajuan'] === 'menunggu' ? "Menunggu Persetujuan" : "Disetujui" ?>
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Keperluan</p>
                    <p class="text-base font-bold text-gray-900 leading-relaxed">
                        <?= $pengajuan['keperluan'] ?>
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-8 pt-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-900">Barang yang Diajukan</h3>
            <span class="text-sm font-bold text-blue-600 bg-blue-50 px-4 py-1 rounded-full">
                <span class="pr-1"><?= $total_barang ?></span> Barang
            </span>
        </div>
        <div class="p-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center w-16">No.</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Kode Barang</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Jumlah Diajukan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach ($barang_diajukan as $index => $barang): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-2 text-sm font-bold text-gray-500 text-center"><?= $index + 1 ?></td>
                                <td class="px-6 py-2 text-sm font-bold text-blue-600"><?= $barang['barang'] ?></td>
                                <td class="px-6 py-2 text-sm font-bold text-gray-900"><?= $barang['nama_barang'] ?></td>
                                <td class="px-6 py-2 text-sm font-bold text-gray-900 text-center"><?= $barang['jumlah_pinjam'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
include '../layout.php';
?>