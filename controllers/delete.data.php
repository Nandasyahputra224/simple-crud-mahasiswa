<?php
include "../configs/connection.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM mahasiswa WHERE id = $id";
    $result = mysqli_query($connect, $query);

    if ($result) {
        header("Location: ../view/table.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($connect);
        exit;
    }
} else {
    header("Location: ../view/table.php");
    exit;
}
