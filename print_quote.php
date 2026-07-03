<html>
    <head>
        <style>     
                body{
                    font-size: 12px;
                }
                  table {
                        border-collapse: collapse;
                    }
                  td.head
                  {
                  font-size:12px;
                 font-weight: bold;
                  }
                 td
                  {
                  font-size:12px;
                  }
        </style>
    </head>
<?php
include('connection.php');include('functions.php');
$p_id = $_GET['p_id'];
$querys=mysqli_query($con,"SELECT * FROM purchase where id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$dated=$rows['dated']; 
$site=$rows['site']; 
$site_id=$rows['site']; 
$notes=$rows['notes']; 
$status=$rows['status']; 
$created_by=$rows['created_by'];
$created_at=$rows['created_at']; 
$pm_approval=$rows['pm_approval']; 
$pm_approved_by=$rows['pm_approved_by']; 
$pm_approved_on=$rows['pm_approved_on']; 
$tender_approval=$rows['tender_approval']; 
$tender_approved_by=$rows['tender_approved_by']; 
$tender_approved_on=$rows['tender_approved_on']; 
$purchase_approval=$rows['purchase_approval']; 
$purchase_approved_by=$rows['purchase_approved_by']; 
$purchase_approved_on=$rows['purchase_approved_on'];
$md_approval=$rows['md_approval'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];
}
?>
    <body onload="window.print()">
        <center><h2>Purchase Items</h2></center>
                         <table border="1" width="100%" class="table table-custom">
                                        <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Site</th>
                                            <th>Notes</th>
                                            <th >Status</th>
                                            <th align="center">Raised By</th>
                                            <th align="center">PM Approval</th>
                                            <th align="center">Admin Approval</th>
                                            <th align="center">MD Approval</th>
						               </tr>
                                        </thead>
										<tbody>
			                        <tr>
                                    <td><?php echo display_date($dated);?></td>
                                    <td><?php echo display_site($site);?></td>
                                    <td><?php echo $notes;?></td>
                                    <td><?php echo display_status($status);?></td>
                                    <td align="center"><?php echo display_employee($created_by);?><br><i style="font-size: 11px;"><?php echo display_datetime($created_at);?></i></td>
                                    <td align="center"> 
                                        <?php if($pm_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
                                        <br><i style="font-size: 11px;"><?php echo display_datetime($pm_approved_on);?>
                                    </td> 
                                    
                                    <td align="center"> 
                                        <?php if($tender_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
                                        <br><i style="font-size: 11px;"><?php echo display_datetime($tender_approved_on);?>
                                    </td> 
                                    <td align="center"> 
                                        <?php if($md_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?>
                                        <br><i style="font-size: 11px;"><?php echo display_datetime($md_approved_on);?>
                                    </td> 
                                    </tr>
                                  </tbody>
                                </table>
         <h3>Comparision Chart</h3>
         <?php
$querys=mysqli_query($con,"SELECT * FROM purchase_items where p_id='$p_id' ORDER BY id ASC");
$count=mysqli_num_rows($querys);
if($count!="0"){
?>  <h3>Tendered Items</h3>
                                    <table width="100%" border="1" class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">Sno</th>
                                            <!--<th rowspan="2">Scehdule</th>-->
                                            <th rowspan="2">Category</th>
                                            <th rowspan="2">Name</th>
                                            <th rowspan="2">Approved Qty</th>
                                            <th rowspan="2">Rate</th>
                                            <th rowspan="2">Unit</th>
                                            <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            ?>
                                                <th colspan="4" align="center"><?php echo display_supplier($supplier_id);?></th>
                                            <?php } ?>
						               </tr>
						               <tr>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            ?>
                                                <td>Tax</td>
                                                <td>Rate</td>
                                                <td>Tax</td>
                                                <td>Total</td>
                                            <?php } ?>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_items where p_id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$i_id=$rows['id'];
$p_id=$rows['p_id']; 
$schedule_id=$rows['schedule_id']; 
$items_id=$rows['items_id']; 
$quantity=$rows['quantity']; 
$a_quantity=$rows['a_quantity']; 
$description=$rows['description'];
$rate=$rows['rate']; 


$queryssa=mysqli_query($con,"SELECT * FROM site_items where site_schedule_id='$schedule_id' AND site_id='$site_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$actualreq_quantity=$rows['quantity'];
}

$queryfs=mysqli_query($con,"SELECT * FROM item where id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryfs)){
$tax=$rows['tax']; 
}


?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <!--<td><?php echo display_site_schedule($schedule_id);?></td>-->
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?></td>
                          
                            <td style="color: green;font-weight: bold;"><center><?php echo $a_quantity;?></center></td>
                            <td><?php echo $rate;?></td>
                            <td><?php echo display_item_unit($items_id);?></td>
                            <?php
                            $queryxs=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($queryxs)){
                            $supplier_id=$rows['supplier_id']; $quote_id=$rows['id']; 
                            
                                 $rate=""; $tax_included="1";
                                 $rate="";
                                    $tax_total="";
                                    $total="";
                                $fert="SELECT * from quotation_items where p_items_id='$i_id' AND p_id='$p_id' AND site_id='$site_id' AND schedule_id='$schedule_id' AND items_id='$items_id'
                                AND quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                $der=mysqli_query($con,$fert);
                                WHILE($rows=mysqli_fetch_array($der)){
                                    $rate=$rows['rate'];
                                    $tax_total=$rows['tax_total'];
                                    $total=$rows['total'];
                                    $tax_included=$rows['tax_included'];
                                }
                            ?>
                                <td>
                                   <input type="checkbox" name="tax_included" <?php if($tax_included=="1"){ echo "Checked"; }?>> <i><?php echo $tax;?>%</i>
                                </td>
                                <td>
                                    <?php echo display_amount($rate);?>
                                </td>
                                 <td>
                                    <?php echo display_amount($tax_total);?>
                                </td>
                                <td>
                                    <?php echo display_amount($total);?>
                                </td>
                            <?php } ?>
                        
                            </tr>
<?php } ?>   
  <tr>
                                           <td colspan="6" align="right"><b>Sub Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            
                                            $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                            $der=mysqli_query($con,$fert);
                                            WHILE($rows=mysqli_fetch_array($der)){
                                                $rate=$rows['rate'];
                                                $tax_total=$rows['tax_total'];
                                                $total=$rows['total'];
                                                $tax_included=$rows['tax_included'];
                                            }
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo display_amount($tax_total);?></td>
                                                <td> <?php echo display_amount($total);?></td>
                                            <?php } ?>
						               </tr>
						                        <?php  
                                                $querydf = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                while($rows = mysqli_fetch_array($querydf)){
                                                    $other_charges_master_id = $rows['id'];
                                                    $other_charges_master = $rows['other_charges_master'];
                                                    $required = $rows['required'];
                                                       
                                                ?>
                                                        <tr>
                                                           <td colspan="6" align="right"><b><?php echo $other_charges_master;?></b></td>
                						                   <?php
                                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                                            WHILE($rows=mysqli_fetch_array($querys)){
                                                            $supplier_id=$rows['supplier_id']; $purchase_quotations_id=$rows['id'];
                                                                
                                                                $value=0;
                                                                $quersdys=mysqli_query($con,"SELECT * FROM purchase_quotations_other_charges where supplier_id='$supplier_id' AND p_id='$p_id' AND purchase_quotations_id='$purchase_quotations_id' AND charges_id='$other_charges_master_id' ORDER BY id ASC");
                                                                WHILE($rows=mysqli_fetch_array($quersdys)){
                                                                $value=$rows['value'] ?? 0;
                                                                }
                                                            ?>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td> <?php echo $value;?></td>
                                                            <?php } ?>
                						               </tr>
                                                <?php } ?>
						                <tr>
                                         <td colspan="6" align="right"><b>Notes</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT notes FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $notes=$rows['notes'];
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo $notes;?></td>
                                            <?php } ?>
						               </tr>
						               <tr>
                                           <td colspan="6" align="right"><b>Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            $freight=$rows['freight']; 
                                            $loading=$rows['loading'];
                                                
                                                 $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                                $der=mysqli_query($con,$fert);
                                                WHILE($rows=mysqli_fetch_array($der)){
                                                $rate=$rows['rate'];
                                                $tax_total=$rows['tax_total'];
                                                $total=$rows['total'];
                                                $tax_included=$rows['tax_included'];
                                                
                                                    $fert="SELECT SUM(value) as value from purchase_quotations_other_charges where purchase_quotations_id='$quote_id' AND  p_id='$p_id' AND supplier_id='$supplier_id'";
                                                    $der=mysqli_query($con,$fert);
                                                    WHILE($rows=mysqli_fetch_array($der)){
                                                    $other_value= $rows['value'] ?? 0;
                                                    }
                                            }
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td> <?php echo display_amount($total+$other_value);?></td>
                                            <?php } ?>
						               </tr>




                                        </tbody>
                                    </table> 
    <?php } ?>
    <?php
$querys=mysqli_query($con,"SELECT * FROM purchase_items_non where p_id='$p_id' ORDER BY id ASC");
$count=mysqli_num_rows($querys);
if($count!="0"){
?>
<h3>Non Tendered Items</h3>
<table width="100%" border="1" class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">Sno</th>
                                            <th rowspan="2">Name</th>
                                            <th rowspan="2">Type</th>
                                            <th rowspan="2">Approved Qty</th>
                                            <th rowspan="2">Unit</th>
                                            <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            ?>
                                                <th colspan="5" align="center"><?php echo display_supplier($supplier_id);?></th>
                                            <?php } ?>
						               </tr>
						               <tr>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            ?>
                                                <td>GST</td>
                                                <td>Tax %</td>
                                                <td>Rate</td>
                                                <td>Tax</td>
                                                <td>Total</td>
                                            <?php } ?>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_items_non where p_id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$i_id=$rows['id'];
$p_id=$rows['p_id']; 
$schedule_id=$rows['schedule_id']; 
$items_id=$rows['items_id']; 
$quantity=$rows['quantity']; 
$a_quantity=$rows['a_quantity']; 
$description=$rows['description']; 
$unit=$rows['unit']; 
$type=$rows['type'];

?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo $items_id;?></td>
                            <td><?php echo $type;?></td>
                            <td style="color: green;font-weight: bold;"><center><?php echo $a_quantity;?></center></td>
                            <td><?php echo display_uom($unit);?></td>
                            <?php
                            $queryxs=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($queryxs)){
                            $supplier_id=$rows['supplier_id']; $quote_id=$rows['id']; 
                            
                                 $rate=""; $tax_included="1";
                                 $rate="";
                                    $tax_total="";
                                    $total="";$tax_rate="";
                                $fert="SELECT * from quotation_items_non where p_items_id='$i_id' AND p_id='$p_id' AND site_id='$site_id' AND quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                $der=mysqli_query($con,$fert);
                                WHILE($rows=mysqli_fetch_array($der)){
                                    $rate=$rows['rate'];
                                    $tax_total=$rows['tax_total'];
                                    $total=$rows['total'];$tax_rate=$rows['tax_rate'];
                                    $tax_included=$rows['tax_included'];
                                }
                            ?>
                                <td>
                                   <input type="checkbox" name="tax_included" <?php if($tax_included=="1"){ echo "Checked"; }?>>
                                </td>
                                <td>
                                    <?php echo display_amount($tax_rate);?>
                                </td>
                                <td>
                                    <?php echo display_amount($rate);?>
                                </td>
                                 <td>
                                    <?php echo display_amount($tax_total);?>
                                </td>
                                <td>
                                    <?php echo display_amount($total);?>
                                </td>
                            <?php } ?>
                        
                            </tr>
<?php } ?>   
  <tr>
                                           <td colspan="5" align="right"><b>Sub Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            
                                            $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items_non where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                            $der=mysqli_query($con,$fert);
                                            WHILE($rows=mysqli_fetch_array($der)){
                                                $rate=$rows['rate'];
                                                $tax_total=$rows['tax_total'];
                                                $total=$rows['total'];
                                                $tax_included=$rows['tax_included'];
                                            }
                                            ?> <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo display_amount($tax_total);?></td>
                                                <td> <?php echo display_amount($total);?></td>
                                            <?php } ?>
						               </tr>
						               
						                        <?php  
                                                $querydf = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                while($rows = mysqli_fetch_array($querydf)){
                                                    $other_charges_master_id = $rows['id'];
                                                    $other_charges_master = $rows['other_charges_master'];
                                                    $required = $rows['required'];
                                                       
                                                ?>
                                                        <tr>
                                                           <td colspan="5" align="right"><b><?php echo $other_charges_master;?></b></td>
                						                   <?php
                                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                                            WHILE($rows=mysqli_fetch_array($querys)){
                                                            $supplier_id=$rows['supplier_id'];
                                                                
                                                                $value=0;
                                                                $quersdys=mysqli_query($con,"SELECT * FROM purchase_quotations_other_charges where supplier_id='$supplier_id' AND p_id='$p_id' AND purchase_quotations_id='$id' AND charges_id='$other_charges_master_id' ORDER BY id ASC");
                                                                WHILE($rows=mysqli_fetch_array($quersdys)){
                                                                $value=$rows['value'] ?? 0;
                                                                }
                                                            ?>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td> <?php echo $value;?></td>
                                                            <?php } ?>
                						               </tr>
                                                <?php } ?>
                                                
						               <tr>
                                           <td colspan="5" align="right"><b>Notes</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT notes FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $notes=$rows['notes'];
                                            ?>  <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo $notes;?></td>
                                            <?php } ?>
						               </tr>
						               <tr>
                                           <td colspan="5" align="right"><b>Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            $freight=$rows['freight'];
                                            $loading=$rows['loading'];
                                                
                                                 $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items_non where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                                $der=mysqli_query($con,$fert);
                                                WHILE($rows=mysqli_fetch_array($der)){
                                                $rate=$rows['rate'];
                                                $tax_total=$rows['tax_total'];
                                                $total=$rows['total'];
                                                $tax_included=$rows['tax_included'];
                                                
                                                    $fert="SELECT SUM(value) as value from purchase_quotations_other_charges where purchase_quotations_id='$quote_id' AND p_id='$p_id' AND supplier_id='$supplier_id'";
                                                    $der=mysqli_query($con,$fert);
                                                    WHILE($rows=mysqli_fetch_array($der)){
                                                    $other_value= $rows['value'] ?? 0;
                                                    }
                                                    
                                            }
                                            
                                                    
                                            ?>  <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td> <?php echo display_amount($total+$other_value);?></td>
                                            <?php } ?>
						               </tr>




                                        </tbody>
                                    </table> 

<?php } ?>
    </body>
</html>