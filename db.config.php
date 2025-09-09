<?php
define("SERVER","localhost");
define("USER","root");
define("PASS","");
define("DATABASE","procduct");

$db=new mysqli(SERVER,USER, PASS, DATABASE);

if($db->connect_error){
    die("DB Connection failed: ".$db->connect_error);
}

?>