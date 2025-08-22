<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/form-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>CRUD | Formulir</title>
</head>

<body>
    <div class="container-form">
        <form action="../controllers/post.data.php" method="post" enctype="multipart/form-data">
            <div class="title">
                <h1>Formulir Mahasiswa</h1>
            </div>
            <div class="col-1">
                <label for="label">Nis</label>
                <input type="text" name="nis" id="nis" placeholder="masukkan nis" required>
            </div>
            <div class="col-2">
                <label for="label">Nama</label>
                <input type="text" name="name" id="nama" placeholder="masukkan nama" required>
            </div>
            <div class="col-3">
                <label for="label">Jenis Kelamin</label>
                <span><input type="radio" name="gender" value="male">Laki-laki</span>
                <span><input type="radio" name="gender" value="female">Perempuan</span>
            </div>
            <div class="col-4">
                <label for="telepon">Telepon</label>
                <div class="phone-group">
                    <span>+62</span>
                    <input type="tel" name="telp" id="telepon" placeholder="8123456789">
                </div>
            </div>
            <div class="col-5">
                <label for="label">Alamat</label>
                <textarea name="address" id="alamat" placeholder="Isi alamat kamu di sini!"></textarea>
            </div>
            <div class="col-6">
                <label for="label">Foto</label>
                <span><input type="checkbox" name="change" id="ubah"> Ceklis untuk ganti foto</span>
                <input type="file" name="picture" id="gambar">
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>

</html>