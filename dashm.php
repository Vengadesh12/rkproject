 <div class="row">
                                    <!-- col -->
                                    <div class="col-md-12">
                                  
                                           <section class="tile">
            
                                            <!-- tile header -->
                                            <div class="tile-header dvd dvd-btm">
                                                <h1 class="custom-font"><strong>Pending </strong>Approval</h1>
                                             
                                            </div>
                                            <!-- /tile header -->
            
                                            <!-- tile body -->
                                            <div class="tile-body table-custom">
            
                                                <div class="table-responsive">
                                                    <table class="table table-custom" id="project-progress">
                                                        <thead>
                                                        <tr>
                                                           <th>Sno</th>
                                                            <th>Date</th> <th>Indent No</th>
                                                            <th>Site</th>
                                                            <th>Notes</th>
                                                            <th >Status</th>
                                                            <th align="center">Raised By</th>
                                                            <th align="center">PM/PD Approval</th>
                                                            <th align="center">Tender Approval</th>
                                                            <th align="center">Purchase Approval</th>
                                                            <th align="center">MD Approval</th>
                                							<th align="center">Options</th>	
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                             <?php  $sno="1";
                                   
$querys=mysqli_query($con,"SELECT * FROM purchase where md_approval=0 ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$dated=$rows['dated']; 
$site=$rows['site'];
$purchase_no=$rows['purchase_no']; 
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
$notes= (strlen($notes) > 10) ? substr($notes,0,10).'...' :$notes;
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo $purchase_no;?></td>
<td><?php echo display_site($site);?></td>
<td><?php echo $notes;?></td>
<td><?php echo display_status($status);?></td>
<td align="center"><?php echo display_employee($created_by);?></td>
<td align="center"> 
    <?php if($pm_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
   
</td> 

<td align="center"> 
    <?php if($tender_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 

</td> 
<td align="center"> 
    <?php if($purchase_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 

</td> 
<td align="center"> 
    <?php if($md_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?>
</td>
<th align="center"><a class="btn btn-danger btn-xs" href="add_purchase.php?p_id=<?php echo $id;?>">View Items</a></th>
</tr>
<?php  } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
            
                                            </div>
                                            <!-- /tile body -->
            
                                        </section>
                                        
                                        
                                            <section class="tile">
            
                                            <!-- tile header -->
                                            <div class="tile-header dvd dvd-btm">
                                                <h1 class="custom-font"><strong>Purchase Order Pending </strong></h1>
                                             
                                            </div>
                                            <!-- /tile header -->
            
                                            <!-- tile body -->
                                            <div class="tile-body table-custom">
            
                                                <div class="table-responsive">
                                                    <table class="table table-custom" id="project-progress">
                                                        <thead>
                                                        <tr>
                                                           <th>Sno</th>
                                                            <th>Date</th> <th>Indent No</th>
                                                            <th>Site</th>
                                                            <th>Notes</th>
                                                            <th >Status</th>
                                                            <th align="center">Raised By</th>
                                                            <th align="center">PM/PD Approval</th>
                                                            <th align="center">Tender Approval</th>
                                                            <th align="center">Purchase Approval</th>
                                                            <th align="center">MD Approval</th>
                                							<th align="center">Options</th>	
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                             <?php  $sno="1";
                                   
$querys=mysqli_query($con,"SELECT * FROM purchase where md_approval=1 ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$dated=$rows['dated']; 
$site=$rows['site'];
$purchase_no=$rows['purchase_no']; 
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
$notes= (strlen($notes) > 10) ? substr($notes,0,10).'...' :$notes;

$sel=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$id'");
$count=mysqli_num_rows($sel);
if($count==0)
{
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo $purchase_no;?></td>
<td><?php echo display_site($site);?></td>
<td><?php echo $notes;?></td>
<td><?php echo display_status($status);?></td>
<td align="center"><?php echo display_employee($created_by);?></td>
<td align="center"> 
    <?php if($pm_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
   
</td> 

<td align="center"> 
    <?php if($tender_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 

</td> 
<td align="center"> 
    <?php if($purchase_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 

</td> 
<td align="center"> 
    <?php if($md_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?>
</td>
<th align="center"><a class="btn btn-danger btn-xs" href="add_purchase.php?p_id=<?php echo $id;?>">View Items</a></th>
</tr>
<?php }  } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
            
                                            </div>
                                            <!-- /tile body -->
            
                                        </section>
                                        
                                         <section class="tile">
            
                                            <!-- tile header -->
                                            <div class="tile-header dvd dvd-btm">
                                                <h1 class="custom-font"><strong>Labourer Payment Request     </strong>
                                                
                                                <table class="table table-custom">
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
    $total=(float)$total2+(float)$total+(float)$freight+(float)$loading; 

    $der=mysqli_query($con,"SELECT SUM(amount) as amount from po_payments where po_id='$po_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $amount=$rows['amount'];
    }
    
    $balance=(float)$total-(float)$amount;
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