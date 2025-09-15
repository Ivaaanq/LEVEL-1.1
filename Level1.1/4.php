<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h2>№4.Дано число. Проверьте, четное оно или нет.</h2>
    <?php
    $sum = 5;
    echo "$sum"
    ?>
    <br>
    <?php
    $rez = $sum % 2 == 0 ? "Чётное" : "Не чётное";
    echo "$rez";
    ?>

    <h3>CODE:</h3>
    <pre>
!ЗАДАНИЕ №4!

?php
    $sum = 5;
    echo "$sum"
    $rez = $sum % 2 == 0 ? "Чётное" : "Не чётное";
    echo "$rez";
?
</pre>
</body>
</html>