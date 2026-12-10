
<?php
// Lấy dữ liệu từ form
if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // Gộp thông tin thành một chuỗi
    $value = $fullname . " - " . $email . " - " . $address;

    // Tạo cookie
    setcookie("info", $value, time() + 3600, "/");

    // Tải lại trang để đọc cookie
    header("Location: cookie.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Information Login</title>

    <style>
        body {
            background-color: #ccffff;
            padding: 15px;
        }

        h1 {
            background-color: #990066;
            color: white;
            text-align: center;
        }

        table {
            width: 100%;
            background-color: #ffcc66;
        }

        td {
            padding: 5px;
        }

        label {
            color: blue;
            font-size: 25px;
            font-weight: bold;
        }

        input {
            width: 98%;
            height: 35px;
            font-size: 22px;
            background-color: #ccffff;
        }

        .submit {
            width: auto;
            height: 40px;
        }

        .result {
            margin-top: 30px;
            background-color: #00ccff;
            border: 4px solid #0099cc;
            text-align: center;
            color: white;
            font-size: 25px;
            padding: 10px;
        }
    </style>
</head>

<body>

    <h1>INFORMATION LOGIN</h1>

    <form method="POST" action="">

        <table>
            <tr>
                <td><label>Fullname:</label></td>
                <td>
                    <input type="text" name="fullname" required>
                </td>
            </tr>

            <tr>
                <td><label>Email:</label></td>
                <td>
                    <input type="email" name="email" required>
                </td>
            </tr>

            <tr>
                <td><label>Address</label></td>
                <td>
                    <input type="text" name="address" required>
                </td>
            </tr>

            <tr>
                <td colspan="2" align="center">
                    <input class="submit" type="submit"
                           name="submit" value="Submit">
                </td>
            </tr>
        </table>

    </form>

    <?php
    // Kiểm tra cookie đã tồn tại chưa
    if (isset($_COOKIE['info'])) {
    ?>

        <div class="result">
            Thông tin khách hàng:<br>

            <?php
                echo htmlspecialchars($_COOKIE['info']);
            ?>

            <br>

            <a href="cookie.php">Click here!</a>
        </div>

    <?php
    }
    ?>

</body>
</html>
