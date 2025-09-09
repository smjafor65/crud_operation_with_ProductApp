<?php
session_start();

if (!isset($_SESSION['name'])) {
    header("Location:login.php");
}

include_once  "product.class.php";

if (isset($_POST['submit_btn'])) {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    $mobile=$_POST['mobile'];

    $save=new Product($name, $email, $address,$mobile);
    $save=$save->save();
    if ($save) {
        return $save;
        unset($_POST['name']);
        unset($_POST['email']);
        unset($_POST['address']);
        unset($_POST['mobile']);
    }

   
}

 if (isset($_GET['delete'])) {
    $delete=$_GET['delete'];
        
        
    if (Product::delete($delete)) {
        header("Location: customerApp.php?msg=deleted");
        exit;
    } else {
        echo "Delete failed!";
    }
    }

    if(isset($_GET['logout'])){
        $logout=$_GET['logout'];
        if ($logout) {
            session_unset();
            session_destroy();
            header("Location:login.php");
        }
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            display: flex;
            place-content: center;
            gap: 20px;
        }
        table,th,td{
            border-collapse: collapse;
            border: 1px solid black;
            padding: 10px;
        }

        tr:nth-child(even){
           background-color: lightgrey;
        }
     </style>
</head>
<body>
    <?php echo Product::customer() ?>
   <form action="customerApp.php" method="post" style="
    max-width: 400px;
    margin: 20px auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #f9f9f9;
    font-family: Arial, sans-serif;
">
    <h1>Customer Data Table</h1>
  <h4>  Name: <input type="text" name="name"><br>
    Email: <input type="text" name="email"><br>
    Address: <input type="text" name="address"><br>
    Contact: <input type="text" name="mobile"><br>
    <input type="submit" name="submit_btn"></h4>
</form>
<div>
    <a href="customerApp.php?logout=1">Log Out</a>
</div>

</body>
</html>