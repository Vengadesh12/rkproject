<!doctype html>
<html class="no-js" lang=""> <!--<![endif]-->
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





    <body id="minovate" onload="hide();show_driverc('1')" class="appWrapper">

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
$id=$_GET['id'];
$querys=mysqli_query($con,"SELECT * FROM truck where id='$id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$branch=$rows['branch'];
$own=$rows['own']; $vehicle_type=$rows['vehicle_type']; 
$truck_no=$rows['truck_no']; 
$registered_name=$rows['registered_name']; 
$body_type=$rows['body_type'];
$model=$rows['model']; 
$make=$rows['make']; 
$type=$rows['type']; 
$registration_year=$rows['registration_year']; 
$purchase_date=$rows['purchase_date']; 
$chassis_no=$rows['chassis_no']; 
$engine_no=$rows['engine_no']; 
$unload_weight=$rows['unload_weight']; 
$type=$rows['type'];
$fc_date=$rows['fc_date']; 
}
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
                                    <h1 class="custom-font"><strong>Add Trucks</strong></h1>                                    
								
                                    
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
                                    
                                    <div class="row">
                                        <div class="col-md-2"></div>
                                        <div class="col-md-8">
                                            <form action="process.php" method="post">
                                             <input type="hidden" name="id" value="<?php echo $id;?>">
                                             <h3>Vehicle Information</h3>   
                                                <div class="form-group col-md-4">
                                                    <label for="exampleInput">Site</label>
                    								<select class="chosen-select chosen-transparent form-control" name="branch" required>
                    								<?php  $sno="1";
                    								$query=mysqli_query($con,"SELECT * FROM network where id='$branch'");
                    								WHILE($rows=mysqli_fetch_array($query)){
                    								$did=$rows['id'];
                    								$network=$rows['network'];	
                    								?>	
                    								<option value="<?php echo $did;?>"><?php echo $network;?></option>
                                          
                    							    <?php } ?>
                    							    <?php  $sno="1";
                    								$query=mysqli_query($con,"SELECT * FROM network where id!='$branch'");
                    								WHILE($rows=mysqli_fetch_array($query)){
                    								$did=$rows['id'];
                    								$network=$rows['network'];	
                    								?>	
                    								<option value="<?php echo $did;?>"><?php echo $network;?></option>
                                          
                    							    <?php } ?>
                    								</select>
                    							    </div>
                    							    <div class="form-group col-md-4">
                                                    <label for="exampleInput">OwnerShip</label>
                    								<select class="chosen-select chosen-transparent form-control" name="own" required>
                    							<?php if($own=="1"){ ?>
                    							    <option value="1">Own</option>
                    							    <option value="2">Attached</option>
                    							    <option value="3">Sub contractor vehicle </option>
                    							<?php } ?>
                    							
                    							<?php if($own=="2"){ ?>
                    							    <option value="2">Attached</option>
                    							    <option value="1">Own</option>
                    							    <option value="3">Sub contractor vehicle </option>
                    							<?php } ?>
                    							
                    							<?php if($own=="3"){ ?>
                    							   <option value="3">Sub contractor vehicle </option> 
                    							    <option value="1">Own</option>
                    							    <option value="2">Attached</option>
                    							<?php } ?>
                    							    
                    								</select>
                    							    </div>
							    <div class="form-group col-md-4">
                                                    <label for="exampleInput">Vehicle Type</label>
                    								<select class="chosen-select chosen-transparent form-control" name="vehicle_type" required>
                    								<?php  $sno="1";
                    								$query=mysqli_query($con,"SELECT * FROM vehicle_type where id='$vehicle_type' ORDER by vehicle_type ASC");
                    								WHILE($rows=mysqli_fetch_array($query)){
                    								$did=$rows['id'];
                    								$vehicle_typen=$rows['vehicle_type'];	
                    								?>	
                    								<option value="<?php echo $did;?>"><?php echo $vehicle_typen;?></option>
                                          
                    							    <?php } ?>
                    								<?php  $sno="1";
                    								$query=mysqli_query($con,"SELECT * FROM vehicle_type where id!='$vehicle_type' ORDER by vehicle_type ASC");
                    								WHILE($rows=mysqli_fetch_array($query)){
                    								$did=$rows['id'];
                    								$vehicle_typen=$rows['vehicle_type'];	
                    								?>	
                    								<option value="<?php echo $did;?>"><?php echo $vehicle_typen;?></option>
                                          
                    							    <?php } ?>
                    								</select>
                    							    </div>
						
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Vehicle No</label>
                                <input type="text" class="form-control" name="truck_no" value="<?php echo $truck_no;?>" id="exampleInput">
                              </div>
                             
                              
                							<div class="form-group col-md-12">
                                                <label for="exampleInput"></label>
                                                <center>
                                                    <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="edit_truck"><i class="fa fa-arrow-right"></i>Save</button>
                                                </center>
                                            </div>
                                            </form>
                                            
                                        </div>
                                        <div class="col-md-2"></div>
                                    </div>
                                   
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

