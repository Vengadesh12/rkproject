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
?>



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
                                    <h1 class="custom-font"><strong>Labour Bills - Choose</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
								<?php if($create_f=="1"){ ?>	
								<!--<button class="btn btn-success" data-toggle="modal" data-target="#myModal">Add New</button> -->
								<?php } ?>
                                    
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
                                    </div> <?php if($read_f=="1") { ?>
                                    <div class="row">
                                        <div class="col-md-2">
                                            
                                        </div>
                                        <?php
                                         $from_date=$_COOKIE['from_date'];
                                                $to_date=$_COOKIE['to_date'];
                                        ?>
                                        <div class="col-md-8">
                                            <form action="process.php" method="post">
                                                 <div class="form-group col-md-6">
                                                <label for="exampleInput">From Date</label>
                                                <input type="date" class="form-control" name="from_date" required value="<?php echo $from_date;?>" id="exampleInput">
                                              </div>
                                               <div class="form-group col-md-6">
                                                <label for="exampleInput">To Date</label>
                                                <input type="date" class="form-control" name="to_date" value="<?php echo $to_date;?>" id="exampleInput">
                                              </div>
                                              <div class="form-group col-md-12">
                                            <label for="exampleInput">Choose labourer</label>
                                            <select class="form-control selectpicker" onchange="this.form.submit()" data-show-subtext="true" data-live-search="true" name="l_id" required>
								              	<?php 
                								 $l_id=$_COOKIE['l_id'];
                								$query=mysqli_query($con,"SELECT * FROM labourer where id='$l_id' ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$id=$rows['id'];$l_id=$rows['id'];
                                                $code=$rows['code']; 
                                                $name=$rows['name'];	
                								?>	
                								<option value="<?php echo $l_id;?>"><?php echo $name;?></option>
                                      
                								<?php } ?>
                								<?php 
                								 $l_id=$_COOKIE['l_id'];
                								$query=mysqli_query($con,"SELECT * FROM labourer where id!='$l_id' ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$id=$rows['id'];$l_id=$rows['id'];
                                                $code=$rows['code']; 
                                                $name=$rows['name'];	
                								?>	
                								<option value="<?php echo $l_id;?>"><?php echo $name;?></option>
                                      
                								<?php } ?>
            							
            								</select>
                                            </div>
                                            <input type="hidden" name="submit_labour_value">
                                            </form>
                                            
                                            <?php if(isset($_COOKIE['submit_labour_value'])){
                                                
                                                $from_date=$_COOKIE['from_date'];
                                                $to_date=$_COOKIE['to_date'];
                                                $l_id=$_COOKIE['l_id'];
                                                
                                                $fert="SELECT SUM(total) as total from labourer_entry where dated BETWEEN '$from_date' AND '$to_date' AND labourer_id='$l_id' AND status=1";
                                                $derr=mysqli_query($con,$fert);
                                                WHILE($rows=mysqli_fetch_array($derr)){
                								$total=$rows['total'];
                                                }
                                            ?>
                                            
                                              <form action="process.php" method="post">
                                                  <input type="hidden" class="form-control" name="from_date" value="<?php echo $from_date;?>" id="exampleInput">
                                                  <input type="hidden" class="form-control" name="to_date" value="<?php echo $to_date;?>" id="exampleInput">
                                            <br><br>
                                            <div class="form-group col-md-12">
                                                <label for="exampleInput">Date</label>
                                                <input type="date" class="form-control" name="dated" id="exampleInput">
                                              </div>
                                              <input type="hidden" class="form-control" name="l_id" value="<?php echo $l_id;?>" id="exampleInput">
                              	        
                                            <div class="form-group col-md-6">
                                                <label for="exampleInput">Value</label>
                                                <input type="text" class="form-control" name="value" value="<?php echo $total;?>" id="exampleInput">
                                              </div>
                                              <div class="form-group col-md-6">
                                                <label for="exampleInput">GST</label>
                                                <input type="text" class="form-control" name="gst" id="exampleInput">
                                              </div>
                                              <div class="form-group col-md-6">
                                                <label for="exampleInput">Less Retention Amount %</label>
                                                <input type="text" class="form-control" name="less_p" id="exampleInput">
                                              </div>
                                              <div class="form-group col-md-6">
                                                <label for="exampleInput">Less TDS %</label>
                                                <input type="text" class="form-control" name="less_tds" id="exampleInput">
                                              </div>
                                               <div class="form-group col-md-6">
                                                <label for="exampleInput">Less Advance</label>
                                                <input type="text" class="form-control" name="less_advance" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="exampleInput">Less Recoveries</label>
                                                <input type="text" class="form-control" name="less_recoveries" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="exampleInput">Fuel Quantity</label>
                                                <input type="text" class="form-control" name="fuel" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="exampleInput">Fuel Rate</label>
                                                <input type="text" class="form-control" name="fuel_rate" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-12">
                                                <label for="exampleInput">Remarks</label>
                                                <input type="text" class="form-control" name="remarks" id="exampleInput">
                                                </div>
                                                
                                                 <div class="form-group col-md-12">
                                                      <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_labour_bills"><i class="fa fa-arrow-right"></i> Submit</button>
                                                 </div>     
                                             </form>
                                            
                                         <?php   } ?>
                                        </div>
                                        <div class="col-md-2">
                                            
                                        </div>
                                    </div>
                                    
                                    
        <?php } else { ?>
                                    <center><h3>Permission Denied</h3></center>
                                    <?php } ?>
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
                         
                                              <div class="form-group col-md-12">
                                                <label for="exampleInput">Date</label>
                                                <input type="date" class="form-control" name="dated" id="exampleInput">
                                              </div>
                              	            <div class="form-group col-md-12">
                                            <label for="exampleInput">Choose labourer</label>
                                            <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="l_id" required>
								              
								                <option value="">Choose</option>
								         
                								<?php 
								                $choosen_labourer_id=$_COOKIE['choosen_labourer_id'];
                								$query=mysqli_query($con,"SELECT * FROM labourer  ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$id=$rows['id'];$l_id=$rows['id'];
                                                $code=$rows['code']; 
                                                $name=$rows['name'];	
                								?>	
                								<option value="<?php echo $l_id;?>"><?php echo $name;?></option>
                                      
                								<?php } ?>
            							
            								</select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="exampleInput">Value</label>
                                                <input type="text" class="form-control" name="value" id="exampleInput">
                                              </div>
                                              <div class="form-group col-md-6">
                                                <label for="exampleInput">GST</label>
                                                <input type="text" class="form-control" name="gst" id="exampleInput">
                                              </div>
                                              <div class="form-group col-md-6">
                                                <label for="exampleInput">Less Retention Amount %</label>
                                                <input type="text" class="form-control" name="less_p" id="exampleInput">
                                              </div>
                                              <div class="form-group col-md-6">
                                                <label for="exampleInput">Less TDS %</label>
                                                <input type="text" class="form-control" name="less_tds" id="exampleInput">
                                              </div>
                                               <div class="form-group col-md-6">
                                                <label for="exampleInput">Less Advance</label>
                                                <input type="text" class="form-control" name="less_advance" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="exampleInput">Less Recoveries</label>
                                                <input type="text" class="form-control" name="less_recoveries" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="exampleInput">Fuel Quantity</label>
                                                <input type="text" class="form-control" name="fuel" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-6">
                                                <label for="exampleInput">Fuel Rate</label>
                                                <input type="text" class="form-control" name="fuel_rate" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-12">
                                                <label for="exampleInput">Remarks</label>
                                                <input type="text" class="form-control" name="remarks" id="exampleInput">
                                                </div>
                                            
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_labour_bills"><i class="fa fa-arrow-right"></i> Submit</button>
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

