<?php
require 'database.php';

try {
    // Membuat koneksi ke database menggunakan metode connect() dari kelas Database
    $db = Database::connect();

    // Kueri SQL untuk mengambil data dari tabel_rfid_scanout
    $get = "SELECT * FROM table_rfid_scanout WHERE id = '238260fe'";

    // Mengeksekusi kueri SQL menggunakan koneksi database
    $result = $db->query($get);

    // Menampilkan data (jika ada)
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
} catch (PDOException $e) {
    // Menangani kesalahan koneksi
    echo "Koneksi gagal: " . $e->getMessage();
} finally {
    // Menutup koneksi database
    Database::disconnect();
}
?>
