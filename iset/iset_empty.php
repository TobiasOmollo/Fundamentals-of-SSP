<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="iset_empty.php" method="post">
        <label> Username; </label>
        <input type="text" name="username"><br>
        <label>password: </label>
        <input type="password" name="password">
        <input type="submit" name="login" value="Login"><br>
    </form>
</body>
</html>
<?php
    //isset() = Returns TRUE if a variable is declared and not null
    //empty() = Returns TRUE if a variable is not declared, false, null, or empty

    $username = "Brocoli";

    //if (empty($username)){
      //  echo "This variable is empty";
    //}
    //else {
      //  echo "This variable is NOT empty";
    //}
/*
    foreach($_POST as $key => $value){
        echo"{$key} = {$value} <br>";
    }   */
    if (isset($_POST["login"])){

    $username = $_POST["username"];
    $password = $_POST["password"];

    if(empty($username)){
        echo "username is missing";
    }
    elseif(empty($password)){
        echo "password is missing";
    }
    else{
        echo "Hello {$username}";
    }

    }