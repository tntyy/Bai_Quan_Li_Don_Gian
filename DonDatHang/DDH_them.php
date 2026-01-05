<?php header('Content-Type: text/html; charset=utf-8'); ?>
<html>
    <header>
    <title>Cập nhật đơn đặt hàng</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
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

        form {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            font-size: 18px;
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
<form action="DDH_xuly_them.php" method="post" enctype="multipart/form-data">
<pre>
<h1>CẬP NHẬT ĐƠN ĐẶT HÀNG</h1>

Số hóa đơn:            <input type="text" name="sohoadon" required><br>
Mã khách hàng :        <input type="text" name="makhachhang" required><br>
Mã nhân viên :         <input type="text" name="manhanvien" required><br>
Ngày đặt hàng :        <input type="date" name="ngaydathang" required><br>
Ngày giao hàng :       <input type="date" name="ngaygiaohang" required><br>
Ngày chuyển hàng :     <input type="date" name="ngaychuyenhang" required><br>
Nơi giao hàng:         <input type="text" name="noigiaohang" required><br>

                <input class="them" type="submit" value="Lưu thay đổi"> 

<a style="  left: 600px; font-size: 20px; text-decoration: none;" href="DDH_quanly.php">← Quay lại danh sách</a>

</pre>
</form>
</body>
</html>