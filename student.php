<?php
$students = [
    ["John", 20, "A"],
    ["Mary", 22, "B"],
    ["Paul", 19, "A+"]
];

foreach($students as $student){
    echo "Name: {$student[0]} | Age: {$student[1]} | Grade: {$student[2]} <br>";
}
?>
