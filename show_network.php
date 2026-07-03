<?php
$q = $_GET['q'];
include 'connection.php';
$login_id=$_COOKIE["login_id"];
$emp_department=$_COOKIE["emp_department"];
$emp_desig=$_COOKIE["emp_desig"];
$queryss=mysqli_query($con,"SELECT * FROM employee where id='$login_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryss)){
$network=$rows['network'];
}
?>

                                <div class="form-group col-md-12">
                                <label for="exampleInput">From Network</label>
								<select class="chosen-select chosen-transparent form-control" name="network" required>
								<option value="">Choose</option>
								<?php  $sno="1";
								if($emp_department=="4")       
                                {
                                    $query=mysqli_query($con,"SELECT * FROM network where id='$network' ORDER BY id ASC");
                                }
                                else
                                {
                                    $query=mysqli_query($con,"SELECT * FROM network where network_type='$q' ORDER BY id ASC");
                                }
								
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_n=$rows['network'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_n;?></option>
                      
							<?php } ?>
								</select>
                            </div>