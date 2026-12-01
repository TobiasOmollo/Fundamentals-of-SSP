<?php
//php is case sensitive
echo "Welcome HOME <br>";
$name = "Bro";
echo $name;
$taxt_rate = true;
function myTest($name){
    echo "Welcome { $name }";  
}

echo "The tax rate is : {$taxt_rate} <br>";
myTest($name);