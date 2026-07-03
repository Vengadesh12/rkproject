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

                  

                    <!-- row -->
                    <div class="row">
                        <!-- col -->
                        <div class="col-md-12">
 <section class="tile">

                                <!-- tile header -->
                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Process Permission</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
									<button class="btn btn-success" data-toggle="modal" data-target="#myModal">Add New</button>
                                    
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

                                <!-- tile body -->
                                <div class="tile-body">
                                    <div class="row">
                                        <div class="col-md-6"><div id="tableTools"></div></div>
                                        <div class="col-md-6"><div id="colVis"></div></div>
                                    </div>
                                    <table class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Mobile No</th>
                            <th>Network</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>File</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$queryss=mysqli_query($con,"SELECT * FROM employee ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryss)){
$id=$rows['id'];
$network_type=$rows['network_type']; 
$network=$rows['network']; 
$finance=$rows['finance']; 
$exchange=$rows['exchange'];
$joy_club=$rows['joy_club']; 
$ew=$rows['ew']; 
$accessories=$rows['accessories'];
$invoice=$rows['invoice'];
$rto_online=$rows['rto_online'];
$rto_e_payment=$rows['rto_e_payment']; 
$registration=$rows['registration'];
$number_plate=$rows['number_plate']; 
$rc=$rows['rc'];
$psf=$rows['psf']; 
$others1=$rows['others1'];
$others2=$rows['others2']; 
?>					
<tr>
<th><?php echo $sno;$sno=$sno+1;?></th>
<th><?php echo display_network_type($network_type);?></th>
<th><?php echo display_network($network);?></th>
<th><a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#<?php echo $id;?>">Update</a></th>
</tr>
<div class="modal fade" id="<?php echo $id;?>"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
					    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
                        <h3 class="modal-title custom-font">Edit</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
					     <input type="hidden" class="form-control" value="<?php echo $id;?>" name="id">
                                    
                                     <div class="form-group  col-md-6">
                                <label for="exampleInput">Network Type</label>
								<select class="chosen-select chosen-transparent form-control" name="network_type" required>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM network_type where id='$network_type' ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_type_n=$rows['network_type'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_type_n;?></option>
                      
						    	<?php } ?>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM network_type where id!='$network_type' ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_type_n=$rows['network_type'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_type_n;?></option>
                      
						    	<?php } ?>
								</select>
								</div>
								
							    <div class="form-group  col-md-6">
                                <label for="exampleInput">Network</label>
								<select class="chosen-select chosen-transparent form-control" name="network" required>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM network where id='$network' ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_n=$rows['network'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_n;?></option>
                      
						    	<?php } ?>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM network where id!='$network' ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_n=$rows['network'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_n;?></option>
                      
						    	<?php } ?>
								</select>
								</div>
							  
							
						
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Finance</label>
								<select class="chosen-select chosen-transparent form-control" name="finance" required>
								    <?php if($finance=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
								
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Exchange</label>
								<select class="chosen-select chosen-transparent form-control" name="exchange" required>
							 <?php if($exchange=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Joy Club</label>
								<select class="chosen-select chosen-transparent form-control" name="joy_club" required>
							 <?php if($joy_club=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">EW</label>
								<select class="chosen-select chosen-transparent form-control" name="ew" required>
							 <?php if($ew=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Accessories</label>
								<select class="chosen-select chosen-transparent form-control" name="accessories" required>
							 <?php if($accessories=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Invoice</label>
								<select class="chosen-select chosen-transparent form-control" name="invoice" required>
							 <?php if($invoice=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">RTO Online</label>
								<select class="chosen-select chosen-transparent form-control" name="rto_online" required>
							 <?php if($rto_online=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">RTO E Payment</label>
								<select class="chosen-select chosen-transparent form-control" name="rto_e_payment" required>
							 <?php if($rto_e_payment=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Registration</label>
								<select class="chosen-select chosen-transparent form-control" name="registration" required>
							 <?php if($registration=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Number Plate</label>
								<select class="chosen-select chosen-transparent form-control" name="number_plate" required>
							 <?php if($number_plate=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">RC</label>
								<select class="chosen-select chosen-transparent form-control" name="rc" required>
							 <?php if($rc=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">PSF</label>
								<select class="chosen-select chosen-transparent form-control" name="psf" required>
								 <?php if($psf=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Others 1</label>
								<select class="chosen-select chosen-transparent form-control" name="others1" required>
								 <?php if($others1=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Others 2</label>
								<select class="chosen-select chosen-transparent form-control" name="others2" required>
							 <?php if($others2=="1") { ?>
								    	<option value="1">Yes</option>
								        <option value="2">No</option>
								    <?php }else{ ?>
								         <option value="2">No</option>
								    	<option value="1">Yes</option>
							        	
								    <?php } ?>
							
								</select>
                             </div>
								
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="edit_employee" ><i class="fa fa-arrow-right"></i> Save</button>
						 </form> 
						 
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					 
                </div>
            </div>
        </div>
	
<?php  } ?>
		
		

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /tile body -->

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
							  
							  
							  <div class="form-group  col-md-6">
                                <label for="exampleInput">Network Type</label>
								<select class="chosen-select chosen-transparent form-control" name="network_type" required>
								<option value="">Choose</option>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM network_type ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_type_n=$rows['network_type'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_type_n;?></option>
                      
							<?php } ?>
								</select>
								</div>
								
							    <div class="form-group  col-md-6">
                                <label for="exampleInput">Network</label>
								<select class="chosen-select chosen-transparent form-control" name="network" required>
								<option value="">Choose</option>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM network ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_n=$rows['network'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_n;?></option>
                      
							<?php } ?>
								</select>
								</div>
							  
							
						
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Finance</label>
								<select class="chosen-select chosen-transparent form-control" name="finance" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Exchange</label>
								<select class="chosen-select chosen-transparent form-control" name="exchange" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Joy Club</label>
								<select class="chosen-select chosen-transparent form-control" name="joy_club" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">EW</label>
								<select class="chosen-select chosen-transparent form-control" name="ew" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Accessories</label>
								<select class="chosen-select chosen-transparent form-control" name="accessories" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Invoice</label>
								<select class="chosen-select chosen-transparent form-control" name="invoice" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">RTO Online</label>
								<select class="chosen-select chosen-transparent form-control" name="rto_online" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">RTO E Payment</label>
								<select class="chosen-select chosen-transparent form-control" name="rto_e_payment" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Registration</label>
								<select class="chosen-select chosen-transparent form-control" name="registration" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Number Plate</label>
								<select class="chosen-select chosen-transparent form-control" name="number_plate" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">RC</label>
								<select class="chosen-select chosen-transparent form-control" name="rc" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">PSF</label>
								<select class="chosen-select chosen-transparent form-control" name="psf" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Others 1</label>
								<select class="chosen-select chosen-transparent form-control" name="others1" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
                             <div class="form-group col-md-6">
                                <label for="exampleInput">Others 2</label>
								<select class="chosen-select chosen-transparent form-control" name="others2" required>
								<option value="">Choose</option>
								<option value="1">Yes</option>
								<option value="2">No</option>
							
								</select>
                             </div>
						
							 
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_process_p"><i class="fa fa-arrow-right"></i> Submit</button>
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

