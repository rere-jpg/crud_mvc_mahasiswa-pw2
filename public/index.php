<?php

require_once "../config/config.php";
require_once "../app/controllers/MahasiswaController.php";

$url = isset($_GET['url']) ? $_GET['url'] : 'mahasiswa';

$controller = new MahasiswaController();

if ($url == "mahasiswa") {
    $controller->index();
} elseif ($url == "tambah") {
    $controller->tambah();
} elseif (strpos($url, "edit/") === 0) {
    $id = explode("/", $url)[1];
    $controller->edit($id);
} elseif (strpos($url, "detail/") === 0) {
    $id = explode("/", $url)[1];
    $controller->detail($id);
} elseif (strpos($url, "hapus/") === 0) {
    $id = explode("/", $url)[1];
    $controller->hapus($id);
}
