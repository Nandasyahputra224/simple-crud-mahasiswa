<?php
include '../configs/connection.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = $_POST['nis'];
    $name = $_POST['name'];
    $gender = $_POST['gender'] ?? '';
    $telepone = $_POST['telp'];
    $address = $_POST['address'];
}

$file_name = '';
if (isset($_FILES['picture']) && $_FILES['picture']['error'] === 0) {
    $file_name = $_FILES['picture']['name'];
    $file_tmp  = $_FILES['picture']['tmp_name'];
    $folder = "../assets/img/" . $file_name;
    $move = move_uploaded_file($file_tmp, $folder)
        ? true
        : die("Upload foto gagal!");
}


if ($gender === "male") {
    $is_gender = "Laki-laki";
} elseif ($gender === "female") {
    $is_gender = "Perempuan";
}


if (!empty($telepone) && substr($telepone, 0, 1) !== "0") {
    $telp_format = "0" . $telepone;
} else {
    $telp_format = $telepone;
}


$query = "INSERT INTO mahasiswa ( nis, nama, jenis_kelamin, no_telepon, alamat, foto) VALUES ('$nis','$name','$is_gender','$telepone','$address', '$file_name')";


$result = mysqli_query($connect, $query);
if ($result) {
    header("Location: ../view/table.php");
    exit;
} else {
    echo "Gagal simpan data: " . mysqli_error($connect);
}
