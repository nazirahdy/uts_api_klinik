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
    $id = $_POST['id'] ?? 0;

    if($id==0){
        echo json_encode(["isSuccess"=>false,"message"=>"ID pegawai tidak valid"]);
        exit;
    }

    $query = $conn->prepare("DELETE FROM employees WHERE id=?");
    $query->bind_param("i",$id);

    if($query->execute()){
        echo json_encode(["isSuccess"=>true,"message"=>"Pegawai berhasil dihapus"]);
    }else{
        echo json_encode(["isSuccess"=>false,"message"=>"Gagal menghapus pegawai: ".$query->error]);
    }

    $query->close();
}else{
    echo json_encode(["isSuccess"=>false,"message"=>"Gunakan metode POST"]);
}

$conn->close();
?>
