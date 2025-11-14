<?php
if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $jurusan = $_POST['suppliers'];
    $kapasitas = $_POST['kapasitas'];
    $terisi = $_POST['terisi'];

    include_once "setting.php";
    $sql = "INSERT INTO suppliers SET suppliers='$suppliers', kapasitas='$kapasitas', terisi='$terisi'";
    $result = mysqli_query($koneksi, $sql);
    if($result) {
        header('location: ?m=suppliers&s=tampil');
    }else {
        echo "Error:" . $sql . "<br>" . $koneksi->error;
    }
}else {
    echo "Jangan akses langsung ke file simpan.php";
}