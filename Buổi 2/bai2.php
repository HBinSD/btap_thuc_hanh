<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sss</title>
</head>
<body>
    <form method="post">
        <div>
            <input type="text" placeholder="Tên tài liệu" name="document" required>
            <input type="number" placeholder="Số lượng" name="quantity" required>
            <input type="text" placeholder="Đơn giá" name="price" required>
            <button type="submit">Tìm</button>
        </div>
    </form>
    
    <?php
        $ten = $_POST["document"];
        $soluong = $_POST["quantity"];
        $dongia = $_POST["price"];
        $thanhtien = $soluong * $dongia;
        echo "Kết quả: "; echo $ten; echo $thanhtien;
        
    ?>

    
</body>


</html>