<html>
    <head>
        <style>
                  table {
                        border-collapse: collapse;
                    }
                  td.head
                  {
                  font-size:18px;
                 font-weight: bold;
                  }
                 td
                  {
                  font-size:16px;
                  padding:3px;
                  }
        </style>
        <style>
            #bg-text
            {
                left: 4%;
                top: 30%;
                z-index: -1;
                position: absolute;
                color: lightgrey;
                font-size: 120px;
                transform: rotate(300deg);
                -webkit-transform: rotate(300deg);
            }
        </style>
    </head>
<?php
include('connection.php');include('functions.php');
function convert_number($number) 
{ 
    if (($number < 0) || ($number > 999999999)) 
    { 
    throw new Exception("Number is out of range");
    } 

    $Gn = floor($number / 10000000);  /* Millions (giga) */ 
    $number -= $Gn * 10000000;
     $Ln = floor($number / 100000);  /* Lakhs(giga) */ 
    $number -= $Ln * 100000;  
    $kn = floor($number / 1000);     /* Thousands (kilo) */ 
    $number -= $kn * 1000; 
    $Hn = floor($number / 100);      /* Hundreds (hecto) */ 
    $number -= $Hn * 100; 
    $Dn = floor($number / 10);       /* Tens (deca) */ 
    $n = $number % 10;               /* Ones */ 

    $res = ""; 

    if ($Gn) 
    { 
        $res .= convert_number($Gn) . " Crore"; 
    } 
       if ($Ln) 
    { 
       $res .= (empty($res) ? "" : " ") . 
            convert_number($Ln) . " Lakhs"; 
    } 


    if ($kn) 
    { 
        $res .= (empty($res) ? "" : " ") . 
            convert_number($kn) . " Thousand"; 
    } 

    if ($Hn) 
    { 
        $res .= (empty($res) ? "" : " ") . 
            convert_number($Hn) . " Hundred"; 
    } 

    $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
        "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
        "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", 
        "Nineteen"); 
    $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
        "Seventy", "Eigthy", "Ninety"); 

    if ($Dn || $n) 
    { 
        if (!empty($res)) 
        { 
            $res .= " and "; 
        } 

        if ($Dn < 2) 
        { 
            $res .= $ones[$Dn * 10 + $n]; 
        } 
        else 
        { 
            $res .= $tens[$Dn]; 

            if ($n) 
            { 
                $res .= "-" . $ones[$n]; 
            } 
        } 
    } 

    if (empty($res)) 
    { 
        $res = "zero"; 
    } 

    return $res; 
} 

$po_id = $_GET['po_id'];
$querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$po_id=$rows['id'];
$dated=$rows['dated'];
$po_no=$rows['po_no']; $notes=$rows['notes'];
$purchase_no=$rows['purchase_no']; 
$dated=$rows['dated']; $p_id=$rows['p_id']; 
$supplier_id=$rows['supplier_id']; 
$site_id=$rows['site_id'];$pq_id=$rows['pq_id'];
$md_approval=$rows['md_approval'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];
$quote_ref_no=$rows['quote_ref_no'];
$payment_terms=$rows['payment_terms'];
$delivery_date=$rows['delivery_date'];
$po_created_by=$rows['created_by'];$po_created_at=$rows['created_at'];
}

$querys=mysqli_query($con,"SELECT * FROM network where id='$site_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$site_incharge=$rows['site_incharge'];
$site_address=$rows['address'];
$site_contact_no=$rows['contact_no'];
}

                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where id='$pq_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $terms=$rows['terms']; $payment_terms=$rows['notes'];
                                            }
                                            
$querys=mysqli_query($con,"SELECT * FROM purchase where id='$p_id'"); 
WHILE($rows=mysqli_fetch_array($querys)){
$created_by=$rows['created_by'];
}
?>
    <body onload="window.print()">
        <?php if($md_approval=="0"){ ?>
            <div id="background">
                <center><p id="bg-text">Not Approved</p></center>
        	</div>
        <?php } ?>
        <?php if($md_approval=="2"){ ?>
            <div id="background">
                <center><p id="bg-text">PO Cancelled</p></center>
        	</div>
        <?php } ?>
        <div>
            
        </div>
        <center><h2>Purchase Order</h2></center>
        	 <div  style="border:1px solid black" >
        	     <table border="1" width="100%">
        	         <tr>
            	         <td width="20%">
            	             <img style="width: 100px;" src="https://rkresilient.com/assets/img/logo/RK%20logo.png">
            	         </td>
            	         <td width="80%">
            	                <center>
            	                     <b style="font-size:28px"> R.Krishnamurthy Construction Private Limited</b><br>
            	                     Old No 188 B, New No 283,
            	                     Sapthamalika Appartment, 2nd Floor,  <br>
            	                     Taylors road, 2E, Front Block, 
            	                     Poonamallee High Road, Kilpauk-600010 <br>
            	                     Mob No : 7373097234 | GST No : 33AAOCR6572R1ZE | www.rkresilient.com	
    			
            	                 </center>
            	         </td>
        	         </tr>
        	     </table>
        	     
        	     <table width="100%" border="1">
        	         <tr>
        	             <td>
        	                  PO No. :  <?php echo $po_no;?>  
        	             </td>
        	             <td>
        	                  PR Date. : <?php echo display_date($dated);?>
        	             </td>
        	         </tr>
        	         <tr>
        	             <td style="width:50%">
        	                 <b><u>Details of Receiver (Bill To)</u></b> <br>
        	                 <b style="font-size:13px">R.Krishnamurthy Construction Private Limited</b> <br>
        	                     Old No 188 B, New No 283, <br>
        	                     Sapthamalika Appartment, 2nd Floor, <br>
        	                     Near Taylour Road Bus Stop,  <br>
        	                     Poonamallee High Road, Kilpauk-600010 <br>
        	                     www.rkresilient.com	
        	             </td>
        	             <td style="width:50%">
        	                 <b><u>Details of Consignee (Ship To)</u></b> <br> <br>
        	                 <?php
        	                 $querys=mysqli_query($con,"SELECT * FROM network where id='$site_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$site_incharge=$rows['site_incharge'];$network=$rows['network'];
$site_address=$rows['address'];$site_address2=$rows['address2'];$site_address3=$rows['address3'];
$site_contact_no=$rows['contact_no'];
}
        	                 ?>
        	                    <?php echo $network; ?> <br>
        	                    <?php echo $site_address; ?>,<br>
        	                    <?php echo $site_address2; ?>,<br>
        	                    <?php echo $site_address3; ?>
        	                    <br>
        	                    <b><u>Kind Attention</u></b><br>
        	                    
        	                    <?php
        	                    $queryss=mysqli_query($con,"SELECT * FROM employee where id='$created_by' ORDER BY id ASC");
                                WHILE($rows=mysqli_fetch_array($queryss)){
                                $emp_code=$rows['emp_code']; 
                                $emp_name=$rows['emp_name'];
                                $mobile_no=$rows['mobile_no']; 
                                }
        	                    ?>
        	                    <b> Name</b>  : <?php echo $emp_name; ?><br>
        	                    <b> Contact</b>  : <?php echo $mobile_no; ?><br>
        	             </td>
        	             
        	         </tr>
        	     </table>
        	     <?php
        	        $querys=mysqli_query($con,"SELECT * FROM suppliers where id='$supplier_id' ORDER BY id ASC");
                    WHILE($rows=mysqli_fetch_array($querys)){
                    $id=$rows['id'];
                    $company_name=$rows['company_name']; 
                    $contact_name=$rows['contact_name']; 
                    $address=$rows['address'];
                    $city=$rows['city'];
                    $mobile_no=$rows['mobile_no']; 
                    $mobile_no2=$rows['mobile_no2']; 
                    $email_id=$rows['email_id']; 
                    $pan_no=$rows['pan_no']; 
                    $gst_no=$rows['gst_no']; 
                    $bank_details=$rows['bank_details']; 
                    $status=$rows['status'];
                    }
        	     ?>
        	     <table width="100%" border="1">
        	         <tr>
        	             <td style="width:40%"><b>To<br></b>
        	                 <b style="font-size:14px"><?php echo $company_name;?></b><br>
        	                 <?php echo $address;?>,
        	                 <?php echo $city;?><br>
        	                 <b>Mobile No :</b> <?php echo $mobile_no;?><br>
        	                 <b>Email Id :</b> <?php echo $email_id;?><br>
        	                   <b>PAN No  :</b> <?php echo $pan_no;?><br>
        	                 <b>GST No  :</b> <?php echo $gst_no;?><br>
        	             </td>
        	             <td style="width:70%">
        	               <table width="100%">
        	                   <tr>
        	                       <td>
        	                           Quote reference
        	                       </td>
        	                       <td>
        	                           : <?php echo $quote_ref_no;?>
        	                       </td>
        	                   </tr>
        	                   <tr>
        	                       <td>
        	                           Payment Terms
        	                       </td>
        	                       <td>
        	                           : <?php echo $payment_terms;?>
        	                       </td>
        	                   </tr>
        	                    <tr>
        	                       <td>
        	                           Delivery Schedule

        	                       </td>
        	                       <td>
        	                           : <?php echo display_date($delivery_date);?>
        	                       </td>
        	                   </tr>
        	                   <tr>
        	                       <td>
        	                           Kind Attention

        	                       </td>
        	                       <td>
        	                           : <?php echo $contact_name;?>
        	                       </td>
        	                   </tr>
        	                   <tr>
        	                       <td>
        	                           Email

        	                       </td>
        	                       <td>
        	                           : <?php echo $email_id;?>
        	                       </td>
        	                   </tr>
        	                   <tr>
        	                       <td>
        	                           Mobile No

        	                       </td>
        	                       <td>
        	                           : <?php echo $mobile_no;?>
        	                       </td>
        	                   </tr>
        	               </table>
        	                  
        	             </td>
        	         </tr>
        	     </table>
        	     <table border="1" width="100%">
        	         <tr>
        	             <td><b>Sno</b></td>
        	             <td><b>Product</b></td>
        	             <td><b>Uom</b></td>
        	             <td><b>Quantity</b></td>
        	             <td><b>Unit Price</b></td>
        	             <td><b>Tax</b></td>
        	             <td align="right"><b>Total</b></td>
        	         </tr>
        	         <tr>
        	                <?php  $sno="1"; 
        	                $querys=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$po_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($querys)){
                            $items_id=$rows['items_id'];
                            $quantity=$rows['quantity'];
                            $rate=$rows['rate'];
                            $sub_total=$rows['sub_total'];
                            $tax_rate=$rows['tax_rate'];
                            $tax_total=$rows['tax_total'];
                            $total=$rows['total'];
        	                ?>
        	                <tr>
        	                       <td><?php echo $sno;$sno=$sno+1;?></td>
        	                       <td><?php echo display_item($items_id); ?></td>
        	                       <td><?php echo display_item_unit($items_id); ?></td>
        	                       <td><?php echo $quantity;?></td>
        	                       <td><?php echo display_amount($rate);?></td>
        	                       <td><?php echo display_amount($tax_rate);?></td>
        	                       <td align="right"><?php echo display_amount($total);?></td>
        	                </tr>
        	                <?php } ?>
        	                <?php  $sno="1"; 
        	                $querys=mysqli_query($con,"SELECT * FROM purchase_order_items_non where po_id='$po_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($querys)){
                            $items_id=$rows['items_id'];$p_items_id=$rows['p_items_id'];
                            $quantity=$rows['quantity'];
                            $rate=$rows['rate'];
                            $sub_total=$rows['sub_total'];
                            $tax_rate=$rows['tax_rate'];
                            $tax_total=$rows['tax_total'];
                            $total=$rows['total'];
        	                ?>
        	                <tr>
        	                       <td><?php echo $sno;$sno=$sno+1;?></td>
        	                       <td><?php echo $items_id; ?></td>
        	                       <td><?php echo display_item_unit_non($p_items_id); ?></td>
        	                       <td><?php echo $quantity;?></td>
        	                       <td><?php echo display_amount($rate);?></td>
        	                       <td><?php echo display_amount($tax_rate);?></td>
        	                       <td align="right"><?php echo display_amount($total);?></td>
        	                </tr>
        	                <?php } ?>
        	                
        	               
                            
                            
        	         </tr>
        	     </table>
        	                <?php
                            $querys=mysqli_query($con,"SELECT SUM(sub_total) as sub_total,SUM(tax_total) as tax_total,SUM(total) as total FROM purchase_order_items where po_id='$po_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($querys)){
                            $sub_total=$rows['sub_total'];
                            $tax_total=$rows['tax_total'];
                            $total=$rows['total'];
                            }
                            
                            $querys=mysqli_query($con,"SELECT SUM(sub_total) as sub_total,SUM(tax_total) as tax_total,SUM(total) as total FROM purchase_order_items_non where po_id='$po_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($querys)){
                            $sub_total1=$rows['sub_total'];
                            $tax_total1=$rows['tax_total'];
                            $total1=$rows['total'];
                            }
                            
                            $sub_total = $sub_total+$sub_total1;
                            $tax_total = $tax_total+$tax_total1;
                            $total = $total+$total1;
                            
                                $value=0;
                                $quersdys=mysqli_query($con,"SELECT sum(value) as value FROM purchase_quotations_other_charges where supplier_id='$supplier_id' AND p_id='$p_id' AND purchase_quotations_id='$pq_id' ORDER BY id ASC");
                                WHILE($rows=mysqli_fetch_array($quersdys)){
                                $value=$rows['value'] ?? 0;
                                }
                                          
                            $total=   (float)$total+(float)$value;       
                            ?>
                            <table width="100%" border="1">
                                <tr>
                                    <td rowspan="6" style="font-size:12px" width="60%">
                                        <b>Supplier Terms & Conditions</b><br>
                                            <?php echo nl2br(htmlspecialchars($terms)); ?>	
                                    </td>
                                    <td align="right">
                                            Sub Total
                                    </td>
                                    <td align="right">
                                            <?php echo display_amount($sub_total);?>
                                    </td>
                                    
                                </tr>
                                <tr>
                                    <td align="right">
                                            Tax Total
                                    </td>
                                    <td align="right">
                                            <?php echo display_amount($tax_total);?>
                                    </td>
                                 </tr>
                                 <?php
                                                                $fert="SELECT * FROM purchase_quotations_other_charges where supplier_id='$supplier_id' AND p_id='$p_id' AND purchase_quotations_id='$pq_id' ORDER BY id ASC";
                                                                $quersdys=mysqli_query($con,$fert);
                                                                WHILE($rows=mysqli_fetch_array($quersdys)){
                                                                    $charges_id=$rows['charges_id'];
                                                                $value=$rows['value'] ?? 0;
                                                                
                                                                 $querydf = mysqli_query($con, "SELECT * FROM other_charges_master where id='$charges_id' ORDER BY id ASC");
                                                                    while($rows = mysqli_fetch_array($querydf)){
                                                                    $other_charges_master = $rows['other_charges_master'];
                                                                 }
                                                               
                                 ?>
                                 <tr>
                                    <td align="right">
                                            <?php echo $other_charges_master;?>
                                    </td>
                                    <td align="right">
                                            <?php echo display_amount($value);?>
                                    </td>
                                 </tr>
                                 <?php } ?>
                                
                                 <tr>
                                     <td align="right">
                                           Total
                                    </td>
                                    <td align="right">
                                            <?php echo display_amount($total);?>
                                    </td>
                                 </tr>
                                 <tr>
                                     <td colspan="4">
                                         <b>Rupees:</b> <?php

                                    $cheque_amt = $total; 
                                    try
                                        {
                                        echo convert_number($cheque_amt);
                                        }
                                    catch(Exception $e)
                                        {
                                        echo $e->getMessage();
                                        }
                                    ?> Only 
                                     </td>
                                 </tr>
                                 <tr>
                                     <td colspan="4">
                                        <i style="font-size:12px">Prepared By: <?php echo display_employee($po_created_by);?>,<?php echo display_datetime($po_created_at);?></i>
                                     </td>
                                 </tr>
                            </table>
                            
                            <table width="100%">
                                <tr>
                                    <td align="right">
                                        <br><br><br>
                                        <b>Authorised Signatory</b>
                                    </td>
                                </tr>
                            </table>
        	 </div>    
                         
    </body>
</html>