<?php
/* PARTIAL TABLE FOR DASHBOARD REALTIME UPDATES */
?>
<!-- Table -->
<div class="table-container">
    <table class="table table-hover table-striped mb-0">
        <thead class="table-dark">
            <tr>
                <th width="100">Kode</th>
                <th>Nama Barang</th>
                <th width="120">Kategori</th>
                <th width="150">Jumlah</th>
                <th width="100">Gambar</th>
                <th width="250">Deskripsi</th>
                <th width="150" class="text-center">Aksi</th>
            </tr>
        </thead>
        
        <tbody>
            <?php if (empty($barang)): ?>
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-box-open fa-2x mb-3"></i>
                        <p>Tidak ada data barang</p>
                    </div>
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($barang as $b): ?>
            <tr id="barang-<?= htmlspecialchars($b['kode']) ?>">
                <td>
                    <span class="badge bg-secondary"><?= htmlspecialchars($b['kode']) ?></span>
                </td>
                <td class="fw-semibold"><?= htmlspecialchars($b['nama']) ?></td>
                <td>
                    <span class="badge bg-info"><?= htmlspecialchars($b['kategori']) ?></span>
                </td>
                <td>
                    <div class="d-flex flex-column">
                        <span class="fw-bold"><?= $b['jumlah'] ?> unit</span>
                        <?php if (!empty($dipinjam[$b['kode']])): ?>
                        <div class="mt-1">
                            <small class="text-danger d-block">
                                <i class="fas fa-hand-holding me-1"></i>
                                Dipinjam: <?= $dipinjam[$b['kode']] ?>
                            </small>
                            <small class="text-success d-block">
                                <i class="fas fa-check-circle me-1"></i>
                                Tersedia: <?= $b['jumlah'] - $dipinjam[$b['kode']] ?>
                            </small>
                        </div>
                        <?php endif; ?>
                    </div>
                </td>
                <td class="text-center">
                    <?php if (!empty($b['gambar'])): ?>
                    <img src="<?= htmlspecialchars($b['gambar']) ?>" 
                         class="product-img"
                         alt="Gambar <?= htmlspecialchars($b['nama']) ?>"
                         onerror="this.src='https://via.placeholder.com/60?text=No+Image'">
                    <?php else: ?>
                    <div class="product-img bg-light d-flex align-items-center justify-content-center">
                        <i class="fas fa-image text-muted"></i>
                    </div>
                    <?php endif; ?>
                </td>
                <td>
                    <small class="text-muted">
                        <?= strlen($b['deskripsi']) > 100 ? 
                            substr(htmlspecialchars($b['deskripsi']), 0, 100) . '...' : 
                            htmlspecialchars($b['deskripsi']) ?>
                    </small>
                </td>
                <td class="text-center">
                    <div class="btn-group" role="group">
                        <a href="dashboard.php?load=barang_edit_content.php&kode=<?= urlencode($b['kode']) ?>"
                           class="btn btn-sm btn-warning"
                           title="Edit">
                           <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-danger" 
                                onclick="hapusBarang('<?= $b['kode'] ?>')"
                                title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if (!empty($data['previous']) || !empty($data['next'])): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if (!empty($data['previous'])): ?>
        <li class="page-item">
            <a class="page-link" 
               href="?<?= http_build_query(['page'=>$page-1,'search'=>$search,'kategori'=>$kategori]) ?>">
                <i class="fas fa-chevron-left"></i> Previous
            </a>
        </li>
        <?php endif; ?>
        
        <?php if (!empty($data['next'])): ?>
        <li class="page-item">
            <a class="page-link" 
               href="?<?= http_build_query(['page'=>$page+1,'search'=>$search,'kategori'=>$kategori]) ?>">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>