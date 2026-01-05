<?php header('Content-Type: text/html; charset=utf-8'); ?>
<html>
    <header>
    <title>Thêm nhân viên</title>
    <style>
        form {
            position: relative;
            left: 520px;
            font-size: 20px;
        }
       
        .them {
            padding: 10px 20px; 
            font-size: 16px;
            background-color: #f44336;
            color: white;   
            border: none;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }


    </style>

        </header>

<body>
<form action="NV_xuly_them.php" method="post" enctype="multipart/form-data">
<pre>
<h1>THÊM NHÂN VIÊN MỚI</h1>

Mã nhân viên:   <input type="text" name="manhanvien" required><br>
Họ :            <input type="text" name="ho" required><br>
Tên :           <input type="text" name="ten" required><br>
Ngày sinh :     <input type="date" name="ngaysinh" required><br>
Ngày làm viện : <input type="date" name="ngaylamviec" required><br>
Địa chỉ :       <input type="text" name="diachi" required><br>
Điện thoại :    <input type="text" name="dienthoai" required><br>
Lương cơ bản :  <input type="text" name="luongcoban" required><br>
Phụ cấp :       <input type="text" name="phucap" required><br>

<input class="them" type="submit" value="Lưu thay đổi"> 

<a style="  left: 600px; font-size: 20px; text-decoration: none;" href="NV_quanly.php">← Quay lại danh sách</a>

</pre>
</form>
</body>
</html>