<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/view-style.css">
</head>

<body>
    <?php
    include '../configs/connection.php';
    $query = mysqli_query($connect, "SELECT * FROM mahasiswa");

    $mahasiswa = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $mahasiswa[] = $row;
    }

    ?>
    <header>
        <h1>Daftar Mahasiswa</h1>
    </header>
    <div class="container">


        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($mahasiswa as $mhs) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><img src="../assets/img/<?= $mhs['foto'] ?>" alt="Foto" width="60"></td>
                        <td><?= $mhs['nis'] ?></td>
                        <td><?= $mhs['nama'] ?></td>
                        <td><?= $mhs['jenis_kelamin'] ?></td>
                        <td><?= $mhs['no_telepon'] ?></td>
                        <td><?= $mhs['alamat'] ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?= $mhs['nis'] ?>" class="edit-btn">Edit</a>
                            <a href="../controllers/delete.data.php?id=<?= $mhs['id'] ?>" class="delete-btn" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <footer>
        &copy; 2025 CRUD Mahasiswa.
    </footer>
</body>

</html>