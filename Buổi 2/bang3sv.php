<?php
declare(strict_types=1);

$students = [
    ["name" => "GHung","midterm" => 7.5,"final" => 8.0],
    ["name" => "Hwng","midterm" => 4.0,"final" => 5.0],
    ["name" => "Bad","midterm" => 9.0,"final" => 8.5]
];

function calculateAverage(float $midterm, float $final): float
{
    return ($midterm + $final) / 2;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table {
            border-collapse: collapse;
            width: 700px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Danh sách sinh viên</h2>

<table>
    <tr>
        <th>Tên</th>
        <th>Giữa kỳ</th>
        <th>Cuối kỳ</th>
        <th>Trung bình</th>
        <th>Kết quả</th>
    </tr>

    <?php foreach ($students as $student): ?>
        <?php
            $average = calculateAverage(
                $student['midterm'],
                $student['final']
            );

            $result = ($average > 5) ? "Đạt" : "Chưa đạt";
        ?>
        <tr>
            <td><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $student['midterm'] ?></td>
            <td><?= $student['final'] ?></td>
            <td><?= number_format($average, 2) ?></td>
            <td><?= $result ?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>