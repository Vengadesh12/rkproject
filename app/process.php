<?php
include('../connection.php');
include('../functions.php');
$today=date("Y-m-d");
$timed=date("h:i:sa");
$login_id=1;
$login_branch=1;
$datetime=date("Y-m-d H:i:s");

$emp_name=$_COOKIE["emp_name"]; 
$emp_id=$_COOKIE["emp_id"];
$emp_branch=$_COOKIE["emp_branch"];
$emp_desig=$_COOKIE["emp_desig"];
$company_id=$_COOKIE["company_id"]; 
$login_branch=$emp_branch;
$login_id=$emp_id;


if(isset($_POST['view_site_account_details']))
{
$from_date=$_POST['from_date'];
$to_date=$_POST['to_date'];
setcookie("account_from_date",$from_date);
setcookie("account_to_date",$to_date);
header("Location:daybook.php");
}

if(isset($_POST['update_password']))
{
$new_password=$_POST['new_password'];
$current_password=$_POST['current_password'];
$emp_id=$_POST['emp_id'];

$sel=mysqli_query($con,"SELECT * from employee where id='$emp_id' AND password='$current_password'");
$cnt=mysqli_num_rows($sel);
if($cnt=="0")
{
echo "<script type='text/javascript'>\n"; 
echo "alert('Enter Your Current Password Correctly');\n";
echo 'window.location.href = "dashboard.php";';
echo "</script>";
}
else
{
$ins=mysqli_query($con,"UPDATE employee set password='$new_password' where id='$emp_id'");
if($ins)
{
        setcookie("emp_name", "" , time()-3600);
		setcookie("emp_id", "" , time()-3600);
		setcookie("emp_branch", "" , time()-3600);
		setcookie("emp_desig", "" , time()-3600);
		
echo "<script type='text/javascript'>\n"; 
echo "alert('Password Successfully Changed.Please Login');\n";
echo 'window.location.href = "index.php";';
echo "</script>";
}

}
}

if(isset($_POST['approve_site_expenses']))
{
$id=$_POST['id'];
$amount=$_POST['amount'];$remarks=$_POST['remarks'];
$approval_notes=$_POST['approval_notes'];
$approval_status=$_POST['approval_status']; $approval_status=mysqli_real_escape_string($con,$approval_status);
$ferty="UPDATE site_expenses SET approval_notes='$approval_notes',remarks='$remarks',amount='$amount',approval_status='$approval_status',apporved_by='$login_id',approved_on='$datetime' where id='$id'";
$ins=mysqli_query($con,$ferty);
if($ins)
{
    if($approval_status == "1")
    {
            $querys=mysqli_query($con,"SELECT * FROM site_expenses where id='$id' ORDER BY id DESC");
            WHILE($rows=mysqli_fetch_array($querys)){
                $dated=$rows['dated'];
                $site_id=$rows['site_id'];
                $expenses_id=$rows['expenses_id'];
                $amount=$rows['amount'];
                $remarks=$rows['remarks']; 
            }
        $ins=mysqli_query($con,"INSERT INTO site_ledger values(DEFAULT,'$site_id','$dated','-$amount','$remarks','2','$id','0')");
    }
    else
    {
        $delete=mysqli_query($con,"DELETE from site_ledger where type='2' AND ref_id='$id'");
    }
header("Location:view_pending_expenses.php");
}
}


if(isset($_POST['add_purchase_md_approval']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$md_approval=$_POST['md_approval']; $md_approval=mysqli_real_escape_string($con,$md_approval);
$md_approval_notes=$_POST['md_approval_notes']; $md_approval_notes=mysqli_real_escape_string($con,$md_approval_notes);

$ferty="UPDATE purchase SET md_approval='$md_approval',md_approval_notes='$md_approval_notes',md_approved_by='$login_id',md_approved_on='$datetime' where id='$p_id'";
$ins=mysqli_query($con,$ferty);
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_POST['add_purchase_tender_approval']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$tender_approval=$_POST['tender_approval']; $tender_approval=mysqli_real_escape_string($con,$tender_approval);
$tender_approval_notes=$_POST['tender_approval_notes']; $tender_approval_notes=mysqli_real_escape_string($con,$tender_approval_notes);

$ferty="UPDATE purchase SET tender_approval='$tender_approval',tender_approval_notes='$tender_approval_notes',tender_approved_by='$login_id',tender_approved_on='$datetime' where id='$p_id'";
$ins=mysqli_query($con,$ferty);
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_POST['add_purchase_pm_approval']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$pm_approval=$_POST['pm_approval']; $pm_approval=mysqli_real_escape_string($con,$pm_approval);
$pm_approval_notes=$_POST['pm_approval_notes']; $pm_approval_notes=mysqli_real_escape_string($con,$pm_approval_notes);
$material=$_POST['material'];  $material=mysqli_real_escape_string($con,$material);
$ferty="UPDATE purchase SET material='$material',pm_approval='$pm_approval',pm_approval_notes='$pm_approval_notes',pm_approved_by='$login_id',pm_approved_on='$datetime' where id='$p_id'";
$ins=mysqli_query($con,$ferty);
if($ins)
{ 
    if($pm_approval==1){
        $update=mysqli_query($con,"UPDATE purchase SET status='2' where id='$p_id'");
    }
    else
    {
        $update=mysqli_query($con,"UPDATE purchase SET status='1' where id='$p_id'");
    }
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_POST['add_inward_new']))
{
    $po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
    $dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
    $site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
    $supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
    $invoice_no=$_POST['invoice_no']; $invoice_no=mysqli_real_escape_string($con,$invoice_no);
    $invoice_value=$_POST['invoice_value']; $invoice_value=mysqli_real_escape_string($con,$invoice_value);
    $invoice_date=$_POST['invoice_date']; $invoice_date=mysqli_real_escape_string($con,$invoice_date);
    $vehicle_no=$_POST['vehicle_no']; $vehicle_no=mysqli_real_escape_string($con,$vehicle_no);
    
    $dc_no=$_POST['dc_no']; $dc_no=mysqli_real_escape_string($con,$dc_no);
     
    $time=$_POST['time']; $time=mysqli_real_escape_string($con,$time);
    $notes=$_POST['notes'];$notes=mysqli_real_escape_string($con,$notes);
    $date_of_receipt=$_POST['date_of_receipt'];$date_of_receipt=mysqli_real_escape_string($con,$date_of_receipt);
    
     $items_ids = $_POST['items_id'];  
     $quantities = $_POST['quantity']; 
     
                            $querysf=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id'");
                            WHILE($rows=mysqli_fetch_array($querysf)){
                            $p_id=$rows['p_id'];
                            }
     
     $update=mysqli_query($con,"UPDATE purchase SET status='7' where id='$p_id'");
    
        $ins=mysqli_query($con,"INSERT into inward values(DEFAULT,'$po_id','$site_id','$dated','$time','$supplier_id','$invoice_value','$invoice_no','$invoice_date','$dc_no','$notes','$date_of_receipt','$vehicle_no','','$emp_id','$datetime','1')");
        if($ins)
        {
                $querys=mysqli_query($con,"SELECT * FROM inward ORDER BY id ASC");
                WHILE($rows=mysqli_fetch_array($querys)){
                $inward_id=$rows['id'];
                }
                
                for ($i = 0; $i < count($items_ids); $i++) {
                    
                    $quantity     = mysqli_real_escape_string($con, $quantities[$i]);
                    $items_id = mysqli_real_escape_string($con, $items_ids[$i]);
                    
                    
                    if($quantity>0)
                    {
                        $ins=mysqli_query($con,"INSERT into po_inward values(DEFAULT,'$site_id','$inward_id','$po_id','$supplier_id','$items_id','$quantity','','','','1')");
                        if($ins)
                        { 
                                $ser=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
                                WHILE($rows=mysqli_fetch_array($ser)){
                                $req_quantity=$rows['quantity'];
                                }
                                
                                $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
                                WHILE($rows=mysqli_fetch_array($ser)){
                                $in_quantity=$rows['quantity'];
                                }
                                
                                $diff = $req_quantity-$in_quantity;
                                if($diff=="0") {  $update = mysqli_query($con,"UPDATE purchase_order_items SET status='2' where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'"); }
                        
                        
                                $querys=mysqli_query($con,"SELECT * FROM po_inward ORDER BY id ASC");
                                WHILE($rows=mysqli_fetch_array($querys)){
                                $ref_id=$rows['id'];
                                }
                                
                                $querys=mysqli_query($con,"SELECT * FROM purchase where id='$po_id'");
                                WHILE($rows=mysqli_fetch_array($querys)){
                                $product_type=$rows['product_type'];
                                }
                                if($product_type==2){
                                    $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$site_id','$items_id','$quantity','1','$ref_id','1')");
                                }
                        }
                    }
                    
                }
                
            
            
                $uploadDir = 'uploads/'; 
                if($_FILES['file_vehicle']['name'])
            	{
                	 $fileName1 = $_FILES['file_vehicle']['name'];
                	   $tmpName1 = $_FILES['file_vehicle']['tmp_name'];
                	   $fileSize1 = $_FILES['file_vehicle']['size'];
                	   $fileType1 = $_FILES['file_vehicle']['type'];
                        $fileName1="$inward_id"."$fileName1";
                  	$filePath1 = $uploadDir . $fileName1;
                	$result = move_uploaded_file($tmpName1, $filePath1);
                	if (!$result) {
                	echo "Error uploading file";
                	exit;
                	}
                	if(1==1)
                	{
                	$fileName1 = addslashes($fileName1);
                	$filePath1 = addslashes($filePath1);
                	}
                  $ins=mysqli_query($con,"INSERT into inward_uploads values(DEFAULT,'$inward_id','$filePath1','1')");
            	}
            	
            	if($_FILES['file_invoice']['name'])
            	{
                	 $fileName1 = $_FILES['file_invoice']['name'];
                	   $tmpName1 = $_FILES['file_invoice']['tmp_name'];
                	   $fileSize1 = $_FILES['file_invoice']['size'];
                	   $fileType1 = $_FILES['file_invoice']['type'];
                        $fileName1="$inward_id"."$fileName1";
                  	$filePath1 = $uploadDir . $fileName1;
                	$result = move_uploaded_file($tmpName1, $filePath1);
                	if (!$result) {
                	echo "Error uploading file";
                	exit;
                	}
                	if(1==1)
                	{
                	$fileName1 = addslashes($fileName1);
                	$filePath1 = addslashes($filePath1);
                	}
                  $ins=mysqli_query($con,"INSERT into inward_uploads values(DEFAULT,'$inward_id','$filePath1','1')");
            	}
            	
            	if($_FILES['file_dc']['name'])
            	{
                	    $fileName1 = $_FILES['file_dc']['name'];
                	    $tmpName1 = $_FILES['file_dc']['tmp_name'];
                	    $fileSize1 = $_FILES['file_dc']['size'];
                	    $fileType1 = $_FILES['file_dc']['type'];
                        $fileName1="$inward_id"."$fileName1";
                  	$filePath1 = $uploadDir . $fileName1;
                	$result = move_uploaded_file($tmpName1, $filePath1);
                	if (!$result) {
                	echo "Error uploading file";
                	exit;
                	}
                	if(1==1)
                	{
                	$fileName1 = addslashes($fileName1);
                	$filePath1 = addslashes($filePath1);
                	}
                  $ins=mysqli_query($con,"INSERT into inward_uploads values(DEFAULT,'$inward_id','$filePath1','1')");
            	}
        
        }
    
    header("Location:po_inward.php?inward_id={$inward_id}");
}


if(isset($_POST['add_expenses']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$expenses_id=$_POST['expenses_id']; $expenses_id=mysqli_real_escape_string($con,$expenses_id);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$gst_bill=$_POST['gst_bill']; $gst_bill=mysqli_real_escape_string($con,$gst_bill);
$gst_no=$_POST['gst_no']; $gst_no=mysqli_real_escape_string($con,$gst_no);


        $uploadDir = "expenses/";
       

            $tmpName = $_FILES['photos']['tmp_name'];
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $newName = time() . "_" . rand(1000,9999) . "." . $ext;

            move_uploaded_file($tmpName, $uploadDir . $newName);
            
            $filePath = $uploadDir . $newName;

$ins=mysqli_query($con,"INSERT into site_expenses values(DEFAULT,'$dated','$site_id','$expenses_id','$amount','$amount','$remarks','$gst_bill','$gst_no','$filePath','$login_id','$datetime','','','0','','','','0','')");
if($ins)
{ 
    
        $querys=mysqli_query($con,"SELECT * FROM site_expenses ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        
        // $ins=mysqli_query($con,"INSERT INTO site_ledger values(DEFAULT,'$site_id','$dated','-$amount','$remarks','2','$ref_id','0')");
        
        echo "success";
}
} 



if(isset($_POST['add_inward_images']))
{
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);

    $uploadDir = 'uploads/'; 
    if($_FILES['file']['name'])
	{
	 $fileName1 = $_FILES['file']['name'];
	   $tmpName1 = $_FILES['file']['tmp_name'];
	   $fileSize1 = $_FILES['file']['size'];
	   $fileType1 = $_FILES['file']['type'];
        $fileName1="$inward_id"."$file_name"."$fileName1";
  	$filePath1 = $uploadDir . $fileName1;
	$result = move_uploaded_file($tmpName1, $filePath1);
	if (!$result) {
	echo "Error uploading file";
	exit;
	}
	if(1==1)
	{
	$fileName1 = addslashes($fileName1);
	$filePath1 = addslashes($filePath1);
	}
	}
	else
	{
	$fileName1="nav-expand.png";
	$filePath1="images/nav-expand.png";
	}

$ins=mysqli_query($con,"INSERT into inward_uploads values(DEFAULT,'$inward_id','$filePath1','1')");
if($ins)
{ 
header("Location:po_inward.php?inward_id={$inward_id}");
}
}

if(isset($_POST['delete_inward_image_item']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$ins=mysqli_query($con,"DELETE from inward_uploads where id='$i_id'");
if($ins)
{ 
header("Location:po_inward.php?inward_id={$inward_id}");
}
}





if(isset($_POST['add_purchase_images']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);

    $uploadDir = 'uploads/'; 
    if($_FILES['file']['name'])
	{
	 $fileName1 = $_FILES['file']['name'];
	   $tmpName1 = $_FILES['file']['tmp_name'];
	   $fileSize1 = $_FILES['file']['size'];
	   $fileType1 = $_FILES['file']['type'];
        $fileName1="$p_id"."$file_name"."$fileName1";
  	$filePath1 = $uploadDir . $fileName1;
	$result = move_uploaded_file($tmpName1, $filePath1);
	if (!$result) {
	echo "Error uploading file";
	exit;
	}
	if(1==1)
	{
	$fileName1 = addslashes($fileName1);
	$filePath1 = addslashes($filePath1);
	}
	}
	else
	{
	$fileName1="nav-expand.png";
	$filePath1="images/nav-expand.png";
	}
	
$ins=mysqli_query($con,"INSERT into purchase_uploads values(DEFAULT,'$p_id','$filePath1','1')");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_POST['delete_image_item']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$ins=mysqli_query($con,"DELETE from purchase_uploads where id='$i_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_POST['delete_inward_item']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$ins=mysqli_query($con,"DELETE from po_inward where id='$i_id'");
if($ins)
{ 
    $insert=mysqli_query($con,"DELETE from site_stock where type=1 AND ref_id='$i_id'");
header("Location:po_inward.php?inward_id={$inward_id}");
}
}

if(isset($_POST['add_po_inward_item']))
{
$po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);

$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);


$ins=mysqli_query($con,"INSERT into po_inward values(DEFAULT,'$site_id','$inward_id','$po_id','$supplier_id','$items_id','$quantity','$amount','$remarks','','1')");
if($ins)
{ 
        $ser=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
        WHILE($rows=mysqli_fetch_array($ser)){
        $req_quantity=$rows['quantity'];
        }
        
        $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
        WHILE($rows=mysqli_fetch_array($ser)){
        $in_quantity=$rows['quantity'];
        }
        
        $diff = $req_quantity-$in_quantity;
        if($diff=="0") {  $update = mysqli_query($con,"UPDATE purchase_order_items SET status='2' where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'"); }

        $querys=mysqli_query($con,"SELECT * FROM po_inward ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$site_id','$items_id','$quantity','1','$ref_id','1')");
header("Location:po_inward.php?inward_id={$inward_id}");
}
}

if(isset($_POST['add_inward']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$timed=$_POST['timed']; $timed=mysqli_real_escape_string($con,$timed);
$po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
$supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);

$vehicle_no=$_POST['vehicle_no']; $vehicle_no=mysqli_real_escape_string($con,$vehicle_no);
$unit_received=$_POST['unit_received']; $unit_received=mysqli_real_escape_string($con,$unit_received);

$querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$site_id=$rows['site_id'];$supplier_id=$rows['supplier_id'];
}

$ins=mysqli_query($con,"INSERT into inward values(DEFAULT,'$po_id','$site_id','$dated','$timed','$supplier_id','$amount','$remarks','$notes','$vehicle_no','$unit_received','$emp_id','$datetime','1')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM inward ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $inward_id=$rows['id'];
        }
header("Location:po_inward.php?inward_id={$inward_id}");
}
} 


if(isset($_POST['add_purchase']))
{

    $dated         = mysqli_real_escape_string($con, $_POST['dated']);
    $site          = mysqli_real_escape_string($con, $_POST['site']);
    $priority          = mysqli_real_escape_string($con, $_POST['priority']);
    $notes         = mysqli_real_escape_string($con, $_POST['notes']);
    $required_date = mysqli_real_escape_string($con, $_POST['required_date']);
    $material = mysqli_real_escape_string($con, $_POST['material']);
    $product_type = mysqli_real_escape_string($con, $_POST['product_type']);

    // Generate PR number
    $p_no = 1;
    $q = mysqli_query($con, "SELECT p_no FROM purchase ORDER BY id DESC LIMIT 1");
    if ($r = mysqli_fetch_assoc($q)) {
        $p_no = $r['p_no'] + 1;
    }

    $purchase_no = display_network_code($site) . '/' . $fin_year_code . '/' . $p_no;
    
$ins=mysqli_query($con,"INSERT INTO purchase values(DEFAULT,'$dated','$p_no','$purchase_no','$required_date','$priority','$fin_year','$site','0','0','$notes','$material','1','','','$login_id','$datetime','','','','','','','','','','','','','','','','')");
if($ins)
{
    
    
    $querys=mysqli_query($con,"SELECT * FROM purchase ORDER BY id ASC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $id=$rows['id'];
    }
    
    if (!empty($_FILES['photos']['name'][0])) {

        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach ($_FILES['photos']['name'] as $key => $name) {

            $tmpName = $_FILES['photos']['tmp_name'][$key];
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $newName = time() . "_" . rand(1000,9999) . "." . $ext;

            move_uploaded_file($tmpName, $uploadDir . $newName);
            
            $filePath = $uploadDir . $newName;
            
            $ins=mysqli_query($con,"INSERT into purchase_uploads values(DEFAULT,'$id','$filePath','1')");

        }
    }
    
  
    echo "success";
}
}

if(isset($_POST['delete_purchase_item']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from purchase_items where id='$i_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_POST['add_purchase_items']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$schedule_id=$_POST['schedule_id']; $schedule_id=mysqli_real_escape_string($con,$schedule_id);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$specification=$_POST['specification'];
$ins=mysqli_query($con,"INSERT INTO purchase_items values(DEFAULT,'$p_id','$items_id','$schedule_id','$specification','','$quantity','$quantity','','','1','$emp_id','$datetime')");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_GET['select_date']))
{
$dated=$_GET['select_date'];
$type=$_GET['type'];
setcookie("selected_date", $dated);
setcookie("selected_type", $type);
header("Location:daily_entry_items.php");
}



if(isset($_POST['choose_category']))
{
$category_id=$_POST['category_id'];
if($category_id==0)
{
    setcookie("selected_category", "", time() - 3600);
}
else
{
    setcookie("selected_category", $category_id);
}
header("Location:daily_entry_items.php");
}

if(isset($_POST['add_transactions']))
{
$dated=$_POST['dated'];
setcookie("selected_date", $dated);
header("Location:daily_entry_items.php");
}


if(isset($_GET['logout']))
{
      setcookie("emp_name", "", time() - 3600);
      setcookie("emp_id", "", time() - 3600);
	  setcookie("emp_branch","", time() - 3600);
	  setcookie("emp_desig", "", time() - 3600);
	  setcookie("mobile_app_login", "", time() - 3600);
      header("Location:index.php"); 
}



?>