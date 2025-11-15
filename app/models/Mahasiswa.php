<?php

require_once __DIR__ . '/../core/Database.php';

class Mahasiswa
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllMahasiswa()
    {
        $sql = "SELECT * FROM mahasiswa";
        $result = $this->db->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM mahasiswa WHERE id = $id";
        $result = $this->db->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function tambahMahasiswa($data)
    {
        $nama = $data['nama'];
        $nim = $data['nim'];
        $jurusan = $data['jurusan'];

        //fungsi cek apakah nim sudah ada
        $cek = $this->db->conn->query("SELECT * FROM mahasiswa WHERE nim = '$nim'");

        if($cek->num_rows > 0){
            return "nim_duplicate"; //nim sudah ada
        }

        $sql = "INSERT INTO mahasiswa (nama, nim, jurusan) VALUES ('$nama', '$nim', '$jurusan')";
        return $this->db->conn->query($sql);
    }

    public function updateMahasiswa($data, $id)
    {
        $nama = $data['nama'];
        $nim = $data['nim'];
        $jurusan = $data['jurusan'];

        $sql = "UPDATE mahasiswa SET nama='$nama', nim='$nim', jurusan='$jurusan' WHERE id=$id";
        return $this->db->conn->query($sql);
    }

    public function hapusMahasiswa($id)
    {
        // Hapus Data Mahasiswa
        $sql = "DELETE FROM mahasiswa WHERE id=$id";
        $this->db->conn->query($sql);

        // Rapihkan ID Mahasiswa
        $this->db->conn->query("SET @count = 0");
        $this->db->conn->query("UPDATE mahasiswa SET id = @count:= @count + 1");

        // Reset AUTO_INCREMENT 
        $this->db->conn->query("ALTER TABLE mahasiswa AUTO_INCREMENT = 1");
        return true;
    }
}
