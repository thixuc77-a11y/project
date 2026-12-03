
<?php
$hk1 = "";
$hk2 = "";
$year = "Năm 1";
$diemTB = "";
$hocLuc = "";
$loi = "";

if (isset($_POST["tinhdiem"])) {

    $hk1 = $_POST["hk1"];
    $hk2 = $_POST["hk2"];  
    $year = $_POST["year"];

    // VALIDATE VALUES

    if ($hk1 == "" || $hk2 == "") {
        $loi = "Vui lòng nhập đầy đủ điểm";
    }
    elseif (!is_numeric($hk1) || !is_numeric($hk2)) {
        $loi = "Điểm phải là số";
    }
    elseif ($hk1 < 0 || $hk1 > 10 || $hk2 < 0 || $hk2 > 10) {
        $loi = "Điểm phải nằm trong khoảng từ 0 đến 10";
    }
    else {

        // Tính điểm trung bình
        $diemTB = ($hk1 + $hk2) / 2;

        // Xếp loại bằng SWITCH CASE
        switch (true) {
            case ($diemTB >= 9):
                $hocLuc = "Xuất sắc";
                break;

            case ($diemTB >= 8):
                $hocLuc = "Giỏi";
                break;

            case ($diemTB >= 7):
                $hocLuc = "Khá";
                break;

            case ($diemTB >= 5):
                $hocLuc = "Trung bình";
                break;

            default:
                $hocLuc = "Yếu";
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng Điểm Học Sinh</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f3f8;
        }

        .container {
            width: 380px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 5px #ddd;
        }

        h2 {
            text-align: center;
            color: red;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        label {
            width: 150px;
            font-weight: bold;
        }

        input, select {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .result {
            background: #e9ecef;
            color: blue;
        }

        button {
            display: block;
            margin: 25px auto 10px;
            padding: 10px 25px;
            background: #087cf0;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: red;
        }

        .ketqua {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-top: 10px;
        }

        .loi {
            text-align: center;
            color: red;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Bảng Điểm Học Sinh</h2>

    <form method="POST">

        <div class="form-group">
            <label>HK1:</label>
            <input type="number" name="hk1"
                   step="0.1" min="0" max="10"
                   value="<?php echo htmlspecialchars($hk1); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>HK2:</label>
            <input type="number" name="hk2"
                   step="0.1" min="0" max="10"
                   value="<?php echo htmlspecialchars($hk2); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Year:</label>
            <select name="year">
                <option value="Năm 1" <?php if($year=="Năm 1") echo "selected"; ?>>Năm 1</option>
                <option value="Năm 2" <?php if($year=="Năm 2") echo "selected"; ?>>Năm 2</option>
                <option value="Năm 3" <?php if($year=="Năm 3") echo "selected"; ?>>Năm 3</option>
                <option value="Năm 4" <?php if($year=="Năm 4") echo "selected"; ?>>Năm 4</option>
            </select>
        </div>

        <div class="form-group">
            <label>Điểm trung bình:</label>
            <input type="text" class="result"
                   value="<?php echo $diemTB !== "" ? round($diemTB, 2) : ""; ?>"
                   readonly>
        </div>

        <button type="submit" name="tinhdiem">Tính Điểm</button>

        <?php if ($loi != "") { ?>
            <div class="loi">
                <?php echo $loi; ?>
            </div>
        <?php } ?>

        <?php if ($hocLuc != "") { ?>
            <div class="ketqua">
                Kết quả <?php echo $year; ?> — Học lực: <?php echo $hocLuc; ?>
            </div>
        <?php } ?>

    </form>

</div>

</body>
</html>
