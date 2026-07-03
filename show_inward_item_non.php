<?php
$supplier_id = $_GET['supplier_id'];
$inward_id = $_GET['inward_id'];
$po_id = $_GET['po_id'];
$po_items_id = $_GET['po_items_id'];
include 'connection.php';include 'functions.php';
$ser=mysqli_query($con,"SELECT * FROM purchase_order_items_non where po_id='$po_id' AND id='$po_items_id' AND supplier_id='$supplier_id'");
WHILE($rows=mysqli_fetch_array($ser)){
$req_quantity=$rows['quantity'];
}

$ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward_non where po_id='$po_id' AND po_items_id='$po_items_id' AND supplier_id='$supplier_id'");
WHILE($rows=mysqli_fetch_array($ser)){
$in_quantity=$rows['quantity'];
}

$ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward_excess_non where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
WHILE($rows=mysqli_fetch_array($ser)){
$in_quantity_excess=$rows['quantity'];
}

$bal_qty=$req_quantity-$in_quantity;
?>

                                <div class="form-group col-md-2">
                                <label for="exampleInput">PO Quantity</label>
                                <input type="text" class="form-control" value="<?php echo $req_quantity;?>" readonly id="exampleInput">
                                </div>
                                <div class="form-group col-md-2">
                                <label for="exampleInput">Inwarded Quantity</label>
                                <input type="text" class="form-control" value="<?php echo $in_quantity;?>" readonly id="exampleInput">
                                </div>
                                <div class="form-group col-md-2">
                                <label for="exampleInput">Excess/Shortage Quantity</label>
                                <input type="text" class="form-control" value="<?php echo $in_quantity_excess;?>" readonly id="exampleInput">
                                </div>
                                
                                <div class="form-group col-md-2">
                                <label for="exampleInput">Freight/Unloading Charges</label>
                                <input type="text" class="form-control" value="" name="amount" id="exampleInput">
                                </div>
                                <div class="form-group col-md-2">
                                <label for="exampleInput">Shipment/LR Reference</label>
                                <input type="text" class="form-control" value=""  name="remarks" id="exampleInput">
                                </div>
                               
                                <?php if($bal_qty=="0"){ ?>
                                    <div class="form-group col-md-2">
                                    <a class="btn btn-danger" style="margin-top:23px" type="submit"><i class="fa fa-arrow-right"></i>Already Inwarded</a>
                                    </div>
                                <?php }else{ ?>
                                
                                 <div class="form-group col-md-2">
                                <label for="exampleInput">Inward Quantity</label>
                                <input type="number" class="form-control" max="<?php echo $bal_qty;?>" step="0.01" name="quantity" min="1" required id="exampleInput">
                                </div>
                                
                                    <div class="form-group col-md-2">
                                    <button class="btn btn-success" style="margin-top:23px" type="submit" name="add_po_inward_item_non"><i class="fa fa-arrow-right"></i>Save</button>
                                    </div>
                                <?php } ?>
                                
                               