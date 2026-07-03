<?php
$q = $_GET['q'];
include 'connection.php';
?>

<div class="form-group col-md-12">
                                <label for="exampleInput">Designation*</label>
								<select class="chosen-select chosen-transparent form-control" name="designation" >
								<option value="">Choose</option>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM designation where department='$q' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$designation=$rows['designation'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $designation;?></option>
                      
							<?php } ?>
								</select>
                            </div>