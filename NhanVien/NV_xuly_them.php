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


$sql = "insert into nhanvien(manhanvien, ho, ten, ngaysinh, ngaylamviec, diachi, dienthoai, luongcoban, phucap)
values('$manhanvien', '$ho', '$ten', '$ngaysinh', '$ngaylamviec', '$diachi', '$dienthoai', '$luongcoban', '$phucap')";

mysqli_query($conn, $sql);
mysqli_close($conn);
header("location: NV_quanly.php");
?>