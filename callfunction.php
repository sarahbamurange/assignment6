<?php

function ByValue($num) {
    $num = $num + 1;
}
$a = 5;
ByValue($a);
echo "After pass by value, a = $a\n"; 

function ByReference(&$num) {
    $num = $num + 1;
}
$b = 5;
ByReference($b);
echo "After pass by reference, b = $b\n"; 
?>
