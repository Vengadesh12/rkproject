<?php
include '../connection.php';include '../functions.php';
$q = $_GET['q'];
?>

<table border="1" width="100%">
        	         <tr>
        	             <td><b>Sno</b></td>
        	             <td><b>Product</b></td>
        	             <td><b>Uom</b></td>
        	             <td><b>Quantity</b></td>
        	         </tr>
        	         <tr>
        	                <?php  $sno="1"; 
        	                $querys=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$q' ORDER BY id ASC");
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
        	                </tr>
        	                <?php } ?>
        	                
        	               
                            
                            
        	         </tr>