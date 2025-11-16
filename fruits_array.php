<?php
$fruits = ["Apple", "Banana", "Orange", "Mango", "Grapes"];

// Display using direct access
echo $fruits[0] . "<br>";
echo $fruits[1] . "<br>";
echo $fruits[2] . "<br>";
echo $fruits[3] . "<br>";
echo $fruits[4] . "<br>"."<br>";

// Display using foreach loop
foreach($fruits as $fruit){
    echo $fruit . "<br>";
}
?>
