<?php
$person = ["name"=>"John", "age"=>25, "city"=>"London"];

foreach($person as $key => $value){
    echo ucfirst($key) . ": " . $value . "<br>";
}
?>
