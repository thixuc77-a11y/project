<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diện tích hình chữ nhật</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
        }

        form {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: pink;
            border: 1px solid gray;
        }

        h2 {
            text-align: center;
            color: yellow;
        }

        input {
            margin: 10px 0;
            padding: 8px;
        }

        input[type="text"] {
            width: 95%;
        }

        input[type="submit"] {
            background-color: blue;
            color: green;
            border: none;
            padding: 10px 20px;
        }
    </style>
</head>

<body>

    <form action="hcn.php" method="post">

        <h2>DIỆN TÍCH HÌNH CHỮ NHẬT</h2>

        <label for="dai">Nhập chiều dài:</label>
        <input type="text" name="dai" id="dai" value="<?php echo isset($dai) ? $dai : ''; ?>">
        <br>
        <label for="rong">Nhập chiều rộng:</label>
        <input type="text" name="rong" id="rong" value="<?php echo isset($rong) ? $rong : ''; ?>">
        <br>
        <input type="submit" value="Tính diện tích">

        <?php
        if ($_POST) {
            $dai = $_POST["dai"];
            $rong = $_POST["rong"];
            $dt = $dai * $rong;

            echo "<p>Diện tích: " . $dt . "</p>";
        }esle {
            echo "<p>Vui lòng nhập đầy đủ chiều dài và chiều rộng.</p>";
        }
      
        ?>

    </form>

</body>
</html>