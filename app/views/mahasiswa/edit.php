<!DOCTYPE html>
<html>

<head>
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <h3 class="text-center mb-4">Edit Data Mahasiswa</h3>

        <form action="" method="POST" class="w-50 mx-auto">

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control"
                    value="<?= $data['mhs']['nama'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control"
                    value="<?= $data['mhs']['nim'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan" class="form-control"
                    value="<?= $data['mhs']['jurusan'] ?>" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Update</button>
            <a href="<?= BASE_URL ?>mahasiswa" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </form>
    </div>

</body>

</html>