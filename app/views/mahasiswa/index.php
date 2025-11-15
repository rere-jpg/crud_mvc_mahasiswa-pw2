<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <h3 class="text-center mb-4">Data Mahasiswa</h3>

        <a href="<?= BASE_URL ?>tambah" class="btn btn-primary mb-3">+ Tambah Data</a>

        <table class="table table-bordered text-center">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data["mahasiswa"] as $m): ?>
                    <tr>
                        <td><?= $m['id'] ?></td>
                        <td><?= $m['nama'] ?></td>
                        <td><?= $m['nim'] ?></td>
                        <td><?= $m['jurusan'] ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>detail/<?= $m['id'] ?>">Detail</a> |
                            <a href="<?= BASE_URL ?>edit/<?= $m['id'] ?>">Edit</a> |
                            <a href="<?= BASE_URL ?>hapus/<?= $m['id'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>

</html>