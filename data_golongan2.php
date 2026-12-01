<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include "koneksi.php";

if (!isset($_SESSION['admin_username']) || strtolower($_SESSION['role']) !== 'admin_fakultas') {
    header("Location: index2.php");
    exit();
}

$fakultas_admin = $_SESSION['fakultas'];
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            Data Pengajuan Pangkat Golongan - Fakultas <?= htmlspecialchars(ucfirst($fakultas_admin)); ?>
        </h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">

        <?php
        if (isset($_GET['id_usulan'])) {
            // ── MODE DETAIL ──
            $id_usulan = intval($_GET['id_usulan']);

            $cek = mysqli_query($conn, "
                SELECT ug.id, p.username, p.nama, p.fakultas, ug.status, ug.jenis_usulan
                FROM usulan_golongan ug
                JOIN pengguna p ON ug.id_pengguna = p.id_user
                WHERE ug.id = $id_usulan
                LIMIT 1
            ");
            $cek_data = mysqli_fetch_assoc($cek);

            if (!$cek_data || strtolower($cek_data['fakultas']) !== strtolower($fakultas_admin)) {
                echo "<div class='alert alert-danger'>❌ Data tidak ditemukan atau bukan dari fakultas Anda.</div>";
                echo '<a href="admin_fakultas.php?url=data_golongan2" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>';
            } else {
                // Tampilkan nama; jika nama belum diisi, pakai username sebagai cadangan
                $nama_user = !empty($cek_data['nama']) ? $cek_data['nama'] : $cek_data['username'];

                // Tentukan tabel sumber nama_berkas berdasarkan kategori usulan,
                // supaya JOIN mengambil nama berkas dari tabel yang benar
                // (data_golongan_umum untuk Fungsional Umum, data_golongan_tertentu untuk lainnya).
                $is_umum = (stripos(trim($cek_data['jenis_usulan']), 'Fungsional Umum') !== false);
                if ($is_umum) {
                    $join_sql = "JOIN data_golongan_umum g ON b.id_golongan = g.id_golumum";
                } else {
                    $join_sql = "JOIN data_golongan_tertentu g ON b.id_golongan = g.id";
                }

                $result = mysqli_query($conn, "
                    SELECT g.nama_berkas, b.* 
                    FROM berkas_upload3 b
                    $join_sql
                    WHERE b.id_usulan = $id_usulan
                    ORDER BY b.tanggal_upload DESC
                ");
        ?>
            <div class="mb-3">
                <a href="admin_fakultas.php?url=data_golongan2" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <h5 class="mb-3">Data Berkas milik: <strong><?= htmlspecialchars($nama_user); ?></strong></h5>

            <table class="table table-bordered" id="tabelDetail" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Berkas</th>
                        <th>Inputan</th>
                        <th>File</th>
                        <th>Tanggal Upload</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr class="align-middle">
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_berkas']); ?></td>
                            <td><?= htmlspecialchars($row['nilai_input'] ?: '-'); ?></td>
                            <td>
                                <?php if (!empty($row['file_path'])): ?>
                                    <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fas fa-file"></i> Lihat File
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['tanggal_upload'] ?: '-'; ?></td>
                        </tr>
                    <?php }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada berkas.</td></tr>";
                    } ?>
                </tbody>
            </table>

        <?php
            }
        } else {
            // ── MODE DAFTAR: usulan_golongan status >= 1 (atau 4 = Ditolak) ──
            $fa_safe = mysqli_real_escape_string($conn, $fakultas_admin);
            $query   = mysqli_query($conn, "
                SELECT ug.id AS id_usulan, p.username, p.nama, ug.status, ug.jenis_usulan,
                       ug.tanggal_pengajuan, ug.tanggal_setujuiunit,
                       (SELECT alasan_tolak FROM berkas_upload3 
                        WHERE id_usulan = ug.id AND alasan_tolak IS NOT NULL AND alasan_tolak <> ''
                        LIMIT 1) AS alasan_tolak
                FROM usulan_golongan ug
                JOIN pengguna p ON ug.id_pengguna = p.id_user
                WHERE LOWER(p.fakultas) = LOWER('$fa_safe')
                  AND (ug.status >= 1 OR ug.status = 4)
                ORDER BY ug.tanggal_pengajuan DESC
            ");
        ?>
            <table class="table table-bordered" id="tabelUser" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Usulan</th>
                        <th>Status</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Setujui Unit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $st = $row['status'];
                            // Admin fakultas hanya melihat status sampai tingkat unit kerja:
                            // 1 = Diajukan
                            // 2, 3, 5 = Disetujui Unit Kerja (keputusan pusat, disetujui atau ditolak, tidak ditampilkan di sini)
                            // 4 = Ditolak Unit Kerja
                            if ($st == '1')                          $badge = "<span class='badge badge-primary'>Diajukan</span>";
                            elseif (in_array($st, ['2', '3', '5'])) $badge = "<span class='badge badge-info'>Disetujui Unit Kerja</span>";
                            elseif ($st == '4')                      $badge = "<span class='badge badge-danger'>Ditolak Unit Kerja</span>";
                            else                                     $badge = "<span class='badge badge-warning'>Menunggu</span>";
                    ?>
                        <tr class="align-middle">
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars(!empty($row['nama']) ? $row['nama'] : $row['username']); ?></td>
                            <td><?= htmlspecialchars($row['jenis_usulan']); ?></td>
                            <td>
                                <?= $badge ?>
                                <?php if ($st == '4' && !empty($row['alasan_tolak'])): ?>
                                    <br>
                                    <button type="button" class="btn btn-link btn-sm p-0 mt-1 btn-lihat-alasan-fak"
                                            data-alasan="<?= htmlspecialchars($row['alasan_tolak']); ?>"
                                            data-toggle="modal" data-target="#modalLihatAlasanFak">
                                        <i class="fas fa-info-circle"></i> Lihat Alasan
                                    </button>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['tanggal_pengajuan'] ?: '-'; ?></td>
                            <td><?= $row['tanggal_setujuiunit'] ?: '-'; ?></td>
                            <td>
                                <a href="admin_fakultas.php?url=data_golongan2&id_usulan=<?= $row['id_usulan']; ?>" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <?php if ($st == '1') { ?>
                                <a href="update_status_user2.php?id_usulan=<?= $row['id_usulan']; ?>&status=Diterima" 
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Terima usulan golongan ini?')">
                                    <i class="fas fa-check"></i> Terima
                                </a>
                                <button type="button" 
                                        class="btn btn-danger btn-sm btn-tolak" 
                                        data-id="<?= $row['id_usulan']; ?>" 
                                        data-toggle="modal" 
                                        data-target="#modalTolak">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada usulan golongan yang diajukan dari fakultas ini.</td></tr>";
                    } ?>
                </tbody>
            </table>

            <div class="modal fade" id="modalTolak" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <form method="POST" action="update_status_user2.php">
                  <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                      <h5 class="modal-title">Alasan Penolakan</h5>
                      <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id_usulan" id="idUsulanTolak">
                      <input type="hidden" name="status" value="Ditolak">
                      <div class="form-group">
                        <label>Masukkan alasan penolakan:</label>
                        <textarea name="alasan" id="alasan" class="form-control" rows="3" required></textarea>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-danger">Kirim Penolakan</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            <!-- Modal Lihat Alasan Penolakan -->
            <div class="modal fade" id="modalLihatAlasanFak" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-info-circle mr-2"></i>Alasan Penolakan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body">
                    <p id="isiAlasanFak" class="mb-0" style="white-space: pre-line;"></p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                  </div>
                </div>
              </div>
            </div>

        <?php } ?>
        </div>
    </div>
</div>

<script>
// Handler tombol memakai JavaScript biasa (event delegation) supaya tetap bekerja
// walaupun jQuery baru dimuat setelah halaman ini, dan pada baris di halaman DataTables mana pun.
document.addEventListener('click', function (e) {
    var tolak = e.target.closest('.btn-tolak');
    if (tolak) {
        document.getElementById('idUsulanTolak').value = tolak.getAttribute('data-id');
        document.getElementById('alasan').value = '';
    }
    var lihat = e.target.closest('.btn-lihat-alasan-fak');
    if (lihat) {
        document.getElementById('isiAlasanFak').textContent = lihat.getAttribute('data-alasan');
    }
});

// Cegah form tolak terkirim jika ID usulan kosong
document.addEventListener('submit', function (e) {
    if (e.target.action && e.target.action.indexOf('update_status_user2.php') !== -1) {
        var idField = e.target.querySelector('#idUsulanTolak');
        if (idField && !idField.value) {
            e.preventDefault();
            alert('ID usulan tidak terbaca. Tutup jendela ini lalu klik tombol Tolak lagi.');
        }
    }
});

// DataTables diinisialisasi setelah semua script (termasuk jQuery) selesai dimuat
window.addEventListener('load', function () {
    if (typeof window.jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    jQuery('#tabelUser, #tabelDetail').DataTable({
        "pageLength": 5,
        "lengthMenu": [5, 10, 25, 50],
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "paginate": { "first": "Awal", "last": "Akhir", "next": "→", "previous": "←" }
        }
    });
});
</script>