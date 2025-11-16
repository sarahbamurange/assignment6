<?php
$products = ["c"=>"Camera", "a"=>"Apple", "b"=>"Book"];

ksort($products);
echo "Ascending: ";
print_r($products);

krsort($products);
echo "<br>Descending: ";
print_r($products);
?>
