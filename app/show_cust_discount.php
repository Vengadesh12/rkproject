<?php
$q = intval($_GET['q']);
include '../connection.php';

$querys=mysqli_query($con,"SELECT * FROM customer_discount where customer_id='$q' ORDER BY id DESC limit 1");
WHILE($rows=mysqli_fetch_array($querys)){
$discount_type=$rows['discount_type'];
$discount_value=$rows['discount_value'];
}
$cv=mysqli_query($con,"SELECT * FROM customers where id='$q' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($cv)){
$tips=$rows['tips'];
}

?>

                        <input readonly class="chosen-transparent form-control" type="hidden" step="0.01" name="discount_type" value="<?php echo $discount_type;?>" required>
             
							
                        <div class="col s6 ">
                        <div class="setting-box  center ">
                        <label for="exampleInputEmail">Discount ( <?php if($discount_type==2){echo "%";}else{echo "Amt";}?> )</label>
                        <input readonly class="chosen-transparent form-control" type="number" step="0.01" name="discount" value="<?php echo $discount_value;?>" required>
                        </div>
                        </div>

							
                        <div class="col s6 ">
                        <div class="setting-box  center ">
                        <label for="exampleInput">Incentives</label>
                        <input type="number" class="form-control" name="tips" value="<?php echo $tips;?>"  id="exampleInput" >
                        </div>
                        </div>
                   