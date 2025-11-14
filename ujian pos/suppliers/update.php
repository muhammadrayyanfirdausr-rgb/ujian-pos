<?php
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $jurusan = $_POST['suppliers'];
    $kapasitas = $_POST['kapasitas'];
    $terisi = $_POST['terisi'];

    include_once "setting.php";
    $sql = "UPDATE suppliers SET suppliers='$jurusan', kapasitas='$kapasitas', terisi='$terisi' WHERE id='$id'";
    $result = mysqli_query($koneksi, $sql);
    if($result) {
        header('location: ?m=suppliers&s=tampil');
    }else {
        echo "Error:" . $sql . "<br>" . $koneksi->error;
    }
}else {
    echo "Jangan akses langsung ke file simpan.php";
}