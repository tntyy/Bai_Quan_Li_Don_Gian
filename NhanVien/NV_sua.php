<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Sửa nhân viên</title>
    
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
        a{
            position: relative;
            left: 600px;
            font-size: 20px;
            text-decoration: none;
        }
        </style>
        
</head>
<body>
<form action="NV_xuly_sua.php" method="post">
<?php
require_once '../database/dbcon.php';
$manhanvien = $_GET["manhanvien"];
$sql = "SELECT * FROM nhanvien WHERE manhanvien = '$manhanvien'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_array($result)) {
?>
<pre>
    <h1>THAY ĐỔI THÔNG TIN NHÂN VIÊN</h1>
Mã nhân viên     <input type="text" name="manhanvien" value="<?php echo $row["manhanvien"]; ?>">

Họ               <input type="text" name="ho" value="<?php echo $row["ho"]; ?>">

Tên              <input type="text" name="ten" value="<?php echo $row["ten"]; ?>">

Ngày sinh        <input type="date" name="ngaysinh" value="<?php echo $row["ngaysinh"]; ?>">

Ngày làm việc    <input type="date" name="ngaylamviec" value="<?php echo $row["ngaylamviec"]; ?>">

Địa chỉ          <input type="text" name="diachi" value="<?php echo $row["diachi"]; ?>">

Điện thoại       <input type="text" name="dienthoai" value="<?php echo $row["dienthoai"]; ?>">

Lương cơ bản     <input type="text" name="luongcoban" value="<?php echo $row["luongcoban"]; ?>">

Phụ cấp          <input type="text" name="phucap" value="<?php echo $row["phucap"]; ?>">

<input class="them" type="submit" value="Lưu thay đổi"> 

<a style="  left: 600px; font-size: 20px; text-decoration: none;" href="NV_quangly.php">← Quay lại danh sách</a>
<?php
}
mysqli_close($conn);
?>
</form>
</body>
</html>
