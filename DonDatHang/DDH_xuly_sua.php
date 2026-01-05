<?php
require_once '../database/dbcon.php';

$sohoadon = $_POST["sohoadon"];
$makhachhang = $_POST["makhachhang"];
$manhanvien = $_POST["manhanvien"];
$ngaydathang = $_POST["ngaydathang"];
$ngaygiaohang = $_POST["ngaygiaohang"];
$ngaychuyenhang = $_POST["ngaychuyenhang"];
$noigiaohang = $_POST["noigiaohang"];

$sql = "UPDATE dondathang 
        SET makhachhang = '$makhachhang', 
            manhanvien = '$manhanvien', 
            ngaydathang = '$ngaydathang', 
            ngaygiaohang = '$ngaygiaohang', 
            ngaychuyenhang = '$ngaychuyenhang',
            noigiaohang = '$noigiaohang'
        WHERE sohoadon = '$sohoadon'";

mysqli_query($conn, $sql);
mysqli_close($conn);

// Chuyển hướng về danh sách đơn đặt hàng sau khi cập nhật
header("Location: DDH_quanly.php");
exit;
?>
