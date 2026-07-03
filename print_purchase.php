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
                                            <!--<th align="center">Pur Approval</th>-->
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
                                    <!--<td align="center"> -->
                                    <!--    <?php if($purchase_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> -->
                                    <!--    <br><i style="font-size: 11px;"><?php echo display_datetime($purchase_approved_on);?>-->
                                    <!--</td> -->
                                    <td align="center"> 
                                        <?php if($md_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?>
                                        <br><i style="font-size: 11px;"><?php echo display_datetime($md_approved_on);?>
                                    </td> 
                                    </tr>
                                  </tbody>
                                </table>
<?php
$querys=mysqli_query($con,"SELECT * FROM purchase_items where p_id='$p_id' ORDER BY id ASC");
$count=mysqli_num_rows($querys);
if($count!="0"){
?>
                                 <h3>Tendered Items</h3>
                                <table border="1" width="100%" class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <!--<th>Scehdule</th>-->
                            <th>Category</th>
                            <th>Name</th>
                            <th>Qty</th>
                            <th>Unit</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_items where p_id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$i_id=$rows['id'];
$p_id=$rows['p_id']; 
$site_id=$rows['site_id']; 
$schedule_id=$rows['schedule_id']; 
$items_id=$rows['items_id']; 
$quantity=$rows['quantity']; $a_quantity=$rows['a_quantity']; 
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <!--<th><?php echo display_site_schedule($schedule_id);?></th>-->
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?></td>
                            <td align="center"><?php echo $a_quantity; ?></td>
                            <td  align="center"><?php echo display_item_unit($items_id);?></td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
<?php } ?>

<br>
<?php
$querys=mysqli_query($con,"SELECT * FROM purchase_items_non where p_id='$p_id' ORDER BY id ASC");
$count=mysqli_num_rows($querys);
if($count!="0"){
?>
                                 <h3>Non Tendered Items</h3>
                                <table border="1" width="100%" class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Name</th><th>Type</th>
                            <th>Qty</th>  <th>Unit</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_items_non where p_id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$i_id=$rows['id'];
$p_id=$rows['p_id'];$type=$rows['type'];  
$items_id=$rows['items_id']; $unit=$rows['unit']; 
$quantity=$rows['quantity']; $a_quantity=$rows['a_quantity']; 
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo $items_id; ?></td>
                            <td><?php echo $type;?></td>
                            <td><?php echo $a_quantity; ?></td>
                             <td><?php echo display_uom($unit);?></td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
<?php } ?>       
    </body>
</html>