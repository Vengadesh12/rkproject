 <?php
$q = $_GET['q'];
include 'connection.php';$datetime= date('Y/m/d h:i:s', time());
?>
                            <div class="form-group col-md-6">
                                <label for="exampleInput">Person</label>
								<select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="person" required>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM employee where department='$q' ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$emp_name_n=$rows['emp_name'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $emp_name_n;?></option>
                      
							<?php } ?>
								</select>
                            </div>
