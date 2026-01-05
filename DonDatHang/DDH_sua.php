<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Sửa đơn đặt hàng</title>
    
    <style>
        .them {
            padding: 10px 20px; 
            font-size: 16px;
            background-color: #f44336;
            color: white;   
            border: none;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        form {
            position: relative;
            left: 520px;
            font-size: 20px;
        }
        a {
            position: ;
            left: 600px;
            font-size: 20px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<form action="DDH_xuly_sua.php" method="post">
<?php
require_once '../database/dbcon.php';
$makhachhang = $_GET["makhachhang"];
$sql = "SELECT * FROM dondathang WHERE makhachhang = '$makhachhang'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_array($result)) {
?>
<pre>
    <h1>THAY ĐỔI THÔNG TIN ĐƠN ĐẶT HÀNG</h1>
Số hóa đơn       <input type="text" name="sohoadon" value="<?php echo $row["sohoadon"]; ?>" readonly>

Mã khách hàng    <input type="text" name="makhachhang" value="<?php echo $row["makhachhang"]; ?>">

Mã nhân viên     <input type="text" name="manhanvien" value="<?php echo $row["manhanvien"]; ?>">

Ngày đặt hàng    <input type="date" name="ngaydathang" value="<?php echo $row["ngaydathang"]; ?>">

Ngày giao hàng   <input type="date" name="ngaygiaohang" value="<?php echo $row["ngaygiaohang"]; ?>">

Ngày chuyển hàng <input type="date" name="ngaychuyenhang" value="<?php echo $row["ngaychuyenhang"]; ?>">

Nơi giao hàng    <input type="text" name="noigiaohang" value="<?php echo $row["noigiaohang"]; ?>">

<input class="them" type="submit" value="Lưu thay đổi"> 

<a href="DDH_quanly.php">← Quay lại danh sách</a>
</pre>
<?php
}
mysqli_close($conn);
?>
</form>
</body>
</html>
