<div class="card">
    <div class="card-body row">
        <div class="card-title h3 col-8">Tambah Data suppliers</div>
        <div class="col-4 mb-2">
            <a href="?m=jurusan&s=view" class="btn btn-md btn-primary float-end">Kembali</a>
        </div>
        <form action="?m=jurusan&s=simpan" method="post">
            <div class="mb-2">
               <input type="text" class="form-control" name="suppliers" placeholder="suppliers" required>
           </div>
          <div class="mb-2">
             <textarea class="form-control" name="address" placeholder="address" rows="4"></textarea>
          </div>
            <div class="mb-2">
               <input type="number" class="form-control" name="phone" placeholder="phone" required>
             </div>
            <div class="mb-2">
              <input type="email" class="form-control" name="email" placeholder="Email" required>
           </div>
            <div class="mb-2">
                <input type="reset" class="btn btn-sm btn-danger">
                <input type="submit" class="btn btn-sm btn-primary" name="simpan" value="simpan">
            </div>
        </form>
     <div>
 </div>