<!DOCTYPE html>
<html>

<head>
    <title>Detail Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <h3 class="text-center mb-4">Detail Data Mahasiswa</h3>

        <div class="card w-50 mx-auto">
            <div class="card-body">

                <p><strong>Nama:</strong> <?= $data['mhs']['nama'] ?></p>
                <p><strong>NIM:</strong> <?= $data['mhs']['nim'] ?></p>
                <p><strong>Jurusan:</strong> <?= $data['mhs']['jurusan'] ?></p>

                <a href="<?= BASE_URL ?>mahasiswa" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </div>
        </div>
    </div>

</body>

</html>