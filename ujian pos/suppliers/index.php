<?php
$submodule = (isset($_GET['s'])) ? $_GET['s'] : "tampil";
switch($submodule) {
    case 'tampil':default;
        include "suppliers/tampil.php";
        break;
        case 'tambah':
        include "suppliers/tambah.php";
        break;
          case 'simpan':
        include "suppliers/simpan.php";
        break;
          case 'edit':
        include "suppliers/edit.php";
        break;
          case 'update':
        include "suppliers/update.php";
        break;
          case 'hapus':
        include "suppliers/hapus.php";
        break;    
} 