<?php
$fruits = ["a"=>"Apple", "b"=>"Banana", "c"=>"Cherry"];

// Search
echo "Index/Key of Banana: " . array_search("Banana", $fruits) . "<br>";

// Replace
$replace = ["c"=>"Mango"];
$fruits = array_replace($fruits, $replace);

print_r($fruits);
?>
