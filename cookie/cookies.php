<?php
    setcookie("fav_food", "pizza", time() + 3600, "/");
    setcookie("fav_color", "blue", time() + (86400*3), "/");
    setcookie("fav_desert","ice cream", time() - (86400), "/");

    /*
    foreach($_COOKIE as $key => $value){
        echo"{$key} = {$key} <br>";
    }
    */
    if(isset($_COOKIE["fav_food"])){
        echo"BUY SOME {$_COOKIE["fav_food"]} !!!";
    }
    else {
        echo"I dont know your favourite food";
    }
        
?>