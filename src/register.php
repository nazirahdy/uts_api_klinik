<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$host = "db";
$db   = "uts_microservices_nazira";
$user = "root";
$pass = "root";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["isSuccess"=>false,"message"=>"Koneksi gagal: ".$conn->connect_error]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil data dari form-data
    $username     = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email        = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password     = isset($_POST['password']) ? trim($_POST['password']) : '';
    $nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';

    if (empty($username) || empty($email) || empty($password) || empty($nama_lengkap)) {
        echo json_encode(["isSuccess"=>false,"message"=>"Semua field wajib diisi"]);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $query = $conn->prepare("INSERT INTO users (username,email,password,nama_lengkap) VALUES (?,?,?,?)");
    $query->bind_param("ssss", $username, $email, $password_hash, $nama_lengkap);

    if ($query->execute()) {
        echo json_encode(["isSuccess"=>true,"message"=>"Registrasi berhasil"]);
    } else {
        echo json_encode(["isSuccess"=>false,"message"=>"Registrasi gagal: ".$query->error]);
    }

    $query->close();

} else {
    echo json_encode(["isSuccess"=>false,"message"=>"Gunakan metode POST"]);
}

$conn->close();
?>
