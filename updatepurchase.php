<?php
$p_id = $_POST['p_id'];
$i_id= $_POST['i_id'];
$a_quantity= $_POST['a_quantity'];
$description= $_POST['description'];
$type= $_POST['type'];
include('connection.php');

if($type=="1"){
    $ins=mysqli_query($con,"UPDATE purchase_items SET a_quantity='$a_quantity',description='$description' where id='$i_id'");
    if($ins)
    {
        echo json_encode(array("abc"=>'successfuly registered'));
    }
}
else
{
    $ins=mysqli_query($con,"UPDATE purchase_items_non SET a_quantity='$a_quantity',description='$description' where id='$i_id'");
    if($ins)
    {
        echo json_encode(array("abc"=>'successfuly registered'));
    }
}

    

?>