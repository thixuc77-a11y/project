<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Shop Áo Dài</title>

    <style>
        .sanpham {
            display: flex;
            gap: 20px;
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
    </style>
</head>

<body>


<?php
$sanpham = array(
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
?>

<h3>Shop Áo Dài</h3>

<div class="sanpham">

    <?php
    foreach ($sanpham as $sp) {
    ?>

        <div class="card">
            <img src="<?php echo $sp['hinh']; ?>">

            <p><?php echo $sp['ten']; ?></p>

            <p><?php echo $sp['gia']; ?>đ</p>

            <button>🛒</button>
        </div>

    <?php
    }
    ?>

</div>

</body>
</html>