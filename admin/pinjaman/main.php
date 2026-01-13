<?php
include "../../config.php";

session_start();
$api_key = $_SESSION[$API_KEY];

$error = "";
$filter = $_GET['filter'] ?? '';
$search = $_GET['search'] ?? '';

$query = http_build_query(array_filter([
    'search' => $search,
    'status' => $filter
]));

$url = $BASE_API_URL . "pinjaman/?$query";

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

$items = [];
$count_items = 0;

if ($response) {
    $data = json_decode($response, true);
    $items = $data['results'] ?? [];
    $count_items = count($items);
} else {
    $error = "Gagal Mengambil Data $response";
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

<div class="mb-10">
    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Daftar Pinjaman</h2>
    <p class="text-sm text-gray-500 mt-1">Menampilkan <?= $count_items ?> Data Pinjaman.</p>
</div>

<form method="GET" action="" class="mb-8 space-y-4 sm:space-y-0 sm:flex sm:items-center sm:justify-between gap-4">
    <div class="relative w-full sm:max-w-md group">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 001.414 1.414z" />
            </svg>
        </div>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama atau email peminjam..."
            class="w-full pl-11 pr-4 py-3.5 bg-white border border-gray-200 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all shadow-sm">
    </div>

    <div class="flex p-1 bg-gray-100 rounded-2xl shrink-0">
        <?php
        // Definisi opsi filter: value => label
        $filterOptions = [
            '' => 'Semua',
            'dipinjam' => 'Dipinjam',
            'selesai' => 'Selesai'
        ];

        foreach ($filterOptions as $val => $label):
            $isActive = ($filter === $val);
        ?>
            <label class="cursor-pointer">
                <input type="radio" name="filter" value="<?= $val ?>" class="hidden" onchange="this.form.submit()" <?= $isActive ? 'checked' : '' ?>>
                <span class="block px-6 py-2.5 text-sm font-bold rounded-xl transition-all <?= $isActive ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' ?>">
                    <?= $label ?>
                </span>
            </label>
        <?php endforeach; ?>
    </div>
</form>

<div class="bg-white rounded-[2.5rem] border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/50">
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Nama Peminjam</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Email</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Nomor HP</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Status</th>
                    <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if ($count_items === 0): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">Tidak ada data pinjaman ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr class="group hover:bg-blue-50/30 transition-colors cursor-pointer text-center" onclick="window.location='detail.php?id=<?= $item['id'] ?>'">
                            <td class="px-6 pb-5 text-sm font-bold text-gray-900"><?= $item['nama_peminjam'] ?></td>

                            <td class="px-6 pb-5 text-sm text-gray-500"><?= $item['email_peminjam'] ?></td>

                            <td class="px-6 pb-5 text-sm text-gray-500">
                                <span class="bg-gray-100 px-3 py-1 rounded-lg font-medium text-gray-600 tracking-wide">
                                    <?= $item['no_hp_peminjam'] ?>
                                </span>
                            </td>

                            <td class="px-6 pb-5">
                                <?php $isBorrowed = ($item['status_pinjaman'] === 'dipinjam'); ?>
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold <?= $isBorrowed ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-100' ?>">
                                    <?= $item['status_pinjaman'] === 'dipinjam' ? "Dipinjam" : "Selesai" ?>
                                </span>
                            </td>

                            <td class="px-6 pb-5 relative" onclick="event.stopPropagation()">
                                <div class="flex justify-center gap-2">
                                    <?php if ($item['status_pinjaman'] === 'dipinjam'): ?>
                                        <a href="tandai_selesai.php?id=<?= $item["id"] ?>&return-to=<?= urlencode($_SERVER["REQUEST_URI"]) ?>">
                                            <button title="Tandai Selesai" class="p-2.5 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                            </button>
                                        </a>
                                    <?php else: ?>
                                        <a href="delete.php?id=<?= $item["id"] ?>&return-to=<?= urlencode($_SERVER["REQUEST_URI"]) ?>">
                                            <button title="Hapus Riwayat" class="p-2.5 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
include '../layout.php';
?>