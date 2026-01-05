<?php
require_once '../database/dbcon.php';

if (isset($_GET['makhachhang'])) {
    $makhachhang = $_GET['makhachhang'];

    // Xóa an toàn với prepared statement
    $sql = "DELETE FROM dondathang WHERE makhachhang = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $makhachhang);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        header("Location: DDH_quanly.php");
        exit();
    } else {
        echo "Xóa thất bại.";
    }

} else {
    echo "Không có mã khách hàng được chỉ định để xóa.";
}
?>
