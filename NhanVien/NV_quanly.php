<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            padding: 40px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007BFF;
            color: white;
            font-size: 1em;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }
        a{
            display: inline-block;
            padding: 10px 20px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        </style>
</head>
<body>
<h2>QUẢN LÝ NHÂN VIÊN</h2>
<table width="100%" align=center>
<tr>
    <th>Mã nhân viên</th>
    <th>Họ</th>
    <th>Tên</th>
    <th>Ngày sinh</th>
    <th>Ngày làm việc</th>
    <th>Địa chỉ</th>
    <th>Điện thoại</th>
    <th>Lương cơ bản</th>
    <th>Phụ cấp</th>
    <th>Sửa</th>
    <th>Xóa</th>    
</tr>
<?php
require_once '../database/dbcon.php';
$sql = "select * from nhanvien";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_array($result)) {
?>
    <tr>
        <td><?php echo $row['manhanvien']?></td>
        <td><?php echo $row['ho']?></td>
        <td><?php echo $row['ten']?></td>
        <td><?php echo $row['ngaysinh']?></td>
        <td><?php echo $row['ngaylamviec']?></td>
        <td><?php echo $row['diachi']?></td>
        <td><?php echo $row['dienthoai']?></td>
        <td><?php echo $row['luongcoban']?></td>
        <td><?php echo $row['phucap']?></td>
        <td><a href="NV_sua.php?manhanvien=<?php echo $row['manhanvien']?>">Sửa</a></td>
        <td><a href="NV_xoa.php?manhanvien=<?php echo $row['manhanvien']?>">Xóa</a></td>
    </tr>
<?php
}
mysqli_close($conn);
?>
</table>
</br>
    <a href="NV_them.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Thêm</a>
    <a href="../Users/index.php" style="display: inline-block; padding: 10px 20px; background: red; color: white; text-decoration: none; border-radius: 5px;">Quay về trang chính</a>

</body>
</html>