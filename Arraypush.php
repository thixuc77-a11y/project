<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Shop Áo Dài</title>

<style>
body{
    font-family: Arial;
    margin:20px;
}

h2,h3{
    text-align:center;
}

.sanpham{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.card{
    width:180px;
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
    border-radius:8px;
}

.card img{
    width:160px;
    height:220px;
    object-fit:cover;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table,th,td{
    border:1px solid black;
}

th,td{
    padding:10px;
    text-align:center;
}

form{
    width:400px;
    margin:20px auto;
    border:1px solid #ccc;
    padding:20px;
}

input{
    width:100%;
    padding:8px;
    margin-bottom:10px;
}

button{
    padding:8px 15px;
    cursor:pointer;
}
</style>
</head>

<body>

<?php

$sanpham = array(

array(
"ten"=>"Áo Dài đỏ",
"gia"=>122000,
"hinh"=>"https://aodailianna.com/wp-content/uploads/2024/12/ao-dai-cuoi-cap-doi-1.jpg"
),

array(
"ten"=>"Áo Dài trắng",
"gia"=>400000,
"hinh"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQeZseoLWCYyvSC12jtM4oXEpBq0ICVUIdZXVZiJJMKmg&s=10"
),

array(
"ten"=>"Áo Truyền Thống",
"gia"=>350000,
"hinh"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTVqITJawxHq8aZqvE-lzxI1VqR-8vqJ4vvSy0vA_dq7g&s=10"
),

array(
"ten"=>"Áo Dài Cách Tân",
"gia"=>564000,
"hinh"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBIEmK6y_v8HRoZ0RykTrUMddUc16p-5f3wY2em5cB1g&s=10"
)

);

?>

<h2>SHOP ÁO DÀI</h2>

<div class="sanpham">

<?php
foreach($sanpham as $sp){
?>

<div class="card">

<img src="<?php echo $sp['hinh']; ?>">

<h4><?php echo $sp['ten']; ?></h4>

<p><b><?php echo number_format($sp['gia']); ?> đ</b></p>

<button>🛒 Mua</button>

</div>

<?php
}
?>

</div>

<hr>

<h3>Thêm / Sửa sản phẩm</h3>

<form>

Tên sản phẩm

<input type="text" placeholder="Nhập tên sản phẩm">

Giá

<input type="number" placeholder="Nhập giá">

Link hình

<input type="text" placeholder="Nhập link hình">

<button type="submit">Lưu sản phẩm</button>

</form>

<h3>Danh sách sản phẩm</h3>

<table>

<tr>
<th>STT</th>
<th>Hình</th>
<th>Tên sản phẩm</th>
<th>Giá</th>
<th>Thao tác</th>
</tr>

<?php

foreach($sanpham as $index=>$sp){

?>

<tr>

<td><?php echo $index+1; ?></td>

<td>
<img src="<?php echo $sp['hinh']; ?>" width="80">
</td>

<td>
<?php echo $sp['ten']; ?>
</td>

<td>
<?php echo number_format($sp['gia']); ?> đ
</td>

<td>

<button>Sửa</button>

<button>Xóa</button>

</td>

</tr>

<?php

}

?>

</table>

</body>
</html>