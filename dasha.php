 <div class="row">
                                    <!-- col -->
                                    <div class="col-md-12">
                                  
                                        
                                         <section class="tile">
            
                                            <!-- tile header -->
                                            <div class="tile-header dvd dvd-btm">
                                                <h1 class="custom-font"><strong>Labourer Payment Request     </strong>
                                                
                                                <table class="table table-custom"\>
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>Labourer</th>
                            <th>Site</th>
                            <th>Amount</th>
                            <th>Approved Amount</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Approved By</th><th>Ledger</th>
                            <th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM labourer_payment_request where approval='0' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$site_id=$rows['site_id'];$id=$rows['id'];
$dated=$rows['dated'];
$l_id=$rows['l_id'];
$amount=$rows['amount'];
$approved_amount=$rows['approved_amount'];
$remarks=$rows['remarks'];
$created_by=$rows['created_by'];
$approval=$rows['approval'];
$approved_by=$rows['approved_by'];
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo display_labourer($l_id);?></td>
<td><?php echo display_site($site_id);?></td>
<td><?php echo $amount;?></td>
<td><?php echo $approved_amount;?></td>
<td><?php if($approval=="0"){ echo "Not Approved"; } else{ echo "Approved"; } ?></td>
<td><?php echo display_employee($created_by);?></td>
<td><?php echo display_employee($approved_by);?></td>
<td><a class="btn btn-warning btn-xs" target="_blank" href="ledger_led_entries.php?l_id=<?php echo $l_id;?>">View Ledger</a></td>
</tr>
<?php  } ?>
		
		

                                        </tbody>
                                    </table>
                                               
                                            </div>
                                            <!-- /tile header -->
            
                                            <!-- tile body -->
                                          
                                            <!-- /tile body -->
            
                                        </section>
                                        
                                        <section class="tile">
            
                                            <!-- tile header -->
                                            <div class="tile-header dvd dvd-btm">
                                                <h1 class="custom-font"><strong>Due Payment List</strong></h1>
                                             
                                            </div>
                                            <!-- /tile header -->
            
                                            <!-- tile body -->
                                            <div class="tile-body table-custom">
            
                                                <div class="table-responsive">
                                                   <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>PNo</th>
                            <th>Purchase No</th>
                            <th>Quote Ref No</th>
                            <th>Site</th>
                            <th>Supplier</th>
                            <th>Due Date</th><th>Days</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_order ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$po_id=$rows['id'];
$dated=$rows['dated'];
$po_no=$rows['po_no']; 
$purchase_no=$rows['purchase_no']; 
$dated=$rows['dated']; 
$quote_ref_no=$rows['quote_ref_no'];
$payment_terms=$rows['payment_terms'];
$delivery_date=$rows['delivery_date'];
$due_date=$rows['due_date'];
$supplier_id=$rows['supplier_id']; 
$site_id=$rows['site_id'];
$md_approval=$rows['md_approval'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];

$freight=$rows['freight'];
$loading=$rows['loading'];

    $der=mysqli_query($con,"SELECT SUM(total) as total from purchase_order_items where po_id='$po_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $total=$rows['total'];
    }
    $der=mysqli_query($con,"SELECT SUM(total) as total from purchase_order_items_non where po_id='$po_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $total2=$rows['total'];
    }
    $total=$total2+$total+$freight+$loading; 

    $der=mysqli_query($con,"SELECT SUM(amount) as amount from po_payments where po_id='$po_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $amount=$rows['amount'];
    }
    
    $balance=$total-$amount;
    if($balance!=0){
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo $po_no;?></td>
<td><?php echo $purchase_no;?></td>
<td><?php echo $quote_ref_no;?></td>
<td><?php echo display_site($site_id);?></td>
<td><?php echo display_supplier($supplier_id);?></td>
<td><?php echo display_date($due_date);?></td>
<td style="color:red"><?php
$date1 = new DateTime($due_date);
$date2 = new DateTime($today);
$interval = $date1->diff($date2);
echo $interval->days; 
?></td>
<td><?php echo display_amount($total);?></td>
<td style="color:green"><?php echo display_amount($amount);?></td>
<td style="color:red"><?php echo display_amount($balance);?></td>
</tr>
<?php }  } ?>
		
		

                                        </tbody>
                                    </table>
                                                </div>
            
                                            </div>
                                            <!-- /tile body -->
            
                                        </section>
                                    </div>
                                    <!-- /col -->
                                  
                                </div>