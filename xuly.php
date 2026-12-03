<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $dai = $_POST['dai'];
            $rong = $_POST['rong'];
            $dientich = $dai * $rong;
            echo "<h2>Diện tích hình chữ nhật: " . $dientich . "</h2>";
        }else (isset($_POST['dai']) && isset($_POST['rong'])) {
            $dai = $_POST['dai'];
            $rong = $_POST['rong'];
            $dientich = $dai * $rong;
            echo "<h2>Diện tích hình chữ nhật: " . $dientich . "</h2>";
        }

        if (empty($dai) || empty($rong)) {
            echo "<p style='color:red;'>Vui lòng nhập đầy đủ chiều dài và chiều rộng.</p>";
        } elseif (!is_numeric($dai) || !is_numeric($rong)) {
            echo "<p style='color:red;'>Vui lòng nhập số hợp lệ cho chiều dài và chiều rộng.</p>";
        }else {
            $dientich = $dai * $rong;
            echo "<h2>Diện tích hình chữ nhật: " . $dientich . "</h2>";
        }
        
    ?>
</body>
</html>