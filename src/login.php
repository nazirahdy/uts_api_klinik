<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Koneksi database
$host = "db";
$db   = "uts_microservices_nazira";
$user = "root";
$pass = "root";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["isSuccess" => false, "message" => "Koneksi gagal: " . $conn->connect_error]));
}

// Ambil data dari POST atau JSON
$input = json_decode(file_get_contents('php://input'), true);
$email = $_POST['email'] ?? $input['email'] ?? '';
$password = $_POST['password'] ?? $input['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($email) || empty($password)) {
        echo json_encode(["isSuccess" => false, "message" => "Email dan password wajib diisi"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, email, password, nama_lengkap FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            unset($user['password']); // jangan kirim password
            echo json_encode(["isSuccess" => true, "message" => "Login berhasil", "data" => $user]);
        } else {
            echo json_encode(["isSuccess" => false, "message" => "Password salah"]);
        }
    } else {
        echo json_encode(["isSuccess" => false, "message" => "Email tidak ditemukan"]);
    }

    $stmt->close();
} else {
    echo json_encode(["isSuccess" => false, "message" => "Gunakan metode POST"]);
}

$conn->close();
?>
