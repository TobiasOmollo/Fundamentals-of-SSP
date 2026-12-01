<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="checkbox.php" method="post">
        <label>Select an option</label><br>
        <input type="checkbox" name="pizza" value="pizza">
        Pizza<br>
        <input type="checkbox" name="hambeguer" value="hambeguer">
        Hambeguer<br>
        <input type="checkbox" name="taco" value="taco">
        Taco<br>
        <input type="submit" name="submit">
    </form>
</body>
</html>

<?php
    if(isset($_POST["submit"])){
        if(isset($_POST["pizza"])){
            echo "You like pizza <br>";
        }
        if(empty($_POST["pizza"])){
            echo "You don't like pizza <br>";
        }
        if(isset($_POST["hambeguer"])){
            echo "You like hambeguer <br>";
        }
        if(empty($_POST["hambeguer"])){
            echo "You don't like hambeguer <br>";
        }
        if(isset($_POST["taco"])){
            echo "You like taco <br>";
        }
        if(empty($_POST["taco"])){
            echo "You don't like taco <br>";
        }
    }
    