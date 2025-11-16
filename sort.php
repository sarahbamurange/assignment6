<?php

$marks = ["John"=>75, "Mary"=>90, "Paul"=>60];
asort($marks);
echo "<br>Ascending by value: ";
print_r($marks);

arsort($marks);
echo "<br>Descending by value: ";
print_r($marks);
?>

?>