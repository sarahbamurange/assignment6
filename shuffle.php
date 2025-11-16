<?php
$scores = [10, 20, 30, 40, 50];

// Reverse
echo "Reversed: ";
print_r(array_reverse($scores));

// Sum
echo "<br>Sum: " . array_sum($scores) . "<br>";

// Shuffle
shuffle($scores);
echo "Shuffled: ";
print_r($scores);
?>
