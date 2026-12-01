<?php
//associative array
//key value pair

    $capitals = array("USA"=>"Washington DC",
                        "Japan"=>"Tokyo",
                        "South Korea"=>"Seoul",
                        "India"=>"New Delhi");

    //echo $capitals["India"];
    //$capitals["China"] = "Beijing";
    //$capitals["USA"]= "Dallas";

    //$keys = array_keys($capitals);
    foreach($capitals as $key => $value){
        echo"{$key} = {$value} <br>";
    }

?>
        