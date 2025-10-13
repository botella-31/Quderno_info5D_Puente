<?php
$n1 = $_POST["n1"];
$n2 = $_POST["n2"];

if ($_POST["oper"] == "+")
   echo $n1 + $n2;
if ($_POST["oper"] == "-")
   echo $n1 - $n2;
if ($_POST["oper"] == "*")
    echo $n1 * $n2;
if ($_POST["oper"] == "/")
if ($n2 != 0 )
 echo $n1 / $n2;
 
 else 
 {
    echo "Errore";
	echo header ("refresh: 3; url= Calcolatrice_p297.html");
 }
 ?> 