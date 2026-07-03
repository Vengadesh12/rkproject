<?php
$q = $_GET['q'];
include 'connection.php';
?>

                                <div class="form-group col-md-12">
                                <label for="exampleInput">Choose Schedule</label>
								<select class="chosen-select chosen-transparent form-control" name="site_schedule_id" required>
								    <?php 
								    $querys=mysqli_query($con,"SELECT * FROM site_schedule where site_id='$q' ORDER BY id ASC");
                                    WHILE($rows=mysqli_fetch_array($querys)){
                                    $id=$rows['id'];$sch_id=$rows['id'];
                                    $items_id=$rows['id'];
                                    $site_id=$rows['site_id'];
                                    $schedule=$rows['schedule'];
                                    $work=$rows['work'];	
								    ?>	
								    <option value="<?php echo $sch_id;?>"><?php echo $schedule;?>-<?php echo $work;?></option>
                                    <?php } ?>
    						  	</select>
                                </div>