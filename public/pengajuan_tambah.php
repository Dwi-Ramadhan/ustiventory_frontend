<?php
$kode_barang = $_GET['kode'] ?? '';
$pesan = "";

/* =========================
   PROSES SUBMIT
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $payload = [
        "nama_peminjam" => $_POST['nama_peminjam'],
        "email_peminjam" => $_POST['email_peminjam'],
        "no_hp_peminjam" => $_POST['no_hp_peminjam'],
        "status_peminjam" => $_POST['status_peminjam'],
        "waktu_mulai_rencana" => $_POST['waktu_mulai_rencana'],
        "waktu_selesai_rencana" => $_POST['waktu_selesai_rencana'],
        "keperluan" => $_POST['keperluan'],
        "barang_diajukan" => []
    ];

    foreach ($_POST['barang'] as $i => $barang_kode) {
        if ($barang_kode && $_POST['jumlah'][$i]) {
            $payload['barang_diajukan'][] = [
                "barang" => $barang_kode,
                "jumlah_pinjam" => (int) $_POST['jumlah'][$i]
            ];
        }
    }

    $ch = curl_init("https://ustiventory.dwirr.com/api/pengajuan/");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $pesan = ($http_code === 201)
        ? "Pengajuan berhasil dikirim. Silakan cek email."
        : "Gagal mengirim pengajuan.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengajuan Peminjaman</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="container py-5">

    <div class="card shadow-lg rounded-4">
        <div class="card-body">

            <h3 class="fw-bold text-primary mb-4">
                Form Pengajuan Peminjaman
            </h3>

            <?php if ($pesan): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">

                <!-- DATA PEMINJAM -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_peminjam" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email_peminjam" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp_peminjam" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Peminjam</label>
                        <select name="status_peminjam" class="form-select">
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                </div>

                <hr>

                <!-- WAKTU -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Waktu Mulai</label>
                        <input type="datetime-local" name="waktu_mulai_rencana" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Waktu Selesai</label>
                        <input type="datetime-local" name="waktu_selesai_rencana" class="form-control" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Keperluan</label>
                    <textarea name="keperluan" class="form-control" rows="3" required></textarea>
                </div>

                <hr>

                <!-- BARANG -->
                <h5 class="fw-semibold">Barang Diajukan</h5>

                <?php if ($kode_barang): ?>
                    <div class="alert alert-secondary">
                        <b>Kode Barang:</b> <?= htmlspecialchars($kode_barang) ?>
                    </div>
                    <input type="hidden" name="barang[]" value="<?= htmlspecialchars($kode_barang) ?>">

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah[]" class="form-control" required>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        Barang belum dipilih
                    </div>
                <?php endif; ?>

               

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        Kirim Pengajuan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
