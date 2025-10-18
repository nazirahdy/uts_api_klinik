<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$host = "db";
$db   = "uts_microservices_nazira";
$user = "root";
$pass = "root";

$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
    die(json_encode(["isSuccess"=>false,"message"=>"Koneksi gagal: ".$conn->connect_error]));
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $id         = $_POST['id'] ?? 0;
    $name       = $_POST['name'] ?? '';
    $role       = $_POST['role'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $email      = $_POST['email'] ?? '';
    $department = $_POST['department'] ?? '';

    if($id==0||empty($name)||empty($role)||empty($phone)||empty($email)||empty($department)){
        echo json_encode(["isSuccess"=>false,"message"=>"ID dan semua field wajib diisi"]);
        exit;
    }

    $query = $conn->prepare("UPDATE employees SET name=?, role=?, phone=?, email=?, department=? WHERE id=?");
    $query->bind_param("sssssi",$name,$role,$phone,$email,$department,$id);

    if($query->execute()){
        echo json_encode(["isSuccess"=>true,"message"=>"Data pegawai berhasil diperbarui"]);
    }else{
        echo json_encode(["isSuccess"=>false,"message"=>"Gagal memperbarui data pegawai: ".$query->error]);
    }

    $query->close();
}else{
    echo json_encode(["isSuccess"=>false,"message"=>"Gunakan metode POST"]);
}

$conn->close();
?>
