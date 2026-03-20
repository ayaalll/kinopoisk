<?php
    $a = 3;
    $b = 4;

    $c = $a + $b;

    echo $c;

?>

<?php
    $book_name = "Властелин колец. Братство кольца.";
    $book_author = "Джон Толкин";
?>

<!doctype html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Информация о книге</title>
    </head>
    <body>
        <h1> Книга "<?php echo $book_name; ?>" </h1>
        <p> Погрузить в волшебный мир созданный <?php echo $book_author; ?> </p>
    </body>
</html>


<?php
    $website = "https://agiki.ru";
    define("WEBSITE", "https://agiki.ru");
    echo WEBSITE;
?>

<br>
<br>

<?php
$svetofor = 'red';
if($svetofor == 'green') {
    echo 'Светофор зеленый, можно переходить дорогу';
} 
else {
    echo 'Светофор красный, я жду когда загорится зеленый';
}
?>

<br>
<br>

<?php
    $svetofor = 'red';

    switch ($svetofor) {
        case 'green':
            echo "Светофор зеленый, я перехожу дорогу";
            break;
        case 'yellow':
            echo "Сейчас светофор желтый";
            break;
        case 'red':
            echo "Жду когда загорится зеленый";
            break;
        default:
            echo "Светофор сломался, пойду искать другой пешеходный перекресток";
    }
?>

<br>
<br>


<?php

    $i = 1;

    while($i <=10) {
        echo $i."<br>";
        $i++;
    }
    
?>

<br>
<br>

<?php
    $arr[0] = "Продукты";
    $arr[1] = "Бутылка с водой";

    for($i = 0; $i < count($arr); $i++) {
        echo $arr[$i]."<br>";
    }

    $i = 0;
    while($i < count($arr)) {
        echo $arr[$i]."<br>";
        $i++;
    }

    $i = 0;

?>

<br>
<br>

<?php
    $arr[0] = "Продукты";
    $arr[1] = "Бутылка с водой";

    foreach($arr as $key => $value) {
        echo $key. '<br>';
    }
?>

<br>
<br>

<?php
$favorite_movies = [
    "Властелин колец: Братство кольца",
    "Интерстеллар",
    "Начало",
    "Форрест Гамп"
];

foreach($favorite_movies as $movie) {
    echo $movie . "<br>";
}
?>

<br>
<br>

<?php
$s = 100;  // км
$v = 60;      // км/ч
$t = $s / $v;  // часов

echo "Расстояние: " . $s . " км<br>";
echo "Скорость: " . $v . " км/ч<br>";
echo "Время в пути: " . round($t, 2) . " часов";
?>
