<?php
include "koneksi.php";
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            Data Pengajuan Pangkat Golongan
        </h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">

        <?php
        // ======================================================
        // MODE DETAIL: berdasarkan id_usulan (satu pengajuan saja)
        // ======================================================
        if (isset($_GET['id_usulan'])) {
            $id_usulan = intval($_GET['id_usulan']);
            $mode      = $_GET['mode'] ?? 'pending'; // pending | riwayat

            // Ambil data usulan + username pemilik + jenis usulan
            $qUsulan = mysqli_query($conn, "
                SELECT ug.id, ug.jenis_usulan, p.username, p.nama
                FROM usulan_golongan ug
                JOIN pengguna p ON p.id_user = ug.id_pengguna
                WHERE ug.id = $id_usulan
            ");
            $usulan_data = mysqli_fetch_assoc($qUsulan);
            // Tampilkan nama; jika nama belum diisi, pakai username sebagai cadangan
            $nama_user = '(Tidak ditemukan)';
            if ($usulan_data) {
                $nama_user = !empty($usulan_data['nama']) ? $usulan_data['nama'] : $usulan_data['username'];
            }

            // Tentukan tabel sumber nama_berkas berdasarkan kategori usulan,
            // supaya JOIN mengambil nama berkas dari tabel yang benar
            // (data_golongan_umum untuk Fungsional Umum, data_golongan_tertentu untuk lainnya).
            $is_umum = (stripos(trim($usulan_data['jenis_usulan'] ?? ''), 'Fungsional Umum') !== false);
            if ($is_umum) {
                $join_sql = "JOIN data_golongan_umum g ON b.id_golongan = g.id_golumum";
            } else {
                $join_sql = "JOIN data_golongan_tertentu g ON b.id_golongan = g.id";
            }

            // Tentukan filter status sesuai mode.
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
                SELECT g.nama_berkas, b.*
                FROM berkas_upload3 b
                $join_sql
                WHERE b.id_usulan = $id_usulan
                  AND $statusFilter
                ORDER BY b.tanggal_upload DESC
            ");
        ?>

            <div class="mb-3">
                <a href="admin.php?url=data_golongan" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <h5 class="mb-1">Data Berkas milik: <strong><?= htmlspecialchars($nama_user); ?></strong></h5>
            <p class="text-muted mb-3">Status: <strong><?= $judulMode; ?></strong></p>

            <table class="table table-bordered" id="tabelDetail">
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
                while ($row = mysqli_fetch_assoc($result)) {
                    if ($row['status'] === 'Disetujui Pusat') {
                        $badge = '<span class="badge badge-success">Disetujui Pusat</span>';
                    } elseif ($row['status'] === 'Ditolak') {
                        $badge = '<span class="badge badge-danger">Ditolak Pusat</span>';
                    } else {
                        $badge = '<span class="badge badge-info">Disetujui Unit Kerja</span>';
                    }
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_berkas']); ?></td>
                        <td><?= htmlspecialchars($row['nilai_input'] ?: '-'); ?></td>
                        <td>
                            <?php if ($row['file_path']) { ?>
                                <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-info btn-sm">
                                    <i class="fas fa-file"></i> Lihat
                                </a>
                            <?php } else { echo '-'; } ?>
                        </td>
                        <td><?= $row['tanggal_upload'] ?: '-'; ?></td>
                        <td>
                            <?= $badge; ?>
                            <?php if ($row['status'] === 'Ditolak' && !empty($row['alasan_tolak'])): ?>
                                <br>
                                <button type="button" class="btn btn-link btn-sm p-0 btn-lihat-alasan"
                                        data-alasan="<?= htmlspecialchars($row['alasan_tolak']); ?>"
                                        data-toggle="modal" data-target="#modalLihatAlasan">
                                    <i class="fas fa-info-circle"></i> Lihat Alasan
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

        <?php
        } else {
            // ======================================================
            // MODE DAFTAR: menunggu keputusan pusat (satu baris per usulan)
            // ======================================================
            $query = mysqli_query($conn, "
                SELECT ug.id AS id_usulan, p.id_user, p.username, p.nama, ug.jenis_usulan,
                       MAX(b.tanggal_upload) AS tanggal_pengajuan,
                       MAX(b.tanggal_unitsetuju) AS tanggal_unitsetuju
                FROM pengguna p
                INNER JOIN usulan_golongan ug ON p.id_user = ug.id_pengguna
                INNER JOIN berkas_upload3 b ON ug.id = b.id_usulan
                WHERE b.status = 'Diterima'
                GROUP BY ug.id, p.id_user, p.username, p.nama, ug.jenis_usulan
                ORDER BY ug.id ASC
            ");

            // ======================================================
            // MODE RIWAYAT: sudah disetujui/ditolak PUSAT (per usulan)
            // Syarat tanggal_unitsetuju IS NOT NULL memastikan hanya
            // pengajuan yang pernah lolos unit kerja yang tampil.
            // Penolakan oleh unit kerja tidak ikut masuk ke sini.
            // ======================================================
            $query_riwayat = mysqli_query($conn, "
                SELECT ug.id AS id_usulan, p.id_user, p.username, p.nama, ug.jenis_usulan,
                       MAX(b.tanggal_upload) AS tanggal_pengajuan,
                       MAX(b.tanggal_unitsetuju) AS tanggal_diproses,
                       b.status,
                       MAX(b.alasan_tolak) AS alasan_tolak
                FROM pengguna p
                INNER JOIN usulan_golongan ug ON p.id_user = ug.id_pengguna
                INNER JOIN berkas_upload3 b ON ug.id = b.id_usulan
                WHERE b.status IN ('Disetujui Pusat', 'Ditolak')
                  AND b.tanggal_unitsetuju IS NOT NULL
                GROUP BY ug.id, p.id_user, p.username, p.nama, ug.jenis_usulan, b.status
                ORDER BY tanggal_diproses DESC
            ");
        ?>

            <!-- Tabel Menunggu Keputusan -->
            <h6 class="font-weight-bold text-warning mb-2">
                <i class="fas fa-clock"></i> Menunggu Keputusan Pusat
            </h6>
            <table class="table table-bordered mb-5" id="tabelUser">
                <thead class="thead-light">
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
                $ada_data = false;
                while ($row = mysqli_fetch_assoc($query)) {
                    $ada_data = true;
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars(!empty($row['nama']) ? $row['nama'] : $row['username']); ?></td>
                        <td><?= htmlspecialchars($row['jenis_usulan']); ?></td>
                        <td><span class="badge badge-info">Disetujui Unit Kerja</span></td>
                        <td><?= $row['tanggal_pengajuan'] ?: '-'; ?></td>
                        <td><?= $row['tanggal_unitsetuju'] ?: '-'; ?></td>
                        <td>
                            <a href="admin.php?url=data_golongan&id_usulan=<?= $row['id_usulan']; ?>&mode=pending"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                            <a href="update_status_user.php?id_usulan=<?= $row['id_usulan']; ?>&status=Disetujui%20Pusat"
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Setujui berkas ini di tingkat pusat?')">
                                <i class="fas fa-check"></i> Setujui Pusat
                            </a>
                            <button type="button"
                                    class="btn btn-danger btn-sm btn-tolak-pusat"
                                    data-id="<?= $row['id_usulan']; ?>"
                                    data-toggle="modal"
                                    data-target="#modalTolakPusat">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </td>
                    </tr>
                <?php }
                if (!$ada_data) { ?>
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada data menunggu keputusan.</td></tr>
                <?php } ?>
                </tbody>
            </table>

            <!-- Modal Tolak Pusat -->
            <div class="modal fade" id="modalTolakPusat" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <form method="POST" action="update_status_user.php">
                  <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                      <h5 class="modal-title"><i class="fas fa-times-circle mr-2"></i>Alasan Penolakan Pusat</h5>
                      <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id_usulan" id="idUsulanTolakPusat">
                      <input type="hidden" name="status" value="Ditolak">
                      <div class="form-group">
                        <label>Masukkan alasan penolakan:</label>
                        <textarea name="alasan" id="alasanTolakPusat" class="form-control" rows="3" required></textarea>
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
            <table class="table table-bordered" id="tabelRiwayat">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Usulan</th>
                        <th>Status Akhir</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Diproses</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $ada_riwayat = false;
                while ($row = mysqli_fetch_assoc($query_riwayat)) {
                    $ada_riwayat = true;
                    $badge = $row['status'] === 'Disetujui Pusat'
                        ? '<span class="badge badge-success">Disetujui Pusat</span>'
                        : '<span class="badge badge-danger">Ditolak Pusat</span>';
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars(!empty($row['nama']) ? $row['nama'] : $row['username']); ?></td>
                        <td><?= htmlspecialchars($row['jenis_usulan']); ?></td>
                        <td>
                            <?= $badge; ?>
                            <?php if ($row['status'] === 'Ditolak' && !empty($row['alasan_tolak'])): ?>
                                <br>
                                <button type="button" class="btn btn-link btn-sm p-0 btn-lihat-alasan"
                                        data-alasan="<?= htmlspecialchars($row['alasan_tolak']); ?>"
                                        data-toggle="modal" data-target="#modalLihatAlasan">
                                    <i class="fas fa-info-circle"></i> Lihat Alasan
                                </button>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['tanggal_pengajuan'] ?: '-'; ?></td>
                        <td><?= $row['tanggal_diproses'] ?: '-'; ?></td>
                        <td>
                            <a href="admin.php?url=data_golongan&id_usulan=<?= $row['id_usulan']; ?>&mode=riwayat"
                               class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </td>
                    </tr>
                <?php }
                if (!$ada_riwayat) { ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada riwayat keputusan.</td></tr>
                <?php } ?>
                </tbody>
            </table>

            <!-- Modal Lihat Alasan (dipakai bersama untuk semua baris Ditolak) -->
            <div class="modal fade" id="modalLihatAlasan" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-info-circle mr-2"></i>Alasan Penolakan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body">
                    <p id="isiAlasanModal" class="mb-0"></p>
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
    var tolak = e.target.closest('.btn-tolak-pusat');
    if (tolak) {
        document.getElementById('idUsulanTolakPusat').value = tolak.getAttribute('data-id');
        document.getElementById('alasanTolakPusat').value = '';
    }
    var alasan = e.target.closest('.btn-lihat-alasan');
    if (alasan) {
        document.getElementById('isiAlasanModal').textContent = alasan.getAttribute('data-alasan');
    }
});

// Cegah form tolak terkirim jika ID usulan kosong
document.addEventListener('submit', function (e) {
    if (e.target.action && e.target.action.indexOf('update_status_user.php') !== -1) {
        var idField = e.target.querySelector('#idUsulanTolakPusat');
        if (idField && !idField.value) {
            e.preventDefault();
            alert('ID usulan tidak terbaca. Tutup jendela ini lalu klik tombol Tolak lagi.');
        }
    }
});

// DataTables diinisialisasi setelah semua script (termasuk jQuery) selesai dimuat
window.addEventListener('load', function () {
    if (typeof window.jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    jQuery('#tabelUser, #tabelDetail, #tabelRiwayat').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "→",
                previous: "←"
            }
        }
    });
});
</script>