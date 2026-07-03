<?php

include('connection.php');

$emp_id=$_GET['emp_id'];
$pid=$_GET['pid'];
$type=$_GET['type'];
$value=$_GET['value'];
if($value=="true"){ $val=1; } else { $val=0; }

if($type=="read_f")
{
    $delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
    $count=mysqli_num_rows($delete);
    if($count=="0")
    {
        $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','$val','0','0','0')");
    }
    else
    {
        $update=mysqli_query($con,"UPDATE page_permission SET read_f='$val' where emp_id='$emp_id' AND page_id='$pid'");
    }
}

if($type=="edit_f")
{
    $delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
    $count=mysqli_num_rows($delete);
    if($count=="0")
    {
        $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','0','$val','0','0')");
    }
    else
    {
        $update=mysqli_query($con,"UPDATE page_permission SET edit_f='$val' where emp_id='$emp_id' AND page_id='$pid'");
    }
}

if($type=="update_f")
{
    $delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
    $count=mysqli_num_rows($delete);
    if($count=="0")
    {
        $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','0','0','$val','0')");
    }
    else
    {
        $update=mysqli_query($con,"UPDATE page_permission SET update_f='$val' where emp_id='$emp_id' AND page_id='$pid'");
    }
}


if($type=="delete_f")
{
    $delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
    $count=mysqli_num_rows($delete);
    if($count=="0")
    {
        $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','0','0','0','$val')");
    }
    else
    {
        $update=mysqli_query($con,"UPDATE page_permission SET delete_f='$val' where emp_id='$emp_id' AND page_id='$pid'");
    }
}



?>