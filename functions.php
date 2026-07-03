<?php
include('connection.php');
$today=date("Y-m-d");
$timed=date("h:i:sa");
$datetime= date('Y/m/d h:i:s', time());
setlocale(LC_MONETARY, 'en_IN'); 

function indian_number_format($num) {

    $is_negative = $num < 0;

    // Remove negative sign for processing
    $num = abs($num);

    // Ensure 2 decimal places
    $num = number_format((float)$num, 2, '.', '');

    $parts = explode('.', $num);

    $int = $parts[0];
    $dec = '.' . $parts[1];

    $len = strlen($int);

    if ($len > 3) {

        $last3 = substr($int, -3);

        $rest = substr($int, 0, $len - 3);

        $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);

        $formatted = $rest . "," . $last3 . $dec;

    } else {

        $formatted = $int . $dec;
    }

    // Add negative sign back
    return $is_negative ? '-' . $formatted : $formatted;
}



$paymentTypeArr = [];
$ledgerArr = [];

// Payment Types
$query = mysqli_query($con, "SELECT id, payment_type FROM payment_type");
while ($row = mysqli_fetch_assoc($query)) {
    $paymentTypeArr[$row['id']] = $row['payment_type'];
}

// Ledgers
$query = mysqli_query($con, "SELECT id, ledger_name FROM ledger");
while ($row = mysqli_fetch_assoc($query)) {
    $ledgerArr[$row['id']] = $row['ledger_name'];
}

function display_payment_type($id) {
    global $paymentTypeArr;
    return $paymentTypeArr[$id] ?? '';
}

function display_ledger($id) {
    global $ledgerArr;
    return $ledgerArr[$id] ?? '';
}

$employeeArr = [];

$query = mysqli_query($con, "SELECT id, emp_name FROM employee");
while ($row = mysqli_fetch_assoc($query)) {
    $employeeArr[$row['id']] = $row['emp_name'];
}

function display_employee($id) {
    global $employeeArr;
    return $employeeArr[$id] ?? '';
}


function display_priority_color($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM priority where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$color=$rows['color'];
}
return $color;
}

function display_priority($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM priority where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$priority_name=$rows['priority_name'];
}
return $priority_name;
}


function display_product_type($id) {
global $con;
$product_type="";
$queryui=mysqli_query($con,"SELECT * FROM product_type where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$product_type=$rows['product_type'];
}
return $product_type;
}


function display_expenses_master($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM expenses_master where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$expenses_category=$rows['expenses_category'];
}
return $expenses_category;
}

function display_filling_station($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM filling_station where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$filling_station=$rows['filling_station'];
}
return $filling_station;
}

function display_truck($id) {
global $con;
if($id=="0")
{
    $re="All";
    return $re;
}
else
{
    $queryui=mysqli_query($con,"SELECT * FROM truck where id='$id'");
    WHILE($rows=mysqli_fetch_array($queryui)){
    $truck_no=$rows['truck_no'];
    }
    return $truck_no;
}

}

function display_amount($amount) {
global $con;
// if(preg_match("/[a-z]/i", $amount)){
//     return $amount;
// }
// else
// {
    // $amount = money_format('%!i', $amount); 
    return $amount;
// }
}

function display_labour_type($id){
global $con;
$queryui=mysqli_query($con,"SELECT * FROM labour_type where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$labour_type=$rows['labour_type'];
}
return $labour_type;
}


function display_vehicle_type($id){
global $con;
$queryui=mysqli_query($con,"SELECT * FROM vehicle_type where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$vehicle_type=$rows['vehicle_type'];
}
return $vehicle_type;
}

function display_labourer($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM labourer where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$name=$rows['name'];
}
return $name;
}


function display_item_unit_work($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM work_master where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$un=$rows['unit'];
}
$queryui=mysqli_query($con,"SELECT * FROM uom where id='$un'");
WHILE($rows=mysqli_fetch_array($queryui)){
$code=$rows['code'];
}
return $code;
}



function display_item_unit_non($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM  purchase_order_items_non where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$p_items_id=$rows['p_items_id'];
}
$queryui=mysqli_query($con,"SELECT * FROM  purchase_items_non where id='$p_items_id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$un=$rows['unit'];
}
$queryui=mysqli_query($con,"SELECT * FROM uom where id='$un'");
WHILE($rows=mysqli_fetch_array($queryui)){
$code=$rows['code'];
}
return $code;
}



function display_po_no($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM purchase_order where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$po_no=$rows['po_no'];
}
return $po_no;
}



function display_work_master($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM work_master where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$work_master=$rows['work_master'];
}
return $work_master;
}

function display_item_uom($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM item where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$unit=$rows['unit'];
}

$queryui=mysqli_query($con,"SELECT * FROM uom where id='$unit'");
WHILE($rows=mysqli_fetch_array($queryui)){
$code=$rows['code'];
}
return $code;
}

function display_item_unit($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM item where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$unit=$rows['unit'];
}

$queryui=mysqli_query($con,"SELECT * FROM uom where id='$unit'");
WHILE($rows=mysqli_fetch_array($queryui)){
$code=$rows['code'];
}
return $code;
}

function display_items($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM item where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$item_name=$rows['item_name'];
}
return $item_name;
}

function display_item($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM item where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$item_name=$rows['item_name'];
}
return $item_name;
}

function display_item_categoryitem($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM item where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$category=$rows['category'];
}
return display_item_category($category);
}


function display_site_schedule($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM site_schedule where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$schedule=$rows['schedule'];
}
return $schedule;
}

function display_status($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM purchase_status where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$status_name=$rows['status_name'];
}
return $status_name;
}

function display_site($id) {
global $con;
if($id==0){
    return "All";
}
else
{
    $queryui=mysqli_query($con,"SELECT * FROM network where id='$id'");
    WHILE($rows=mysqli_fetch_array($queryui)){
    $network=$rows['network'];
    }
    return $network;
}

}

function display_uom($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM uom where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$code=$rows['code'];
}
return $code;
}

function display_item_category($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM item_category where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$name=$rows['cname'];
}
return $name;
}


function display_memo_docs_type($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM memo_docs_type where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$file_name=$rows['file_name'];
}
return $file_name;
}


function generate_query_a($variable,$array) {
global $con;
    $input="";
    foreach ($array as $a){
      if($a=="-")
      {
          $input="";
      }
      else
      {
          $input="'".$a."',".$input;
      }
    }
    if($input=="")
    {
        $query="";
    }
    else
    {
        $input= substr($input, 0, -1);
        $query="AND ".$variable." IN(".$input.")"; 
    }
    
    return $query;
}

function generate_query($variable,$array) {
global $con;
    $input="";
    foreach ($array as $a){
      if($a=="0")
      {
          $input="";
      }
      else
      {
          $input="'".$a."',".$input;
      }
    }
    if($input=="")
    {
        $query="";
    }
    else
    {
        $input= substr($input, 0, -1);
        $query="AND ".$variable." IN(".$input.")"; 
    }
    
    return $query;
}

function display_emp_network($id) {
global $con;

$queryui=mysqli_query($con,"SELECT * FROM employee where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$network=$rows['network'];
}

$queryui=mysqli_query($con,"SELECT * FROM network where id='$network'");
WHILE($rows=mysqli_fetch_array($queryui)){
$network=$rows['network'];
}
return $network;
}

function display_version($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM version where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$version=$rows['version'];
}
return $version;
}


function display_rto($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM rto where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$rto_place=$rows['rto_place'];$rto_code=$rows['rto_code'];
}
return $rto_code."-".$rto_place;
}

function display_rto_fin_company($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM rto_fin where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$company_name=$rows['company_name'];
}
return $company_name;
}


function display_rto_fin($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM rto_fin where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$counter_staff=$rows['counter_staff'];
}
return $counter_staff;
}


function display_memo_no($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM customer_memo where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$memo_no=$rows['memo_no'];
}
return $memo_no;
}

function display_enquiry_initial_amount($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM enquiry where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$initial_amount=$rows['booking_amount'];
}
return $initial_amount;
}

function display_enquiry_no($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM enquiry where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$enquiry_no=$rows['enquiry_no'];
}
return $enquiry_no;
}


function display_color($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM color where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$color=$rows['color'];
}
return $color;
}

function display_employee_mobile($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM employee where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$mobile_no=$rows['mobile_no'];
}
return $mobile_no;
}



function display_parts_name($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM parts where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$parts_name=$rows['parts_name'];
}
return $parts_name;
}


function display_parts_category_part($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM parts where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$parts_category=$rows['parts_category'];
}
$queryui=mysqli_query($con,"SELECT * FROM parts_category where id='$parts_category'");
WHILE($rows=mysqli_fetch_array($queryui)){
$parts_category=$rows['parts_category'];
}
return $parts_category;
}

function display_parts_no($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM parts where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$parts_no=$rows['parts_no'];
}
return $parts_no;
}

function display_vehicle_category($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM vehicle_category where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$vehicle_category=$rows['vehicle_category'];
}
return $vehicle_category;
}



function display_parts_category($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM parts_category where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$parts_category=$rows['parts_category'];
}
return $parts_category;
}

function display_supplier_a($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM buyers where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$company_name=$rows['company_name'];
}
return $company_name;
}

function display_supplier_mobile_no($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM suppliers where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$mobile_no=$rows['mobile_no'];
}
return $mobile_no;
}

function display_supplier($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM suppliers where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$company_name=$rows['company_name'];
}
return $company_name;
}

function display_variant($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM variant where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$variant=$rows['variant'];
}
return $variant;
}

function display_vehicle_model($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM vehicle_model where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$vehicle_model=$rows['vehicle_model'];
}
return $vehicle_model;
}

function display_designation($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM designation where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$designation=$rows['designation'];
}
return $designation;
}

function display_department($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM department where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$department=$rows['department'];
}
return $department;
}


function display_network_type($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM network_type where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$network_type=$rows['network_type'];
}
return $network_type;
}

function display_location($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM location where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$location=$rows['location'];
}
return $location;
}

function display_network_code($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM network where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$network=$rows['network'];$code=$rows['code'];
}
return $code;
}

function display_network($id) {
global $con;
$queryui=mysqli_query($con,"SELECT * FROM network where id='$id'");
WHILE($rows=mysqli_fetch_array($queryui)){
$network=$rows['network'];
}
return $network;
}

function display_datetime($date) {
global $con;

if($date=="0000-00-00 00:00:00.000000")
{
    $date="";
    return $date;
}
else
{
    
}
$date = date('d/m/Y h:i A',strtotime($date));
return $date;
}

function display_date($date) {
global $con;
if($date=="0000-00-00" || $date=="")
{
    $date="";
}
else
{
    $date = date('d/m/Y',strtotime($date));
}

return $date;
}
?>