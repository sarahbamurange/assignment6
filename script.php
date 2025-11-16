<?php
$expenses = [250, 500, 100, 450, 300];

// Add at beginning and end
array_unshift($expenses, 200);
array_push($expenses, 600);

// Total
$total = array_sum($expenses);
echo "Total Expenses: $total<br>";

// Sort descending
rsort($expenses);

// Top 3 expenses
$top3 = array_slice($expenses, 0, 3);
echo "Top 3 Highest Expenses: " . implode(", ", $top3);
?>
