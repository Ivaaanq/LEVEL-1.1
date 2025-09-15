<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2>№6.Дано слово. Получите его последнюю букву. Если слово заканчивается на мягкий знак, то получите предпоследнюю букву.</h2>
    <?php
$man = "Пельмень";
echo $man. '<br>';
echo mb_substr($man, mb_strlen($man)-2, 1);
?>

<h3>CODE:</h3>
    <pre>

!ЗАДАНИЕ 6!

?php
    $man = 'Пельмень';
    echo $man. 'br';
    echo mb_substr($man, mb_strlen($man)-2, 1)
?
    </pre>
</body>
</html>