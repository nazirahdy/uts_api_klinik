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
    $name       = $_POST['name'] ?? '';
    $role       = $_POST['role'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $email      = $_POST['email'] ?? '';
    $department = $_POST['department'] ?? '';

    if(empty($name)||empty($role)||empty($phone)||empty($email)||empty($department)){
        echo json_encode(["isSuccess"=>false,"message"=>"Semua field wajib diisi"]);
        exit;
    }

    $query = $conn->prepare("INSERT INTO employees (name,role,phone,email,department) VALUES (?,?,?,?,?)");
    $query->bind_param("sssss",$name,$role,$phone,$email,$department);

    if($query->execute()){
        echo json_encode(["isSuccess"=>true,"message"=>"Pegawai berhasil ditambahkan","employee_id"=>$conn->insert_id]);
    }else{
        echo json_encode(["isSuccess"=>false,"message"=>"Gagal menambahkan pegawai: ".$query->error]);
    }

    $query->close();
}else{
    echo json_encode(["isSuccess"=>false,"message"=>"Gunakan metode POST"]);
}

$conn->close();
?>
