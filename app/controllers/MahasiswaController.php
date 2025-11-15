<?php

// controller is loaded from public/index.php
require_once __DIR__ . '/../models/Mahasiswa.php';

class MahasiswaController
{

    private $model;

    public function __construct()
    {
        $this->model = new Mahasiswa();
    }

    public function index(): void
    {
        $data["mahasiswa"] = $this->model->getAllMahasiswa();
        require_once __DIR__ . '/../views/mahasiswa/index.php';
    }

    public function tambah(): void
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $insert = $this->model->tambahMahasiswa($_POST);

            if($insert === "nim_duplicate"){
                $error = "NIM sudah terdaftar!";
                require_once __DIR__ . '/../views/mahasiswa/tambah.php';
                exit;
            }
            header("Location: " . BASE_URL . "mahasiswa");
            exit;
        }
        require_once __DIR__ . '/../views/mahasiswa/tambah.php';
    }

    public function edit($id): void
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->model->updateMahasiswa($_POST, $id);
            header("Location: " . BASE_URL . "mahasiswa");
            exit;
        }
        $data["mhs"] = $this->model->getById($id);
        require_once __DIR__ . '/../views/mahasiswa/edit.php';
    }

    public function detail($id): void
    {
        $data["mhs"] = $this->model->getById($id);
        require_once __DIR__ . '/../views/mahasiswa/detail.php';
    }

    public function hapus($id): void
    {
        $this->model->hapusMahasiswa($id);
        header("Location: " . BASE_URL . "mahasiswa");
        exit;
    }
}
