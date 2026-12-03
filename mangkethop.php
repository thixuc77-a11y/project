<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $source = array(
        'FrontEnd' => array(
                        'title' => 'Khóa học lập trình FRONT-END',
                        'fee' => 1200000
        ),
        'PHP&MYSQL' => array(
            'title' => 'Khóa học lập trình PHP & MYSQL',
            'fee' => 1500000
        )
    );
    foreach ($source as $k => $v) {
        echo "{$k}<br>";
        echo "--{$v['title']}<br/>";
    echo "--{$v['fee'] "
    }