<?php
declare(strict_types=1);

try {
    $diem = (float)readline("Nhap điểm: ");

    if (!is_numeric($diem)) {
        throw new Exception("Vui lòng nhập đúng điểm!");
    }

    if ($diem >= 8) {
        echo "Giỏi";
    } elseif ($diem >= 6.5 && $diem < 8) {
        echo "Trung bình";
    } else {
        echo "Chưa đạt";
    }

} catch (Exception $ex) {
    echo "Lỗi: " . $ex->getMessage();
}
?>