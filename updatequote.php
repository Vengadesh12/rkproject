<?php
include('connection.php');

$p_id = $_POST['p_id'];
$p_items_id= $_POST['i_id'];
$site_id= $_POST['site_id'];
$schedule_id= $_POST['schedule_id'];
$items_id= $_POST['items_id'];
$quantity= $_POST['quantity'];
$quote_id= $_POST['quote_id'];
$supplier_id= $_POST['supplier_id'];
$rate= $_POST['rate'];
$tax_included= $_POST['tax_included'];
$selected= $_POST['selected'];

if($tax_included=="true"){ $tax_included="1"; }else { $tax_included="0"; }
if($selected=="true"){ $selected="1"; }else { $selected="0"; }
$sub_total = (float)$rate*(float)$quantity;
$querys=mysqli_query($con,"SELECT * FROM item where id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$tax=$rows['tax'];
}
$tax_rate=$tax;
$tax_total="0";
if($tax_included=="1")
{
    $tax_total = round((float)$sub_total*(float)$tax/100,2);
}

$total = (float)$sub_total+(float)$tax_total;


$fert="SELECT * from quotation_items where p_items_id='$p_items_id' AND p_id='$p_id' AND site_id='$site_id' AND schedule_id='$schedule_id' AND items_id='$items_id' AND quote_id='$quote_id' AND supplier_id='$supplier_id'";
$der=mysqli_query($con,$fert);
$count=mysqli_num_rows($der);
if($count=="0")
{
    $der=mysqli_query($con,"INSERT into quotation_items values(DEFAULT,'$p_id','$p_items_id','$site_id','$schedule_id','$items_id','$quantity','$quote_id','$supplier_id',
    '$rate','$sub_total','$tax_included','$tax_rate','$tax_total','$total','1','$selected','1')");
}
else
{
    $der=mysqli_query($con,"UPDATE quotation_items SET selected='$selected',total='$total',tax_total='$tax_total',tax_rate='$tax_rate',tax_included='$tax_included',sub_total='$sub_total',rate='$rate' where p_items_id='$p_items_id' AND p_id='$p_id' AND site_id='$site_id' AND schedule_id='$schedule_id' AND items_id='$items_id'
AND quantity='$quantity' AND quote_id='$quote_id' AND supplier_id='$supplier_id'");
}

if($selected=="1")
{
    $update=mysqli_query($con,"UPDATE quotation_items SET selected='0' where p_items_id='$p_items_id' AND p_id='$p_id' AND site_id='$site_id'
    AND quantity='$quantity' AND quote_id!='$quote_id' AND supplier_id!='$supplier_id'");
}


if ($der){
    // some action goes here under php
    echo json_encode(array("abc"=>$total));
}   
?>