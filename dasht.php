 <div class="row">
                                    <!-- col -->
                                    <div class="col-md-12">
                                        <!-- tile -->
                                        <section class="tile">
            
                                            <!-- tile header -->
                                            <div class="tile-header dvd dvd-btm">
                                                <h1 class="custom-font"><strong>Project </strong>Progress</h1>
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
                                   
$querys=mysqli_query($con,"SELECT * FROM purchase where tender_approval=0 ORDER BY id DESC");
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
                                        <!-- /tile -->
                                    </div>
                                    <!-- /col -->
                                    <div class="col-md-12">
                                        <h3>Labourer Attendance</h3>
                                         <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>Labour Type</th>
                            <th>Nos</th>
                            <th>Unit</th>
                            <th>Total</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  
$sno=1;
$der = mysqli_query($con,"SELECT DISTINCT site_id,labour_type,unit from labourer_attendance where dated='$today'");
WHILE($rows=mysqli_fetch_array($der)){
$site_id=$rows['site_id'];
$labour_type=$rows['labour_type'];
$unit=$rows['unit'];

$queryfs=mysqli_query($con,"SELECT SUM(nos) as nos,SUM(total) as total FROM labourer_attendance where dated='$today' AND unit='$unit' AND site_id='$site_id' AND labour_type='$labour_type'");
WHILE($rows=mysqli_fetch_array($queryfs)){
$nos=$rows['nos'];
$total=$rows['total'];
}
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_date($dated);?></td>
                            <th><?php echo display_labour_type($labour_type);?></th>
                            <td><?php echo $nos;?> </td>
                            <td><?php echo display_uom($unit);?></td>
                            <td><?php echo $total;?> </td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <h3>Payment Request</h3>
                                         <table class="table table-custom" id="advanced-usage">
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
                                </tr>
                                
                                <?php  } ?>
		
		

                                        </tbody>
                                    </table>
                                    </div>
                                    
                                    <div class="col-md-12">
                                         <div class="tile-header dvd dvd-btm">
                                                <h1 class="custom-font"><strong>Returnable </strong>Summary</h1>
                                             </div>
                                        <!--<h3>Returnable Summary</h3>-->
                                         <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th><th>Site</th><th>Labourer</th>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Work Quantity</th>
                            <th>Diff Quantity</th>
                            <th>Unit</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1"; $total_paid="0";
                                 

                                $query1=mysqli_query($con,"SELECT DISTINCT items_id,site_id,l_id FROM outward_items_returnable  ORDER BY id DESC");
                                 WHILE($rows=mysqli_fetch_array($query1)){
                                    $items_id=$rows['items_id'];$site_id=$rows['site_id'];$l_id=$rows['l_id'];
                                    
                                    $querys=mysqli_query($con,"SELECT SUM(quantity) as quantity  FROM outward_items_returnable where l_id='$l_id' AND items_id='$items_id' AND site_id='$site_id' ORDER BY id DESC");
                                    WHILE($rows=mysqli_fetch_array($querys)){
                                    $quantity=$rows['quantity'];
                                    }
                                    
                                    $querys=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM labourer_entry_items where labourer_id='$l_id' AND items_id='$items_id' AND site_id='$site_id' ORDER BY id ASC");
                                    WHILE($rows=mysqli_fetch_array($querys)){
                                    $work_quantity=$rows['quantity'];
                                    }
                                ?>					
                                <tr>
                                <td><?php echo $sno;$sno=$sno+1;?></td>
                                <td><?php echo display_site($site_id);?></td>
                                 <td><?php echo display_labourer($l_id);?></td>
                                <td><?php echo display_item($items_id);?></td>
                                <td><?php echo $quantity;?></td>
                                <td><?php echo $work_quantity;?></td>
                                <td><?php echo $quantity-$work_quantity;?></td>
                                <td><?php echo display_item_unit($items_id);?></td>
                                					        
                                </td>
                                </tr>
                                <?php  } ?>
                                		
		
    
                                        </tbody>
                                    </table>
                                    </div>
                                </div>