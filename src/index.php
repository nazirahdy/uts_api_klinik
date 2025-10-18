<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

// Koneksi database untuk Klinik "SehatSelalu Care"
$host = "db";                  
$db   = "uts_microservices_nazira";  // database sesuai soal UTS Kelas B
$user = "root";                     
$pass = "root";                     

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    die(json_encode([
        "isSuccess" => false,
        "message" => "Koneksi gagal: " . $con->connect_error
    ]));
}
?>
