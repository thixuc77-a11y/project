
<?php
session_start();

// Khởi tạo danh sách sản phẩm bằng SESSION
if (isset($_SESSION['sanpham'])) {
    $_SESSION['sanpham'] = array(
        "Sp1" => array(
            "ten" => "Áo Dài đỏ",
            "gia" => 122000,
            "hinh" => "https://aodailianna.com/wp-content/uploads/2024/12/ao-dai-cuoi-cap-doi-1.jpg"
        ),
        "Sp2" => array(
            "ten" => "Áo Dài trắng",
            "gia" => 400000,
            "hinh" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQeZseoLWCYyvSC12jtM4oXEpBq0ICVUIdZXVZiJJMKmg&s=10"
        ),
        "Sp3" => array(
            "ten" => "Áo Truyền Thống",
            "gia" => 350000,
            "hinh" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTVqITJawxHq8aZqvE-lzxI1VqR-8vqJ4vvSy0vA_dq7g&s=10"
        ),
        "Sp4" => array(
            "ten" => "Áo Dài Cách Tân",
            "gia" => 564000,
            "hinh" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBIEmK6y_v8HRoZ0RykTrUMddUc16p-5f3wY2em5cB1g&s=10"
        )
    );
}

// Thêm sản phẩm
if (isset($_POST['them'])) {
    $id = "Sp" . (count($_SESSION['sanpham']) + 1);

    $_SESSION['sanpham'][$id] = array(
        "ten" => $_POST['ten'],
        "gia" => $_POST['gia'],
        "hinh" => $_POST['hinh']
    );
}

// Xóa sản phẩm
if (isset($_GET['xoa'])) {
    $id = $_GET['xoa'];

    if (isset($_SESSION['sanpham'][$id])) {
        unset($_SESSION['sanpham'][$id]);
    }
}

// Sửa sản phẩm
if (isset($_POST['sua'])) {
    $id = $_POST['id'];

    if (isset($_SESSION['sanpham'][$id])) {
        $_SESSION['sanpham'][$id] = array(
            "ten" => $_POST['ten'],
            "gia" => $_POST['gia'],
            "hinh" => $_POST['hinh']
        );
    }
}

// Lấy sản phẩm cần sửa
$sp_sua = null;

if (isset($_GET['sua'])) {
    $id = $_GET['sua'];

    if (isset($_SESSION['sanpham'][$id])) {
        $sp_sua = $_SESSION['sanpham'][$id];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Shop Áo Dài</title>

    <style>
        .sanpham {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            width: 160px;
            border: 1px solid #ddd;
            padding: 5px;
            text-align: center;
        }

        .card img {
            width: 150px;
            height: 220px;
        }

        form {
            margin-bottom: 20px;
        }

        input {
            margin: 5px;
            padding: 7px;
        }

        button {
            cursor: pointer;
        }

        a {
            margin: 3px;
        }
    </style>
</head>

<body>

<h3>Shop Áo Dài</h3>

<!-- FORM THÊM VÀ SỬA SẢN PHẨM -->

<h3><?php echo $sp_sua ? "Sửa sản phẩm" : "Thêm sản phẩm"; ?></h3>

<form method="POST">

    <?php if ($sp_sua) { ?>
        <input type="hidden" name="id"
               value="<?php echo htmlspecialchars($_GET['sua']); ?>">
    <?php } ?>

    <input type="text" name="ten"
           placeholder="Tên sản phẩm"
           value="<?php echo htmlspecialchars($sp_sua['ten'] ?? ''); ?>"
           required>

    <input type="number" name="gia"
           placeholder="Giá sản phẩm"
           value="<?php echo htmlspecialchars($sp_sua['gia'] ?? ''); ?>"
           required>

    <input type="text" name="hinh"
           placeholder="Link hình ảnh"
           value="<?php echo htmlspecialchars($sp_sua['hinh'] ?? ''); ?>"
           required>

    <?php if ($sp_sua) { ?>
        <button type="submit" name="sua">Cập nhật</button>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Hủy</a>
    <?php } else { ?>
        <button type="submit" name="them">Thêm sản phẩm</button>
    <?php } ?>

</form>

<!-- HIỂN THỊ DANH SÁCH SẢN PHẨM -->

<div class="sanpham">

    <?php
    foreach ($_SESSION['sanpham'] as $id => $sp) {
    ?>

        <div class="card">

            <img src="<?php echo htmlspecialchars($sp['hinh']); ?>">

            <p><?php echo htmlspecialchars($sp['ten']); ?></p>

            <p><?php echo number_format($sp['gia']); ?>đ</p>

            <button>🛒</button>

            <p>
                <a href="?sua=<?php echo urlencode($id); ?>">Sửa</a>

                <a href="?xoa=<?php echo urlencode($id); ?>"
                   onclick="return confirm('Bạn có chắc muốn xóa?')">
                   Xóa
                </a>
            </p>

        </div>

    <?php
    }
    ?>

</div>

</body>
</html>
