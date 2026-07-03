<?php
$company_name="Neophron Tech";
$con=mysqli_connect("localhost","root","","rkcons") or die('could not connect'.mysql_error());
date_default_timezone_set("Asia/Kolkata"); 

$today=date("Y-m-d");
$min_date_i=date('Y-m-d', strtotime($today.  " - 7  day"));
$max_date_i=date('Y-m-d', strtotime($today. " + 3000  day"));

$fin_year_code="25/26";
?>
