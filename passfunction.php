<?php
function greet($name = 'sarah', $greeting = 'How are you?') {
    return "$greeting, $name!";
}
echo greet('Sarah');
echo greet(); 
?>
