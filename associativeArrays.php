<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="associativeArrays.php" method="POST">
        <label>Enter a Country: </label>
        <input type="text" name="country">
        <input type="submit" value="Enter">
    </form>
</body>

</html>

<?php

$capitals = array(
    "USA" => "Washington D.C.",
    "Japan" => "Kyoto",
    "South Korea" => "Seoul",
    "India" => "New Dehli"
);


$capital = $capitals[$_POST["country"]];

echo " The capital is {$capital}";
