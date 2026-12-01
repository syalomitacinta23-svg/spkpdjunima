<?php
global $conn;
if (!isset($conn)) require_once "koneksi.php";
?>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800">Informasi Terbaru</h1>

    <!-- Daftar Informasi -->
    <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM informasi");
        while ($row = mysqli_fetch_assoc($result)) {
            // Potong isi agar tidak terlalu panjang
            $isi_singkat = strlen($row['isi']) > 200 ? substr($row['isi'], 0, 200) . " ....." : $row['isi'];
        ?>
        <div class="col-md-12 mb-4">
            <div class="card p-4 border border-secondary shadow-sm">
                <h4 class="font-weight-bold mb-3"><?= htmlspecialchars($row['judul']); ?></h4>
                <p style="font-size: 1rem; line-height:1.6; text-align:justify;">
                    <?= nl2br(htmlspecialchars($isi_singkat)); ?>
                </p>
                <div class="d-flex justify-content-end mt-3">
                    <?php if (!empty($row['file_path'])): ?>
                        <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-outline-dark btn-sm mr-2">
                            FILE LAMPIRAN
                        </a>
                    <?php endif; ?>
                    <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target="#modalInfo<?= $row['id_informasi']; ?>">
                        LIHAT SELENGKAPNYA
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Lihat Selengkapnya -->
        <div class="modal fade" id="modalInfo<?= $row['id_informasi']; ?>" tabindex="-1" role="dialog" aria-labelledby="judulModal<?= $row['id_informasi']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title"><?= htmlspecialchars($row['judul']); ?></h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="text-align: justify; line-height: 1.7;">
                        <?= nl2br(htmlspecialchars($row['isi'])); ?>
                    </div>
                    <div class="modal-footer">
                        <?php if (!empty($row['file_path'])): ?>
                            <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-outline-dark">
                                Lihat Lampiran
                            </a>
                        <?php endif; ?>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <?php } ?>
    </div>
</div>

<!-- Styling -->
<style>
.card {
    border-radius: 4px;
    transition: box-shadow 0.2s ease-in-out;
}
.card:hover {
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
.btn-outline-dark {
    border: 1px solid #000;
    color: #000;
}
.btn-outline-dark:hover {
    background-color: #000;
    color: #fff;
}
</style>
