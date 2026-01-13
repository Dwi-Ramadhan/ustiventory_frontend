<?php
include "../../config.php";

// LOGIKA PEMROSESAN POST (TAMBAH / EDIT)
session_start();
$api_key = $_SESSION[$API_KEY];
$url = $BASE_API_URL."barang/";
$error = "";

$kode = $_GET['kode'] ?? null;
$is_edit = $kode !== null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $endpoint = $is_edit ? $url . $kode."/" : $url;

    $payload = [
        "kode" => $_POST['kode'],
        "nama" => $_POST['nama'],
        "deskripsi" => $_POST['deskripsi'],
        "kategori" => $_POST['kategori'],
        "jumlah" => $_POST['jumlah']
    ];

    // Cek apakah ada file yang diunggah
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        // Membuat objek CURLFile dari file temporary PHP
        $payload['gambar'] = new CURLFile(
            $_FILES['gambar']['tmp_name'], 
            $_FILES['gambar']['type'], 
            $_FILES['gambar']['name']
        );
    }

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $is_edit ? "PATCH" : "POST");
    
    // PENTING: Jangan set Header 'Content-Type: application/json' jika mengirim file.
    // PHP akan otomatis mengaturnya menjadi 'multipart/form-data'.
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); 
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Token '.$api_key
    ]);

    $response = curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        $error = "Gagal menghubungi server API: " . curl_error($ch);
    } else {
        $api_res = json_decode($response, true);
        if ($status_code >= 200 && $status_code < 300) {
            header("Location: main.php");
            exit;
        } else {
            $error = "Terjadi kesalahan pada server (Status: $status_code) = $response";
        }
    }
    $ch = null;
}


// LOGIKA TAMPILAN (GET DATA)
$barang = [
    'kode' => '',
    'nama' => '',
    'deskripsi' => '',
    'kategori' => '',
    'jumlah' => '',
    'gambar' => ''
];

if ($is_edit) {
    $url = $BASE_API_URL . "barang/$kode";
    $response = file_get_contents($url);

    if ($response) {
        $barang = json_decode($response, true);
    }else{
        $error = "Gagal mengambil data barang $kode = $response";
    }
}

$page_title = $is_edit ? "Edit Barang" : "Tambah Barang";
$sub_title = $is_edit ? "Perbarui detail barang atau hapus barang dari inventaris." : "Isi detail untuk menambahkan barang baru ke dalam inventaris.";
$active_page = "barang";
ob_start();
?>

<?php if (!empty($error)): ?>
<div id="error-dialog" class="fixed top-8 inset-x-0 flex justify-center z-[100] px-4 pointer-events-none">
    <div class="pointer-events-auto w-full max-w-md bg-white border-l-4 border-red-500 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.12)] p-4 flex items-start gap-4 animate-in fade-in slide-in-from-top-6 duration-500 ease-out">
        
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

<div class="mb-8 flex items-center gap-4">
    <a href="main.php" class="p-2 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-gray-600">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight"><?= $page_title ?></h2>
        <p class="text-sm text-gray-500"><?= $sub_title ?></p>
    </div>
</div>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="bg-white rounded-[2rem] border border-gray-200 shadow-sm p-8 sm:p-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <div class="lg:col-span-4">
                <label class="block text-sm font-bold text-gray-900 mb-4">Gambar Barang</label>
                <div class="relative group">
                    <div id="preview-container" class="w-full aspect-square rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400">
                        <img id="image-display" src="<?= $barang['gambar'] ?: '' ?>" class="<?= $barang['gambar'] ? '' : 'hidden' ?> w-full h-full object-cover">
                        <div id="placeholder-content" class="<?= $barang['gambar'] ? 'hidden' : 'flex' ?> flex-col items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-gray-400 mb-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                            <span class="text-sm font-semibold text-gray-600">Pilih Gambar</span>
                        </div>
                        <input type="file" id="input-gambar" name="gambar" onchange="previewImage(this)" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                </div>
                <p class="mt-4 text-[11px] text-gray-400 text-center leading-relaxed italic">JPG, PNG, atau WEBP. Ukuran maks 2MB.</p>
            </div>

            <div class="lg:col-span-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">Kode Barang</label>
                        <input required type="text" name="kode" placeholder="Contoh: LP-001" value="<?= $barang['kode'] ?>" <?= $is_edit ? "readonly" : "" ?>
                            class="w-full p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">Nama Barang</label>
                        <input required type="text" name="nama" placeholder="Contoh: Laptop Dell XPS 15" value="<?= $barang['nama'] ?>"
                            class="w-full p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi barang"
                        class="w-full p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none"><?= $barang['deskripsi'] ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">Kategori</label>
                        <input type="text" name="kategori" placeholder="Contoh: Laptop" value="<?= $barang['kategori'] ?>"
                            class="w-full p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">Jumlah Total</label>
                        <input type="number" name="jumlah" placeholder="Contoh: 15" value="<?= $barang['jumlah'] ?>"
                            class="w-full p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-end gap-4">
        <?php if ($is_edit): ?>
            <a href="delete.php?kode=<?= $barang['kode'] ?>">
                <button type="button" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-md shadow-red-100">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.518.149.022a.75.75 0 00.23-1.482 44.29 44.29 0 00-2.365-.298V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                    </svg>
                    Hapus Barang
                </button>
            </a>
            <button type="submit" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-md shadow-blue-100">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 01-9.201 2.466l-.312-.311h2.451a.75.75 0 000-1.5H4.125a.75.75 0 00-.75.75v4.125a.75.75 0 001.5 0v-2.13l.311.313c2.31 2.311 6.02 2.311 8.33 0 2.311-2.31 2.311-6.02 0-8.33a.75.75 0 00-1.06 1.06 4 4 0 010 5.658z" clip-rule="evenodd" />
                </svg>
                Simpan Perubahan
            </button>
        <?php else: ?>
            <a href="main.php" class="bg-white border border-gray-200 text-gray-700 font-bold py-3.5 px-8 rounded-xl hover:bg-gray-50 transition-all">
                Batal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-md shadow-blue-100">
                Simpan
            </button>
        <?php endif; ?>
    </div>
</form>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-display');
    const placeholder = document.getElementById('placeholder-content');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            placeholder.classList.remove('flex');
        }
        
        reader.readAsDataURL(input.files[0]); // Mengonversi file ke base64 string untuk preview
    }
}
</script>

<?php
$content = ob_get_clean();
include '../layout.php';
?>