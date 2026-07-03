<?php
$q = $_GET['q'];
include 'connection.php';include 'functions.php';
?>

                            <div class="form-group col-md-12">
                                <label for="exampleInput">Supplier*</label>
								<select class="chosen-select chosen-transparent form-control" name="supplier_id" >
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT DISTINCT supplier_id FROM purchase_order where id='$q' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$supplier_id=$rows['supplier_id'];	
								?>	
								<option value="<?php echo $supplier_id;?>"><?php echo display_supplier($supplier_id);?></option>
                      
							<?php } ?>
								</select>
                            </div>