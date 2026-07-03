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
                  }
        </style>
    </head>
<?php
include('connection.php');include('functions.php');
$l_id=$_GET['l_id'];
                                                $query=mysqli_query($con,"SELECT * FROM labourer_entry where id='$l_id' ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$dated=$rows['dated'];
                                                $site_id=$rows['site_id']; 
                                                $site_schedule_id=$rows['site_schedule_id'];
                                                $labourer_id=$rows['labourer_id'];
                                                $total=$rows['total'];
                                                
                                                $equipment=$rows['equipment'];
                                                $fuel=$rows['fuel'];
                                                $others=$rows['others'];
                                                
                                                
                                                $l_total=$rows['total'];
                                                
                                                $l_equipment=$rows['equipment'];
                                                $l_fuel=$rows['fuel'];
                                                $l_others=$rows['others'];
                                                
                                                $notes=$rows['notes'];
                								}
?>
<center>
    <table border="1" width="90%">
        <tr>
            <td width="50%"><b>Date :</b></td>
            <td width="50%"><?php echo display_date($dated);?></td>
        </tr>
        <tr>
            <td width="50%"><b>Site :</b></td>
            <td width="50%"><?php echo display_site($site_id);?></td>
        </tr>
        <tr>
            <td width="50%"><b>Schedule :</b></td>
            <td width="50%"><?php echo display_site_schedule($site_schedule_id);?></td>
        </tr>
        <tr>
            <td width="50%"><b>Labourer :</b></td>
            <td width="50%"><?php echo display_labourer($labourer_id);?></td>
        </tr>
        <tr>
            <td width="50%"><b>Total :</b></td>
            <td width="50%"><?php echo $total;?></td>
        </tr>
        <tr>
            <td width="50%"><b>Equipment Cost :</b></td>
            <td width="50%"><?php echo $equipment;?></td>
        </tr>
        <tr>
            <td width="50%"><b>Fuel Cost :</b></td>
            <td width="50%"><?php echo $fuel;?></td>
        </tr>
        <tr>
            <td width="50%"><b>Others :</b></td>
            <td width="50%"><?php echo $others;?></td>
        </tr>
    </table>
</center>
<br>
<h3>Rate Work Cost</h3>
<table class="table table-custom" border="1" width="100%">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Scehdule</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Actual Qty</th>
                            <th>Total Raised Qty</th>
                            <th>Qty</th>
                            
                            <th>Unit</th>
                            <th>Work</th>
                            <th>Amount</th>
                            <th>Total</th>
                            <th>Total Work Quantity</th>
                            <th>Outward Quantity</th>
                            <th>Diff</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";  $work_id=""; $total_amount=0;
$querysd=mysqli_query($con,"SELECT * FROM labourer_entry_items where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querysd)){
$id=$rows['id'];$i_id=$rows['id'];
$l_id=$rows['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$rows['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$rows['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$rows['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$notes=$rows['notes']; $notes=mysqli_real_escape_string($con,$notes);
$specification=$rows['specification']; $specification=mysqli_real_escape_string($con,$specification);
$quantity=$rows['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$items_id=$rows['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$actualreq_quantity="";
$work_id=$rows['work_id'];
$amount=$rows['amount'];
$total=$rows['total'];
$total_amount = $total+$total_amount;

$queryssa=mysqli_query($con,"SELECT * FROM site_items where site_schedule_id='$site_schedule_id' AND site_id='$site_id' AND items_id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$actualreq_quantity=$rows['quantity'];
}
$raised_qty="";$raised_qtybf="";$raised_qtyaf="";
$queryssa=mysqli_query($con,"SELECT SUM(quantity) as raised_qty FROM labourer_entry_items where site_id='$site_id' AND site_schedule_id='$site_schedule_id' AND items_id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$raised_qtybf=$rows['raised_qty'];
}
$raised_qtybf=round($raised_qtybf,2);

    $der=mysqli_query($con,"SELECT id FROM item where link_item='$items_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $supply_item=$rows['id'];
    }
    
    $querys=mysqli_query($con,"SELECT SUM(quantity) as quantity  FROM outward_items where l_id='$labourer_id' AND items_id='$supply_item' AND site_id='$site_id' ORDER BY id DESC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $supply_quantity=$rows['quantity'];
    }
    
    $querys=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM labourer_entry_items where labourer_id='$labourer_id' AND items_id='$items_id' AND site_id='$site_id' ORDER BY id ASC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $work_quantity=$rows['quantity'];
    }


?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_site_schedule($site_schedule_id);?></td>
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?>
                            <?php if($specification!=''){ echo "<br><i>"; echo $specification; echo "</i>"; } ?>
                            </td>
                            <td> <?php if($delete_f=="1"){ ?><?php echo $actualreq_quantity;?>  <?php } ?></td>
                            <td> <?php if($delete_f=="1"){ ?><?php echo $raised_qtybf;?>  <?php } ?></td>
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_item_unit($items_id);?></td>
                             <td><?php echo display_work_master($work_id);?></td>
                             <td><?php echo $amount;?>   </td>
                            <td><?php echo $total;?>  </td>
                            <td>
                                <?php echo $work_quantity;?>
                            </td>
                            <td>
                                <?php echo $supply_quantity;?>
                            </td>
                            <td>
                                <?php echo $supply_quantity-$work_quantity;?>
                            </td></tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
                                    <br>
<h3>Add NMR Cost</h3> 

<table class="table table-custom" border="1" width="100%">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>Work</th><th>Unit</th>
                            <th>Nos</th><th>Nature of Work</th>
                            <th>Amount</th>
                            <th>Total</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";  $total_lab = 0;
$querys=mysqli_query($con,"SELECT * FROM labourer_entry_works where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$dated=$rows['dated'];$i_id=$rows['id'];
$work_id=$rows['work_id'];
$quantity=$rows['quantity'];
$amount=$rows['amount'];
$nature_of_work=$rows['nature_of_work'];
$total=$rows['total']; $total_amount = $total_amount+$total;


?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_date($dated);?></td>
                            <th><?php echo display_work_master($work_id);?></th>
                            <th><?php echo display_item_unit_work($work_id);?></th>
                            <td><?php echo $quantity;?> </td><td><?php echo $nature_of_work;?> </td>
                            <td><?php echo $amount;?></td>
                            <td><?php echo $total;?> </td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                        <br>
                        <h3>Labourer Attendance</h3>
                        
                        <table class="table table-custom" border="1" width="100%">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>Labour Type</th>
                            <th>Nos</th>
                            <th>Unit</th>
                            <th>Rate</th>
                            <th>Total</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";   $total_att=0;
$querys=mysqli_query($con,"SELECT * FROM labourer_attendance where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$dated=$rows['dated'];
$i_id=$rows['id'];
$labour_type=$rows['labour_type'];
$nos=$rows['nos'];
$unit=$rows['unit'];
$rate=$rows['rate']; 
$total=$rows['total'];$total_att=$total_att+$total;
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_date($dated);?></td>
                            <th><?php echo display_labour_type($labour_type);?></th>
                            <td><?php echo $nos;?> </td>
                            <td><?php echo display_uom($unit);?></td>
                            <td><?php echo $rate;?> </td>
                            <td><?php echo $total;?> </td>
                          
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
 <br>
 
   <h3>Labourer Equipment</h3>
   
    <table class="table table-custom"  border="1" width="100%">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Equipment</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Rate</th>
                            <th>Amount</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";   $total_equip=0;
$querys=mysqli_query($con,"SELECT * FROM labourer_equipment where l_id='$l_id' AND type=1 ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$i_id=$rows['id'];
$equipmentn=$rows['equipment'];
$unit=$rows['unit'];
$quantity=$rows['quantity'];
$rate=$rows['rate'];
$amount=$rows['amount'];
$total_equip=$total_equip+$amount;
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo $equipmentn;?> </td>
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_uom($unit);?></td>
                            <td><?php echo $rate;?> </td>
                            <td><?php echo $amount;?> </td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                   <br> 
    <h3>Labourer Fuel</h3>   
    
    <table class="table table-custom" border="1" width="100%">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Rate</th>
                            <th>Amount</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";   $total_fuel=0;
$querys=mysqli_query($con,"SELECT * FROM labourer_equipment where l_id='$l_id' AND type=2 ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$i_id=$rows['id'];
$equipmentn=$rows['equipment'];
$unit=$rows['unit'];
$quantity=$rows['quantity'];
$rate=$rows['rate'];
$amount=$rows['amount'];
$total_fuel=$total_fuel+$amount;
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_uom($unit);?></td>
                            <td><?php echo $rate;?> </td>
                            <td><?php echo $amount;?> </td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
                                    <br>
                                      <h3>Labour Outturn</h3>
                                      
                                      
                                      <table class="table table-custom" border="1" width="100%">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Scehdule</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Work</th>
                            <th>Amount</th>
                            <th>Total</th> 
                            <th>Actual Amt</th>
                            <th>Diff</th>
                            <th>Rate/Rm</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";  $work_id=""; $total_amount=0;
$querysd=mysqli_query($con,"SELECT * FROM labourer_entry_items where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querysd)){
$id=$rows['id'];$i_id=$rows['id'];
$l_id=$rows['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$rows['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$rows['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$rows['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$notes=$rows['notes']; $notes=mysqli_real_escape_string($con,$notes);
$specification=$rows['specification']; $specification=mysqli_real_escape_string($con,$specification);
$quantity=$rows['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$items_id=$rows['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$actualreq_quantity="";
$work_id=$rows['work_id'];
$amount=$rows['amount'];
$total=$rows['total'];
$total_amount = $total+$total_amount;

?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_site_schedule($site_schedule_id);?></td>
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?>
                            <?php if($specification!=''){ echo "<br><i>"; echo $specification; echo "</i>"; } ?>
                            </td>
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_item_unit($items_id);?></td>
                             <td><?php echo display_work_master($work_id);?></td>
                             <td><?php echo $amount;?>   </td>
                            <td><?php echo $total;?>  </td>
                            <td>
                            <?php
                            $actual_total =  $l_total+$total_equip+$total_fuel+$l_others+$total_att;
                            echo $actual_total;
                            ?></td>
                            <td>
                                <?php echo $total-$actual_total; ?>
                            </td>
                            <td>
                                <?php echo round($actual_total/$quantity,2); ?>
                            </td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>