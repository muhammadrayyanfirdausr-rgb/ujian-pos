<div class="card">
  <div class="card-body row">
    <div class="card-title h3 col-8">Tambah Data Sales</div>
    <div class="col-4 mb-2">
      <a href="?m=siswa&s=view" class="btn btn-md btn-primary float-end">Kembali</a>
    </div>

    <form action="?m=siswa&s=simpan" method="post">
      <div class="mb-2">
        <input type="text" class="form-control" name="id" placeholder="Identitan digital" autofocus required>
      </div>

      <div class="mb-2">
        <input type="text" class="form-control" name="nama" placeholder="Nama" required>
      </div>

      <div class="mb-2">
        <label for="jk">Jenis Kelamin</label><br>
        <input type="radio" name="jk" value="laki-laki" checked> Laki-laki
        <input type="radio" name="jk" value="perempuan"> Perempuan
      </div>

      <div class="mb-2">
        <input type="text" class="form-control" name="tempat_lahir" placeholder="Tempat Lahir">
      </div>

      <div class="mb-2">
        <input type="date" class="form-control" name="tanggal_lahir" placeholder="Tanggal Lahir">
      </div>

      <div class="mb-2">
        <textarea class="form-control" name="alamat" placeholder="alamat" rows="4"></textarea>
      </div>

      <div class="mb-2">
        <input type="number" class="form-control" name="nomor telepon" placeholder="nomor telepon" required>
      </div>

      <div class="mb-2">
        <input type="email" class="form-control" name="email" placeholder="Email" required>
      </div>

      <div class="mb-2">
        <select name="jurusan_id" class="form-control" required>
          <option value="">-- pilih jurusan --</option>
          <?php
          include_once "setting.php";
          $jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan");
          while ($j = mysqli_fetch_array($jurusan)) {
            echo "<option value='{$j['id']}'>{$j['jurusan']}</option>";
          }
          ?>
        </select>
      </div>

      <div class="mb-2">
        <input type="reset" class="btn btn-sm btn-danger" value="Reset">
        <input type="submit" class="btn btn-sm btn-primary" name="simpan" value="Simpan">
      </div>
    </form>
  </div>
</div>