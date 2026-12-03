
<?php
session_start();

$_SESSION["products"] = [
    [
        
        "name" => "Áo Dài đỏ",
        "price" => 122000,
        "hinh" => "https://aodailianna.com/wp-content/uploads/2024/12/ao-dai-cuoi-cap-doi-1.jpg"
    ],
    [
        "name" => "Áo Dài trắng",
        "price" => 400000,
        "hinh" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQeZseoLWCYyvSC12jtM4oXEpBq0ICVUIdZXVZiJJMKmg&s=10"
    ],
    [
        "name" => "Áo Truyền Thống",
        "price" => 350000,
        "hinh" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTVqITJawxHq8aZqvE-lzxI1VqR-8vqJ4vvSy0vA_dq7g&s=10"
    ],
    [
        "name" => "Áo Dài Cách Tân",
        "price" => 564000,
        "hinh" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBIEmK6y_v8HRoZ0RykTrUMddUc16p-5f3wY2em5cB1g&s=10"
    ]
];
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

<h3>Shop Áo Dài</h3>

<div class="sanpham">

<?php
if (isset($_SESSION["products"])) {
    foreach ($_SESSION["products"] as $index => $item) {

        echo "<div class='card'>";

        echo "<img src='" . $item["hinh"] . "'>";

  
        echo "Tên: " . $item["name"] . "<br>";
        echo "Giá: " . number_format($item["price"]) . " VNĐ<br>";
        echo "<button>Mua hàng</button>";

        echo "</div>";
    }
}
?>

</div>

</body>
</html>
