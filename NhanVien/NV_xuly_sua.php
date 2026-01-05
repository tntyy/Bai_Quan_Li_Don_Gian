<?php
require_once '../database/dbcon.php';
$manhanvien = $_POST["manhanvien"];
$ho = $_POST["ho"];
$ten = $_POST["ten"];
$ngaysinh = $_POST["ngaysinh"];
$ngaylamviec = $_POST["ngaylamviec"];
$diachi = $_POST["diachi"];
$dienthoai = $_POST["dienthoai"];
$luongcoban = $_POST["luongcoban"];
$phucap = $_POST["phucap"];

$sql = "UPDATE nhanvien 
        SET manhanvien = '$manhanvien', 
            ho = '$ho', 
            ten = '$ten', 
            ngaysinh = '$ngaysinh', 
            ngaylamviec = '$ngaylamviec', 
            diachi = '$diachi' ,
            dienthoai = '$dienthoai' ,
            luongcoban = '$luongcoban' ,
            phucap = '$phucap' 
        WHERE manhanvien = '$manhanvien'";



mysqli_query($conn, $sql);
mysqli_close($conn);
header("location: NV_quanly.php");
?>