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
                                    <h1 class="custom-font"><strong>Vehicle</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
							<?php if($create_f=="1"){ ?>		<a class="btn btn-success" href="add_trucks.php">Add New</a> <?php  } ?>
                                    
                                                    
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                    <a class="btn btn-danger" href="process.php?choose_vehicle_type=0">All</a>
                                                    <?php  $sno="1";
                    								$query=mysqli_query($con,"SELECT * FROM vehicle_type");
                    								WHILE($rows=mysqli_fetch_array($query)){
                    								$did=$rows['id'];
                    								$vehicle_typen=$rows['vehicle_type'];	
                    								?>	
                    							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;	
                    							<a class="btn btn-danger" href="process.php?choose_vehicle_type=<?php echo $did;?>"><?php echo $vehicle_typen;?></a>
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
                                    </div>
                                      <?php if($read_f=="1") { ?>
                                    <table class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                             <th>Type</th> 
                             <th>Vehicle No</th> 
                             <th>Status</th>
                             <th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
// if($emp_desig=="1" || $emp_desig=="9"){ 
// $querys=mysqli_query($con,"SELECT * FROM truck where status=1 ORDER BY id ASC");
// }
// else
// {
//  $querys=mysqli_query($con,"SELECT * FROM truck where branch='$emp_branch' AND status=1 ORDER BY id ASC");   
// }

if(isset($_COOKIE['choose_vehicle_type']))
{
    $choose_vehicle_type = $_COOKIE['choose_vehicle_type'];
    $querys=mysqli_query($con,"SELECT * FROM truck where status=1 AND vehicle_type='$choose_vehicle_type' ORDER BY id ASC");
}
else
{
    $querys=mysqli_query($con,"SELECT * FROM truck where status=1 ORDER BY id ASC");
}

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
$insurance=$rows['insurance']; 
$one_yr_permit=$rows['one_yr_permit'];
$five_yr_permit=$rows['five_yr_permit']; 
$q_tax=$rows['q_tax'];
$cll=$rows['cll']; 
$pli=$rows['pli']; 
$half_yearly_tax=$rows['half_yearly_tax']; 
$yearly_tax=$rows['yearly_tax']; 
$hydro_test=$rows['hydro_test'];
$explosive_test=$rows['explosive_test'];
$driver1_salary=$rows['driver1_salary'];
$driver2_salary=$rows['driver2_salary'];
$cleaner_salary=$rows['cleaner_salary'];
$km_incentive=$rows['km_incentive'];
$salary_type=$rows['salary_type'];$status=$rows['status'];
$fixed_km=$rows['fixed_km'];$avg_trips=$rows['avg_trips'];$avg_km=$rows['avg_km'];


$r_state = substr($truck_no, 0, 2);
$update=mysqli_query($con,"UPDATE truck SET r_state='$r_state' where id='$id'");

?>					
<tr>
<th><?php echo $sno;$sno=$sno+1;?></th>
<th><?php echo display_vehicle_type($vehicle_type);?></th>
<th><?php echo $truck_no;?></th>
<th>
    <?php if($status=="1"){ echo "Active"; }else{ echo "InActive"; } ?>
</th>
<?php if($update_f=="1"){ ?>	<th><a class="btn btn-danger btn-xs" href="edit_truck.php?id=<?php echo $id;?>">Update</a></th> <?php } ?>
</tr>
<?php  } ?>
		
		

                                        </tbody>
                                    </table>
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
                    ],
                     "iDisplayLength":"50"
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

