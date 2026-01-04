<?php
include 'koneksi.php';

function get_gejala() {
    global $conn;
    $query = "SELECT * FROM gejala ORDER BY code_gejala ASC";
    // Check if column is kode_gejala or code_gejala based on previous create table
    // I used `kode_gejala` in create table, let me fix the ORDER BY to use `kode_gejala`
    $query = "SELECT * FROM gejala ORDER BY kode_gejala ASC";
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function get_penyakit_by_id($id) {
    global $conn;
    $query = "SELECT * FROM penyakit WHERE id = $id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}
?>
