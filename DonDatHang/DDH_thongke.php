<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thống kê</title>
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
        </style>
    
</head>
<body>
    <h2 style="text-align:center;">NHẬP THÔNG TIN TÌM KIẾM</h2>

    <form action="DDH_xuly_thongke.php" method="post">
        <pre>   
    Mã khách hàng: <input type="text" name="makhachhang" required>

                <input class="them" type="submit" value="Tìm kiếm">

    <a style=" left: 600px; font-size: 20px; text-decoration: none;" href="DDH_quanly.php">← Quay lại danh sách</a>

        </pre>
    </form>

</body>
</html>
