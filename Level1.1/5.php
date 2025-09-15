<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h2>№5.Даны два слова. Проверьте, что первые буквы этих слов совпадают.</h2>
    <?php
    $word1 = 'Bebra';
    $word2 = 'Bed';
    echo "$word1";
    ?>
    <br>
    <?php
    echo "$word2 <br>";
    if($word1[0] == $word2[0]){
        echo "Совпадает";
    }else{
        echo "Не совпадает";
    }
    ?>
        <h3>CODE:</h3>
    <pre>
!ЗАДАНИЕ №5!

?php
    $word1 = 'Bebra';
    $word2 = 'Bed';
    echo "$word1";
?
    br
?php
    echo "$word2 br";
    if($word1[0] == $word2[0]){
        echo "Совпадает";
    }else{
        echo "Не совпадает";
    }
?
</pre>
</body>
</html>