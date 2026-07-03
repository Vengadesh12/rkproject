<?php
$items_id = $_GET['items_id'];
$site_id = $_GET['site_id'];
include 'connection.php';include 'functions.php';
$queryssd=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM site_stock where site_id='$site_id' AND items_id='$items_id'");
WHILE($rows=mysqli_fetch_array($queryssd)){
$avail_quantity=$rows['quantity'];
}
?>

                                <div class="form-group col-md-2">
                                <label for="exampleInput">Available Quantity</label>
                                <input type="text" class="form-control" value="<?php echo $avail_quantity;?>" readonly id="exampleInput">
                                </div>
                              
                                 <div class="form-group col-md-2">
                                <label for="exampleInput">Outward Quantity</label>
                                <input type="number" class="form-control" max="<?php echo $avail_quantity;?>" name="quantity" min="1" required id="exampleInput">
                                </div>
                                
                                    <div class="form-group col-md-2">
                                    <button class="btn btn-success" style="margin-top:23px" type="submit" name="add_outward_item_returnable"><i class="fa fa-arrow-right"></i>Save</button>
                                    </div>
                                