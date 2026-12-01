<?php
// ============================================================
// DATA FUNGSIONAL LEKTOR - Admin Pusat (Superadmin)
// ============================================================
include "koneksi.php";
?>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">
      <i class="fas fa-chalkboard-teacher mr-2"></i>
      Data Pengajuan Fungsional Lektor
    </h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
    <?php
    if (isset($_GET['id_usulan'])) {
        // ── MODE DETAIL: berdasarkan id_usulan (satu pengajuan saja) ──
        $id_usulan = intval($_GET['id_usulan']);
        $mode      = $_GET['mode'] ?? 'pending';

        // Ambil nama pemilik usulan
        $user_res  = mysqli_query($conn, "
            SELECT p.username, p.nama
            FROM usulan_fungsional uf
            JOIN pengguna p ON p.id_user = uf.id_pengguna
            WHERE uf.id = $id_usulan
        ");
        $user_data = mysqli_fetch_assoc($user_res);
        // Tampilkan nama; jika nama belum diisi, pakai username sebagai cadangan
        $username_user = '(Tidak ditemukan)';
        if ($user_data) {
            $username_user = !empty($user_data['nama']) ? $user_data['nama'] : $user_data['username'];
        }

        // Riwayat pusat HANYA berisi berkas yang pernah disetujui unit kerja
        // (tanggal_unitsetuju terisi). Berkas yang ditolak unit kerja
        // tidak boleh tampil di halaman admin pusat.
        if ($mode === 'riwayat') {
            $statusFilter = "b.status IN ('Disetujui Pusat', 'Ditolak') AND b.tanggal_unitsetuju IS NOT NULL";
            $judulMode    = 'Riwayat';
        } else {
            $statusFilter = "b.status = 'Diterima'";
            $judulMode    = 'Menunggu Keputusan Pusat';
        }

        // Ambil berkas HANYA dari usulan ini
        $result = mysqli_query($conn, "
            SELECT l.nama_berkas, b.*
            FROM berkas_upload b
            JOIN data_lektor l ON b.id_lektor = l.id_lektor
            WHERE b.id_usulan = $id_usulan
              AND $statusFilter
            ORDER BY b.tanggal_upload DESC
        ");
    ?>
        <div class="mb-3">
          <a href="admin.php?url=data_lektor" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
        <h5 class="mb-1">Data Berkas milik: <strong><?= htmlspecialchars($username_user) ?></strong></h5>
        <p class="text-muted mb-3">Status: <strong><?= $judulMode ?></strong></p>
        <table class="table table-bordered table-hover" id="tabelDetailLektor" width="100%" cellspacing="0">
          <thead class="thead-light">
            <tr>
              <th>No</th>
              <th>Nama Berkas</th>
              <th>Inputan</th>
              <th>File</th>
              <th>Tanggal Upload</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $ada = false;
            while ($row = mysqli_fetch_assoc($result)) {
                $ada = true;
                if ($row['status'] === 'Disetujui Pusat') {
                    $badge = '<span class="badge badge-success">Disetujui Pusat</span>';
                } elseif ($row['status'] === 'Ditolak') {
                    $badge = '<span class="badge badge-danger">Ditolak Pusat</span>';
                } else {
                    $badge = '<span class="badge badge-info">Disetujui Unit Kerja</span>';
                }
            ?>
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
              <td>
                <?= $badge ?>
                <?php if ($row['status'] === 'Ditolak' && !empty($row['alasan_tolak'])): ?>
                  <br>
                  <button type="button" class="btn btn-link btn-sm p-0 mt-1 btn-lihat-alasan-lektor"
                          data-alasan="<?= htmlspecialchars($row['alasan_tolak']) ?>"
                          data-toggle="modal" data-target="#modalAlasanLektor">
                    <i class="fas fa-info-circle"></i> Lihat Alasan
                  </button>
                <?php endif; ?>
              </td>
            </tr>
            <?php }
            if (!$ada) { ?>
              <tr><td colspan="6" class="text-center text-muted">Tidak ada data.</td></tr>
            <?php } ?>
          </tbody>
        </table>

    <?php
    } else {
        // ── MODE DAFTAR: menunggu keputusan pusat (satu baris per usulan) ──
        $query = mysqli_query($conn, "
            SELECT b.id_usulan, p.id_user, p.username, p.nama, uf.jenis_usulan,
                   MAX(b.tanggal_upload) AS tanggal_pengajuan,
                   MAX(b.tanggal_unitsetuju) AS tanggal_unitsetuju
            FROM pengguna p
            INNER JOIN berkas_upload b ON p.id_user = b.id_user
            INNER JOIN usulan_fungsional uf ON uf.id = b.id_usulan
            WHERE b.status = 'Diterima'
            GROUP BY b.id_usulan, p.id_user, p.username, p.nama, uf.jenis_usulan
            ORDER BY b.id_usulan ASC
        ");

        // ── MODE RIWAYAT: sudah disetujui/ditolak PUSAT (per usulan) ──
        // Syarat tanggal_unitsetuju IS NOT NULL memastikan hanya pengajuan
        // yang pernah lolos unit kerja yang tampil. Penolakan oleh unit kerja
        // tidak ikut masuk ke sini.
        $query_riwayat = mysqli_query($conn, "
            SELECT b.id_usulan, p.id_user, p.username, p.nama, uf.jenis_usulan,
                   MAX(b.tanggal_upload) AS tanggal_pengajuan,
                   MAX(b.tanggal_pusatsetuju) AS tanggal_diproses,
                   b.status,
                   MAX(b.alasan_tolak) AS alasan_tolak
            FROM pengguna p
            INNER JOIN berkas_upload b ON p.id_user = b.id_user
            INNER JOIN usulan_fungsional uf ON uf.id = b.id_usulan
            WHERE b.status IN ('Disetujui Pusat', 'Ditolak')
              AND b.tanggal_unitsetuju IS NOT NULL
            GROUP BY b.id_usulan, p.id_user, p.username, p.nama, uf.jenis_usulan, b.status
            ORDER BY tanggal_diproses DESC
        ");
    ?>
        <!-- Tabel Menunggu Keputusan -->
        <h6 class="font-weight-bold text-warning mb-2">
          <i class="fas fa-clock"></i> Menunggu Keputusan Pusat
        </h6>
        <table class="table table-bordered table-hover mb-5" id="tabelUserLektor" width="100%" cellspacing="0">
          <thead class="thead-light text-center">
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
            $ada = false;
            while ($row = mysqli_fetch_assoc($query)) {
                $ada = true;
            ?>
            <tr class="text-center">
              <td><?= $no++ ?></td>
              <td class="text-left"><?= htmlspecialchars(!empty($row['nama']) ? $row['nama'] : $row['username']) ?></td>
              <td><?= htmlspecialchars($row['jenis_usulan']) ?></td>
              <td><span class="badge badge-info">Disetujui Unit Kerja</span></td>
              <td><?= $row['tanggal_pengajuan'] ?: '-' ?></td>
              <td><?= $row['tanggal_unitsetuju'] ?: '-' ?></td>
              <td>
                <a href="admin.php?url=data_lektor&id_usulan=<?= $row['id_usulan'] ?>&mode=pending"
                   class="btn btn-warning btn-sm mb-1">
                  <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="update_status_lektor_pusat.php?id_usulan=<?= $row['id_usulan'] ?>&status=Disetujui%20Pusat"
                   class="btn btn-success btn-sm mb-1"
                   onclick="return confirm('Setujui berkas Lektor ini di tingkat pusat?')">
                  <i class="fas fa-check"></i> Setujui Pusat
                </a>
                <button type="button"
                        class="btn btn-danger btn-sm mb-1 btn-tolak-lektor-pusat"
                        data-id="<?= $row['id_usulan'] ?>"
                        data-toggle="modal"
                        data-target="#modalTolakLektorPusat">
                  <i class="fas fa-times"></i> Tolak
                </button>
              </td>
            </tr>
            <?php }
            if (!$ada) { ?>
              <tr><td colspan="7" class="text-center text-muted">Tidak ada data menunggu keputusan.</td></tr>
            <?php } ?>
          </tbody>
        </table>

        <!-- Modal Tolak Lektor Pusat -->
        <div class="modal fade" id="modalTolakLektorPusat" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <form method="POST" action="update_status_lektor_pusat.php">
              <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                  <h5 class="modal-title"><i class="fas fa-times-circle mr-2"></i>Alasan Penolakan Pusat</h5>
                  <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_usulan" id="idUsulanTolakLektorPusat">
                  <input type="hidden" name="status" value="Ditolak">
                  <div class="form-group">
                    <label>Masukkan alasan penolakan:</label>
                    <textarea name="alasan" id="alasanTolakLektorPusat" class="form-control" rows="3" required></textarea>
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

        <!-- Tabel Riwayat -->
        <h6 class="font-weight-bold text-success mb-2">
          <i class="fas fa-history"></i> Riwayat Keputusan Pusat
        </h6>
        <table class="table table-bordered table-hover" id="tabelRiwayatLektor" width="100%" cellspacing="0">
          <thead class="thead-light text-center">
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Status Akhir</th>
              <th>Tanggal Pengajuan</th>
              <th>Tanggal Diproses</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $ada = false;
            while ($row = mysqli_fetch_assoc($query_riwayat)) {
                $ada = true;
                $badge = $row['status'] === 'Disetujui Pusat'
                    ? '<span class="badge badge-success">Disetujui Pusat</span>'
                    : '<span class="badge badge-danger">Ditolak Pusat</span>';
            ?>
            <tr class="text-center">
              <td><?= $no++ ?></td>
              <td class="text-left"><?= htmlspecialchars(!empty($row['nama']) ? $row['nama'] : $row['username']) ?></td>
              <td>
                <?= $badge ?>
                <?php if ($row['status'] === 'Ditolak' && !empty($row['alasan_tolak'])): ?>
                  <br>
                  <button type="button" class="btn btn-link btn-sm p-0 mt-1 btn-lihat-alasan-lektor"
                          data-alasan="<?= htmlspecialchars($row['alasan_tolak']) ?>"
                          data-toggle="modal" data-target="#modalAlasanLektor">
                    <i class="fas fa-info-circle"></i> Lihat Alasan
                  </button>
                <?php endif; ?>
              </td>
              <td><?= $row['tanggal_pengajuan'] ?: '-' ?></td>
              <td><?= $row['tanggal_diproses'] ?: '-' ?></td>
              <td>
                <a href="admin.php?url=data_lektor&id_usulan=<?= $row['id_usulan'] ?>&mode=riwayat"
                   class="btn btn-secondary btn-sm">
                  <i class="fas fa-eye"></i> Lihat Detail
                </a>
              </td>
            </tr>
            <?php }
            if (!$ada) { ?>
              <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat keputusan.</td></tr>
            <?php } ?>
          </tbody>
        </table>

    <?php } ?>
    </div>
  </div>
</div>

<!-- Modal Alasan Penolakan (untuk melihat, bukan mengisi) -->
<div class="modal fade" id="modalAlasanLektor" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="fas fa-times-circle mr-1"></i> Alasan Penolakan</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <p id="isiAlasanTolakLektor" class="mb-0"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
// Handler tombol memakai JavaScript biasa (event delegation) supaya tetap bekerja
// walaupun jQuery baru dimuat setelah halaman ini, dan pada baris di halaman DataTables mana pun.
document.addEventListener('click', function (e) {
    var tolak = e.target.closest('.btn-tolak-lektor-pusat');
    if (tolak) {
        document.getElementById('idUsulanTolakLektorPusat').value = tolak.getAttribute('data-id');
        document.getElementById('alasanTolakLektorPusat').value = '';
    }
    var alasan = e.target.closest('.btn-lihat-alasan-lektor');
    if (alasan) {
        document.getElementById('isiAlasanTolakLektor').textContent = alasan.getAttribute('data-alasan');
    }
});

// Cegah form tolak terkirim jika ID usulan kosong
document.addEventListener('submit', function (e) {
    if (e.target.action && e.target.action.indexOf('update_status_lektor_pusat.php') !== -1) {
        var idField = e.target.querySelector('#idUsulanTolakLektorPusat');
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
        jQuery('#tabelUserLektor, #tabelDetailLektor, #tabelRiwayatLektor').DataTable({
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