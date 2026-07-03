<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->

<?php
include('connection.php');include('functions.php');
?>

    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title><?php echo $company_name;?></title>
        <link rel="icon" type="image/ico" href="assets/images/favicon.ico" />
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">




        <!-- ============================================
        ================= Stylesheets ===================
        ============================================= -->
        <!-- vendor css files -->
        <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/vendor/animate.css">
        <link rel="stylesheet" href="assets/css/vendor/font-awesome.min.css">
        <link rel="stylesheet" href="assets/js/vendor/animsition/css/animsition.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datetimepicker/css/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/datatables.bootstrap.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/ColReorder/css/dataTables.colReorder.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/Responsive/css/dataTables.responsive.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/ColVis/css/dataTables.colVis.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/TableTools/css/dataTables.tableTools.min.css">

        <!-- project main css files -->
        <link rel="stylesheet" href="assets/css/main.css">
        <!--/ stylesheets -->
        <script src="assets/js/vendor/modernizr/modernizr-2.8.3-respond-1.4.2.min.js"></script>
        <!--/ modernizr -->

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>




    </head>





    <body id="minovate" class="appWrapper">

        <!-- ====================================================
        ================= Application Content ===================
        ===================================================== -->
        <div id="wrap" class="animsition">






            <!-- ===============================================
            ================= HEADER Content ===================
            ================================================ -->
         <?php include('header.php'); ?>
		 <!--/ HEADER Content  -->





            <!-- =================================================
            ================= CONTROLS Content ===================
            ================================================== -->
           <?php include('menu.php'); ?>
		   <!--/ CONTROLS Content -->


<?php 
    $page_id="0";
    $login_id=$_COOKIE["login_id"]; 
    $uri = $_SERVER['REQUEST_URI'];
    $file_name = basename(parse_url($uri, PHP_URL_PATH));
     $query=mysqli_query($con,"SELECT * FROM pages where file_name='$file_name'");
     WHILE($rows=mysqli_fetch_array($query)){
     $page_id=$rows['id'];
     }
$query=mysqli_query($con,"SELECT * FROM page_permission where page_id='$page_id' AND emp_id='$login_id'");
$count=mysqli_num_rows($query);
if($count=="0")
{
    $read_f="0";
    $edit_f="0";
    $update_f="0";
    $delete_f="0";
}
else
{
    WHILE($rows=mysqli_fetch_array($query)){
    $read_f=$rows['read_f'];
    $create_f=$rows['edit_f'];
    $update_f=$rows['update_f'];
    $delete_f=$rows['delete_f'];
    }
}
                                                $l_id=$_GET['l_id'];
                                                $query=mysqli_query($con,"SELECT * FROM labourer_entry where id='$l_id' ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$dated=$rows['dated'];
                                                $site_id=$rows['site_id']; 
                                                $site_schedule_id=$rows['site_schedule_id'];
                                                $labourer_id=$rows['labourer_id'];
                                                $total=$rows['total'];
                                                
                                                $equipment=$rows['equipment'];
                                                $fuel=$rows['fuel'];
                                                $others=$rows['others'];
                                                
                                                
                                                $l_total=$rows['total'];
                                                
                                                $l_equipment=$rows['equipment'];
                                                $l_fuel=$rows['fuel'];
                                                $l_others=$rows['others'];
                                                
                                                $notes=$rows['notes'];
                								}
?>

<?php
$date1 = new DateTime($dated);
$date2 = new DateTime($today);
$interval = $date1->diff($date2);
$interval=$interval->days;
$interval=0;
?>

            <!-- ====================================================
            ================= CONTENT ===============================
            ===================================================== -->
            <section id="content">

                <div class="page page-ui-modals">

                   <!-- row -->
                    <div class="row">
                        <!-- col -->
                        <div class="col-md-12">
 <section class="tile">

                                <!-- tile header -->
                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Add Labour Entry</strong></h1>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-danger btn-xs" href="labour_e.php">Back</a>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                         <a class="btn btn-success btn-xs" target="_blank" href="print_labour_outturn.php?l_id=<?php echo $l_id;?>">Print</a>
                                         <!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;	<button class="btn btn-success" data-toggle="modal" data-target="#myModal">Update</button>-->
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <br>
                                    <b>Date :</b> <?php echo display_date($dated);?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                    <b>Site  :</b> <?php echo display_site($site_id);?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  
                                    <b>Schedule :</b> <?php echo display_site_schedule($site_schedule_id);?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <b>Labourer :</b> <?php echo display_labourer($labourer_id);?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <br>
                                    <b>Total : <?php echo $total;?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                    <b>Equipment Cost: <?php echo $equipment;?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                    <b>Fuel Cost: <?php echo $fuel;?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                    <b>Others : <?php echo $others;?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                    
   
                                    
                                    <ul class="controls">
                                        <li class="dropdown">

                                            <a role="button" tabindex="0" class="dropdown-toggle settings" data-toggle="dropdown">
                                                <i class="fa fa-cog"></i>
                                                <i class="fa fa-spinner fa-spin"></i>
                                            </a>

                                            <ul class="dropdown-menu pull-right with-arrow animated littleFadeInUp">
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-toggle">
                                                        <span class="minimize"><i class="fa fa-angle-down"></i>&nbsp;&nbsp;&nbsp;Minimize</span>
                                                        <span class="expand"><i class="fa fa-angle-up"></i>&nbsp;&nbsp;&nbsp;Expand</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-refresh">
                                                        <i class="fa fa-refresh"></i> Refresh
                                                    </a>
                                                </li>
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-fullscreen">
                                                        <i class="fa fa-expand"></i> Fullscreen
                                                    </a>
                                                </li>
                                            </ul>

                                        </li>
                                        <li class="remove"><a role="button" tabindex="0" class="tile-close"><i class="fa fa-times"></i></a></li>
                                    </ul>
                                </div>
                                <!-- /tile header -->
                    <?php if($read_f=="1") { ?>
                    
                                
        
                                <!-- tile body -->
                                <div class="" style="height: auto;">
                               
                                  <div class="">
                                      
                                      <div class="">
                                          
                                      <br>
                                      <?php if($interval>="2"){ ?>
                                        <h3 style="color:red">Items Cannot Added</h3>
                                      <?php }else{ ?>
                                      <Center>
                                           <form action="process.php" target="_blank" method="post">  
                                            <input type="hidden" name="l_id" value="<?php echo $labourer_id;?>">
                                            <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="choose_l_id_report" ><i class="fa fa-arrow-right"></i>View Labourer Stock</button>
                                            </div>
                                      </Center>
                                      <h3>Add Rate Work Cost</h3>
                                           
                                            </form>    
                                       <form action="process.php" method="post">  
                                            <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <input type="hidden" name="labourer_id" value="<?php echo $labourer_id;?>">
                                            <input type="hidden" name="site_schedule_id" value="<?php echo $site_schedule_id;?>">
                                            <div class="form-group col-md-4">
                                            <label for="exampleInput">Choose Item</label>
                                            <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="items_id" required>
								                <option value="">Choose</option>
                								<?php 
                								$choosen_schedule_id=$_COOKIE['choosen_schedule_id'];
                								$qurery=mysqli_query($con,"SELECT DISTINCT items_id FROM site_items where site_id='$site_id' AND site_schedule_id='$site_schedule_id'");
                								WHILE($rows=mysqli_fetch_array($qurery)){
                							    $items_id=$rows['items_id'];
                								
                        								$query=mysqli_query($con,"SELECT * FROM item where id='$items_id' ORDER BY id ASC");
                        								WHILE($rows=mysqli_fetch_array($query)){
                        								$did=$rows['id'];
                        								$category=$rows['category'];
                                                        $item_name=$rows['item_name'];	
                        								}
                        								?>	
                        								<option value="<?php echo $did;?>"><?php echo display_item_category($category);?> - <?php echo $item_name;?></option>
                                      
                								<?php } ?>
            							
            								</select>
                                            </div>
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">Specification</label>
                                            <input type="text" class="form-control" name="specification" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Quantity</label>
                                            <input type="text" class="form-control"  name="quantity" id="exampleInput">
                                            </div>
                                              <div class="form-group col-md-4">
                                            <label for="exampleInput">Choose Work</label>
                                            <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="work_id" required>
								                <option value="">Choose</option>
                								<?php 
                								$choosen_labourer_id=$_COOKIE['choosen_labourer_id'];
                								$selectd = mysqli_query($con,"SELECT DISTINCT wm_id FROM labourer_charges where l_id='$labourer_id'");
                								WHILE($rows=mysqli_fetch_array($selectd)){
                                                $wm_id=$rows['wm_id'];
                								
                								$querys=mysqli_query($con,"SELECT * FROM labourer_charges where l_id='$labourer_id' AND wm_id='$wm_id' ORDER BY id DESC limit 1");
                                                        WHILE($rows=mysqli_fetch_array($querys)){
                                                        $id=$rows['id'];$i_id=$rows['id'];
                                                        $wm_id=$rows['wm_id'];
                                                        $dated=$rows['dated']; $amount=$rows['amount']; 
                        								?>	
                        								<option value="<?php echo $i_id;?>"><?php echo display_work_master($wm_id);?> - <?php echo $amount;?></option>
                                      
                								<?php } } ?>
            							
            								</select>
                                            </div>
                                             <div class="form-group col-md-2">
                                             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_labour_entry_items" ><i class="fa fa-arrow-right"></i> Save</button>
                                            </div>
                                       </form>
                                       <?php } ?>
                                       </div>
                                       
                                        <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Scehdule</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Actual Qty</th>
                            <th>Total Raised Qty</th>
                            <th>Qty</th>
                            
                            <th>Unit</th>
                            <th>Work</th>
                            <th>Amount</th>
                            <th>Total</th>
                            <th>Total Work Quantity</th>
                            <th>Outward Quantity</th>
                            <th>Diff</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";  $work_id=""; $total_amount=0;
$querysd=mysqli_query($con,"SELECT * FROM labourer_entry_items where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querysd)){
$id=$rows['id'];$i_id=$rows['id'];
$l_id=$rows['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$rows['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$rows['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$rows['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$notes=$rows['notes']; $notes=mysqli_real_escape_string($con,$notes);
$specification=$rows['specification']; $specification=mysqli_real_escape_string($con,$specification);
$quantity=$rows['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$items_id=$rows['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$actualreq_quantity="";
$work_id=$rows['work_id'];
$amount=$rows['amount'];
$total=$rows['total'];
$total_amount = $total+$total_amount;

$queryssa=mysqli_query($con,"SELECT * FROM site_items where site_schedule_id='$site_schedule_id' AND site_id='$site_id' AND items_id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$actualreq_quantity=$rows['quantity'];
}
$raised_qty="";$raised_qtybf="";$raised_qtyaf="";
$queryssa=mysqli_query($con,"SELECT SUM(quantity) as raised_qty FROM labourer_entry_items where site_id='$site_id' AND site_schedule_id='$site_schedule_id' AND items_id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$raised_qtybf=$rows['raised_qty'];
}
$raised_qtybf=round($raised_qtybf,2);

    $der=mysqli_query($con,"SELECT id FROM item where link_item='$items_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $supply_item=$rows['id'];
    }
    
    $querys=mysqli_query($con,"SELECT SUM(quantity) as quantity  FROM outward_items where l_id='$labourer_id' AND items_id='$supply_item' AND site_id='$site_id' ORDER BY id DESC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $supply_quantity=$rows['quantity'];
    }
    
    $querys=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM labourer_entry_items where labourer_id='$labourer_id' AND items_id='$items_id' AND site_id='$site_id' ORDER BY id ASC");
    WHILE($rows=mysqli_fetch_array($querys)){
    $work_quantity=$rows['quantity'];
    }


?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_site_schedule($site_schedule_id);?></td>
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?>
                            <?php if($specification!=''){ echo "<br><i>"; echo $specification; echo "</i>"; } ?>
                            </td>
                            <td> <?php if($delete_f=="1"){ ?><?php echo $actualreq_quantity;?>  <?php } ?></td>
                            <td> <?php if($delete_f=="1"){ ?><?php echo $raised_qtybf;?>  <?php } ?></td>
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_item_unit($items_id);?></td>
                             <td><?php echo display_work_master($work_id);?></td>
                             <td><?php echo $amount;?>   </td>
                            <td><?php echo $total;?>  </td>
                            <td>
                                <?php echo $work_quantity;?>
                            </td>
                            <td>
                                <?php echo $supply_quantity;?>
                            </td>
                            <td>
                                <?php echo $supply_quantity-$work_quantity;?>
                            </td>
                            <td><?php if($delete_f=="1"){ ?>
                                    <form action="process.php" method="post">
						        <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_labourer_entry" > Delete</button>
						        </form>
                            <?php } ?></td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                <br><br><br>   
                                <?php if($interval>="2"){ ?>
                                <h3 style="color:red">Items Cannot Added</h3>
                                <?php }else{ ?>
                                <h3>Add NMR Cost</h3>
                                            <form action="process.php" method="post">  
                                            <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <input type="hidden" name="site_schedule_id" value="<?php echo $site_schedule_id;?>">
                                            <input type="hidden" name="labourer_id" value="<?php echo $labourer_id;?>">
                                             <div class="form-group col-md-2">
                                            <label for="exampleInput">Date</label>
                                            <input type="date" class="form-control"  name="dated" required id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-4">
                                            <label for="exampleInput">Choose Work</label>
                                            <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="work_id" required>
								                <option value="">Choose</option>
                								<?php 
                								
                								$querys=mysqli_query($con,"SELECT DISTINCT wm_id FROM labourer_charges where l_id='$labourer_id' ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($querys)){
                                                        $wm_id=$rows['wm_id'];
                								
                								     $queryds=mysqli_query($con,"SELECT * FROM labourer_charges where l_id='$labourer_id' AND wm_id='$wm_id' ORDER BY id DESC limit 1");
                                                        WHILE($rows=mysqli_fetch_array($queryds)){
                                                        $id=$rows['id'];$i_id=$rows['id'];
                                                        $wm_id=$rows['wm_id'];
                                                        $dated=$rows['dated']; 
                                                        }
                        								?>	
                        								<option value="<?php echo $i_id;?>"><?php echo display_work_master($wm_id);?></option>
                                      
                								<?php } ?>
            							
            								</select>
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Nos</label>
                                            <input type="number" step="0.1" class="form-control"  name="quantity" id="exampleInput">
                                            </div>
                                             <div class="form-group col-md-2">
                                            <label for="exampleInput">Nature of Work</label>
                                            <input type="text"  class="form-control"  name="nature_of_work" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_work" ><i class="fa fa-arrow-right"></i> Save</button>
                                            </div>
                                       </form>
                                       
                                    <?php } ?>   
                                       
                                       <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>Work</th><th>Unit</th>
                            <th>Nos</th><th>Nature of Work</th>
                            <th>Amount</th>
                            <th>Total</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";  $total_lab = 0;
$querys=mysqli_query($con,"SELECT * FROM labourer_entry_works where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$dated=$rows['dated'];$i_id=$rows['id'];
$work_id=$rows['work_id'];
$quantity=$rows['quantity'];
$amount=$rows['amount'];
$nature_of_work=$rows['nature_of_work'];
$total=$rows['total']; $total_amount = $total_amount+$total;


?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_date($dated);?></td>
                            <th><?php echo display_work_master($work_id);?></th>
                            <th><?php echo display_item_unit_work($work_id);?></th>
                            <td><?php echo $quantity;?> </td><td><?php echo $nature_of_work;?> </td>
                            <td><?php echo $amount;?></td>
                            <td><?php echo $total;?> </td>
                            <td><?php if($delete_f=="1"){ ?>
                                    <form action="process.php" method="post">
						        <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_labourer_entry_works" > Delete</button>
						        </form>
                            <?php } ?></td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
                                    <?php $update=mysqli_query($con,"UPDATE labourer_entry SET total='$total_amount' where id='$l_id'"); ?>
                                    
                                    
                                    
                                    
                                    
                                    
                                     <br><br><br>   
                                <?php if($interval>="2"){ ?>
                                <h3 style="color:red">Items Cannot Added</h3>
                                <?php }else{ ?>
                                <h3>Add Labourer Attendance</h3>
                                            <form action="process.php" method="post">  
                                            <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <input type="hidden" name="site_schedule_id" value="<?php echo $site_schedule_id;?>">
                                            <input type="hidden" name="labourer_id" value="<?php echo $labourer_id;?>">
                                             <div class="form-group col-md-2">
                                            <label for="exampleInput">Date</label>
                                            <input type="date" class="form-control"  name="dated" required id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-4">
                                            <label for="exampleInput">Choose Labour Type</label>
                                            <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="labour_type" required>
								                <option value="">Choose</option>
                								<?php 
                							
                								
                								$queryds=mysqli_query($con,"SELECT * FROM labour_type ORDER BY id DESC");
                                                        WHILE($rows=mysqli_fetch_array($queryds)){
                                                        $did=$rows['id'];
                                                        $labour_type=$rows['labour_type'];
                                                        
                        								?>	
                        								<option value="<?php echo $did;?>"><?php echo $labour_type?></option>
                                      
                								<?php } ?>
            							
            								</select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="exampleInput">Unit</label>
                								<select class="chosen-select chosen-transparent form-control" name="unit" required>
                								    <option value="">Choose</option>
                								<?php 
                								$query=mysqli_query($con,"SELECT * FROM uom ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$did=$rows['id'];
                								$code=$rows['code'];	
                								?>	
                								<option value="<?php echo $did;?>"><?php echo $code;?></option>
                                      
                								<?php } ?>
                							
                								</select>
                                                </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">No Of Members</label>
                                            <input type="number" step="0.1" class="form-control"  name="nos" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Rate</label>
                                            <input type="number" step="0.01" class="form-control"  name="rate" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_attendance" ><i class="fa fa-arrow-right"></i> Save</button>
                                            </div>
                                       </form>
                                       
                                    <?php } ?>   
                                       
                                       <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>Labour Type</th>
                            <th>Nos</th>
                            <th>Unit</th>
                            <th>Rate</th>
                            <th>Total</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";   $total_att=0;
$querys=mysqli_query($con,"SELECT * FROM labourer_attendance where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$dated=$rows['dated'];
$i_id=$rows['id'];
$labour_type=$rows['labour_type'];
$nos=$rows['nos'];
$unit=$rows['unit'];
$rate=$rows['rate']; 
$total=$rows['total'];$total_att=$total_att+$total;
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_date($dated);?></td>
                            <th><?php echo display_labour_type($labour_type);?></th>
                            <td><?php echo $nos;?> </td>
                            <td><?php echo display_uom($unit);?></td>
                            <td><?php echo $rate;?> </td>
                            <td><?php echo $total;?> </td>
                            <td><?php if($delete_f=="1"){ ?>
                                    <form action="process.php" method="post">
						        <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_attendance" > Delete</button>
						        </form>
                            <?php } ?></td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    </div>
                                    
                                    <br><br><br>
                                     <?php if($interval>="2"){ ?>
                                <h3 style="color:red">Items Cannot Added</h3>
                                <?php }else{ ?>
                                <h3>Add Labourer Equipment</h3>
                                            <form action="process.php" method="post">  
                                            <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Equipment</label>
                                            <input type="text"  class="form-control"  name="equipment" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="exampleInput">Unit</label>
                								<select class="chosen-select chosen-transparent form-control" name="unit" required>
                								    <option value="">Choose</option>
                								<?php 
                								$query=mysqli_query($con,"SELECT * FROM uom ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$did=$rows['id'];
                								$code=$rows['code'];	
                								?>	
                								<option value="<?php echo $did;?>"><?php echo $code;?></option>
                                      
                								<?php } ?>
                							
                								</select>
                                                </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Quantity</label>
                                            <input type="number" step="0.1" class="form-control"  name="quantity" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Rate</label>
                                            <input type="number" step="0.01" class="form-control"  name="rate" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_equipment" ><i class="fa fa-arrow-right"></i> Save</button>
                                            </div>
                                       </form>
                                       
                                    <?php } ?>   
                                       
                                       <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Equipment</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Rate</th>
                            <th>Amount</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";   $total_equip=0;
$querys=mysqli_query($con,"SELECT * FROM labourer_equipment where l_id='$l_id' AND type=1 ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$i_id=$rows['id'];
$equipmentn=$rows['equipment'];
$unit=$rows['unit'];
$quantity=$rows['quantity'];
$rate=$rows['rate'];
$amount=$rows['amount'];
$total_equip=$total_equip+$amount;
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo $equipmentn;?> </td>
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_uom($unit);?></td>
                            <td><?php echo $rate;?> </td>
                            <td><?php echo $amount;?> </td>
                            <td><?php if($delete_f=="1"){ ?>
                                    <form action="process.php" method="post">
    						        <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
    						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
    						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_equipment" > Delete</button>
    						        </form>
                            <?php } ?></td>
                            </tr>
<?php } ?>        

                                        </tbody>
                                    </table>
                                    <?php $update=mysqli_query($con,"UPDATE labourer_entry SET equipment='$total_equip' where id='$l_id'"); ?>
                                    <br><br><br>
                                    
                                         <?php if($interval>="2"){ ?>
                                <h3 style="color:red">Items Cannot Added</h3>
                                <?php }else{ ?>
                                <h3>Add Labourer Fuel</h3>
                                            <form action="process.php" method="post">  
                                            <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
                                            <!--<div class="form-group col-md-2">-->
                                            <!--<label for="exampleInput">Fuel </label>-->
                                            <!--<input type="text"  class="form-control"  name="equipment" id="exampleInput">-->
                                            <!--</div>-->
                                            <div class="form-group col-md-3">
                                                <label for="exampleInput">Unit</label>
                								<select class="chosen-select chosen-transparent form-control" name="unit" required>
                								    <option value="">Choose</option>
                								<?php 
                								$query=mysqli_query($con,"SELECT * FROM uom ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$did=$rows['id'];
                								$code=$rows['code'];	
                								?>	
                								<option value="<?php echo $did;?>"><?php echo $code;?></option>
                                      
                								<?php } ?>
                							
                								</select>
                                                </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Quantity</label>
                                            <input type="number" step="0.1" class="form-control"  name="quantity" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Rate</label>
                                            <input type="number" step="0.01" class="form-control"  name="rate" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_fuel" ><i class="fa fa-arrow-right"></i> Save</button>
                                            </div>
                                       </form>
                                       
                                    <?php } ?>   
                                       
                                       <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <!--<th>Equipment</th>-->
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Rate</th>
                            <th>Amount</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";   $total_fuel=0;
$querys=mysqli_query($con,"SELECT * FROM labourer_equipment where l_id='$l_id' AND type=2 ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$i_id=$rows['id'];
$equipmentn=$rows['equipment'];
$unit=$rows['unit'];
$quantity=$rows['quantity'];
$rate=$rows['rate'];
$amount=$rows['amount'];
$total_fuel=$total_fuel+$amount;
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <!--<td><?php echo $equipmentn;?> </td>-->
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_uom($unit);?></td>
                            <td><?php echo $rate;?> </td>
                            <td><?php echo $amount;?> </td>
                            <td><?php if($delete_f=="1"){ ?>
                                    <form action="process.php" method="post">
						        <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_equipment" > Delete</button>
						        </form>
                            <?php } ?></td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                            <?php $update=mysqli_query($con,"UPDATE labourer_entry SET fuel='$total_fuel' where id='$l_id'"); ?>        
                                    <br><br><br>
                                   
                                    <div class="row">
                                        
                                   
                                     <form role="form" method="post" action="process.php">
						
                                            <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <input type="hidden" name="labourer_id" value="<?php echo $labourer_id;?>">
                                            <input type="hidden" name="site_schedule_id" value="<?php echo $site_schedule_id;?>">
                                            
                                            <!--<div class="form-group col-md-3">-->
                                            <!--<label for="exampleInput">Equipment</label>-->
                                            <!--<input type="text" class="form-control"  name="equipment" value="<?php echo $equipment;?>" id="exampleInput">-->
                                            <!--</div>-->
                                            <!--<div class="form-group col-md-3">-->
                                            <!--<label for="exampleInput">Fuel</label>-->
                                            <!--<input type="text" class="form-control"  name="fuel" value="<?php echo $fuel;?>" id="exampleInput">-->
                                            <!--</div>-->
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">Others Cost</label>
                                            <input type="text" class="form-control"  name="others" value="<?php echo $others;?>" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="update_labour_entry"><i class="fa fa-arrow-right"></i> Submit</button>
                                            </div>
					                    </form> 
					                     </div>
					                     <h3>Labour Outturn</h3>
					  <br>
                                     <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Scehdule</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Work</th>
                            <th>Amount</th>
                            <th>Total</th> 
                            <th>Actual Amt</th>
                            <th>Diff</th>
                            <th>Actual Rate</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";  $work_id=""; $total_amount=0;
$querysd=mysqli_query($con,"SELECT * FROM labourer_entry_items where l_id='$l_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querysd)){
$id=$rows['id'];$i_id=$rows['id'];
$l_id=$rows['l_id']; $l_id=mysqli_real_escape_string($con,$l_id);
$site_id=$rows['site_id']; $site_id=mysqli_real_escape_string($con,$site_id);
$site_schedule_id=$rows['site_schedule_id']; $site_schedule_id=mysqli_real_escape_string($con,$site_schedule_id);
$labourer_id=$rows['labourer_id']; $labourer_id=mysqli_real_escape_string($con,$labourer_id);
$notes=$rows['notes']; $notes=mysqli_real_escape_string($con,$notes);
$specification=$rows['specification']; $specification=mysqli_real_escape_string($con,$specification);
$quantity=$rows['quantity']; $quantity=mysqli_real_escape_string($con,$quantity);
$items_id=$rows['items_id']; $items_id=mysqli_real_escape_string($con,$items_id);
$actualreq_quantity="";
$work_id=$rows['work_id'];
$amount=$rows['amount'];
$total=$rows['total'];
$total_amount = $total+$total_amount;

?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_site_schedule($site_schedule_id);?></td>
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?>
                            <?php if($specification!=''){ echo "<br><i>"; echo $specification; echo "</i>"; } ?>
                            </td>
                            <td><?php echo $quantity;?> </td>
                            <td><?php echo display_item_unit($items_id);?></td>
                             <td><?php echo display_work_master($work_id);?></td>
                             <td><?php echo $amount;?>   </td>
                            <td><?php echo $total;?>  </td>
                            <td>
                            <?php
                            $actual_total =  $total_equip+$total_fuel+$l_others+$total_att;
                            echo $actual_total;
                            ?></td>
                            <td>
                                <?php echo $total-$actual_total; ?>
                            </td>
                            <td>
                                <?php echo round($actual_total/$quantity,2); ?>
                            </td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
                                  
                         <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Add New</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
						
                                  <input type="hidden" name="l_id" value="<?php echo $l_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <input type="hidden" name="labourer_id" value="<?php echo $labourer_id;?>">
                                            <input type="hidden" name="site_schedule_id" value="<?php echo $site_schedule_id;?>">
                                            
                                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Equipment Cost</label>
                                            <input type="text" class="form-control"  name="equipment" value="<?php echo $equipment;?>" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Fuel Cost</label>
                                            <input type="text" class="form-control"  name="fuel" value="<?php echo $fuel;?>" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Others</label>
                                            <input type="text" class="form-control"  name="others" value="<?php echo $others;?>" id="exampleInput">
                                            </div>
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="update_labour_entry"><i class="fa fa-arrow-right"></i> Submit</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>

                                </div>
                                <!-- /tile body -->
 <?php } else { ?>
        <center><h3>Permission Denied</h3></center>
        <?php } ?>
                            </section>
                        
                            </div>
                        <!-- /col -->
                    </div>
                    <!-- /row -->


                </div>
                
            </section>
            <!--/ CONTENT -->

      <!--/ Application Content -->



        <!-- Modal -->
        

    
        <!-- ============================================
        ============== Vendor JavaScripts ===============
        ============================================= -->
        <script src="assets/jquery.min.js"></script>
        <script>window.jQuery || document.write('<script src="assets/js/vendor/jquery/jquery-1.11.2.min.js"><\/script>')</script>

        <script src="assets/js/vendor/bootstrap/bootstrap.min.js"></script>

        <script src="assets/js/vendor/jRespond/jRespond.min.js"></script>

        <script src="assets/js/vendor/sparkline/jquery.sparkline.min.js"></script>

        <script src="assets/js/vendor/slimscroll/jquery.slimscroll.min.js"></script>

        <script src="assets/js/vendor/animsition/js/jquery.animsition.min.js"></script>

        <script src="assets/js/vendor/screenfull/screenfull.min.js"></script>
        <!--/ vendor javascripts -->


        <script src="assets/js/vendor/datatables/js/jquery.dataTables.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/Responsive/js/dataTables.responsive.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/ColVis/js/dataTables.colVis.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/dataTables.bootstrap.js"></script>



        <!-- ============================================
        ============== Custom JavaScripts ===============
        ============================================= -->
        <script src="assets/js/main.js"></script>
        <!--/ custom javascripts -->



<script>
            $(window).load(function(){

                    
                    
                    
                var table4 = $('#advanced-usage').DataTable({
                      "paging": false,
                    "aoColumnDefs": [
                      { 'bSortable': false, 'aTargets': [ "no-sort" ] }
                    ]
                });

                var colvis = new $.fn.dataTable.ColVis(table4);

                $(colvis.button()).insertAfter('#colVis');
                $(colvis.button()).find('button').addClass('btn btn-default').removeClass('ColVis_Button');

                var tt = new $.fn.dataTable.TableTools(table4, {
                    sRowSelect: 'single',
                    "aButtons": [
                        'copy',
                        'print', {
                            'sExtends': 'collection',
                            'sButtonText': 'Save',
                            'aButtons': ['csv', 'xls', 'pdf']
                        }
                    ],
                    "sSwfPath": "assets/js/vendor/datatables/extensions/TableTools/swf/copy_csv_xls_pdf.swf",
                });

                $(tt.fnContainer()).insertAfter('#tableTools');
                //*initialize responsive datatable

            });
        </script>


        <!-- ===============================================
        ============== Page Specific Scripts ===============
        ================================================ -->
        <script>
            $(window).load(function(){

            });
        </script>
        <!--/ Page Specific Scripts -->

    </body>
</html>

