<?php
function rectangleArea($height, $width) {
    return $height * $width;
}
$h = 5;
$w = 8;
$area = rectangleArea($h, $w);
echo "Height: $h, Width: $w => Area: $area";
?>
