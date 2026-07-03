<?php
$q = $_GET['q'];
include 'connection.php';
$query=mysqli_query($con,"SELECT * from daily_entries where vehicle_id='$q' ORDER by id DESC limit 1");
WHILE($rows=mysqli_fetch_array($query)){
$id=$rows['id'];
$dated=$rows['dated'];
$vehicle_id=$rows['vehicle_id'];
$site_id=$rows['site_id'];
$starting_km=$rows['starting_km'];
$closing_km=$rows['closing_km'];
$running_km=$rows['running_km'];
$starting_hour=$rows['starting_hour'];
$closing_hour=$rows['closing_hour'];
$running_hour=$rows['running_hour'];
$diesel_qty=$rows['diesel_qty'];
$filling_station=$rows['filling_station'];
$driver_id=$rows['driver_id'];
$remarks=$rows['remarks'];
$status=$rows['status'];
}
?>

                                                    <div class="form-group col-sm-3">
                                                     <label for="exampleInputEmail1">Choose Site</label>
                                                        <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="site_id" required>
												
													        <?php 
                                                            $sel=mysqli_query($con,"SELECT * from network where id='$site_id'");
        													 WHILE($rows=mysqli_fetch_array($sel)){
        													 $networkn=$rows['network']; $tid=$rows['id'];
        													 
                                                            ?>
                                                            <option value="<?php echo $tid;?>"><?php echo $networkn;?></option>
                                                            <?php } ?>
                                                            <?php 
                                                            $sel=mysqli_query($con,"SELECT * from network where id!='$site_id'");
        													 WHILE($rows=mysqli_fetch_array($sel)){
        													 $networkn=$rows['network']; $tid=$rows['id'];
        													 
                                                            ?>
                                                            <option value="<?php echo $tid;?>"><?php echo $networkn;?></option>
                                                            <?php } ?>
													  </select> 
													  </div>
													  <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Starting KM</label>
                                                      <input type="text" class="form-control" name="starting_km" value="<?php echo $closing_km;?>"  required>
                                                      </div>
                                                      <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Closing KM</label>
                                                      <input type="text" class="form-control" name="closing_km" value="<?php echo $closing_km;?>"  required>
                                                      </div>
                                                      <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Starting hour</label>
                                                      <input type="text" class="form-control" name="starting_hour" value="<?php echo $closing_hour;?>"  required>
                                                      </div>
                                                      <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Closing hour</label>
                                                      <input type="text" class="form-control" name="closing_hour" value="<?php echo $closing_hour;?>"  required>
                                                      </div>
                                                      <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Diesel Qty</label>
                                                      <input type="text" class="form-control" name="diesel_qty" >
                                                      </div>
                                                      <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Diesel KM</label>
                                                      <input type="text" class="form-control" name="diesel_km" >
                                                      </div>
                                                      <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Diesel Hour</label>
                                                      <input type="text" class="form-control" name="diesel_hour" >
                                                      </div>
                                                      <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Diesel Rate</label>
                                                      <input type="text" class="form-control" name="diesel_rate" >
                                                      </div>
                                                      <div class="form-group col-sm-3">
                                                     <label for="exampleInputEmail1">Choose Filling Station</label>
                                                        <select class="form-control" data-show-subtext="true" data-live-search="true" name="filling_station" id="e1" class="populate " required>
												
													        <?php 
                                                            $sel=mysqli_query($con,"SELECT * from filling_station where id='$filling_station'");
        													 WHILE($rows=mysqli_fetch_array($sel)){
        													 $filling_stationd=$rows['filling_station']; $tid=$rows['id'];
        													 
                                                            ?>
                                                            <option value="<?php echo $tid;?>"><?php echo $filling_stationd;?></option>
                                                            <?php } ?>
                                                            <?php 
                                                            $sel=mysqli_query($con,"SELECT * from filling_station where id!='$filling_station'");
        													 WHILE($rows=mysqli_fetch_array($sel)){
        													 $filling_stationd=$rows['filling_station']; $tid=$rows['id'];
        													 
                                                            ?>
                                                            <option value="<?php echo $tid;?>"><?php echo $filling_stationd;?></option>
                                                            <?php } ?>
													  </select> 
													  </div>
													
                							<div class="form-group col-md-3">
                							     <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_daily_entries"><i class="fa fa-arrow-right"></i>Add Daily Entry</button>
                							</div>