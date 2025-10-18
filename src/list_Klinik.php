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

$result = $conn->query("SELECT * FROM employees");

$data = [];
while($row=$result->fetch_assoc()){
    $data[]=$row;
}

echo json_encode([
    "isSuccess"=>true,
    "message"=>"Data pegawai berhasil diambil",
    "data"=>$data
]);

$conn->close();
?>
