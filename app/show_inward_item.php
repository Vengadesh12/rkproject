<?php
$supplier_id = $_GET['supplier_id'];
$inward_id = $_GET['inward_id'];
$po_id = $_GET['po_id'];
$items_id = $_GET['items_id'];
include '../connection.php';include '../functions.php';
$ser=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
WHILE($rows=mysqli_fetch_array($ser)){
$req_quantity=$rows['quantity'];
}

$ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
WHILE($rows=mysqli_fetch_array($ser)){
$in_quantity=$rows['quantity'];
}

$ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward_excess where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
WHILE($rows=mysqli_fetch_array($ser)){
$in_quantity_excess=$rows['quantity'];
}

$bal_qty=$req_quantity-$in_quantity;
?>

                                <div class="col s12">
                                <div class="setting-box  center">
                                <lable style="color:black">PO Quantity*</lable>
                                <input type="text" class="form-control" value="<?php echo $req_quantity;?> - <?php echo display_item_unit($items_id);?>" readonly id="exampleInput">
                                </div></div>
                                
                                <div class="col s12">
                                <div class="setting-box  center">
                                <label for="exampleInput" style="color:black">Inwarded Quantity</label>
                                <input type="text" class="form-control" value="<?php echo $in_quantity;?>" readonly id="exampleInput">
                                </div></div>
                                
                                <div class="col s12">
                                <div class="setting-box  center">
                                <label for="exampleInput" style="color:black">Excess/Shortage Quantity</label>
                                <input type="text" class="form-control" value="<?php echo $in_quantity_excess;?>" readonly id="exampleInput">
                                </div></div>
                                
                                <div class="col s12">
                                <div class="setting-box  center">
                                <label for="exampleInput" style="color:black">Freight/Unloading Charges</label>
                                <input type="text" class="form-control" name="amount" id="exampleInput">
                                </div></div>
                                
                                <div class="col s12">
                                <div class="setting-box  center">
                                <label for="exampleInput" style="color:black">Shipment/LR Reference</label>
                                <input type="text" class="form-control" name="remarks" id="exampleInput">
                                </div></div>
                               
                                <?php if($bal_qty=="0"){ ?>
                                    <div class="col s12">
                                    <div class="setting-box  center">
                                        <a href="#!" style="background-color: #FF5722;color: white;"  class="modal-close waves-effect waves-red btn-flat">Already Inwarded</a>
                                    </div>
                                    </div>
                                <?php }else{ ?>
                                
                                <div class="col s12">
                                <div class="setting-box  center">
                                <label for="exampleInput" style="color:black">Inward Quantity</label>
                                <input type="number" class="form-control" max="<?php echo $bal_qty;?>" step="0.01" name="quantity" min="1" required id="exampleInput">
                                </div>
                                </div>
                                
                                    <div class="col s12">
                                    <div class="setting-box  center">
                                    <button name="add_po_inward_item" type="submit" style="background-color: #009688;color: white;" class="waves-effect waves-light btn-large bg-primary">Save</button>
                                    </div>
                                    </div>
                                <?php } ?>
                                
                               