<?php
$conn = new mysqli("localhost", "root", "", "iot_heartbeat");

if ($conn->connect_error) {
    die("Koneksi gagal");
}

// Check if 'bpm' exists in the GET request
if (isset($_GET['bpm'])) {
    $bpm = $_GET['bpm'];

    // Make sure the value of 'bpm' is numeric to prevent SQL injection
    if (is_numeric($bpm)) {
        $sql = "INSERT INTO heartbeat (bpm) VALUES ('$bpm')";
        if ($conn->query($sql) === TRUE) {
            echo "Data tersimpan";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "BPM harus berupa angka";
    }
} else {
    echo "Parameter bpm tidak ditemukan";
}
?>
