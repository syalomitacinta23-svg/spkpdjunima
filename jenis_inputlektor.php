<form action="" method="post" enctype="multipart/form-data">
    <label for="id_lektor">Pilih Lektor:</label>
    <select name="id_lektor" id="id_lektor" required>
        <?php
        $result = mysqli_query($conn, "SELECT id_lektor, nama_berkas, jenis_input FROM data_lektor");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='".$row['id_lektor']."' data-jenis='".$row['jenis_input']."'>"
                 .$row['nama_berkas']." (".$row['jenis_input'].")</option>";
        }
        ?>
    </select>

    <div id="inputan_box" style="margin-top:10px; display:none;">
        <textarea name="nilai_input" placeholder="Masukkan teks..." class="form-control"></textarea>
    </div>

    <div id="upload_box" style="margin-top:10px; display:none;">
        <input type="file" name="berkas" class="form-control">
    </div>

    <button type="submit" name="submit" class="btn btn-primary mt-3">Simpan</button>
</form>

<script>
document.getElementById('id_lektor').addEventListener('change', function() {
    let jenis = this.options[this.selectedIndex].getAttribute('data-jenis');
    document.getElementById('inputan_box').style.display = (jenis === 'inputan') ? 'block' : 'none';
    document.getElementById('upload_box').style.display  = (jenis === 'upload')  ? 'block' : 'none';
});
</script>
