
<?php
// Recursive factorial function
function factorial($n) {
    // base case
    if ($n <= 1) {
        return 1;
    }
    // recursive case
    return $n * factorial($n - 1);
}
// example usage
echo factorial(5); // 120
?>
