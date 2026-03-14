

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
 </br>
<form action="index.php" method="post">

<label>username</label>
<input type="text" name="username" > <br>
<label>password</label>

<input type="text" name="password"> <br>
<input type="submit" value="log in">
</form>

<form action="index.php" method="post">
    <label>quantity</label>
    <input type="text" name="quantity">
    <input type="submit" value="total">
</form>

<form action="index.php" method="post">
    <label>x</label>
    <input type="text" name="x">
    <input type="submit" value="total"> <br>

    <label>radius</label>
    <input type="text" name="radius">
    <input type="submit" value="calculate"> <br>

    <label>enter a number to count</label>
    <input type="text" name="count">
    <input type="submit" value="start"> <br>

    <label>enter a country</label>
    <input type="text" name="country">
    <input type="submit">  <br>

    <label>username</label>
    <input type="text" name="username"> <br>
    <label>password</label>
    <input type="password" name="password"> <br>
    <input type="submit" name="login" value="log in"> <br>


    <input type="radio" name="credit_card" value="visa">
       Visa <br>

    <input type="radio" name="credit_card" value="mastercard">
      Mastercard <br>

    <input type="radio" name="credit_card" value="americaexpress">
       America Express <br>
       <input type="submit" name="confirm" value="confirm"> <br>

        <input type="checkbox" name="pizza" value="Pizza">
          Pizza <br>
        <input type="checkbox" name="burger" value="Burger">
          Burger <br>
        <input type="checkbox" name="taco" value="Taco">
         Taco <br>
        <input type="checkbox" name="hotdog" value="Hotdog">
          Hotdog <br>
       <input type="submit" name="submit">
</form>

</body>
</html>

<?php 
echo "I LIKE PIZZA <br>";

$items = "pizza";
$price = 5.99;

if(isset($_POST['username'])){
    echo $_POST['username'] . "<br>";
}

if(isset($_POST['quantity'])){
    $quantity = $_POST['quantity'];
    $total = $quantity * $price;

    echo "you ordered {$quantity} * {$items} <br>";
    echo "your total is \${$total}";
}

$x = $_POST['x'];
$total = null;

$total = $x;
echo $total;

$radius = $_POST["radius"];
$cicum = null;
//$cicum = 2 * pi() * $radius;

//echo "circum = {$cicum}cm <br>";

$counter = $_POST["count"];

for($i = 0; $i <= $counter; $i++) {
    echo $i . "<br>";
  
}

$capitals = array("USA" => "washington", 
                   "japan" => "tokyo",
                    "canada" => "toronto",
                    "spain" => "madrid" );


$capital =$capitals[$_POST["country"]];

//2echo $capital;
/* 
foreach($_POST as $key => $value) {
    echo "{$key} =  {$value}  <br> ";
} */

    if(isset($_POST["login"])){
        //echo "you login";

        $username = $_POST["username"];
        $password = $_POST["password"];

        if(empty($username)){
            echo "username is empty";
        } 
          elseif(empty($password)) {
            echo "password is empty";
         }
         else {
            echo "hello {$username}";
         }

    }

    if(isset($_POST["confirm"])) {
        $credit_card = null;

        if(isset($_POST["credit_card"])) {
            $credit_card = $_POST["credit_card"];
             // echo $credit_card;
        } 
/* 
        if($credit_card == "visa") {
            echo "you select visa";
        } elseif($credit_card == "mastercard") {
            echo "you select mastercard";
        } elseif ($credit_card == "americaexpress") {
            echo "you select america express";
        } else {
            echo "plaese select a card";
        } */
       switch($credit_card) {
        case "visa":
            echo "you select visa";
            break;
        case "mastercard":
            echo "you select mastercard";
            break;
        case "americaexpress":
            echo "you select amricaexprss";
            break;
            default:
            echo "please make a selection";
       }  
    }

    if(isset($_POST["submit"])) {

       if(isset($_POST["pizza"])){
           echo "you like pizza <br>";
       }
        
       if(isset($_POST["burger"])){
           echo "you like burger <br>";
       }
        
       if(isset($_POST["taco"])){
           echo "you like taco  <br>";
       }
        
       if(isset($_POST["hotdog"])){
           echo "you like hotdog  <br>";
       }

       if(empty($_POST["pizza"])){
        echo "you dont like pizza <br>";
       }
       if(empty($_POST["burger"])){
        echo "you dont like burger <br>";
       }
       if(empty($_POST["taco"])){
        echo "you dont like taco <br> ";
       }
       if(empty($_POST["hotdog"])){
        echo "you dont like hotdog <br>";
       }
        
    }
?>

