<?php
$Server="localhost";
$User="root";
$Password="";
$Database="db_miniprojectsmc";

$Con=mysqli_connect($Server,$User,$Password,$Database);

if(!$Con)
{
	echo "Connection Failed";
}

?>