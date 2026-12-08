<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>自訂函式</title>
    <style>
        *{
            font-family: 'Courier New', Courier, monospace;
        }
    </style>
</head>
<body>
<?php 
include "common.php";
/* 
stars(2,11);
stars("正三角形",11); */
echo add(1,2);
echo ",";
echo add(1,2,3);
echo ",";
echo add(1);
echo ",";
echo add(1,2,3,6,7,8);
echo ",";

?>
</body>
</html>