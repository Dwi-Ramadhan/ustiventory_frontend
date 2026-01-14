<?php
include "../../config.php";

$error = "";
$search   = $_GET['search'] ?? '';
$query = http_build_query(array_filter([
    'search'   => $search
]));

$URL = $BASE_API_URL . "barang/?$query";

$items = [];
$count_items = 0;
$response = @file_get_contents($URL);

if ($response) {
    $data = json_decode($response, true);
    $items = $data['results'] ?? [];
    $count_items = count($items);
} else {
    $error = "Gagal Mengambil Data";
}

$active_page = "barang";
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

<div class="md:flex md:items-center md:justify-between mb-8">
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl tracking-tight">Manajemen Daftar Barang</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Menampilkan <?= $count_items ?> Jenis Barang</p>
    </div>
    <div class="mt-4 flex md:ml-4 md:mt-0">
        <a href="form.php">
            <button type="button" class="inline-flex items-center rounded-lg bg-brand-blue px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                Tambah Barang
            </button>
        </a>
    </div>
</div>

<div class="mb-8 flex flex-col sm:flex-row gap-4 items-center justify-center">
    <form action="#" method="GET" class="relative flex-grow max-w-lg">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
            </svg>
        </div>
        <input type="text" name="search" id="search" class="block w-full rounded-lg border-0 py-3 pl-10 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-brand-blue sm:text-sm sm:leading-6" placeholder="Cari barang...">
    </form>
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    <?php foreach ($items as $item): ?>

        <div class="group relative flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-300">
            <div class="aspect-h-3 aspect-w-5 bg-gray-100 sm:aspect-none sm:h-48">
                <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>" class="h-full w-full object-cover object-center sm:h-full sm:w-full group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="flex flex-1 flex-col space-y-2 p-5">
                <h3 class="text-sm font-bold text-gray-900">
                    <a href="form.php?kode=<?= htmlspecialchars($item['kode']) ?>">
                        <span aria-hidden="true" class="absolute inset-0"></span>
                        <?= htmlspecialchars($item['nama']) ?>
                    </a>
                </h3>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($item['kategori']) ?></p>
                <div class="flex flex-1 flex-col justify-end">
                    <p class="text-sm font-medium text-gray-900">
                        Tersedia:
                        <span class="<?= $item['jumlah'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                            <?= $item['jumlah'] ?> unit
                        </span>
                    </p>
                </div>
            </div>
        </div>

    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
include '../layout.php';
?>