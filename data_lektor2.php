<?php
// ============================================================
// DATA FUNGSIONAL LEKTOR - Admin Fakultas
// ============================================================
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
      <i class="fas fa-chalkboard-teacher mr-2"></i>
      Data Fungsional Lektor - Fakultas <?= htmlspecialchars(ucfirst($fakultas_admin)) ?>
    </h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
    <?php
    if (isset($_GET['id_usulan'])) {
        // ── MODE DETAIL per usulan ──
        $id_usulan = intval($_GET['id_usulan']);

        // Verifikasi usulan milik pengguna dari fakultas ini
        $cek = mysqli_query($conn, "
            SELECT uf.id, p.username, p.nama, p.fakultas, uf.jenis_usulan, uf.status
            FROM usulan_fungsional uf
            JOIN pengguna p ON uf.id_pengguna = p.id_user
            WHERE uf.id = $id_usulan
            LIMIT 1
        ");
        $cek_data = mysqli_fetch_assoc($cek);

        if (!$cek_data || strtolower($cek_data['fakultas']) !== strtolower($fakultas_admin)) {
            echo "<div class='alert alert-danger'><i class='fas fa-ban mr-1'></i>Anda tidak memiliki akses ke data ini.</div>";
            echo "<a href='admin_fakultas.php?url=data_lektor2' class='btn btn-secondary btn-sm'><i class='fas fa-arrow-left'></i> Kembali</a>";
        } else {
            // Tampilkan nama; jika nama belum diisi, pakai username sebagai cadangan
            $username_user = !empty($cek_data['nama']) ? $cek_data['nama'] : $cek_data['username'];
            $result = mysqli_query($conn, "
                SELECT l.nama_berkas, b.*
                FROM berkas_upload b
                JOIN data_lektor l ON b.id_lektor = l.id_lektor
                WHERE b.id_usulan = $id_usulan
                ORDER BY b.tanggal_upload DESC
            ");
    ?>
        <div class="mb-3">
          <a href="admin_fakultas.php?url=data_lektor2" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
        <h5 class="mb-3">Berkas Lektor milik: <strong><?= htmlspecialchars($username_user) ?></strong></h5>
        <table class="table table-bordered table-hover" id="tabelDetailLektor" width="100%" cellspacing="0">
          <thead class="thead-light">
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
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['nama_berkas'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($row['nilai_input'] ?: '-') ?></td>
                  <td>
                    <?php if (!empty($row['file_path'])): ?>
                      <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-info btn-sm">
                        <i class="fas fa-file"></i> Lihat File
                      </a>
                    <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                  </td>
                  <td><?= $row['tanggal_upload'] ?: '-' ?></td>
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
        // ── MODE DAFTAR: usulan yang status >= 1 dari pengguna fakultas ini ──
        $fa_safe = mysqli_real_escape_string($conn, $fakultas_admin);
        $query   = mysqli_query($conn, "
            SELECT uf.id AS id_usulan, p.username, p.nama, uf.jenis_usulan,
                   uf.status, uf.tanggal_pengajuan, uf.tanggal_setujuiunit,
                   (SELECT alasan_tolak FROM berkas_upload 
                    WHERE id_usulan = uf.id AND alasan_tolak IS NOT NULL AND alasan_tolak <> ''
                    LIMIT 1) AS alasan_tolak
            FROM usulan_fungsional uf
            JOIN pengguna p ON uf.id_pengguna = p.id_user
            WHERE LOWER(p.fakultas) = LOWER('$fa_safe')
              AND uf.jenis_usulan = 'Lektor'
              AND uf.status >= 1
            ORDER BY uf.tanggal_pengajuan DESC
        ");
    ?>
        <table class="table table-bordered table-hover" id="tabelUserLektor" width="100%" cellspacing="0">
          <thead class="thead-light text-center">
            <tr>
              <th>No</th>
              <th>Nama</th>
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
                    // Alur status di database:
                    // 1 = Diajukan, 2 = Disetujui Unit Kerja, 3 = Disetujui Pusat,
                    // 4 = Ditolak Unit Kerja, 5 = Ditolak Pusat
                    // Admin fakultas hanya melihat status sampai tingkat unit kerja:
                    // keputusan pusat (3 dan 5) ditampilkan sebagai "Disetujui Unit Kerja".
                    if ($st == '1')                          $badge = "<span class='badge badge-primary'>Diajukan</span>";
                    elseif (in_array($st, ['2', '3', '5'])) $badge = "<span class='badge badge-info'>Disetujui Unit Kerja</span>";
                    elseif ($st == '4')                      $badge = "<span class='badge badge-danger'>Ditolak Unit Kerja</span>";
                    else                                     $badge = "<span class='badge badge-warning'>Menunggu</span>";
            ?>
            <tr class="text-center align-middle">
              <td><?= $no++ ?></td>
              <td class="text-left"><?= htmlspecialchars(!empty($row['nama']) ? $row['nama'] : $row['username']) ?></td>
              <td>
                <?= $badge ?>
                <?php if ($st == '4' && !empty($row['alasan_tolak'])): ?>
                  <br>
                  <button type="button" class="btn btn-link btn-sm p-0 mt-1 btn-lihat-alasan-lektor-fak"
                          data-alasan="<?= htmlspecialchars($row['alasan_tolak']) ?>"
                          data-toggle="modal" data-target="#modalLihatAlasanLektorFak">
                    <i class="fas fa-info-circle"></i> Lihat Alasan
                  </button>
                <?php endif; ?>
              </td>
              <td><?= $row['tanggal_pengajuan'] ?: '-' ?></td>
              <td><?= $row['tanggal_setujuiunit'] ?: '-' ?></td>
              <td>
                <a href="admin_fakultas.php?url=data_lektor2&id_usulan=<?= $row['id_usulan'] ?>"
                   class="btn btn-warning btn-sm mb-1">
                  <i class="fas fa-eye"></i> Lihat
                </a>
                <?php if ($st == '1') { ?>
                <a href="update_status_lektor_fak.php?id_usulan=<?= $row['id_usulan'] ?>&status=Diterima"
                   class="btn btn-success btn-sm mb-1"
                   onclick="return confirm('Terima usulan Lektor ini?')">
                  <i class="fas fa-check"></i> Terima
                </a>
                <button type="button" class="btn btn-danger btn-sm mb-1 btn-tolak-lektor"
                        data-id="<?= $row['id_usulan'] ?>"
                        data-toggle="modal" data-target="#modalTolakLektor">
                  <i class="fas fa-times"></i> Tolak
                </button>
                <?php } ?>
              </td>
            </tr>
            <?php }
            } else {
                echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada pengajuan Lektor dari fakultas ini.</td></tr>";
            } ?>
          </tbody>
        </table>

        <!-- Modal Tolak Lektor -->
        <div class="modal fade" id="modalTolakLektor" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <form method="POST" action="update_status_lektor_fak.php">
              <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                  <h5 class="modal-title"><i class="fas fa-times-circle mr-2"></i>Alasan Penolakan</h5>
                  <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_usulan" id="idUsulanTolakLektor">
                  <input type="hidden" name="status" value="Ditolak">
                  <div class="form-group">
                    <label>Masukkan alasan penolakan:</label>
                    <textarea name="alasan" id="alasanLektor" class="form-control" rows="3" required></textarea>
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
        <div class="modal fade" id="modalLihatAlasanLektorFak" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-info-circle mr-2"></i>Alasan Penolakan</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
              </div>
              <div class="modal-body">
                <p id="isiAlasanLektorFak" class="mb-0" style="white-space: pre-line;"></p>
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
    var tolak = e.target.closest('.btn-tolak-lektor');
    if (tolak) {
        document.getElementById('idUsulanTolakLektor').value = tolak.getAttribute('data-id');
        document.getElementById('alasanLektor').value = '';
    }
    var lihat = e.target.closest('.btn-lihat-alasan-lektor-fak');
    if (lihat) {
        document.getElementById('isiAlasanLektorFak').textContent = lihat.getAttribute('data-alasan');
    }
});

// Cegah form tolak terkirim jika ID usulan kosong
document.addEventListener('submit', function (e) {
    if (e.target.action && e.target.action.indexOf('update_status_lektor_fak.php') !== -1) {
        var idField = e.target.querySelector('#idUsulanTolakLektor');
        if (idField && !idField.value) {
            e.preventDefault();
            alert('ID usulan tidak terbaca. Tutup jendela ini lalu klik tombol Tolak lagi.');
        }
    }
});

// DataTables diinisialisasi setelah semua script (termasuk jQuery) selesai dimuat
window.addEventListener('load', function () {
    if (typeof window.jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    try {
        jQuery('#tabelUserLektor, #tabelDetailLektor').DataTable({
            "pageLength": 5,
            "lengthMenu": [5, 10, 25, 50],
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data",
                "paginate": { "first": "Awal", "last": "Akhir", "next": "→", "previous": "←" }
            }
        });
    } catch (err) {
        console.error('Gagal inisialisasi DataTable:', err);
    }
});
</script>