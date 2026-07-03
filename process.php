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



if(isset($_POST['add_ledger']))
{
$ledger_group=$_POST['ledger_group']; 
$branch=$_POST['branch'];
$ledger_name=$_POST['ledger_name']; $ledger_name=mysqli_real_escape_string($con,$ledger_name);
$lg=$_POST['lg'];
$tin_no=$_POST['tin_no'];   $tin_no=mysqli_real_escape_string($con,$tin_no);
$pan_no=$_POST['pan_no'];   $pan_no=mysqli_real_escape_string($con,$pan_no);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$credit=$_POST['credit'];$debit=$_POST['debit'];
$ins=mysqli_query($con,"INSERT INTO ledger values(DEFAULT,'$ledger_name','$lg','$ledger_group','$branch','$address','$tin_no','$pan_no','$credit','$debit',
'3','0','$fin_year','1')");
if($ins)
{ 
$sel=mysqli_query($con,"select * from ledger ORDER BY id DESC LIMIT 1");
WHILE($rows=mysqli_fetch_array($sel)){
$ledger_id=$rows['id'];
}
$insert=mysqli_query($con,"INSERT into ledger_accounts values(DEFAULT,'$emp_branch','$today','$ledger_id','Opening Balance','$credit','$debit','5','0','$datetime','$fin_year','1')");

header("Location:ledger.php");
}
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
    
if(isset($_POST['select_site_account']))
{
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
setcookie("account_select_site_account", $site_id);
header("Location:site_account_details.php");
} 

if(isset($_POST['view_site_account_details']))
{
$from_date=$_POST['from_date']; $from_date=mysqli_real_escape_string($con,$from_date);
$to_date=$_POST['to_date']; $to_date=mysqli_real_escape_string($con,$to_date);
setcookie("account_from_date", $from_date);
setcookie("account_to_date", $to_date);
header("Location:site_account_details.php");
} 


if(isset($_POST['add_site_account']))
{
$id=$_POST['id']; $id=mysqli_real_escape_string($con,$id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);

$from_account=$_POST['from_account']; $from_account=mysqli_real_escape_string($con,$from_account);
$payment_type=$_POST['payment_type']; $payment_type=mysqli_real_escape_string($con,$payment_type);
$to_account=$_POST['to_account']; $to_account=mysqli_real_escape_string($con,$to_account);

$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$ref_no=$_POST['ref_no']; $ref_no=mysqli_real_escape_string($con,$ref_no);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$update=mysqli_query($con,"INSERT into site_income VALUES(DEFAULT,'$dated','$site_id','$from_account','$payment_type','$to_account','$amount','$ref_no','$remarks','$login_id','$datetime')");

                $querasdyssd=mysqli_query($con,"SELECT * FROM site_income ORDER BY id DESC limit 1");
                WHILE($rows=mysqli_fetch_array($querasdyssd)){
                $ref_id=$rows['id'];
                }
                $ins=mysqli_query($con,"INSERT INTO site_ledger values(DEFAULT,'$site_id','$dated','$amount','$remarks','1','$ref_id','1')");
header("Location:site_account.php");
}   


if(isset($_POST['update_purchase_details']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$product_type=$_POST['product_type']; $product_type=mysqli_real_escape_string($con,$product_type);
$update=mysqli_query($con,"UPDATE purchase SET product_type='$product_type' where id='$p_id'");
header("Location:add_purchase.php?p_id={$p_id}");
}    
    
if(isset($_POST['save_quote_regenerate_po']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
header("Location:add_quote.php?p_id={$p_id}#nont");
}    
    
if(isset($_POST['add_item_master']))
{
$category=$_POST['category']; $category=mysqli_real_escape_string($con,$category);
$item_code=$_POST['item_code']; $item_code=mysqli_real_escape_string($con,$item_code);
$item_name=$_POST['item_name']; $item_name=mysqli_real_escape_string($con,$item_name);
$unit=$_POST['unit']; $unit=mysqli_real_escape_string($con,$unit);
$tax=$_POST['tax']; 
$ins=mysqli_query($con,"INSERT INTO item values(DEFAULT,'$category','$item_code','$item_name','$unit','$tax','','1')");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}#nont");
}
}
    
if(isset($_POST['add_other_charges_master']))
{
$other_charges_master=$_POST['other_charges_master']; $other_charges_master=mysqli_real_escape_string($con,$other_charges_master);
$required=$_POST['required']; $required=mysqli_real_escape_string($con,$required);
$ins=mysqli_query($con,"INSERT INTO other_charges_master values(DEFAULT,'$other_charges_master','$required')");
if($ins)
{ 
header("Location:other_charges_master.php");
}
}

if(isset($_POST['edit_other_charges_master']))
{
$other_charges_master=$_POST['other_charges_master']; $other_charges_master=mysqli_real_escape_string($con,$other_charges_master);
$required=$_POST['required']; $required=mysqli_real_escape_string($con,$required);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE other_charges_master set other_charges_master='$other_charges_master',required='$required' where id='$id'");
if($ins)
{ 
header("Location:other_charges_master.php");
}
}     

if(isset($_POST['edit_labour_bill']))
{
$id=$_POST['id'];   
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$value=$_POST['value']; $value=mysqli_real_escape_string($con,$value);
$gst=$_POST['gst']; $gst=mysqli_real_escape_string($con,$gst);
$gst_amount=$_POST['gst_amount']; $gst_amount=mysqli_real_escape_string($con,$gst_amount);
$total_value=$_POST['total_value']; $total_value=mysqli_real_escape_string($con,$total_value);
$less_p=$_POST['less_p']; $less_p=mysqli_real_escape_string($con,$less_p);
$less_amount=$_POST['less_amount']; $less_amount=mysqli_real_escape_string($con,$less_amount);
$less_tds=$_POST['less_tds']; $less_tds=mysqli_real_escape_string($con,$less_tds);
$less_tds_amount=$_POST['less_tds_amount']; $less_tds_amount=mysqli_real_escape_string($con,$less_tds_amount);
$less_advance=$_POST['less_advance']; $less_advance=mysqli_real_escape_string($con,$less_advance);
$fuel=$_POST['fuel']; $fuel=mysqli_real_escape_string($con,$fuel);
$fuel_rate=$_POST['fuel_rate']; $fuel_rate=mysqli_real_escape_string($con,$fuel_rate);
$fuel_amount=$_POST['fuel_amount']; $fuel_amount=mysqli_real_escape_string($con,$fuel_amount);
$less_recoveries=$_POST['less_recoveries']; $less_recoveries=mysqli_real_escape_string($con,$less_recoveries);
$net_amount=$_POST['net_amount']; $net_amount=mysqli_real_escape_string($con,$net_amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);

$ins=mysqli_query($con,"UPDATE labour_bills SET dated='$dated',value='$value',gst='$gst',gst_amount='$gst_amount',total_value='$total_value',less_p='$less_p',less_amount='$less_amount'
,less_tds='$less_tds',less_tds_amount='$less_tds_amount',less_advance='$less_advance',fuel='$fuel'
,fuel_rate='$fuel_rate',fuel_amount='$fuel_amount',less_recoveries='$less_recoveries',net_amount='$net_amount',remarks='$remarks' where id='$id'");
if($ins)
{ 
header("Location:labour_bills.php");
}
}
 
if(isset($_POST['delete_labourer_entry_master']))
{
$entry_id=$_POST['entry_id']; $entry_id=mysqli_real_escape_string($con,$entry_id);
$ins=mysqli_query($con,"DELETE from labourer_entry where id='$entry_id'");
if($ins)
{ 
    $ins=mysqli_query($con,"DELETE from labourer_entry_items where l_id=='$entry_id'");
    $ins=mysqli_query($con,"DELETE from labourer_entry_works where l_id='$entry_id'");
    $ins=mysqli_query($con,"DELETE from labourer_attendance where l_id='$entry_id'");
    $ins=mysqli_query($con,"DELETE FROM labourer_equipment where l_id='$entry_id'");
header("Location:labour_e.php");
}
}    

if(isset($_POST['update_labourer_payment_request']))
{

$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$id=$_POST['id']; $id=mysqli_real_escape_string($con,$id);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$approval=$_POST['approval']; $approval=mysqli_real_escape_string($con,$approval);
$approved_amount=$_POST['approved_amount']; $approved_amount=mysqli_real_escape_string($con,$approved_amount);
$ins=mysqli_query($con,"UPDATE labourer_payment_request SET approved_amount='$approved_amount',approval='$approval',approved_by='$login_id' where id='$id'");
if($ins)
{ 
    if($approval==1)
    {
        $der=mysqli_query($con,"SELECT * FROM ledger_lab where l_id='$l_id' AND type='2' AND ref_id='$id'");
        $count=mysqli_num_rows($der);
        if($count=="0")
        {
            $insert=mysqli_query($con,"INSERT into ledger_lab VALUES(DEFAULT,'$today','$l_id','0','$approved_amount','2','$id','$remarks','1','$login_id')");
        }
        else
        {
            $update=mysqli_query($con,"UPDATE ledger_lab SET debit='$approved_amount',remarks='$remarks' where type='2' AND ref_id='$id'");
        }
    }
    else
    {
        $delete=mysqli_query($con,"DELETE FROM ledger_lab where type='2' AND ref_id='$id'");
    }
    
header("Location:labourer_payment_request.php?l_id={$l_id}");
}
}  

    
if(isset($_POST['add_labourer_payment_request']))
{
$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$ins=mysqli_query($con,"INSERT into labourer_payment_request VALUES(DEFAULT,'$site_id','$today','$l_id','$amount','$amount','$remarks','$login_id','0','')");
if($ins)
{ 
header("Location:ledger_lab.php?l_id={$l_id}");
}
}     
    
if(isset($_POST['delete_stock_transfer']))
{
$id=$_POST['id']; $id=mysqli_real_escape_string($con,$id);
$ins=mysqli_query($con,"DELETE from stock_transfer where id='$id'");
if($ins)
{ 
    $ins=mysqli_query($con,"DELETE from site_stock where type='5' AND ref_id='$id'");
    header("Location:stock_transfer.php");
}
}     

if(isset($_POST['submit_labour_value']))
{
$from_date=$_POST['from_date']; $from_date=mysqli_real_escape_string($con,$from_date);
$to_date=$_POST['to_date']; $to_date=mysqli_real_escape_string($con,$to_date);
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);


setcookie("from_date", $from_date);
setcookie("to_date", $to_date);
setcookie("l_id", $l_id);
setcookie("submit_labour_value", "submit_labour_value");
header("Location:add_labour_bills.php");

}     
    
if(isset($_POST['add_stock_transfer_non']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$from_site=$_POST['from_site']; $from_site=mysqli_real_escape_string($con,$from_site);
$to_site=$_POST['to_site']; $to_site=mysqli_real_escape_string($con,$to_site);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$billable=$_POST['billable']; $billable=mysqli_real_escape_string($con,$billable);
$insert=mysqli_query($con,"INSERT into stock_transfer_non values(DEFAULT,'$dated','$from_site','$to_site','$billable','$items_id','$quantity','$remarks','1'
,'$login_id','$datetime')");
if($insert)
{ 
        $querys=mysqli_query($con,"SELECT * FROM stock_transfer_non ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock_non VALUES(DEFAULT,'$dated','$from_site','','$items_id','-$quantity','5','$ref_id','1')");
        $insert=mysqli_query($con,"INSERT into site_stock_non VALUES(DEFAULT,'$dated','$to_site','','$items_id','$quantity','5','$ref_id','1')");
header("Location:stock_transfer_non.php");
}
}
    
if(isset($_POST['add_stock_adjustments_non']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$item_id=$_POST['item_id']; $item_id=mysqli_real_escape_string($con,$item_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$ins=mysqli_query($con,"INSERT into stock_adjustments_non VALUES(DEFAULT,'$dated','$site_id','$item_id','$quantity','$remarks','1','$login_id')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM stock_adjustments_non ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock_non VALUES(DEFAULT,'$dated','$site_id','','$item_id','$quantity','4','$ref_id','1')");
header("Location:stock_adjustments_non.php");
}
}    

if(isset($_POST['approve_site_expenses']))
{
$id=$_POST['id'];    
$accounts_approval_status=$_POST['accounts_approval_status']; 
$ins=mysqli_query($con,"UPDATE site_expenses SET accounts_approval_status='$accounts_approval_status',approval_status='$accounts_approval_status',apporved_by='$login_id',approved_on='$datetime' where id='$id'");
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
header("Location:site_expenses.php");
}
}


if(isset($_POST['edit_site_expenses']))
{
$id=$_POST['id'];    
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);

$ins=mysqli_query($con,"UPDATE site_expenses SET dated='$dated',amount='$amount',remarks='$remarks' where id='$id'");
if($ins)
{ 
header("Location:site_expenses.php");
}
}

if(isset($_POST['add_site_expenses']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site=$_POST['site']; $site=mysqli_real_escape_string($con,$site);
$category=$_POST['category']; $category=mysqli_real_escape_string($con,$category);
$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);

$ins=mysqli_query($con,"INSERT INTO site_expenses values(DEFAULT,'$site','$dated','$category','$amount','$remarks','$login_id','$datetime','','','0','')");
if($ins)
{ 
    
        $querys=mysqli_query($con,"SELECT * FROM site_expenses ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        
        $ins=mysqli_query($con,"INSERT INTO site_ledger values(DEFAULT,'$site','$dated','-$amount','$remarks','2','$ref_id','0')");
      
        
header("Location:site_expenses.php");
}
}    
 
if(isset($_POST['add_expenses_master']))
{
$expenses_category=$_POST['expenses_category']; $expenses_category=mysqli_real_escape_string($con,$expenses_category);
$ins=mysqli_query($con,"INSERT INTO expenses_master values(DEFAULT,'$expenses_category')");
if($ins)
{ 
header("Location:expenses_master.php");
}
}

if(isset($_POST['edit_expenses_master']))
{
$expenses_category=$_POST['expenses_category']; $expenses_category=mysqli_real_escape_string($con,$expenses_category);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE expenses_master set expenses_category='$expenses_category' where id='$id'");
if($ins)
{ 
header("Location:expenses_master.php");
}
} 
 
if(isset($_POST['restore_purchase']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$rejection_notes=$_POST['rejection_notes'];
$insert=mysqli_query($con,"UPDATE purchase SET rejection_notes='$rejection_notes',rejected_by='$emp_id',status=1 where id='$p_id'");
if($insert)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
} 

if(isset($_POST['reject_purchase']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$rejection_notes=$_POST['rejection_notes'];
$insert=mysqli_query($con,"UPDATE purchase SET rejection_notes='$rejection_notes',rejected_by='$emp_id',status=2 where id='$p_id'");
if($insert)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}  
    
if(isset($_POST['add_fuel']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$equipment=$_POST['equipment'];
$unit=$_POST['unit'];
$quantity=$_POST['quantity'];
$rate=$_POST['rate'];
$amount = $rate*$quantity;
$insert=mysqli_query($con,"INSERT into labourer_equipment values(DEFAULT,'$l_id','$equipment','$quantity','$unit','$rate','$amount','2')");
if($insert)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
} 


if(isset($_POST['delete_equipment']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from labourer_equipment where id='$i_id'");
if($ins)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
} 
  
if(isset($_POST['add_equipment']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$equipment=$_POST['equipment'];
$unit=$_POST['unit'];
$quantity=$_POST['quantity'];
$rate=$_POST['rate'];
$amount = $rate*$quantity;
$insert=mysqli_query($con,"INSERT into labourer_equipment values(DEFAULT,'$l_id','$equipment','$quantity','$unit','$rate','$amount','1')");
if($insert)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
} 


if(isset($_POST['update_labour_entry']))
{
$l_id=$_POST['l_id'];
$equipment=$_POST['equipment']; 
$fuel=$_POST['fuel']; 
$others=$_POST['others']; 

$ins=mysqli_query($con,"UPDATE labourer_entry SET equipment='$equipment',fuel='$fuel',others='$others' where id='$l_id'");
if($ins)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
}

if(isset($_POST['delete_daily_entries']))
{
$id=$_POST['id']; $id=mysqli_real_escape_string($con,$id);
$ins=mysqli_query($con,"DELETE from daily_entries where id='$id'");
if($ins)
{
header("Location:daily_entries.php");
}
} 


if(isset($_POST['delete_ho_stock']))
{
$id=$_POST['id']; $id=mysqli_real_escape_string($con,$id);
$ins=mysqli_query($con,"DELETE from stock_adjustments where id='$id'");
if($ins)
{ 
    $insert=mysqli_query($con,"DELETE from site_stock where type=4 AND ref_id='$id'");
header("Location:ho_stock.php");
}
} 

if(isset($_POST['edit_inward']))
{
    $inward_id=$_POST['inward_id']; 
    $dated=$_POST['dated']; 
    $amount=$_POST['amount']; 
    $remarks=$_POST['remarks'];
    $notes=$_POST['notes']; 
$ins=mysqli_query($con,"UPDATE inward SET dated='$dated',amount='$amount',remarks='$remarks',notes='$notes' where id='$inward_id'");
if($ins)
{ 
header("Location:inward.php");
}
}


if(isset($_POST['edit_truck']))
{
    $id=$_POST['id']; 
    $branch=$_POST['branch']; 
    $vehicle_type=$_POST['vehicle_type']; 
$own=$_POST['own']; $truck_no=$_POST['truck_no']; 
$ins=mysqli_query($con,"UPDATE truck SET branch='$branch',vehicle_type='$vehicle_type',own='$own',truck_no='$truck_no' where id='$id'");
if($ins)
{ 
header("Location:trucks.php");
}
}

if(isset($_POST['add_vehicle_type']))
{
$vehicle_type=$_POST['vehicle_type']; $vehicle_type=mysqli_real_escape_string($con,$vehicle_type);
$ins=mysqli_query($con,"INSERT INTO vehicle_type values(DEFAULT,'$vehicle_type')");
if($ins)
{ 
header("Location:vehicle_type.php");
}
}

if(isset($_POST['edit_vehicle_type']))
{
$id=$_POST['id'];
$vehicle_type=$_POST['vehicle_type']; $vehicle_type=mysqli_real_escape_string($con,$vehicle_type);
$ins=mysqli_query($con,"UPDATE vehicle_type set vehicle_type='$vehicle_type' where id='$id'");
if($ins)
{ 
header("Location:vehicle_type.php");
}
}

if(isset($_POST['choose_items_id']))
{
$items_id=$_POST['items_id'];
$page_name=$_POST['page_name'];
setcookie("choose_items_id", $items_id);
header("Location:{$page_name}");
}

if(isset($_POST['add_daily_entries']))
{
$dated=$_POST['dated'];
$vehicle_id=$_POST['vehicle_id'];
$site_id=$_POST['site_id'];
$starting_km=$_POST['starting_km'];
$closing_km=$_POST['closing_km'];
$starting_hour=$_POST['starting_hour'];
$closing_hour=$_POST['closing_hour'];
$diesel_qty=$_POST['diesel_qty'];
$diesel_km=$_POST['diesel_km'];
$diesel_hour=$_POST['diesel_hour'];
$diesel_rate=$_POST['diesel_rate'];
$filling_station=$_POST['filling_station'];
$driver_id=$_POST['driver_id'];

$diesel_amount=$diesel_qty*$diesel_rate;
$running_km=$closing_km-$starting_km;
$running_hour=$closing_hour-$starting_hour;

$ins=mysqli_query($con,"INSERT INTO daily_entries values(DEFAULT,'$dated','$vehicle_id','$site_id','$starting_km','$closing_km','$running_km','$starting_hour','$closing_hour','$running_hour','$diesel_qty',
'$diesel_km','$diesel_hour','$diesel_rate','$diesel_amount','$filling_station','$driver_id','','1')");
if($ins)
{ 
header("Location:daily_entries.php");
}
}

if(isset($_POST['delete_outward_item_returnable']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$outward_id=$_POST['outward_id']; $outward_id=mysqli_real_escape_string($con,$outward_id);
$ins=mysqli_query($con,"DELETE from outward_items_returnable where id='$i_id'");
if($ins)
{ 
    $insert=mysqli_query($con,"DELETE from site_stock where type=6 AND ref_id='$i_id'");
header("Location:add_outward.php?outward_id={$outward_id}");
}
} 

if(isset($_POST['add_outward_item_returnable']))
{
$outward_id=$_POST['outward_id']; $outward_id=mysqli_real_escape_string($con,$outward_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$ins=mysqli_query($con,"INSERT into outward_items_returnable values(DEFAULT,'$outward_id','$l_id','$site_id','$dated','$items_id','$quantity','1')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM outward_items_returnable ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$site_id','$items_id','-$quantity','6','$ref_id','1')");
header("Location:add_outward.php?outward_id={$outward_id}");
}
}
        
    
if(isset($_POST['add_labour_bills']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$value=$_POST['value']; $value=mysqli_real_escape_string($con,$value);
$gst=$_POST['gst']; $gst=mysqli_real_escape_string($con,$gst);
$less_p=$_POST['less_p']; $less_p=mysqli_real_escape_string($con,$less_p);
$less_tds=$_POST['less_tds']; $less_tds=mysqli_real_escape_string($con,$less_tds);
$less_advance=$_POST['less_advance']; $less_advance=mysqli_real_escape_string($con,$less_advance);
$less_recoveries=$_POST['less_recoveries']; $less_recoveries=mysqli_real_escape_string($con,$less_recoveries);
$fuel=$_POST['fuel']; $fuel=mysqli_real_escape_string($con,$fuel);
$fuel_rate=$_POST['fuel_rate']; $fuel_rate=mysqli_real_escape_string($con,$fuel_rate);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$less_tds=$_POST['less_tds']; $less_tds=mysqli_real_escape_string($con,$less_tds);

$from_date=$_POST['from_date']; $from_date=mysqli_real_escape_string($con,$from_date);
$to_date=$_POST['to_date']; $to_date=mysqli_real_escape_string($con,$to_date);

$gst_amount=($value*$gst)/100;
$gst_amount=round($gst_amount,2);
$total_value=$gst_amount+$value;

$less_amount=($value*$less_p)/100;
$less_amount=round($less_amount,2);
$fuel_amount=$fuel*$fuel_rate;

$tds_amount  = ($value*$less_tds)/100;
$tds_amount=round($tds_amount,2);

$net_amount=$total_value-$less_amount-$fuel_amount-$tds_amount-$less_advance-$less_recoveries;

$insert=mysqli_query($con,"INSERT into labour_bills values(DEFAULT,'$l_id','$dated','$value','$gst','$gst_amount','$total_value','$less_p'
,'$less_amount','$less_tds','$tds_amount','$less_advance','$fuel','$fuel_rate','$fuel_amount','$less_recoveries','$net_amount','$remarks','1'
,'$login_id','$datetime')");
if($insert)
{ 
        $querys=mysqli_query($con,"SELECT * FROM labour_bills ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
    
    $insert=mysqli_query($con,"INSERT into ledger_lab VALUES(DEFAULT,'$dated','$l_id','$net_amount','0','1','$ref_id','Labour Bill','1','$login_id')");
    $update=mysqli_query($con,"UPDATE labourer_entry SET status='2' where dated BETWEEN '$from_date' AND '$to_date' AND labourer_id='$l_id' AND status=1");
header("Location:labour_bills.php");
}
}    

if(isset($_POST['add_stock_transfer']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$from_site=$_POST['from_site']; $from_site=mysqli_real_escape_string($con,$from_site);
$to_site=$_POST['to_site']; $to_site=mysqli_real_escape_string($con,$to_site);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);

$insert=mysqli_query($con,"INSERT into stock_transfer values(DEFAULT,'$dated','$from_site','$to_site','$items_id','$quantity','$remarks','1'
,'$login_id','$datetime')");
if($insert)
{ 
        $querys=mysqli_query($con,"SELECT * FROM stock_transfer ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$from_site','$items_id','-$quantity','5','$ref_id','1')");
        $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$to_site','$items_id','$quantity','5','$ref_id','1')");
header("Location:stock_transfer.php");
}
}

if(isset($_POST['delete_attendance']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from labourer_attendance where id='$i_id'");
if($ins)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
} 
  
if(isset($_POST['add_attendance']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$_POST['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$_POST['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$labour_type=$_POST['labour_type']; $labour_type=mysqli_real_escape_string($con,$labour_type);
$unit=$_POST['unit']; $unit=mysqli_real_escape_string($con,$unit);
$nos=$_POST['nos']; $nos=mysqli_real_escape_string($con,$nos);
$rate=$_POST['rate']; $rate=mysqli_real_escape_string($con,$rate);

    $total = $rate*$nos;
    
$insert=mysqli_query($con,"INSERT into labourer_attendance values(DEFAULT,'$l_id','$site_id','$site_schedule_id','$lab_id','$dated','$labour_type','$nos'
,'$unit','$rate','$total','1')");
if($insert)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
} 
    

if(isset($_POST['add_labour_type']))
{
$labour_type=$_POST['labour_type']; $labour_type=mysqli_real_escape_string($con,$labour_type);
$ins=mysqli_query($con,"INSERT INTO labour_type values(DEFAULT,'$labour_type')");
if($ins)
{ 
header("Location:labour_type.php");
}
}

if(isset($_POST['edit_labour_type']))
{
$id=$_POST['id']; $status=$_POST['status']; 
$labour_type=$_POST['labour_type']; $labour_type=mysqli_real_escape_string($con,$labour_type);
$ins=mysqli_query($con,"UPDATE labour_type set labour_type='$labour_type' where id='$id'");
if($ins)
{
header("Location:labour_type.php");
}
}



if(isset($_POST['add_truck']))
{
$branch=$_POST['branch']; $branch=mysqli_real_escape_string($con,$branch);
$vehicle_type=$_POST['vehicle_type']; $vehicle_type=mysqli_real_escape_string($con,$vehicle_type);
$own=$_POST['own']; $branch=mysqli_real_escape_string($con,$branch);
$product=$_POST['product']; $product=mysqli_real_escape_string($con,$product);
$company=$_POST['company']; $company=mysqli_real_escape_string($con,$company);
$truck_no=$_POST['truck_no'];$truck_no=mysqli_real_escape_string($con,$truck_no);
$type=$_POST['type']; $type=mysqli_real_escape_string($con,$type);
$model=$_POST['model'];$model=mysqli_real_escape_string($con,$model);
$axle=$_POST['axle'];$axle=mysqli_real_escape_string($con,$axle);
$make=$_POST['make'];$make=mysqli_real_escape_string($con,$make);
$type=$_POST['type'];$type=mysqli_real_escape_string($con,$type);
$chassis_no=$_POST['chassis_no'];$chassis_no=mysqli_real_escape_string($con,$chassis_no);
$engine_no=$_POST['engine_no'];$engine_no=mysqli_real_escape_string($con,$engine_no);
$unload_weight=$_POST['unload_weight'];$unload_weight=mysqli_real_escape_string($con,$unload_weight);
$gross_weight=$_POST['gross_weight'];$gross_weight=mysqli_real_escape_string($con,$gross_weight);
$registered_name=$_POST['registered_name'];$registered_name=mysqli_real_escape_string($con,$registered_name);
$registration_year=$_POST['registration_year'];$registration_year=mysqli_real_escape_string($con,$registration_year);
$registration_date=$_POST['registration_date'];$registration_date=mysqli_real_escape_string($con,$registration_date);
$invoice_no=$_POST['invoice_no'];$invoice_no=mysqli_real_escape_string($con,$invoice_no);
$taxable_amount=$_POST['taxable_amount'];$taxable_amount=mysqli_real_escape_string($con,$taxable_amount);
$cgst=$_POST['cgst'];$cgst=mysqli_real_escape_string($con,$cgst);
$sgst=$_POST['sgst'];$sgst=mysqli_real_escape_string($con,$sgst);
$igst=$_POST['igst'];$igst=mysqli_real_escape_string($con,$igst);
$tcs=$_POST['tcs'];$tcs=mysqli_real_escape_string($con,$tcs);
$total_invoice_amount=$_POST['total_invoice_amount'];$total_invoice_amount=mysqli_real_escape_string($con,$total_invoice_amount);
$purchase_date=$_POST['purchase_date'];$purchase_date=mysqli_real_escape_string($con,$purchase_date);
$fc_date=$_POST['fc_date'];$fc_date=mysqli_real_escape_string($con,$fc_date);
$insurance=$_POST['insurance'];$insurance=mysqli_real_escape_string($con,$insurance);
$insurance_company=$_POST['insurance_company'];$insurance_company=mysqli_real_escape_string($con,$insurance_company);
$insurance_amount=$_POST['insurance_amount'];$insurance_amount=mysqli_real_escape_string($con,$insurance_amount);
$one_yr_permit=$_POST['one_yr_permit'];$one_yr_permit=mysqli_real_escape_string($con,$one_yr_permit);
$five_yr_permit=$_POST['five_yr_permit'];$five_yr_permit=mysqli_real_escape_string($con,$five_yr_permit);
$q_tax=$_POST['q_tax'];$q_tax=mysqli_real_escape_string($con,$q_tax);
$q_tax_amount=$_POST['q_tax_amount'];$q_tax_amount=mysqli_real_escape_string($con,$q_tax_amount);
$cll=$_POST['cll'];$cll=mysqli_real_escape_string($con,$cll);
$pli=$_POST['pli'];$pli=mysqli_real_escape_string($con,$pli);
$half_yearly_tax=$_POST['half_yearly_tax'];$half_yearly_tax=mysqli_real_escape_string($con,$half_yearly_tax);
$yearly_tax=$_POST['yearly_tax'];$yearly_tax=mysqli_real_escape_string($con,$yearly_tax);
$hydro_test=$_POST['hydro_test'];$hydro_test=mysqli_real_escape_string($con,$hydro_test);
$explosive_test=$_POST['explosive_test'];$explosive_test=mysqli_real_escape_string($con,$explosive_test);
$purging_date=$_POST['purging_date'];$purging_date=mysqli_real_escape_string($con,$purging_date);
$driver1_salary=$_POST['driver1_salary'];$driver1_salary=mysqli_real_escape_string($con,$driver1_salary);
$driver2_salary=$_POST['driver2_salary'];$driver2_salary=mysqli_real_escape_string($con,$driver2_salary);
$cleaner_salary=$_POST['cleaner_salary'];$cleaner_salary=mysqli_real_escape_string($con,$cleaner_salary);
$km_incentive=$_POST['km_incentive'];$km_incentive=mysqli_real_escape_string($con,$km_incentive);
$salary_type=$_POST['salary_type'];$salary_type=mysqli_real_escape_string($con,$salary_type);
$fixed_km=$_POST['fixed_km'];$fixed_km=mysqli_real_escape_string($con,$fixed_km);
$avg_trips=$_POST['avg_trips'];$avg_trips=mysqli_real_escape_string($con,$avg_trips);
$avg_km=$_POST['avg_km'];$avg_km=mysqli_real_escape_string($con,$avg_km);

$r_state=$_POST['r_state'];$r_state=mysqli_real_escape_string($con,$r_state);

$account_holder_name=$_POST['account_holder_name'];$account_holder_name=mysqli_real_escape_string($con,$account_holder_name);
$account_no=$_POST['account_no'];$account_no=mysqli_real_escape_string($con,$account_no);
$account_name=$_POST['account_name'];$account_name=mysqli_real_escape_string($con,$account_name);
$pan_no=$_POST['pan_no'];$pan_no=mysqli_real_escape_string($con,$pan_no);

$fer="INSERT INTO truck values(DEFAULT,'$branch','$vehicle_type','$product','$company','$own','$truck_no','$registered_name','$body_type','$make','$axle','$model','$type','$registration_year','$registration_date','$invoice_no','$taxable_amount','$cgst','$sgst','$igst','$tcs','$total_invoice_amount','$purchase_date'
,'$chassis_no','$engine_no','$unload_weight','$gross_weight','$fc_date','$insurance','$insurance_company','$insurance_amount','$one_yr_permit','$five_yr_permit','$q_tax','$q_tax_amount','$cll','$pli','$half_yearly_tax'
,'$yearly_tax','$hydro_test','$explosive_test','$purging_date','$driver1_salary','$driver2_salary','$cleaner_salary','$km_incentive','$salary_type','$fixed_km','$avg_trips','$avg_km',
'$r_state','$account_holder_name','$account_no','$account_name','$pan_no','1')";
$ins=mysqli_query($con,$fer);
if($ins)
{ 
header("Location:trucks.php");
}
}

if(isset($_POST['add_filling_station']))
{
$filling_station=$_POST['filling_station']; $filling_station=mysqli_real_escape_string($con,$filling_station);
// $branch=$_POST['branch']; $branch=mysqli_real_escape_string($con,$branch);
$location=$_POST['location']; $location=mysqli_real_escape_string($con,$location);
$ins=mysqli_query($con,"INSERT INTO filling_station values(DEFAULT,'','$filling_station','$location','1')");
if($ins)
{ 
header("Location:filling_stations.php");
}
}

if(isset($_POST['edit_filling_station']))
{

$filling_station=$_POST['filling_station']; $filling_station=mysqli_real_escape_string($con,$filling_station);
// $branch=$_POST['branch']; $branch=mysqli_real_escape_string($con,$branch);
$id=$_POST['id']; $status=$_POST['status']; 
$location=$_POST['location']; $location=mysqli_real_escape_string($con,$location);
$ins=mysqli_query($con,"UPDATE filling_station set location='$location',status='$status',filling_station='$filling_station' where id='$id'");
if($ins)
{ 
header("Location:filling_stations.php");
}
}


// if(isset($_POST['add_credit_debit']))
// {
// $po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
// $ledger_id=$_POST['ledger_id']; $ledger_id=mysqli_real_escape_string($con,$ledger_id);
// $dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
// $credit=$_POST['credit']; $credit=mysqli_real_escape_string($con,$credit);
// $debit=$_POST['debit']; $debit=mysqli_real_escape_string($con,$debit);
// $remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
//  $update=mysqli_query($con,"INSERT INTO ledger values(DEFAULT,'$dated','$ledger_id','$credit','$debit','0','0','$po_id','','$remarks','1','$login_id')");
// if($update)
// { 
// header("Location:po_payments_report.php?ledger_id={$ledger_id}&po_id={$po_id}");
// }
// }

if(isset($_POST['choose_l_id_report']))
{
$l_id=$_POST['l_id'];
setcookie("choose_l_id", $l_id);
header("Location:labour_returnable_report.php");
}

if(isset($_POST['choose_l_id']))
{
$l_id=$_POST['l_id'];
$page_name=$_POST['page_name'];
setcookie("choose_l_id", $l_id);
header("Location:{$page_name}");
}

if(isset($_POST['choose_po_id']))
{
$po_id=$_POST['po_id'];
$page_name=$_POST['page_name'];
setcookie("choose_po_id", $po_id);
header("Location:{$page_name}");
}

if(isset($_POST['choose_purchase_id']))
{
$p_id=$_POST['p_id'];
$page_name=$_POST['page_name'];
setcookie("choose_p_id", $p_id);
header("Location:{$page_name}");
}


if(isset($_POST['add_stock_adjustments2']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$item_id=$_POST['item_id']; $item_id=mysqli_real_escape_string($con,$item_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$ins=mysqli_query($con,"INSERT into stock_adjustments VALUES(DEFAULT,'$dated','$site_id','$item_id','$quantity','$remarks','1','$login_id')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM stock_adjustments ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$site_id','$item_id','$quantity','4','$ref_id','1')");
header("Location:ho_stock.php");
}
}



if(isset($_POST['add_stock_adjustments']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$item_id=$_POST['item_id']; $item_id=mysqli_real_escape_string($con,$item_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$ins=mysqli_query($con,"INSERT into stock_adjustments VALUES(DEFAULT,'$dated','$site_id','$item_id','$quantity','$remarks','1','$login_id')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM stock_adjustments ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$site_id','$item_id','$quantity','4','$ref_id','1')");
header("Location:stock_adjustments.php");
}
}


if(isset($_POST['delete_inward_item_excess_non']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$ins=mysqli_query($con,"DELETE from po_inward_excess_non where id='$i_id'");
if($ins)
{ 
    $insert=mysqli_query($con,"DELETE from site_stock_non where type=3 AND ref_id='$i_id'");
header("Location:po_inward_excess.php?inward_id={$inward_id}");
}
}


if(isset($_POST['delete_inward_item_excess']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$ins=mysqli_query($con,"DELETE from po_inward_excess where id='$i_id'");
if($ins)
{ 
    $insert=mysqli_query($con,"DELETE from site_stock where type=3 AND ref_id='$i_id'");
header("Location:po_inward_excess.php?inward_id={$inward_id}");
}
}

if(isset($_POST['add_po_inward_item_non_excess']))
{
$po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$po_items_id=$_POST['po_items_id']; $po_items_id=mysqli_real_escape_string($con,$po_items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);

$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);

	                                            $query=mysqli_query($con,"SELECT * FROM purchase_order_items_non where id='$po_items_id'");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$items_id=$rows['items_id'];
                								}
$ins=mysqli_query($con,"INSERT into po_inward_excess_non values(DEFAULT,'$site_id','$inward_id','$po_id','$supplier_id','$po_items_id','$items_id','$quantity','$amount','$remarks','','1')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM po_inward_excess_non ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        if($quantity>0)
        {
            $insert=mysqli_query($con,"INSERT into site_stock_non VALUES(DEFAULT,'$dated','$site_id','$po_items_id','$items_id','$quantity','3','$ref_id','1')");
        }
header("Location:po_inward_excess.php?inward_id={$inward_id}");
}
}   

if(isset($_POST['add_po_inward_item_excess']))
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

$ins=mysqli_query($con,"INSERT into po_inward_excess values(DEFAULT,'$site_id','$inward_id','$po_id','$supplier_id','$items_id','$quantity','$amount','$remarks','','1')");
if($ins)
{
        $querys=mysqli_query($con,"SELECT * FROM po_inward_excess ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        if($quantity>0)
        {
            $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$site_id','$items_id','$quantity','3','$ref_id','1')");
        }
header("Location:po_inward_excess.php?inward_id={$inward_id}");
}
}


if(isset($_POST['delete_inward_item_non']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$ins=mysqli_query($con,"DELETE from po_inward_non where id='$i_id'");
if($ins)
{ 
    $insert=mysqli_query($con,"DELETE from site_stock_non where type=1 AND ref_id='$i_id'");
header("Location:po_inward.php?inward_id={$inward_id}");
}
}

if(isset($_POST['add_po_inward_item_non']))
{
$po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
$inward_id=$_POST['inward_id']; $inward_id=mysqli_real_escape_string($con,$inward_id);
$po_items_id=$_POST['po_items_id']; $po_items_id=mysqli_real_escape_string($con,$po_items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);

$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);

	                                            $query=mysqli_query($con,"SELECT * FROM purchase_order_items_non where id='$po_items_id'");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$items_id=$rows['items_id'];
                								}
$ins=mysqli_query($con,"INSERT into po_inward_non values(DEFAULT,'$site_id','$inward_id','$po_id','$supplier_id','$po_items_id','$items_id','$quantity','$amount','$remarks','','1')");
if($ins)
{ 
        $ser=mysqli_query($con,"SELECT * FROM purchase_order_items_non where po_id='$po_id' AND id='$po_items_id' AND supplier_id='$supplier_id'");
        WHILE($rows=mysqli_fetch_array($ser)){
        $req_quantity=$rows['quantity'];
        }
        
        $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward_non where po_id='$po_id' AND po_items_id='$po_items_id' AND supplier_id='$supplier_id'");
        WHILE($rows=mysqli_fetch_array($ser)){
        $in_quantity=$rows['quantity'];
        }
        
        $diff = $req_quantity-$in_quantity;
        if($diff=="0") {  $update = mysqli_query($con,"UPDATE purchase_order_items_non SET status='2' where po_id='$po_id' AND id='$po_items_id' AND supplier_id='$supplier_id'"); }

        $querys=mysqli_query($con,"SELECT * FROM po_inward_non ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock_non VALUES(DEFAULT,'$dated','$site_id','$po_items_id','$items_id','$quantity','1','$ref_id','1')");
header("Location:po_inward.php?inward_id={$inward_id}");
}
}    

if(isset($_POST['edit_non_tendered_items']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$type=$_POST['type']; $type=mysqli_real_escape_string($con,$type);
$ins=mysqli_query($con,"UPDATE purchase_items_non SET type='$type' where id='$i_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}#nont");
}
}


if(isset($_POST['delete_labourer_entry_works']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from labourer_entry_works where id='$i_id'");
if($ins)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
}

if(isset($_POST['add_work']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$_POST['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$_POST['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$work_id=$_POST['work_id']; $work_id=mysqli_real_escape_string($con,$work_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$nature_of_work=$_POST['nature_of_work']; $nature_of_work=mysqli_real_escape_string($con,$nature_of_work);
                                                        $querys=mysqli_query($con,"SELECT * FROM labourer_charges where id='$work_id' AND l_id='$labourer_id' ORDER BY id DESC limit 1");
                                                        WHILE($rows=mysqli_fetch_array($querys)){
                                                        $lab_id=$rows['l_id'];
                                                        $wm_id=$rows['wm_id'];
                                                        $amount=$rows['amount'];
                                                        }
    $total = $quantity*$amount;
    
$insert=mysqli_query($con,"INSERT into labourer_entry_works values(DEFAULT,'$l_id','$site_id','$site_schedule_id','$lab_id','$dated','$wm_id','$quantity','$nature_of_work'
,'$amount','$total','1')");
if($insert)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
} 


if(isset($_POST['delete_labourer_entry']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from labourer_entry_items where id='$i_id'");
if($ins)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
}

if(isset($_POST['add_labour_entry_items']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$_POST['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$_POST['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$specification=$_POST['specification']; $specification=mysqli_real_escape_string($con,$specification);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);

$work_id=$_POST['work_id']; $work_id=mysqli_real_escape_string($con,$work_id);


        $querys=mysqli_query($con,"SELECT * FROM labourer_charges where id='$work_id'");
        WHILE($rows=mysqli_fetch_array($querys)){
        $amount=$rows['amount'];$wm_id=$rows['wm_id'];
        }
    $total = $quantity*$amount;
    
$insert=mysqli_query($con,"INSERT into labourer_entry_items values(DEFAULT,'$l_id','$site_id','$site_schedule_id','$labourer_id','$items_id','$quantity','$specification',
'$wm_id','$amount','$total','1')");
if($insert)
{ 
header("Location:labour_entry.php?l_id={$l_id}");
}
} 

if(isset($_POST['add_labourer_entry']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$_POST['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$_POST['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$insert=mysqli_query($con,"INSERT into labourer_entry values(DEFAULT,'$dated','$site_id','$site_schedule_id','$labourer_id','','','','','$notes','$login_id','$datetime','1')");
if($insert)
{ 
        $querys=mysqli_query($con,"SELECT * FROM labourer_entry ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        
header("Location:labour_entry.php?l_id={$ref_id}");
}
} 


if(isset($_POST['choose_labourer']))
{
$choosen_labourer_id=$_POST['labourer_id'];
setcookie("choosen_labourer_id", $choosen_labourer_id);
header("Location:labour_entry.php");
}   

if(isset($_POST['choose_schedule_id']))
{
$schedule_id=$_POST['schedule_id'];
$site_id=$_POST['site_id'];
$p_id=$_POST['p_id'];
setcookie("choosen_schedule_id", $schedule_id);
header("Location:add_purchase.php?p_id={$p_id}");
}     
   
if(isset($_POST['delete_outward_item']))
{
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$outward_id=$_POST['outward_id']; $outward_id=mysqli_real_escape_string($con,$outward_id);
$ins=mysqli_query($con,"DELETE from outward_items where id='$i_id'");
if($ins)
{ 
    $insert=mysqli_query($con,"DELETE from site_stock where type=2 AND ref_id='$i_id'");
header("Location:add_outward.php?outward_id={$outward_id}");
}
} 

if(isset($_POST['add_outward_item']))
{
$outward_id=$_POST['outward_id']; $outward_id=mysqli_real_escape_string($con,$outward_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$ins=mysqli_query($con,"INSERT into outward_items values(DEFAULT,'$outward_id','$l_id','$site_id','$dated','$items_id','$quantity','1')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM outward_items ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $ref_id=$rows['id'];
        }
        $insert=mysqli_query($con,"INSERT into site_stock VALUES(DEFAULT,'$dated','$site_id','$items_id','-$quantity','2','$ref_id','1')");
header("Location:add_outward.php?outward_id={$outward_id}");
}
}
    
    
if(isset($_POST['add_outward']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$labourer=$_POST['labourer']; $labourer=mysqli_real_escape_string($con,$labourer);
    $ins=mysqli_query($con,"INSERT into outward values(DEFAULT,'$dated','$site_id','$labourer','$notes','$emp_id','$datetime','1')");
    if($ins)
    { 
            $querys=mysqli_query($con,"SELECT * FROM outward ORDER BY id ASC");
            WHILE($rows=mysqli_fetch_array($querys)){
            $outward_id=$rows['id'];
            }
    header("Location:add_outward.php?outward_id={$outward_id}");
    }
}

if(isset($_POST['choose_suppplier']))
{
$site_id=$_POST['site_id'];
$page_name=$_POST['page_name'];
setcookie("choose_site_id_closing_stock", $site_id);
header("Location:{$page_name}");
}

if(isset($_POST['choose_site_id_closing_stock']))
{
$site_id=$_POST['site_id'];$type=$_POST['type'];
$page_name=$_POST['page_name'];
setcookie("choose_type", $type);
setcookie("choose_site_id_closing_stock", $site_id);
header("Location:{$page_name}");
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
$po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
$supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$site_id=$rows['site_id'];
}

$ins=mysqli_query($con,"INSERT into inward values(DEFAULT,'$po_id','$site_id','$dated','$supplier_id','$amount','$remarks','$notes','$emp_id','$datetime','1')");
if($ins)
{ 
        $querys=mysqli_query($con,"SELECT * FROM inward ORDER BY id ASC");
        WHILE($rows=mysqli_fetch_array($querys)){
        $inward_id=$rows['id'];
        }
header("Location:po_inward.php?inward_id={$inward_id}");
}
} 

// if(isset($_POST['add_po_payments']))
// {
// $po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
// $supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
// $dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
// $amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
// $reference_no=$_POST['reference_no']; $reference_no=mysqli_real_escape_string($con,$reference_no);
// $payment_mode=$_POST['payment_mode']; $payment_mode=mysqli_real_escape_string($con,$payment_mode);
// $ins=mysqli_query($con,"INSERT into po_payments values(DEFAULT,'$po_id','$supplier_id','$dated','$amount','$reference_no','$payment_mode','1')");
// if($ins)
// { 
//         $querys=mysqli_query($con,"SELECT * FROM po_payments ORDER BY id ASC");
//         WHILE($rows=mysqli_fetch_array($querys)){
//         $ref_id=$rows['id'];
//         }
//         $update=mysqli_query($con,"INSERT INTO ledger values(DEFAULT,'$dated','$supplier_id','0','$amount','2','$ref_id','$po_id','','$reference_no','1','$login_id')");
// header("Location:po_payments.php?inward_id={$po_id}");
// }
// }    

if(isset($_POST['update_purchase_order_info']))
{
$po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
$quote_ref_no=$_POST['quote_ref_no']; $quote_ref_no=mysqli_real_escape_string($con,$quote_ref_no);
$payment_terms=$_POST['payment_terms']; $payment_terms=mysqli_real_escape_string($con,$payment_terms);
$delivery_date=$_POST['delivery_date']; $delivery_date=mysqli_real_escape_string($con,$delivery_date);
$due_date=$_POST['due_date']; $due_date=mysqli_real_escape_string($con,$due_date);
$ins=mysqli_query($con,"UPDATE purchase_order SET due_date='$due_date',quote_ref_no='$quote_ref_no',payment_terms='$payment_terms',delivery_date='$delivery_date' where id='$po_id'");
if($ins)
{ 
header("Location:purchase_order.php");
}
} 

if(isset($_POST['approve_md_approval_po']))
{
$po_id=$_POST['po_id']; $po_id=mysqli_real_escape_string($con,$po_id);
$md_approval=$_POST['md_approval']; $md_approval=mysqli_real_escape_string($con,$md_approval);
$md_approval_notes=$_POST['md_approval_notes']; $md_approval_notes=mysqli_real_escape_string($con,$md_approval_notes);
if($md_approval=="0"){ $dt=$datetime; }else {   $dt=$datetime; }
$ins=mysqli_query($con,"UPDATE purchase_order SET md_approval_notes='$md_approval_notes',md_approval='$md_approval',md_approved_by='$emp_id',md_approved_on='$dt' where id='$po_id'");
if($ins)
{ 
    $update=mysqli_query($con,"UPDATE purchase SET status='6' where id='$p_id'");
    
header("Location:purchase_order.php");
}
}    
  
 
if(isset($_POST['save_quote_regenerate_po']))
{
$dated=$today;
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$p_notes="";

    $querys=mysqli_query($con,"SELECT * FROM purchase where id='$p_id' ORDER BY id DESC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $site=$rows['site'];
    $purchase_no=$rows['purchase_no']; 
    }
    
$purchase_order_created = false;
$countq="0";
$select=mysqli_query($con,"SELECT * FROM quotation_items where p_id='$p_id' AND selected='1' AND total='0'");
$count=mysqli_num_rows($select);
$select2=mysqli_query($con,"SELECT * FROM quotation_items_non where p_id='$p_id' AND selected='1' AND total='0'");
$count2=mysqli_num_rows($select2);

$countq=$countq+$count+$count2;
if($countq=="0")
{
        
        $delete = mysqli_query($con,"DELETE from purchase_order_items where p_id='$p_id'");
        
        $dersd=mysqli_query($con,"SELECT DISTINCT quote_id,supplier_id FROM quotation_items where p_id='$p_id' AND selected='1'");
        WHILE($rows=mysqli_fetch_array($dersd)){
        $quote_id=$rows['quote_id'];
        
            
        
            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where id='$quote_id' ORDER BY id ASC");
            WHILE($rows=mysqli_fetch_array($querys)){
            $pq_id=$rows['id'];
            $site_id=$rows['site_id']; 
            $supplier_id=$rows['supplier_id']; 
            $notes=$rows['notes']; 
            $freight=$rows['freight'];
            $quote_ref_no=$rows['quote_ref_no'];$expected_delivery=$rows['expected_delivery'];
            $loading=$rows['loading']; 
            }
            
            
            $queryssd=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND supplier_id='$supplier_id' AND pq_id='$pq_id' ORDER BY id DESC limit 1");
            $counrt=mysqli_num_rows($queryssd);
            if($counrt=="0")
            {
                $p_no="0";
                $querys=mysqli_query($con,"SELECT * FROM purchase_order ORDER BY id DESC limit 1");
                WHILE($rows=mysqli_fetch_array($querys)){
                $p_no=$rows['p_no'];
                }
                $p_no=$p_no+1;
                $po_no = display_network_code($site).'/'.$fin_year_code.'/PO-'.$p_no;
                
                $insert=mysqli_query($con,"INSERT INTO purchase_order values(DEFAULT,'$dated','$po_no','$p_no','$p_id','$purchase_no','$p_notes','$site_id','$pq_id','$supplier_id','$notes','$freight','$loading','1',
                '','$expected_delivery','','$quote_ref_no','$emp_id','$datetime','','','','')");
                $querys=mysqli_query($con,"SELECT * FROM purchase_order ORDER BY id ASC");
                WHILE($rows=mysqli_fetch_array($querys)){
                $po_id=$rows['id'];
                }
            }
            else
            {
                $querasdyssd=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND supplier_id='$supplier_id' AND pq_id='$pq_id' ORDER BY id DESC limit 1");
                WHILE($rows=mysqli_fetch_array($querasdyssd)){
                $po_id=$rows['id'];
                }
            }
            
            $update=mysqli_query($con,"UPDATE purchase SET status='5' where id='$p_id'");
            
            
            $querys=mysqli_query($con,"SELECT * FROM quotation_items where quote_id='$pq_id' AND supplier_id='$supplier_id' AND selected='1'  ORDER BY id ASC");
            WHILE($rows=mysqli_fetch_array($querys)){
            $p_id=$rows['p_id'];
            $p_items_id=$rows['p_items_id']; 
            $site_id=$rows['site_id'];
            $schedule_id=$rows['schedule_id'];
            $items_id=$rows['items_id'];
            $quantity=$rows['quantity'];
            $quote_id=$rows['quote_id'];
            $supplier_id=$rows['supplier_id'];
            $rate=$rows['rate'];
            $sub_total=$rows['sub_total'];
            $tax_included=$rows['tax_included'];
            $tax_rate=$rows['tax_rate'];
            $tax_total=$rows['tax_total'];
            $total=$rows['total'];  
            
                $insert=mysqli_query($con,"INSERT into purchase_order_items values(DEFAULT,'$po_id','$p_id','$p_items_id','$site_id','$schedule_id','$items_id','$quantity',
                '$quote_id','$supplier_id','$rate','$sub_total','$tax_included','$tax_rate','$tax_total','$total','1')");
            }
            
             $purchase_order_created=true;
        }
        
        
        header("Location:purchase_order.php");
}
else
{
    echo "<script type='text/javascript'>\n"; 
    echo "alert('Few Items Rates Not Updated.Please Check the Quote');\n"; 
    echo 'window.location.href = "purchase_order.php";';
    echo "</script>"; 
}

} 

if(isset($_POST['add_purchase_order']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$p_notes=$_POST['p_notes']; $p_notes=mysqli_real_escape_string($con,$p_notes);

    $querys=mysqli_query($con,"SELECT * FROM purchase where id='$p_id' ORDER BY id DESC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $site=$rows['site'];
    $purchase_no=$rows['purchase_no']; 
    }
    
$purchase_order_created = false;
$countq="0";
$select=mysqli_query($con,"SELECT * FROM quotation_items where p_id='$p_id' AND selected='1' AND total='0'");
$count=mysqli_num_rows($select);
$select2=mysqli_query($con,"SELECT * FROM quotation_items_non where p_id='$p_id' AND selected='1' AND total='0'");
$count2=mysqli_num_rows($select2);

$countq=$countq+$count+$count2;
if($countq=="0")
{
        
        $delete = mysqli_query($con,"DELETE from purchase_order_items where p_id='$p_id'");
        
        $dersd=mysqli_query($con,"SELECT DISTINCT quote_id,supplier_id FROM quotation_items where p_id='$p_id' AND selected='1'");
        WHILE($rows=mysqli_fetch_array($dersd)){
        $quote_id=$rows['quote_id'];
        
            
        
            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where id='$quote_id' ORDER BY id ASC");
            WHILE($rows=mysqli_fetch_array($querys)){
            $pq_id=$rows['id'];
            $site_id=$rows['site_id']; 
            $supplier_id=$rows['supplier_id']; 
            $notes=$rows['notes']; 
            $freight=$rows['freight'];
            $quote_ref_no=$rows['quote_ref_no'];
            $loading=$rows['loading']; $expected_delivery=$rows['expected_delivery'];
            }
            
            
            $queryssd=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND supplier_id='$supplier_id' AND pq_id='$pq_id' ORDER BY id DESC limit 1");
            $counrt=mysqli_num_rows($queryssd);
            if($counrt=="0")
            {
                $p_no="0";
                $querys=mysqli_query($con,"SELECT * FROM purchase_order ORDER BY id DESC limit 1");
                WHILE($rows=mysqli_fetch_array($querys)){
                $p_no=$rows['p_no'];
                }
                $p_no=$p_no+1;
                $po_no = display_network_code($site).'/'.$fin_year_code.'/PO-'.$p_no;
                
                $insert=mysqli_query($con,"INSERT INTO purchase_order values(DEFAULT,'$dated','$po_no','$p_no','$p_id','$purchase_no','$p_notes','$site_id','$pq_id','$supplier_id','$notes','$freight','$loading','1',
                '','$expected_delivery','','$quote_ref_no','$emp_id','$datetime','','','','')");
                $querys=mysqli_query($con,"SELECT * FROM purchase_order ORDER BY id ASC");
                WHILE($rows=mysqli_fetch_array($querys)){
                $po_id=$rows['id'];
                }
            }
            else
            {
                $querasdyssd=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND supplier_id='$supplier_id' AND pq_id='$pq_id' ORDER BY id DESC limit 1");
                WHILE($rows=mysqli_fetch_array($querasdyssd)){
                $po_id=$rows['id'];
                }
            }
            
            $update=mysqli_query($con,"UPDATE purchase SET status='5' where id='$p_id'");
            
            
            $querys=mysqli_query($con,"SELECT * FROM quotation_items where quote_id='$pq_id' AND supplier_id='$supplier_id' AND selected='1'  ORDER BY id ASC");
            WHILE($rows=mysqli_fetch_array($querys)){
            $p_id=$rows['p_id'];
            $p_items_id=$rows['p_items_id']; 
            $site_id=$rows['site_id'];
            $schedule_id=$rows['schedule_id'];
            $items_id=$rows['items_id'];
            $quantity=$rows['quantity'];
            $quote_id=$rows['quote_id'];
            $supplier_id=$rows['supplier_id'];
            $rate=$rows['rate'];
            $sub_total=$rows['sub_total'];
            $tax_included=$rows['tax_included'];
            $tax_rate=$rows['tax_rate'];
            $tax_total=$rows['tax_total'];
            $total=$rows['total'];  
            
                $insert=mysqli_query($con,"INSERT into purchase_order_items values(DEFAULT,'$po_id','$p_id','$p_items_id','$site_id','$schedule_id','$items_id','$quantity',
                '$quote_id','$supplier_id','$rate','$sub_total','$tax_included','$tax_rate','$tax_total','$total','1')");
            }
            
             $purchase_order_created=true;
        }
        
        
        header("Location:purchase_order.php");
}
else
{
    echo "<script type='text/javascript'>\n"; 
    echo "alert('Few Items Rates Not Updated.Please Check the Quote');\n"; 
    echo 'window.location.href = "purchase_order.php";';
    echo "</script>"; 
}

}


if(isset($_POST['delete_purchase']))
{
$purchase_id=$_POST['purchase_id']; $purchase_id=mysqli_real_escape_string($con,$purchase_id);
$ins=mysqli_query($con,"DELETE from purchase where id='$purchase_id'");
if($ins)
{ 
header("Location:purchase.php");
}
}



if(isset($_POST['delete_purchase_item_non']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from purchase_items_non where id='$i_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}#nont");
}
}

if(isset($_POST['add_purchase_items_non']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$unit=$_POST['unit'];
$type=$_POST['type'];
$ins=mysqli_query($con,"INSERT INTO purchase_items_non values(DEFAULT,'$p_id','$items_id','$type','','$quantity','$quantity','$unit','1','$emp_id','$datetime')");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}#nont");
}
}    
    
if(isset($_POST['change_quote_rate']))
{
  
$p_id=$_POST['p_id']; 
$site_id=$_POST['site_id'];
$p_items_id=$_POST['p_items_id'];
$schedule_id=$_POST['schedule_id'];
$items_id=$_POST['items_id'];
$quantity=$_POST['quantity'];
$quote_id=$_POST['quote_id'];
$supplier_id=$_POST['supplier_id'];
$rate=$_POST['rate'];
$tax_included=$_POST['tax_included'];

if($_POST['tax_included']){ $tax_included="1"; }else { $tax_included="0"; }

$sub_total = $rate*$quantity;

$querys=mysqli_query($con,"SELECT * FROM item where id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$tax=$rows['tax'];
}
$tax_rate=$tax;
$tax_total="0";
if($tax_included=="1")
{
    $tax_total = round($sub_total*$tax/100,2);
}

$total = $sub_total+$tax_total;


$fert="SELECT * from quotation_items where p_items_id='$p_items_id' AND p_id='$p_id' AND site_id='$site_id' AND schedule_id='$schedule_id' AND items_id='$items_id'
AND quantity='$quantity' AND quote_id='$quote_id' AND supplier_id='$supplier_id'";
$der=mysqli_query($con,$fert);
$count=mysqli_num_rows($der);
if($count=="0")
{
    $der=mysqli_query($con,"INSERT into quotation_items values(DEFAULT,'$p_id','$p_items_id','$site_id','$schedule_id','$items_id','$quantity','$quote_id','$supplier_id',
    '$rate','$sub_total','$tax_included','$tax_rate','$tax_total','$total','1','','1')");
}
else
{
    $der=mysqli_query($con,"UPDATE quotation_items SET total='$total',tax_total='$tax_total',tax_rate='$tax_rate',tax_included='$tax_included',sub_total='$sub_total',rate='$rate' where p_id='$p_id' AND site_id='$site_id' AND schedule_id='$schedule_id' AND items_id='$items_id'
AND quantity='$quantity' AND quote_id='$quote_id' AND supplier_id='$supplier_id'");
}
if($der)
{ 
header("Location:add_quote.php?p_id={$p_id}");
}
}      
    
if(isset($_POST['delete_quote_supplier']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from purchase_quotations where id='$i_id'");
if($ins)
{ 
header("Location:add_quote.php?p_id={$p_id}");
}
} 


if(isset($_POST['edit_quote_supplier']))
{
$entry_id=$_POST['entry_id'];
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$expected_delivery=$_POST['expected_delivery'];
$file_name=$_POST['file_name'];
$terms=$_POST['terms'];
$quote_ref_no=$_POST['quote_ref_no'];

$ins=mysqli_query($con,"UPDATE purchase_quotations SET supplier_id='$supplier_id',expected_delivery='$expected_delivery',notes='$notes',terms='$terms',quote_ref_no='$quote_ref_no' where id='$entry_id'");
if($ins)
{ 
    $quersdys=mysqli_query($con,"DELETE FROM purchase_quotations_other_charges where p_id='$p_id' AND purchase_quotations_id='$entry_id' ORDER BY id ASC");

    $purchase_quotations_id=$entry_id;

    
    if(isset($_POST['charges'])){
    foreach($_POST['charges'] as $id => $value){
        $ins=mysqli_query($con,"INSERT INTO purchase_quotations_other_charges VALUES(DEFAULT,'$p_id','$site_id','$supplier_id','$purchase_quotations_id','$id','$value','1')");
    }
    }
    
header("Location:add_quote.php?p_id={$p_id}");
}
}  
    
if(isset($_POST['add_quote_supplier']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$supplier_id=$_POST['supplier_id']; $supplier_id=mysqli_real_escape_string($con,$supplier_id);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$freight=$_POST['freight'];  $freight=mysqli_real_escape_string($con,$freight);
$expected_delivery=$_POST['expected_delivery']; $expected_delivery=mysqli_real_escape_string($con,$expected_delivery);
$loading=$_POST['loading']; $loading=mysqli_real_escape_string($con,$loading);
$file_name=$_POST['file_name'];
$terms=$_POST['terms']; $terms=mysqli_real_escape_string($con,$terms);
$quote_ref_no=$_POST['quote_ref_no']; $quote_ref_no=mysqli_real_escape_string($con,$quote_ref_no);
$uploadDir = 'quotations/'; 


    $fileNames = array();
    $filePaths = array();
    
    if (!empty($_FILES['file']['name'][0])) {
    
        $totalFiles = count($_FILES['file']['name']);
    
        for ($i = 0; $i < $totalFiles; $i++) {
    
            $originalName = basename($_FILES['file']['name'][$i]);
            $tmpName      = $_FILES['file']['tmp_name'][$i];
    
            // Generate unique file name
            $newFileName = $p_id . "_" . time() . "_" . $i . "_" . $originalName;
    
            $destination = $uploadDir . $newFileName;
    
            if (move_uploaded_file($tmpName, $destination)) {
                $fileNames[] = addslashes($newFileName);
                $filePaths[] = addslashes($destination);
            }
        }
    
        // Store as comma separated
        $fileName1 = implode(",", $fileNames);
        $filePath1 = implode(",", $filePaths);
    
    } else {
    
        $fileName1 = "nav-expand.png";
        $filePath1 = "images/nav-expand.png";
    
    }
	
$ins=mysqli_query($con,"INSERT INTO purchase_quotations VALUES(DEFAULT,'$p_id','$site_id','$supplier_id','$expected_delivery','$notes','','','$filePath1','$terms','$quote_ref_no','1','$login_id','$datetime')");
if($ins)
{ 
    $querys=mysqli_query($con,"SELECT * FROM purchase_quotations ORDER BY id DESC limit 1");
    WHILE($rows=mysqli_fetch_array($querys)){
    $purchase_quotations_id=$rows['id'];
    }
    
    $update=mysqli_query($con,"UPDATE purchase SET status='4' where id='$p_id'");
    
    if(isset($_POST['charges'])){
    foreach($_POST['charges'] as $id => $value){
        $ins=mysqli_query($con,"INSERT INTO purchase_quotations_other_charges VALUES(DEFAULT,'$p_id','$site_id','$supplier_id','$purchase_quotations_id','$id','$value','1')");
    }
    }
    
header("Location:add_quote.php?p_id={$p_id}");
}
}    

if(isset($_POST['change_approval_remarks']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$description=$_POST['description']; $description=mysqli_real_escape_string($con,$description);
$ins=mysqli_query($con,"UPDATE purchase_items SET description='$description' where id='$i_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}


if(isset($_POST['delete_work_item']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from labourer_charges where id='$i_id'");
if($ins)
{ 
header("Location:add_work.php?l_id={$l_id}");
}
}

if(isset($_POST['add_work_items']))
{
$l_id=$_POST['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$wm_id=$_POST['wm_id']; $wm_id=mysqli_real_escape_string($con,$wm_id);
$amount=$_POST['amount']; $amount=mysqli_real_escape_string($con,$amount);
$ins=mysqli_query($con,"INSERT INTO labourer_charges values(DEFAULT,'$l_id','$wm_id','$dated','$amount','1')");
if($ins)
{ 
header("Location:add_work.php?l_id={$l_id}");
}
}

if(isset($_POST['add_work_master']))
{
$work_master=$_POST['work_master']; $work_master=mysqli_real_escape_string($con,$work_master);
$unit=$_POST['unit']; $unit=mysqli_real_escape_string($con,$unit);
$ins=mysqli_query($con,"INSERT INTO work_master values(DEFAULT,'$work_master','$unit')");
if($ins)
{ 
header("Location:work_master.php");
}
}

if(isset($_POST['edit_work_master']))
{
$work_master=$_POST['work_master']; $work_master=mysqli_real_escape_string($con,$work_master);
$id=$_POST['id'];
$unit=$_POST['unit']; $unit=mysqli_real_escape_string($con,$unit);
$ins=mysqli_query($con,"UPDATE work_master set work_master='$work_master',unit='$unit' where id='$id'");
if($ins)
{ 
header("Location:work_master.php");
}
}

if(isset($_POST['change_approval_quantity']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$a_quantity=$_POST['a_quantity']; $a_quantity=mysqli_real_escape_string($con,$a_quantity);
$ins=mysqli_query($con,"UPDATE purchase_items SET a_quantity='$a_quantity' where id='$i_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}


if(isset($_POST['delete_site_item']))
{
$sch_id=$_POST['sch_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$i_id=$_POST['i_id']; $i_id=mysqli_real_escape_string($con,$i_id);
$ins=mysqli_query($con,"DELETE from site_items where id='$i_id'");
if($ins)
{ 
header("Location:site_items.php?sch_id={$sch_id}");
}
}

if(isset($_POST['add_site_items']))
{
$sch_id=$_POST['sch_id']; $sch_id=mysqli_real_escape_string($con,$sch_id);
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$schedule_id=$_POST['schedule_id']; $schedule_id=mysqli_real_escape_string($con,$schedule_id);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$quantity=$_POST['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$ins=mysqli_query($con,"INSERT INTO site_items values(DEFAULT,'$site_id','$sch_id','$items_id','$quantity','1','$emp_id','$datetime')");
if($ins)
{ 
header("Location:site_items.php?sch_id={$sch_id}");
}
}


if(isset($_POST['approve_md_approval']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$md_approval=$_POST['md_approval']; $md_approval=mysqli_real_escape_string($con,$md_approval);
if($md_approval=="0"){ $dt=$datetime; }else {   $dt=$datetime; }
$ins=mysqli_query($con,"UPDATE purchase SET md_approval='$md_approval',md_approved_by='$emp_id',md_approved_on='$dt' where id='$p_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}

if(isset($_POST['approve_purchase_approval']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$purchase_approval=$_POST['purchase_approval']; $purchase_approval=mysqli_real_escape_string($con,$purchase_approval);
if($purchase_approval=="0"){ $dt=$datetime; }else {   $dt=$datetime; }
$ins=mysqli_query($con,"UPDATE purchase SET purchase_approval='$purchase_approval',purchase_approved_by='$emp_id',purchase_approved_on='$dt' where id='$p_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}


if(isset($_POST['approve_tender_approval']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$tender_approval=$_POST['tender_approval']; $tender_approval=mysqli_real_escape_string($con,$tender_approval);
$tender_approval_notes=$_POST['tender_approval_notes']; $tender_approval_notes=mysqli_real_escape_string($con,$tender_approval_notes);
if($tender_approval=="0"){ $dt=$datetime; }else {   $dt=$datetime; }
$ins=mysqli_query($con,"UPDATE purchase SET tender_approval_notes='$tender_approval_notes',tender_approval='$tender_approval',tender_approved_by='$emp_id',tender_approved_on='$dt' where id='$p_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}


if(isset($_POST['approve_pm_approval']))
{
$p_id=$_POST['p_id']; $p_id=mysqli_real_escape_string($con,$p_id);
$pm_approval=$_POST['pm_approval']; $pm_approval=mysqli_real_escape_string($con,$pm_approval);
$pm_approval_notes=$_POST['pm_approval_notes']; $pm_approval_notes=mysqli_real_escape_string($con,$pm_approval_notes);
if($pm_approval=="0"){ $dt=$datetime; }else {   $dt=$datetime; }
$ins=mysqli_query($con,"UPDATE purchase SET pm_approval_notes='$pm_approval_notes',pm_approval='$pm_approval',pm_approved_by='$emp_id',pm_approved_on='$dt' where id='$p_id'");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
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

$rate=$_POST['rate'];

$total=(float)$rate*(float)$quantity;

$ins=mysqli_query($con,"INSERT INTO purchase_items values(DEFAULT,'$p_id','$items_id','$schedule_id','$specification','','$quantity','$quantity','$rate','$total','1','$emp_id','$datetime')");
if($ins)
{ 
header("Location:add_purchase.php?p_id={$p_id}");
}
}


if(isset($_POST['delete_schedule']))
{
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$items_id=$_POST['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$ins=mysqli_query($con,"DELETE from site_schedule where id='$items_id'");
if($ins)
{ 
header("Location:site_schedule.php?site_id={$site_id}");
}
}


if(isset($_POST['add_site_schedule']))
{
$site_id=$_POST['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$schedule=$_POST['schedule']; $schedule=mysqli_real_escape_string($con,$schedule);
$work=$_POST['work']; $work=mysqli_real_escape_string($con,$work);
$ins=mysqli_query($con,"INSERT INTO site_schedule values(DEFAULT,'$site_id','$schedule','$work')");
if($ins)
{ 
header("Location:site_schedule.php?site_id={$site_id}");
}
}


if(isset($_POST['add_uom']))
{
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$cname=$_POST['cname']; $cname=mysqli_real_escape_string($con,$cname);
$ins=mysqli_query($con,"INSERT INTO uom values(DEFAULT,'$code','$cname')");
if($ins)
{ 
header("Location:uom.php");
}
}


if(isset($_POST['add_purchase']))
{
$dated=$_POST['dated']; $dated=mysqli_real_escape_string($con,$dated);
$site=$_POST['site']; $site=mysqli_real_escape_string($con,$site);
$notes=$_POST['notes']; $notes=mysqli_real_escape_string($con,$notes);
$type=$_POST['type']; $required_date=$_POST['required_date'];    

$product_type=$_POST['product_type'];  
 $priority          = mysqli_real_escape_string($con, $_POST['priority']);

    $p_no="0";
    $querys=mysqli_query($con,"SELECT * FROM purchase ORDER BY id DESC limit 1");
    WHILE($rows=mysqli_fetch_array($querys)){
    $p_no=$rows['p_no'];
    }
    $p_no=$p_no+1;
    $purchase_no = display_network_code($site).'/'.$fin_year_code.'/'.$p_no;
$ins=mysqli_query($con,"INSERT INTO purchase values(DEFAULT,'$dated','$p_no','$purchase_no','$required_date','$priority','$fin_year','$site','$product_type','$type','$notes','','1','','','$login_id','$datetime','','','','','','','','','','','','','','','')");
if($ins)
{
    $querys=mysqli_query($con,"SELECT * FROM purchase ORDER BY id ASC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $id=$rows['id'];
    }
header("Location:add_purchase.php?p_id={$id}");
}
}

if(isset($_POST['edit_labourer']))
{
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$name=$_POST['name']; $name=mysqli_real_escape_string($con,$name);
$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$referred_by=$_POST['referred_by']; $referred_by=mysqli_real_escape_string($con,$referred_by);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$pan=$_POST['pan']; $pan=mysqli_real_escape_string($con,$pan);
$gst=$_POST['gst']; $gst=mysqli_real_escape_string($con,$gst);
$bank_details=$_POST['bank_details']; $bank_details=mysqli_real_escape_string($con,$bank_details);
$other_kyc=$_POST['other_kyc']; $other_kyc=mysqli_real_escape_string($con,$other_kyc);
$id=$_POST['id'];
$status=$_POST['status'];

$ifsc_code=$_POST['ifsc_code']; $ifsc_code=mysqli_real_escape_string($con,$ifsc_code);
$bank_name=$_POST['bank_name']; $bank_name=mysqli_real_escape_string($con,$bank_name);
$branch_name=$_POST['branch_name']; $branch_name=mysqli_real_escape_string($con,$branch_name);
$site=$_POST['site']; $site=mysqli_real_escape_string($con,$site);

$qer="UPDATE labourer  SET site='$site',branch_name='$branch_name',bank_name='$bank_name',ifsc_code='$ifsc_code',code='$code',name='$name',mobile_no='$mobile_no',referred_by='$referred_by',address='$address',pan='$pan',gst='$gst',
bank_details='$bank_details',other_kyc='$other_kyc',status='$status' where id='$id'";
$ins=mysqli_query($con,$qer);
if($ins)
{ 
header("Location:labourer.php");
}
}

if(isset($_POST['add_labourer']))
{
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$name=$_POST['name']; $name=mysqli_real_escape_string($con,$name);
$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$referred_by=$_POST['referred_by']; $referred_by=mysqli_real_escape_string($con,$referred_by);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$pan=$_POST['pan']; $pan=mysqli_real_escape_string($con,$pan);
$gst=$_POST['gst']; $gst=mysqli_real_escape_string($con,$gst);
$bank_details=$_POST['bank_details']; $bank_details=mysqli_real_escape_string($con,$bank_details);

$ifsc_code=$_POST['ifsc_code']; $ifsc_code=mysqli_real_escape_string($con,$ifsc_code);
$bank_name=$_POST['bank_name']; $bank_name=mysqli_real_escape_string($con,$bank_name);
$branch_name=$_POST['branch_name']; $branch_name=mysqli_real_escape_string($con,$branch_name);
$status=$_POST['status'];
$other_kyc=$_POST['other_kyc']; $other_kyc=mysqli_real_escape_string($con,$other_kyc);
$site=$_POST['site']; $site=mysqli_real_escape_string($con,$site);
$ins=mysqli_query($con,"INSERT INTO labourer values(DEFAULT,'$site','$code','$name','$mobile_no','$referred_by','$address','$pan','$gst','$bank_details','$ifsc_code','$bank_name','$branch_name','$other_kyc','1')");
if($ins)
{ 
header("Location:labourer.php");
}
}


if(isset($_POST['add_item']))
{
$category=$_POST['category']; $category=mysqli_real_escape_string($con,$category);
$item_code=$_POST['item_code']; $item_code=mysqli_real_escape_string($con,$item_code);
$item_name=$_POST['item_name']; $item_name=mysqli_real_escape_string($con,$item_name);
$unit=$_POST['unit']; $unit=mysqli_real_escape_string($con,$unit);
$tax=$_POST['tax']; 
$ins=mysqli_query($con,"INSERT INTO item values(DEFAULT,'$category','$item_code','$item_name','$unit','$tax','','1')");
if($ins)
{ 
header("Location:item.php");
}
}

if(isset($_POST['edit_item']))
{
$id=$_POST['id'];
$category=$_POST['category']; $category=mysqli_real_escape_string($con,$category);
$item_code=$_POST['item_code']; $item_code=mysqli_real_escape_string($con,$item_code);
$item_name=$_POST['item_name']; $item_name=mysqli_real_escape_string($con,$item_name);
$unit=$_POST['unit']; $unit=mysqli_real_escape_string($con,$unit);
$status=$_POST['status'];$tax=$_POST['tax']; 
$ferty="UPDATE item set tax='$tax',status='$status',category='$category',item_code='$item_code',item_name='$item_name',unit='$unit',status='$status' where id='$id'";
$ins=mysqli_query($con,$ferty);
if($ins)
{ 
header("Location:item.php");
}
}

if(isset($_POST['delete_work_master']))
{
$id=$_POST['id']; $code=mysqli_real_escape_string($con,$code);
$ins=mysqli_query($con,"DELETE FROM work_master where id='$id'");
if($ins)
{ 
header("Location:work_master.php");
}
}

if(isset($_POST['delete_item']))
{
$id=$_POST['id']; $code=mysqli_real_escape_string($con,$code);
$ins=mysqli_query($con,"DELETE FROM item where id='$id'");
if($ins)
{ 
header("Location:item.php");
}
}

if(isset($_POST['delete_uom']))
{
$id=$_POST['id']; $code=mysqli_real_escape_string($con,$code);
$ins=mysqli_query($con,"DELETE FROM uom where id='$id'");
if($ins)
{ 
header("Location:uom.php");
}
}


// if(isset($_POST['add_uom']))
// {
// $code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
// $cname=$_POST['cname']; $cname=mysqli_real_escape_string($con,$cname);
// $ins=mysqli_query($con,"INSERT INTO uom values(DEFAULT,'$code','$cname')");
// if($ins)
// { 
// header("Location:uom.php");
// }
// }

if(isset($_POST['edit_uom']))
{
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$cname=$_POST['cname']; $cname=mysqli_real_escape_string($con,$cname);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE uom set code='$code',cname='$cname' where id='$id'");
if($ins)
{ 
header("Location:uom.php");
}
}


if(isset($_POST['delete_category']))
{
$id=$_POST['id']; $code=mysqli_real_escape_string($con,$code);
$ins=mysqli_query($con,"DELETE FROM item_category where id='$id'");
if($ins)
{ 
header("Location:category.php");
}
}

if(isset($_POST['add_category']))
{
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$cname=$_POST['cname']; $cname=mysqli_real_escape_string($con,$cname);
$ins=mysqli_query($con,"INSERT INTO item_category values(DEFAULT,'$code','$cname')");
if($ins)
{ 
header("Location:category.php");
}
}

if(isset($_POST['edit_category']))
{
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$cname=$_POST['cname']; $cname=mysqli_real_escape_string($con,$cname);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE item_category set code='$code',cname='$cname' where id='$id'");
if($ins)
{ 
header("Location:category.php");
}
}

if(isset($_POST['edit_supplier']))
{
$company_name=$_POST['company_name']; $company_name=mysqli_real_escape_string($con,$company_name);
$contact_name=$_POST['contact_name']; $contact_name=mysqli_real_escape_string($con,$contact_name);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$city=$_POST['city']; $city=mysqli_real_escape_string($con,$city);
$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$mobile_no2=$_POST['mobile_no2']; $mobile_no2=mysqli_real_escape_string($con,$mobile_no2);
$email_id=$_POST['email_id']; $email_id=mysqli_real_escape_string($con,$email_id);
$pan_no=$_POST['pan_no']; $pan_no=mysqli_real_escape_string($con,$pan_no);
$gst_no=$_POST['gst_no']; $gst_no=mysqli_real_escape_string($con,$gst_no);
$bank_details=$_POST['bank_details']; $bank_details=mysqli_real_escape_string($con,$bank_details);
$id=$_POST['id'];
$status=$_POST['status'];

$state=$_POST['state']; $state=mysqli_real_escape_string($con,$state);
$pincode=$_POST['pincode']; $pincode=mysqli_real_escape_string($con,$pincode);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$ins=mysqli_query($con,"UPDATE  suppliers SET remarks='$remarks',pincode='$pincode',state='$state',status='$status',company_name='$company_name',contact_name='$contact_name',address='$address',city='$city',mobile_no='$mobile_no',mobile_no2='$mobile_no2',email_id='$email_id'
,pan_no='$pan_no',gst_no='$gst_no',bank_details='$bank_details' where id='$id'");
if($ins)
{ 
header("Location:suppliers.php");
}
}


if(isset($_POST['add_supplier']))
{
$company_name=$_POST['company_name']; $company_name=mysqli_real_escape_string($con,$company_name);
$contact_name=$_POST['contact_name']; $contact_name=mysqli_real_escape_string($con,$contact_name);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$city=$_POST['city']; $city=mysqli_real_escape_string($con,$city);

$state=$_POST['state']; $state=mysqli_real_escape_string($con,$state);
$pincode=$_POST['pincode']; $pincode=mysqli_real_escape_string($con,$pincode);

$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$mobile_no2=$_POST['mobile_no2']; $mobile_no2=mysqli_real_escape_string($con,$mobile_no2);
$email_id=$_POST['email_id']; $email_id=mysqli_real_escape_string($con,$email_id);
$pan_no=$_POST['pan_no']; $pan_no=mysqli_real_escape_string($con,$pan_no);
$gst_no=$_POST['gst_no']; $gst_no=mysqli_real_escape_string($con,$gst_no);
$bank_details=$_POST['bank_details']; $bank_details=mysqli_real_escape_string($con,$bank_details);
$remarks=$_POST['remarks']; $remarks=mysqli_real_escape_string($con,$remarks);
$ins=mysqli_query($con,"INSERT INTO suppliers values(DEFAULT,'$company_name','$contact_name','$address','$city','$state','$pincode','$mobile_no','$mobile_no2','$email_id'
,'$pan_no','$gst_no','$bank_details','$remarks','1')");
if($ins)
{ 
header("Location:suppliers.php");
}
}


if(isset($_POST['add_client']))
{
$client_name=$_POST['client_name']; $client_name=mysqli_real_escape_string($con,$client_name);
$project_name=$_POST['project_name']; $project_name=mysqli_real_escape_string($con,$project_name);
$ongoing_projects=$_POST['ongoing_projects']; $ongoing_projects=mysqli_real_escape_string($con,$ongoing_projects);
$location=$_POST['location']; $location=mysqli_real_escape_string($con,$location);

$gst_no=$_POST['gst_no']; $gst_no=mysqli_real_escape_string($con,$gst_no);
$contact_name=$_POST['contact_name']; $contact_name=mysqli_real_escape_string($con,$contact_name);
$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$email_id=$_POST['email_id']; $email_id=mysqli_real_escape_string($con,$email_id);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$ins=mysqli_query($con,"INSERT INTO client values(DEFAULT,'$project_name','$client_name','$ongoing_projects','$location','$gst_no','$contact_name','$mobile_no','$email_id','$address','1')");
if($ins)
{ 
header("Location:client.php");
}
}

if(isset($_POST['edit_client']))
{
$client_name=$_POST['client_name']; $client_name=mysqli_real_escape_string($con,$client_name);
$project_name=$_POST['project_name']; $project_name=mysqli_real_escape_string($con,$project_name);
$ongoing_projects=$_POST['ongoing_projects']; $ongoing_projects=mysqli_real_escape_string($con,$ongoing_projects);
$location=$_POST['location']; $location=mysqli_real_escape_string($con,$location);

$gst_no=$_POST['gst_no']; $gst_no=mysqli_real_escape_string($con,$gst_no);
$contact_name=$_POST['contact_name']; $contact_name=mysqli_real_escape_string($con,$contact_name);
$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$email_id=$_POST['email_id']; $email_id=mysqli_real_escape_string($con,$email_id);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$status=$_POST['status']; $status=mysqli_real_escape_string($con,$status);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE client set project_name='$project_name',location='$location',ongoing_projects='$ongoing_projects',client_name='$client_name',gst_no='$gst_no',contact_name='$contact_name',mobile_no='$mobile_no',
email_id='$email_id',address='$address',status='$status' where id='$id'");
if($ins)
{ 
header("Location:client.php");
}
}


if(isset($_POST['update_delete_f']))
{
$emp_id=$_POST['emp_id'];
$pid=$_POST['pid'];
if(isset($_POST['delete_f'])){ $delete_f=$_POST['delete_f']; }else{ $delete_f="0"; }
$delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
$count=mysqli_num_rows($delete);
if($count=="0")
{
    $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','0','$delete_f','0','0')");
}
else
{
    $update=mysqli_query($con,"UPDATE page_permission SET delete_f='$delete_f' where emp_id='$emp_id' AND page_id='$pid'");
}
$pid=$pid-3;
header("Location:page_permissions.php?id={$emp_id}#{$pid}");

}

if(isset($_POST['update_update_f']))
{
$emp_id=$_POST['emp_id'];
$pid=$_POST['pid'];
if(isset($_POST['update_f'])){ $update_f=$_POST['update_f']; }else{ $update_f="0"; }
$delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
$count=mysqli_num_rows($delete);
if($count=="0")
{
    $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','0','$update_f','0','0')");
}
else
{
    $update=mysqli_query($con,"UPDATE page_permission SET update_f='$update_f' where emp_id='$emp_id' AND page_id='$pid'");
}
$pid=$pid-3;
header("Location:page_permissions.php?id={$emp_id}#{$pid}");

}


if(isset($_POST['update_edit_f']))
{
$emp_id=$_POST['emp_id'];
$pid=$_POST['pid'];
if(isset($_POST['edit_f'])){ $edit_f=$_POST['edit_f']; }else{ $edit_f="0"; }
$delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
$count=mysqli_num_rows($delete);
if($count=="0")
{
    $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','0','$edit_f','0','0')");
}
else
{
    $update=mysqli_query($con,"UPDATE page_permission SET edit_f='$edit_f' where emp_id='$emp_id' AND page_id='$pid'");
}
$pid=$pid-3;
header("Location:page_permissions.php?id={$emp_id}#{$pid}");

}

if(isset($_POST['update_read_f']))
{
$emp_id=$_POST['emp_id'];
$pid=$_POST['pid'];
if(isset($_POST['read_f'])){ $read_f=$_POST['read_f']; }else{ $read_f="0"; }
$delete=mysqli_query($con,"SELECT * from page_permission where emp_id='$emp_id' AND page_id='$pid'");
$count=mysqli_num_rows($delete);
if($count=="0")
{
    $ins=mysqli_query($con,"INSERT INTO page_permission values(DEFAULT,'$pid','$emp_id','$read_f','0','0','0')");
}
else
{
    $update=mysqli_query($con,"UPDATE page_permission SET read_f='$read_f' where emp_id='$emp_id' AND page_id='$pid'");
}
$pid=$pid-3;
header("Location:page_permissions.php?id={$emp_id}#{$pid}");

}


if(isset($_POST['edit_location']))
{
$location=$_POST['location']; $location=mysqli_real_escape_string($con,$location);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE location set location='$location' where id='$id'");
if($ins)
{ 
header("Location:location.php");
}
}


if(isset($_POST['delete_files']))
{
$e_id=$_POST['e_id'];
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM emp_docs where id='$e_id'");
if($ins)
{ 
header("Location:add_emp_doc.php?id={$id}");
}
}

if(isset($_POST['add_emp_doc']))
{
$id=$_POST['id'];
$file_name=$_POST['file_name'];
$uploadDir = 'emp_docs/'; 


if($_FILES['file']['name'])
	{
	 $fileName1 = $_FILES['file']['name'];
	   $tmpName1 = $_FILES['file']['tmp_name'];
	   $fileSize1 = $_FILES['file']['size'];
	   $fileType1 = $_FILES['file']['type'];
        $fileName1="$id"."$file_name"."$fileName1";
  	$filePath1 = $uploadDir . $fileName1;
	$result = move_uploaded_file($tmpName1, $filePath1);
	if (!$result) {
	echo "Error uploading file";
	exit;
	}
	if(!get_magic_quotes_gpc())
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
$insert=mysqli_query($con,"INSERT into emp_docs VALUES(DEFAULT,'$id','$file_name','$filePath1')")	;
header("Location:add_emp_doc.php?id={$id}");

}


if(isset($_POST['add_employee']))
{
$emp_code=$_POST['emp_code']; $emp_code=mysqli_real_escape_string($con,$emp_code);
$emp_name=$_POST['emp_name']; $emp_name=mysqli_real_escape_string($con,$emp_name);
$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$mobile_no2=$_POST['mobile_no2']; $mobile_no2=mysqli_real_escape_string($con,$mobile_no2);
// $network_type=$_POST['network_type']; $network_type=mysqli_real_escape_string($con,$network_type);
// $network=$_POST['network']; $network=mysqli_real_escape_string($con,$network);
$department=$_POST['department']; $department=mysqli_real_escape_string($con,$department);
$designation=$_POST['designation']; $designation=mysqli_real_escape_string($con,$designation);
$dob=$_POST['dob']; $dob=mysqli_real_escape_string($con,$dob);
$doj=$_POST['doj']; $doj=mysqli_real_escape_string($con,$doj);
$email_id=$_POST['email_id']; $email_id=mysqli_real_escape_string($con,$email_id);
$gender=$_POST['gender']; $gender=mysqli_real_escape_string($con,$gender);
$aadhaar_no=$_POST['aadhaar_no']; $aadhaar_no=mysqli_real_escape_string($con,$aadhaar_no);
$pan_no=$_POST['pan_no']; $pan_no=mysqli_real_escape_string($con,$pan_no);
$pf_no=$_POST['pf_no']; $pf_no=mysqli_real_escape_string($con,$pf_no);
$father_name=$_POST['father_name']; $father_name=mysqli_real_escape_string($con,$father_name);
$father_mobile_no=$_POST['father_mobile_no']; $father_mobile_no=mysqli_real_escape_string($con,$father_mobile_no);
$basic_pay=$_POST['basic_pay']; $basic_pay=mysqli_real_escape_string($con,$basic_pay);
$bank_account_no=$_POST['bank_account_no']; $bank_account_no=mysqli_real_escape_string($con,$bank_account_no);
$bank_name=$_POST['bank_name']; $bank_name=mysqli_real_escape_string($con,$bank_name);
$bank_branch=$_POST['bank_branch']; $bank_branch=mysqli_real_escape_string($con,$bank_branch);
$uniform_issued_on=$_POST['uniform_issued_on']; $uniform_issued_on=mysqli_real_escape_string($con,$uniform_issued_on);
$remarks1=$_POST['remarks1']; $remarks1=mysqli_real_escape_string($con,$remarks1);
$remarks2=$_POST['remarks2']; $remarks2=mysqli_real_escape_string($con,$remarks2);
$ifsc_code=$_POST['ifsc_code']; $ifsc_code=mysqli_real_escape_string($con,$ifsc_code);


 $network_ids = implode(',', $_POST['network']); 


$ins=mysqli_query($con,"INSERT INTO employee values(DEFAULT,'$emp_code','$emp_name','$mobile_no','$mobile_no2','','$network_ids',
'$department','$designation','$dob','$doj','$email_id','$gender','$aadhaar_no','$pan_no','$pf_no','$father_name','$father_mobile_no','$basic_pay','$bank_account_no',
'$bank_name','$bank_branch','$ifsc_code','$uniform_issued_on','$remarks1','$remarks2','$mobile_no','1')");
if($ins)
{ 
header("Location:employee.php");
}
}



if(isset($_POST['edit_employee']))
{
$id=$_POST['id'];	
$emp_code=$_POST['emp_code']; $emp_code=mysqli_real_escape_string($con,$emp_code);
$emp_name=$_POST['emp_name']; $emp_name=mysqli_real_escape_string($con,$emp_name);
$mobile_no=$_POST['mobile_no']; $mobile_no=mysqli_real_escape_string($con,$mobile_no);
$mobile_no2=$_POST['mobile_no2']; $mobile_no2=mysqli_real_escape_string($con,$mobile_no2);
// $network_type=$_POST['network_type']; $network_type=mysqli_real_escape_string($con,$network_type);
// $network=$_POST['network']; $network=mysqli_real_escape_string($con,$network);
$department=$_POST['department']; $department=mysqli_real_escape_string($con,$department);
$designation=$_POST['designation']; $designation=mysqli_real_escape_string($con,$designation);
$dob=$_POST['dob']; $dob=mysqli_real_escape_string($con,$dob);
$doj=$_POST['doj']; $doj=mysqli_real_escape_string($con,$doj);
$email_id=$_POST['email_id']; $email_id=mysqli_real_escape_string($con,$email_id);
$gender=$_POST['gender']; $gender=mysqli_real_escape_string($con,$gender);
$aadhaar_no=$_POST['aadhaar_no']; $aadhaar_no=mysqli_real_escape_string($con,$aadhaar_no);
$pan_no=$_POST['pan_no']; $pan_no=mysqli_real_escape_string($con,$pan_no);
$pf_no=$_POST['pf_no']; $pf_no=mysqli_real_escape_string($con,$pf_no);
$father_name=$_POST['father_name']; $father_name=mysqli_real_escape_string($con,$father_name);
$father_mobile_no=$_POST['father_mobile_no']; $father_mobile_no=mysqli_real_escape_string($con,$father_mobile_no);
$basic_pay=$_POST['basic_pay']; $basic_pay=mysqli_real_escape_string($con,$basic_pay);
$bank_account_no=$_POST['bank_account_no']; $bank_account_no=mysqli_real_escape_string($con,$bank_account_no);
$bank_name=$_POST['bank_name']; $bank_name=mysqli_real_escape_string($con,$bank_name);
$bank_branch=$_POST['bank_branch']; $bank_branch=mysqli_real_escape_string($con,$bank_branch);
$uniform_issued_on=$_POST['uniform_issued_on']; $uniform_issued_on=mysqli_real_escape_string($con,$uniform_issued_on);
$remarks1=$_POST['remarks1']; $remarks1=mysqli_real_escape_string($con,$remarks1);
$remarks2=$_POST['remarks2']; $remarks2=mysqli_real_escape_string($con,$remarks2);
$ifsc_code=$_POST['ifsc_code']; $ifsc_code=mysqli_real_escape_string($con,$ifsc_code);
$status=$_POST['status']; $status=mysqli_real_escape_string($con,$status);
$password_change=$_POST['password_change']; $password_change=mysqli_real_escape_string($con,$password_change);

 $network_ids = implode(',', $_POST['network']); 

$ins=mysqli_query($con,"UPDATE employee SET network='$network_ids',status='$status',ifsc_code='$ifsc_code',emp_code='$emp_code',emp_name='$emp_name',mobile_no='$mobile_no',mobile_no2='$mobile_no2',
department='$department',designation='$designation',dob='$dob',doj='$doj',email_id='$email_id',gender='$gender',aadhaar_no='$aadhaar_no',pan_no='$pan_no',
pf_no='$pf_no',father_name='$father_name',father_mobile_no='$father_mobile_no',basic_pay='$basic_pay',bank_account_no='$bank_account_no',
bank_name='$bank_name',bank_branch='$bank_branch',uniform_issued_on='$uniform_issued_on',remarks1='$remarks1',remarks2='$remarks2' where id='$id'");
if($ins)
{ 
    if($password_change=="2"){
        $update=mysqli_query($con,"UPDATE employee SET password='$mobile_no' where id='$id'");
    }
header("Location:employee.php");
}
}




if(isset($_POST['add_location']))
{
$location=$_POST['location']; $location=mysqli_real_escape_string($con,$location);
$ins=mysqli_query($con,"INSERT INTO location values(DEFAULT,'$location')");
if($ins)
{ 
header("Location:location.php");
}
}

if(isset($_POST['edit_location']))
{
$location=$_POST['location']; $location=mysqli_real_escape_string($con,$location);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE location set location='$location' where id='$id'");
if($ins)
{ 
header("Location:location.php");
}
}

if(isset($_POST['delete_location']))
{
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM location where id='$id'");
if($ins)
{ 
header("Location:location.php");
}
}




if(isset($_POST['add_network']))
{
$network_type=$_POST['network_type']; $network_type=mysqli_real_escape_string($con,$network_type);
$network=$_POST['network']; $network=mysqli_real_escape_string($con,$network);
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$project_manager=$_POST['project_manager']; $project_manager=mysqli_real_escape_string($con,$project_manager);
$site_incharge=$_POST['site_incharge']; $site_incharge=mysqli_real_escape_string($con,$site_incharge);
$data_entry=$_POST['data_entry']; $data_entry=mysqli_real_escape_string($con,$data_entry);
$basic_value=$_POST['basic_value']; $basic_value=mysqli_real_escape_string($con,$basic_value);
$gst=$_POST['gst']; $gst=mysqli_real_escape_string($con,$gst);
$total=$_POST['total']; $total=mysqli_real_escape_string($con,$total);
$start_date=$_POST['start_date']; $start_date=mysqli_real_escape_string($con,$start_date);
$completion_date=$_POST['completion_date']; $completion_date=mysqli_real_escape_string($con,$completion_date);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$address2=$_POST['address2']; $address2=mysqli_real_escape_string($con,$address2);
$address3=$_POST['address3']; $address3=mysqli_real_escape_string($con,$address3);
$contact_no=$_POST['contact_no']; $contact_no=mysqli_real_escape_string($con,$contact_no);
$ins=mysqli_query($con,"INSERT INTO network values(DEFAULT,'$network_type','$network','$code','$project_manager','$site_incharge','$data_entry','$basic_value'
,'$gst','$total','$start_date','$completion_date','$address','$address2','$address3','$contact_no')");
if($ins)
{ 
header("Location:network.php");
}
}

if(isset($_POST['edit_network']))
{
$network_type=$_POST['network_type']; $network_type=mysqli_real_escape_string($con,$network_type);
$network=$_POST['network']; $network=mysqli_real_escape_string($con,$network);
$code=$_POST['code']; $code=mysqli_real_escape_string($con,$code);
$id=$_POST['id'];
$project_manager=$_POST['project_manager']; $project_manager=mysqli_real_escape_string($con,$project_manager);
$site_incharge=$_POST['site_incharge']; $site_incharge=mysqli_real_escape_string($con,$site_incharge);
$data_entry=$_POST['data_entry']; $data_entry=mysqli_real_escape_string($con,$data_entry);
$basic_value=$_POST['basic_value']; $basic_value=mysqli_real_escape_string($con,$basic_value);
$gst=$_POST['gst']; $gst=mysqli_real_escape_string($con,$gst);
$total=$_POST['total']; $total=mysqli_real_escape_string($con,$total);
$start_date=$_POST['start_date']; $start_date=mysqli_real_escape_string($con,$start_date);
$completion_date=$_POST['completion_date']; $completion_date=mysqli_real_escape_string($con,$completion_date);
$address=$_POST['address']; $address=mysqli_real_escape_string($con,$address);
$address2=$_POST['address2']; $address2=mysqli_real_escape_string($con,$address2);
$address3=$_POST['address3']; $address3=mysqli_real_escape_string($con,$address3);
$contact_no=$_POST['contact_no']; $contact_no=mysqli_real_escape_string($con,$contact_no);
$ins=mysqli_query($con,"UPDATE network set address3='$address3',address2='$address2',contact_no='$contact_no',address='$address',completion_date='$completion_date',start_date='$start_date',total='$total',gst='$gst',basic_value='$basic_value',data_entry='$data_entry',site_incharge='$site_incharge',project_manager='$project_manager',code='$code',network_type='$network_type',network='$network' where id='$id'");
if($ins)
{ 
header("Location:network.php");
}
}


if(isset($_POST['delete_network']))
{
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM network where id='$id'");
if($ins)
{ 
header("Location:network.php");
}
}



if(isset($_POST['add_network_type']))
{
$network_type=$_POST['network_type']; $network_type=mysqli_real_escape_string($con,$network_type);
$ins=mysqli_query($con,"INSERT INTO network_type values(DEFAULT,'$network_type')");
if($ins)
{ 
header("Location:network_type.php");
}
}

if(isset($_POST['edit_network_type']))
{
$network_type=$_POST['network_type']; $network_type=mysqli_real_escape_string($con,$network_type);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE network_type set network_type='$network_type' where id='$id'");
if($ins)
{ 
header("Location:network_type.php");
}
}

if(isset($_POST['delete_network_type']))
{
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM network_type where id='$id'");
if($ins)
{ 
header("Location:network_type.php");
}
}

if(isset($_POST['add_designation']))
{
$department=$_POST['department']; $department=mysqli_real_escape_string($con,$department);
$designation=$_POST['designation']; $designation=mysqli_real_escape_string($con,$designation);
$ins=mysqli_query($con,"INSERT INTO designation values(DEFAULT,'$department','$designation')");
if($ins)
{ 
header("Location:designation.php");
}
}

if(isset($_POST['edit_designation']))
{
$department=$_POST['department']; $department=mysqli_real_escape_string($con,$department);
$designation=$_POST['designation']; $designation=mysqli_real_escape_string($con,$designation);
$id=$_POST['id']; 
$ins=mysqli_query($con,"UPDATE designation set department='$department',designation='$designation' where id='$id'");
if($ins)
{ 
header("Location:designation.php");
}
}

if(isset($_POST['delete_supplier']))
{
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM suppliers where id='$id'");
if($ins)
{ 
header("Location:suppliers.php");
}
}

if(isset($_POST['delete_client']))
{
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM client where id='$id'");
if($ins)
{ 
header("Location:client.php");
}
}

if(isset($_POST['delete_designation']))
{
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM designation where id='$id'");
if($ins)
{ 
header("Location:designation.php");
}
}


if(isset($_POST['delete_department']))
{
$id=$_POST['id'];
$ins=mysqli_query($con,"DELETE FROM department where id='$id'");
if($ins)
{ 
header("Location:department.php");
}
}

if(isset($_POST['edit_department']))
{
$id=$_POST['id'];
$department=$_POST['department']; $department=mysqli_real_escape_string($con,$department);
$ins=mysqli_query($con,"UPDATE department SET department='$department' where id='$id'");
if($ins)
{ 
header("Location:department.php");
}
}

if(isset($_POST['add_department']))
{
$department=$_POST['department']; $department=mysqli_real_escape_string($con,$department);
$ins=mysqli_query($con,"INSERT INTO department values(DEFAULT,'$department')");
if($ins)
{ 
header("Location:department.php");
}
}

if(isset($_POST['add_page']))
{
$page_name=$_POST['page_name']; $page_name=mysqli_real_escape_string($con,$page_name);
$file_name=$_POST['file_name']; $file_name=mysqli_real_escape_string($con,$file_name);
$ins=mysqli_query($con,"INSERT INTO pages values(DEFAULT,'$page_name','$file_name')");
if($ins)
{ 
header("Location:pages.php");
}
}


if(isset($_POST['edit_page']))
{
$page_name=$_POST['page_name']; $page_name=mysqli_real_escape_string($con,$page_name);
$file_name=$_POST['file_name']; $file_name=mysqli_real_escape_string($con,$file_name);
$id=$_POST['id'];
$ins=mysqli_query($con,"UPDATE pages set page_name='$page_name',file_name='$file_name' where id='$id'");
if($ins)
{ 
header("Location:pages.php");
}
}

?>