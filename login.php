<?php
session_start();
include_once "db.config.php";

if (isset($_POST['submit_btn'])) {
    $name=$_POST['username'];
    $password=$_POST['password'];
    $message=[];

    $stmt=$db->query("SELECT customers.name, customers.password, orders.updated_at as last_updated FROM customers , orders where customers.name='$name'and customers.password='$password' and customers.id=orders.customer_id");

    $login=$stmt->fetch_assoc();
    if ($login) {
        $message=["login"=>"Welcome {$login['name']}"];
        $_SESSION['name']=$login['name'];
        header("Location:customerApp.php");
    }else{
                $message=["login"=>"Incorect username or password"];

    }
    echo $message["login"];
}


// SELECT customers.name, customers.password, orders.updated_at as last_updated FROM customers , orders where customers.id=orders.customer_id


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="login.php" method="post">
        <label for="">Username or Password:
            <input type="text" name="username">
        </label><br>
        <label for="">Password:
            <input type="password" name="password">
        </label><br>
        <input type="submit" name="submit_btn" value="LogIn">
    </form>
</body>
</html>