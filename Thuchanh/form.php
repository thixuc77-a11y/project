<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông báo hợp đồng</title>

    <style>
        body {
            background: #f5eee8;
            font-family: Arial;
        }

        .form {
            width: 350px;
            margin: 80px auto;
            padding: 25px;
            background: white;
            border: 2px solid #a87959;
            border-radius: 15px;
            text-align: center;
        }

        h2 {
            color: #795239;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 15px 0;
            border: 1px solid #b58b6b;
            border-radius: 6px;
        }

        button {
            padding: 10px 18px;
            background: #916548;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #63432f;
        }
    </style>
</head>

<body>

<div class="form">
    <h2>THÔNG BÁO HỢP ĐỒNG</h2>

    <form action="xuli.php" method="POST">
        <input type="text" name="msg"
               placeholder="Nhập nội dung thông báo" required>

        <br>

        <button type="submit" name="loai" value="email">
            Gửi Email
        </button>

        <button type="submit" name="loai" value="sms">
            Gửi SMS
        </button>
    </form>
</div>

</body>
</html>
