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


$inward_id=$_GET['inward_id'];
$querys=mysqli_query($con,"SELECT * FROM inward where id='$inward_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$inward_id=$rows['id'];
$po_id=$rows['po_id'];$site_id=$rows['site_id'];
$supplier_id=$rows['supplier_id'];
$notes=$rows['notes']; 
$dated=$rows['dated']; 
}

$querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$po_dated=$rows['dated'];
}
?>

<script>
    function show_inward_item(str) {
  if (str=="") {
    document.getElementById("txtHint2").innerHTML="";
    return;
  } 
  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (xmlhttp.readyState==4 && xmlhttp.status==200) {
      document.getElementById("txtHint2").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_inward_item.php?po_id=<?php echo $po_id;?>&supplier_id=<?php echo $supplier_id;?>&inward_id=<?php echo $inward_id;?>&items_id="+str,true);
  xmlhttp.send();
}

  function show_inward_item_non(str) {
  if (str=="") {
    document.getElementById("txtHint3").innerHTML="";
    return;
  } 
  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (xmlhttp.readyState==4 && xmlhttp.status==200) {
      document.getElementById("txtHint3").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_inward_item_non.php?po_id=<?php echo $po_id;?>&supplier_id=<?php echo $supplier_id;?>&inward_id=<?php echo $inward_id;?>&po_items_id="+str,true);
  xmlhttp.send();
}

</script>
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



            <!-- ====================================================
            ================= CONTENT ===============================
            ===================================================== -->
            <section id="content">

                <div class="page page-ui-modals">

                  
<?php
$date1 = new DateTime($dated);
$date2 = new DateTime($today);
$interval = $date1->diff($date2);
$interval=$interval->days;
?>
                    <!-- row -->
                    <div class="row">
                        <!-- col -->
                        <div class="col-md-12">
 <section class="tile">

                                <!-- tile header -->
                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>PO Inward </strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
									<b>Material Inward Date :</b> <?php echo display_date($dated);?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										<b>PO Date :</b> <?php echo display_date($po_dated);?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<b>Supplier :</b> <?php echo display_supplier($supplier_id);?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>
									
									<a class="btn btn-success btn-xs" href="po_inward_excess.php?inward_id=<?php echo $inward_id;?>">Add Excess/Shortage Items</a>
									&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									 <a class="btn btn-lightred btn-xs" href="inward.php" >Back</a>
									 <?php
$query=mysqli_query($con,"SELECT SUM(quantity) as po_quantity FROM purchase_order_items where po_id='$po_id' AND supplier_id='$supplier_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($query)){
$po_quantity=$rows['po_quantity'];
}
$query=mysqli_query($con,"SELECT SUM(quantity) as in_quantity FROM po_inward where po_id='$po_id' AND supplier_id='$supplier_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($query)){
$in_quantity=$rows['in_quantity'];
}
if($in_quantity==$po_quantity)
{
    $update=mysqli_query($con,"UPDATE purchase_order SET status=2 where id='$po_id'");
}
elseif($in_quantity<$po_quantity)
{
    $update=mysqli_query($con,"UPDATE purchase_order SET status=1 where id='$po_id'");
}
?>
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
                                <div class="tile-body">
                                    
                                    <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>PO No</th>
                            <th>Site</th>
                            <th>Invoice No</th>
                            <th>Invoice Value</th><th>Vehicle</th>
                            <th>Notes</th>
                            
                            <th>Received By</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
                                            
                                            $queryss=mysqli_query($con,"SELECT * FROM inward where id='$inward_id' ORDER BY id DESC");
                                            WHILE($rows=mysqli_fetch_array($queryss)){
                                            $id=$rows['id'];$inward_id=$rows['id'];
                                            $dated=$rows['dated'];
                                            $po_id=$rows['po_id']; 
                                            $site_id=$rows['site_id']; 
                                            $dated=$rows['dated']; $notes=$rows['notes']; 
                                            $vehicle_no=$rows['vehicle_no']; 
                                            $supplier_id=$rows['supplier_id'];$amount=$rows['amount'];
                                            $amount=$rows['amount'];
                                            $remarks=$rows['remarks'];$remarks=$rows['vehicle_no'];
                                            $dated=$rows['dated'];
                                            $timed=$rows['timed'];
                                            $created_by=$rows['created_by'];
                                            
                                            
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $po_no=$rows['po_no'];$due_date=$rows['due_date'];
                                            }
                                            
                                            }
                                            ?>					
                                            <tr>
                                            <td><?php echo $sno;$sno=$sno+1;?></td>
                                            <td><?php echo display_date($dated);?>-<?php echo $timed;?></td>
                                            <td><?php echo display_po_no($po_id);?></td>
                                            <td><?php echo display_site($site_id);?></td>
                                            <td><?php echo $amount;?></td>
                                            <td><?php echo $remarks;?></td>
                                            <td><?php echo $notes;?></td>
                                            <td><?php echo $vehicle_no;?></td>
                                            <td><?php echo display_employee($created_by);?></td>
                                            </tr>
                                            </table>
                                            
                                            <br><br>
                                            
                                  <h3>Add Product Inward</h3>
                                  <?php if($interval>="2"){ ?>
                                    <h3 style="color:red">Items Cannot be Inwarded</h3>
                                  <?php }else{ ?>
                                  <div class="row">
                                       <form action="process.php" enctype="multipart/form-data" method="post">
                                           <input type="hidden" name="po_id" value="<?php echo $po_id;?>">
                                           <input type="hidden" name="supplier_id" value="<?php echo $supplier_id;?>">
                                           <input type="hidden" name="inward_id" value="<?php echo $inward_id;?>">
                                           <input type="hidden" name="dated" value="<?php echo $dated;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">Choose Item</label>
                                            <select class="form-control" name="items_id" onchange="show_inward_item(this.value)" required>
								                <option value="">Choose</option>
								                <?php  $sno="1";
                								$query=mysqli_query($con,"SELECT DISTINCT items_id FROM purchase_order_items where po_id='$po_id' AND supplier_id='$supplier_id' ORDER BY id DESC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$items_id=$rows['items_id'];	
                								?>
                								<option value="<?php echo $items_id;?>"><?php echo display_item($items_id);?></option>
                								<?php } ?>
                                            </select>
                                            </div>
                                            <div id="txtHint2"></div>
                                            
                                       </form>
                                    </div>
                                    <?php } ?>
                                  
                                    <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Item</th>
                            <th>Quantity</th><th>Unit</th>
                            <th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1"; $total_paid="0";
$querys=mysqli_query($con,"SELECT * FROM po_inward where inward_id='$inward_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$i_id=$rows['id'];
$items_id=$rows['items_id'];
$quantity=$rows['quantity'];
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_item($items_id);?></td>
<td><?php echo $quantity;?></td>
<td><?php echo display_item_unit($items_id);?></td>
<td>
                           <?php if($delete_f=="1"){ ?>     <form action="process.php" method="post">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <input type="hidden" name="inward_id" value="<?php echo $inward_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_inward_item" >X</button>
						        </form>
						        <?php } ?>
</td>
</tr>
<?php  } ?>
		
		
    
                                        </tbody>
                                    </table>
                                    
                                    <br>
                                    
                                    
                                     <h3>Uploads</h3>
                                   <table class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                            <th>Sno</th><th>File Name</th><th>View</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
 $querys=mysqli_query($con,"SELECT * FROM inward_uploads where inward_id='$inward_id' ORDER BY id ASC");
                                                                WHILE($rows=mysqli_fetch_array($querys)){
                                                                $id=$rows['id'];$i_id=$rows['i_id'];
                                                                $file_path=$rows['file_path'];
                                                                $file_name = basename($file_path);
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo $file_name;?></td>
                                                                      <td>
                                                                           <?php
                                                                            $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                                                                            
                                                                            $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                                                            
                                                                            if(in_array($file_extension, $image_extensions)){
                                                                            ?>
                                                                            
                                                                                <a target="_blank" href="app/<?php echo $file_path; ?>">
                                                                                    <img style="width:100px;height:auto;" src="app/<?php echo $file_path; ?>">
                                                                                </a>
                                                                            
                                                                            <?php
                                                                            }else{
                                                                            ?>
                                                                            
                                                                                <a target="_blank" href="app/<?php echo $file_path; ?>">
                                                                                    <img style="width:50px;height:auto;" src="app/icons/document.png">
                                                                                </a>
                                                                            
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                      </td>
<td><?php if($update_f=="1"){ ?><a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#<?php echo $id;?>">View</a><?php } ?></td>
</tr>
<div class="modal fade" id="<?php echo $id;?>"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
					    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
                        <h3 class="modal-title custom-font">Edit</h3>
                    </div>
                    <div class="modal-body">
                     
                     
                     <div class="col s12">
                                                                        <div class="setting-box  center ">
                                                                             <lable style="color:black">Image*</lable>
                                                                             <img style="width: 100%;" src="app/<?php echo $file_path;?>" >
                                                                        </div>
                                                                        </div>
						 
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					 
                </div>
            </div>
        </div>
	
<?php  } ?>
		
		

                                        </tbody>
                                    </table>   
                                   <!-- 
                                    <h3>Add Product Inward(Non Tendered)</h3>
                                   <?php if($interval>="2"){ ?>
                                    <h3 style="color:red">Items Cannot be Inwarded</h3>
                                  <?php }else{ ?>
                                  <div class="row">
                                       <form action="process.php" enctype="multipart/form-data" method="post">
                                           <input type="hidden" name="po_id" value="<?php echo $po_id;?>">
                                           <input type="hidden" name="supplier_id" value="<?php echo $supplier_id;?>">
                                           <input type="hidden" name="inward_id" value="<?php echo $inward_id;?>">
                                           <input type="hidden" name="dated" value="<?php echo $dated;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">Choose Item</label>
                                            <select class="form-control" name="po_items_id" onchange="show_inward_item_non(this.value)" required>
								                <option value="">Choose</option>
								                <?php  $sno="1";
                								$query=mysqli_query($con,"SELECT * FROM purchase_order_items_non where po_id='$po_id' AND supplier_id='$supplier_id' ORDER BY id DESC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$items_id=$rows['items_id'];	
                								$po_items_id=$rows['id'];
                								?>
                								<option value="<?php echo $po_items_id;?>"><?php echo $items_id;?></option>
                								<?php } ?>
                                            </select>
                                            </div>
                                            <div id="txtHint3"></div>
                                            
                                       </form>
                                    </div>
                                    <?php } ?>
                                  
                                    <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Item</th>
                            <th>Quantity</th><th>Unit</th>
                            <th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1"; $total_paid="0";
$querys=mysqli_query($con,"SELECT * FROM po_inward_non where inward_id='$inward_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$i_id=$rows['id'];
$items_id=$rows['items_id'];
$quantity=$rows['quantity'];
$po_items_id=$rows['po_items_id'];
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo $items_id;?></td>
<td><?php echo $quantity;?></td>
<th><?php echo display_item_unit_non($po_items_id);?></th>
<td>
     <?php if($delete_f=="1"){ ?> 
                                <form action="process.php" method="post">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <input type="hidden" name="inward_id" value="<?php echo $inward_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_inward_item_non">X</button>
						        </form>
	<?php } ?>
</td>
</tr>
<?php  } ?>
		
		
    
                                        </tbody>
                                    </table>
                                    
                                    -->
                                    
                                    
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

	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Add New</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
                         
                         
                            <div class="form-group col-md-12">
                                <label for="exampleInput">Date</label>
                                <input type="date" class="form-control" readonly value="<?php echo $today;?>" name="dated" id="exampleInput">
                              </div>
							<div class="form-group col-md-12">
                                <label for="exampleInput">Purchase No</label>
								<select class="chosen-select chosen-transparent form-control" name="p_id" required>
								<?php 
								$query=mysqli_query($con,"SELECT * FROM purchase ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$purchase_no=$rows['purchase_no'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $purchase_no;?></option>
                      
								<?php } ?>
							
								</select>
                            </div>
                         
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Notes</label>
                                <input type="text" class="form-control" name="p_notes" id="exampleInput">
                              </div>
                              
                                
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_purchase_order"><i class="fa fa-arrow-right"></i> Submit</button>
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>




        </div>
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

