<?php
include "../configs/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = $_POST['nis'];
    $$name = $_POST['name'];
    $gender = $_POST['gender'];
    $telp = $_POST['telp'];
    $address = $_POST['address'];
    $picture = $_POST['picture'];

    $injec_nis = mysqli_real_escape_string($connect, $nis);
    $injec_name = mysqli_real_escape_string($connect, $name);
    $injec_gender = mysqli_real_escape_string($connect, $gender);
    $injec_telp = mysqli_real_escape_string($connect, $telp);
    $injec_address = mysqli_real_escape_string($connect, $address);
    $injec_picture = mysqli_real_escape_string($connect, $picture);

    // Query UPDATE
    $query = "UPDATE mahasiswa SET 
                nis = '$injec_nis',
                nama = '$injec_name', 
                jenis_kelamin = '$injec_gender', 
                no_telepon = '$injec_telp',
                alamat = '$injec_address',
                foto = '$injec_picture'
                
              WHERE id = $id";

    $result = mysqli_query($connect, $query);

    if ($result) {
        header("Location: ../view/table.php");
        exit;
    } else {
        echo "Gagal mengedit data: " . mysqli_error($connect);
        exit;
    }
} else {
    // Jika bukan method POST, redirect
    header("Location: ../view/table.php");
    exit;
}
