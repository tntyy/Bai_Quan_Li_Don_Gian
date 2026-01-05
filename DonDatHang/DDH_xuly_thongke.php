<?php
require_once '../database/dbcon.php';

$makhachhang = $_POST['makhachhang'];

$sql = "SELECT * FROM dondathang WHERE makhachhang LIKE '%$makhachhang%'";
$result = mysqli_query($conn, $sql);

echo "<h2 style='text-align:center;'>KẾT QUẢ THÔNG TIN THEO MÃ KHÁCH HÀNG: $makhachhang</h2>";
echo "<table border='1' width='80%' align='center' cellpadding='10'>";
echo "<tr>
        <th>Số hóa đơn</th>
        <th>Mã khách hàng</th>
        <th>Mã nhân viên</th>
        <th>Ngày đặt hàng</th>
        <th>Ngày giao hàng</th>
        <th>Ngày chuyển hàng</th>
        <th>Nơi giao hàng</th>
    </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['sohoadon']}</td>
            <td>{$row['makhachhang']}</td>
            <td>{$row['manhanvien']}</td>
            <td>{$row['ngaydathang']}</td>
            <td>{$row['ngaygiaohang']}</td>
            <td>{$row['ngaychuyenhang']}</td>
            <td>{$row['noigiaohang']}</td>
          </tr>";
}

echo "</table>";
echo "<br><br>";
echo "<a href='DDH_quanly.php' style='display: inline-block;  padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;'>Quay lại</a>";
mysqli_close($conn);
?>
