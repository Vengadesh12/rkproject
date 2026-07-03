<?php include('connection.php');include('functions.php');
$today=date("Y-m-d");
$timed=date("h:i:sa");
$datetime= date('Y/m/d H:i:s', time());
$login_id=$_COOKIE["login_id"];
$emp_id=$_COOKIE["emp_id"];
$emp_name=$_COOKIE["emp_name"];
$emp_network_code=$_COOKIE["emp_network_code"];
$emp_network=$_COOKIE["emp_network"];

    $querys=mysqli_query($con,"SELECT * FROM fin_year where status=1");
    WHILE($rows=mysqli_fetch_array($querys)){
    $fin_year=$rows['fin_year'];
    $fin_year_code=$rows['code'];
    }


if(isset($_POST['update_freight_p']))
{
$p_id=$_POST['p_id'];
$freight=$_POST['freight'];
$ins=mysqli_query($con,"UPDATE purchase_p SET freight='$freight' where id='$p_id'");
if($ins)
{ 
header("Location:add_purchase_p.php?p_id={$p_id}");
}
}


if(isset($_POST['update_ot_p']))
{
$p_id=$_POST['p_id'];
$other_charges=$_POST['other_charges'];
$ins=mysqli_query($con,"UPDATE purchase_p SET other_charges='$other_charges' where id='$p_id'");
if($ins)
{ 
header("Location:add_purchase_p.php?p_id={$p_id}");
}
}


if(isset($_POST['update_discount_p']))
{
$p_id=$_POST['p_id'];
$discount_p=$_POST['discount_p'];
$grand_total=$_POST['grand_total'];

$discount=((float)$grand_total*(float)$discount_p)/100;

$discount=round((float)$discount,2);

$grand_total=round((float)$grand_total,2);

$total=round((float)$grand_total-(float)$discount,0);

$round_off=(float)$total-(float)$grand_total+(float)$discount;
$round_off=round((float)$round_off,2);


$ins=mysqli_query($con,"UPDATE purchase_p SET discount_p='$discount_p',discount='$discount',round_off='$round_off',total='$total' where id='$p_id'");
if($ins)
{ 
header("Location:add_purchase_p.php?p_id={$p_id}");
}
}


if(isset($_POST['edit_purchase_items']))
{
$entry_id=$_POST['entry_id'];
$purchase_id=$_POST['purchase_id'];
$dated=$_POST['dated'];
$supplier=$_POST['supplier'];
$branch=$_POST['branch'];
$product=$_POST['product'];
$quantity=$_POST['quantity'];
$price=$_POST['price'];
$notes=$_POST['notes'];
$cost=$_POST['cost'];
$mrp=$_POST['mrp'];
$invoice_type=$_POST['invoice_type'];
$product_option=$_POST['product_option'];
$size=$_POST['size'];

$queryl=mysqli_query($con,"SELECT * FROM item where id='$product'");
WHILE($rows=mysqli_fetch_array($queryl)){
$tax=$rows['tax'];
}
$query=mysqli_query($con,"SELECT * FROM tax where id='$tax'");
WHILE($rows=mysqli_fetch_array($query)){
$tax_percent=$rows['tax']; }


$discount=$_POST['discount'];

$sub_total=$quantity*$price;
$tv=($sub_total*$discount)/100;

$taxable_value=$sub_total-$tv;
$taxable_value=round($taxable_value,2);

if($invoice_type==1)
{
$cgstp=$tax_percent/2;
$sgstp=$tax_percent/2;
$igstp=0;
}
else
{
$cgstp=0;
$sgstp=0;
$igstp=$tax_percent;
}

$cgsta=($taxable_value*$cgstp)/100;
$cgsta=round($cgsta,2);
$sgsta=($taxable_value*$sgstp)/100;
$sgsta=round($sgsta,2);
$igsta=($taxable_value*$igstp)/100;
$igsta=round($igsta,2);

$total=$taxable_value+$cgsta+$sgsta+$igsta;


$ins=mysqli_query($con,"UPDATE purchase_items_p SET product='$product',product_option='$product_option',size='$size',quantity='$quantity',
price='$price',cost='$cost',mrp='$mrp',sub_total='$sub_total',discount='$discount',taxable_value='$taxable_value',cgstp='$cgstp',cgsta='$cgsta',sgstp='$sgstp',
sgsta='$sgsta',igstp='$igstp',igsta='$igsta',total='$total',notes='$notes' where id='$entry_id'");
if($ins)
{ 
    header("Location:add_purchase_p.php?p_id={$purchase_id}");
}
}


if(isset($_POST['add_purchase_items']))
{

$purchase_id=$_POST['purchase_id'];
$dated=$_POST['dated'];
$supplier=$_POST['supplier'];
$expiry_date=$_POST['expiry_date'];
$branch=$_POST['branch'];
$product=$_POST['product'];
$product_option=$_POST['product_option'];
$quantity=$_POST['quantity'];
$price=$_POST['price'];
$notes=$_POST['notes'];$cost=$_POST['cost'];$mrp=$_POST['mrp'];
$invoice_type=$_POST['invoice_type'];$size=$_POST['size'];

$queryl=mysqli_query($con,"SELECT * FROM item where id='$product'");
WHILE($rows=mysqli_fetch_array($queryl)){
$tax_percent=$rows['tax'];
}


$discount=$_POST['discount'];

$sub_total=(float)$quantity*(float)$price;
$tv=($sub_total*$discount)/100;

$taxable_value=$sub_total-$tv;
$taxable_value=round($taxable_value,2);

if($invoice_type==1)
{
$cgstp=$tax_percent/2;
$sgstp=$tax_percent/2;
$igstp=0;
}
else
{
$cgstp=0;
$sgstp=0;
$igstp=$tax_percent;
}

$cgsta=($taxable_value*$cgstp)/100;
$cgsta=round($cgsta,2);
$sgsta=($taxable_value*$sgstp)/100;
$sgsta=round($sgsta,2);
$igsta=($taxable_value*$igstp)/100;
$igsta=round($igsta,2);

$total=$taxable_value+$cgsta+$sgsta+$igsta;


$sel=mysqli_query($con,"select * from purchase where id='$purchase_id'");
WHILE($rows=mysqli_fetch_array($sel)){
$invoice_date=$rows['invoice_date'];
}
$code=date("dmY");
$ins=mysqli_query($con,"INSERT INTO purchase_items_p values(DEFAULT,'$purchase_id','$code','$dated','','$category','$product','$product_option','$size','$expiry_date','$quantity','$price','$cost','$mrp','$sub_total','$discount','$taxable_value','$cgstp','$cgsta','$sgstp','$sgsta','$igstp','$igsta','$total','$notes','1')");

if($ins)
{ 
header("Location:add_purchase_p.php?p_id={$purchase_id}");
}
}

if(isset($_POST['delete_purchase_items']))
{

$p_id=$_POST['p_id'];
$items_id=$_POST['items_id'];
$ins=mysqli_query($con,"DELETE from purchase_items_p where id='$items_id'");
if($ins)
{ 

header("Location:add_purchase_p.php?p_id={$p_id}");
}
}

if(isset($_POST['change_purchase_customer']))
{
    $p_id=$_POST['p_id'];
    $dated=$_POST['dated'];
    $old_supplier=$_POST['old_supplier'];
    $received_date=$_POST['received_date'];
    $transport=$_POST['transport'];$invoice_no=$_POST['invoice_no'];
    $supplier=$_POST['supplier'];$lrn_no=$_POST['lrn_no'];$invoice_date=$_POST['invoice_date'];
    if($supplier==$old_supplier)
    {
        $ins=mysqli_query($con,"UPDATE purchase_p SET dated='$dated',transport='$transport',received_date='$received_date',invoice_no='$invoice_no',lrn_no='$lrn_no',invoice_date='$invoice_date' where id='$p_id'");
        if($ins)
        {
        header("Location:add_purchase_p.php?p_id={$p_id}");
        }
    }
    else
    {
        $querys=mysqli_query($con,"SELECT * FROM suppliers where id='$supplier'");
        WHILE($rows=mysqli_fetch_array($querys)){
        $c_state=$rows['state'];
        }
        $state="33";
        if($c_state==$state)
        {
        $invoice_type=1;
        }
        else
        {
        $invoice_type=2;
        }
    
        $ins=mysqli_query($con,"UPDATE purchase_p SET supplier='$supplier',transport='$transport',received_date='$received_date',invoice_type='$invoice_type',dated='$dated' where id='$p_id'");
        if($ins)
        {
        header("Location:add_purchase_p.php?p_id={$p_id}");
        }
    }
}


if(isset($_POST['add_purchase']))
{
$dated=$_POST['dated'];
$invoice_no=$_POST['invoice_no'];$invoice_date=$_POST['invoice_date'];$lrn_no=$_POST['lrn_no'];
$supplier=$_POST['supplier'];
$branch=$_POST['branch'];
$notes=$_POST['notes'];$transport=$_POST['transport'];$received_date=$_POST['received_date'];
$sel=mysqli_query($con,"select * from fin_year where status=1");
WHILE($rows=mysqli_fetch_array($sel)){
$fin_year=$rows['id'];
}
$querys=mysqli_query($con,"SELECT * FROM suppliers where id='$supplier'");
WHILE($rows=mysqli_fetch_array($querys)){
$c_state=$rows['state'];
}
$state=1;
if($c_state=="Tamil Nadu")
{
$invoice_type=1;
}
else
{
$invoice_type=2;
}

$ins=mysqli_query($con,"INSERT INTO purchase_p values(DEFAULT,'$dated','$invoice_no','$invoice_date','$supplier','1','$invoice_type','$transport','$received_date','$lrn_no','0','0','0','0','0','0','0','0','0','0','0','$notes','$fin_year','1','0')");
if($ins)
{ 
$sel=mysqli_query($con,"select * from purchase_p ORDER BY id DESC LIMIT 1");
WHILE($rows=mysqli_fetch_array($sel)){
$p_id=$rows['id'];
}
header("Location:add_purchase_p.php?p_id={$p_id}");
}
}

?>