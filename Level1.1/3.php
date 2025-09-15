<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>№3.Дана строка. Выведите в консоль последний символ строки.</h2>
    <?php
    $stroka1 = 'Pups';
    echo $stroka1. '<br>';
    echo $stroka1[mb_strlen($stroka1)-1];

    ?>
     <h3>CODE:</h3>
    <pre>

!ЗАДАНИЕ №3!

 ?php
    $stroka1 = 'Pups';
    echo $stroka1. 'br';
    echo $stroka1[mb_strlen($stroka1)-1];
?
</pre>
</body>
</html>