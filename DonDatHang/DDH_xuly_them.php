<?php
require_once '../database/dbcon.php';
$makhachhang = $_POST["makhachhang"];
$sohoadon = $_POST["sohoadon"];
$manhanvien = $_POST["manhanvien"];
$ngaydathang = $_POST["ngaydathang"];
$ngaygiaohang = $_POST["ngaygiaohang"];
$ngaychuyenhang = $_POST["ngaychuyenhang"];
$noigiaohang = $_POST["noigiaohang"];

$sql = "INSERT INTO dondathang (sohoadon, makhachhang, manhanvien, ngaydathang, ngaygiaohang, ngaychuyenhang, noigiaohang)
        VALUES ('$sohoadon', '$makhachhang', '$manhanvien', '$ngaydathang', '$ngaygiaohang', '$ngaychuyenhang', '$noigiaohang')";

mysqli_query($conn, $sql);
mysqli_close($conn);
header("location: DDH_quanly.php");
?>