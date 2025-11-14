<?php
$submodule = (isset($_GET['s'])) ? $_GET['s'] : "tampil";
switch($submodule) {
    case 'tampil':default;
        include "sales/tampil.php";
        break;
        case 'tambah':
        include "sales/tambah.php";
        break;
          case 'simpan':
        include "sales/simpan.php";
        break;
          case 'edit':
        include "sales/edit.php";
        break;
          case 'update':
        include "sales/update.php";
        break;
          case 'hapus':
        include "sales/hapus.php";
        break;    
} 