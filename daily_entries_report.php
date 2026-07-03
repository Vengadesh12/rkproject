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

	<script>
function showUser1(str) {
  if (str=="") {
    document.getElementById("txtHint1").innerHTML="";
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
      document.getElementById("txtHint1").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_daily_entry.php?q="+str,true);
  xmlhttp.send();
}
</script>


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
                                    <h1 class="custom-font"><strong>Daily Entries Report-Truck</strong></h1>                                    
								  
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
                                    
                                     <?php if($read_f=="1") { ?>
                                    <form action="" method="post">
                                                    <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">From Date</label>
                                                      <input type="date" class="form-control" name="from_date" value="<?php echo $today;?>"  required>
                                                    </div>
                                                    
                                                     <div class="form-group col-sm-2">
                                                      <label for="exampleInputPassword1">Date</label>
                                                      <input type="date" class="form-control" name="to_date" value="<?php echo $today;?>"  required>
                                                    </div>
                                                    
                                                    <div class="form-group col-sm-3">
                                                     <label for="exampleInputEmail1">Choose Truck</label>
                                                        <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="vehicle_id" id="e1" class="populate " required>
												
													   <option value="0">All</option>
												        <?php 
                                                            $sel=mysqli_query($con,"SELECT * from truck where status=1");
        													 WHILE($rows=mysqli_fetch_array($sel)){
        													 $truck_no=$rows['truck_no']; $tid=$rows['id'];
        													 
                                                            ?>
                                                            <option value="<?php echo $tid;?>"><?php echo $truck_no;?></option>
                                                            <?php } 
                                                            ?>
													  </select> 
													  </div>
													   <div class="form-group col-sm-3">
                                                       <label for="exampleInputEmail1">Choose Site</label>
                                                        <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="site_id" required>
												           <option value="0">All</option>
												            <?php 
                                                            $sel=mysqli_query($con,"SELECT * from network");
        													 WHILE($rows=mysqli_fetch_array($sel)){
        													 $networkn=$rows['network']; $tid=$rows['id'];
        													 
                                                            ?>
                                                            <option value="<?php echo $tid;?>"><?php echo $networkn;?></option>
                                                            <?php } ?>
													  </select> 
													  </div>
													  <div class="form-group col-md-2">
                							             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="view_report"><i class="fa fa-arrow-right"></i>View Report</button>
                						        	</div>
                                    </form>
                                    <?php  if(isset($_POST['view_report'])){ ?>
                                    
                                    <table class="table table-custom" >
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
						
							<th>Truck</th>	
							<th>Site</th>
							<th>Starting KM</th>
							<th>Closing KM</th>
							<th>Running KM</th>
							<th>Starting Hour</th>
							<th>Closing Hour</th>
							<th>Running Hour</th>
							<th>Diesel Qty</th>
							<th>Diesel Amount</th>
							<th>Diesel KM/Hr</th>
							<th>Filling Station</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1"; $t_km=0;$t_hour=0;$t_qty=0;$t_amount=0;
                                        
                                        $from_date = $_POST['from_date'];
                                        $to_date = $_POST['to_date'];
                                        $vehicle_id = $_POST['vehicle_id'];
                                        $site_id = $_POST['site_id'];
                                        if($vehicle_id=="0")
                                        {
                                            if($site_id=="0")
                                            {
                                                $querys=mysqli_query($con,"SELECT * FROM daily_entries where dated BETWEEN '$from_date' AND '$to_date' ORDER BY id DESC");
                                            }
                                            else
                                            {
                                                $querys=mysqli_query($con,"SELECT * FROM daily_entries where dated BETWEEN '$from_date' AND '$to_date' AND site_id='$site_id' ORDER BY id DESC");
                                            }
                                        }
                                        else
                                        {
                                            if($site_id=="0")
                                            {
                                                $querys=mysqli_query($con,"SELECT * FROM daily_entries where vehicle_id='$vehicle_id' AND dated BETWEEN '$from_date' AND '$to_date' ORDER BY id DESC");
                                            }
                                            else
                                            {
                                                $querys=mysqli_query($con,"SELECT * FROM daily_entries where vehicle_id='$vehicle_id' AND site_id='$site_id' AND dated BETWEEN '$from_date' AND '$to_date' ORDER BY id DESC");
                                            }
                                        }

WHILE($rows=mysqli_fetch_array($querys)){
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
$diesel_km=$rows['diesel_km'];
$diesel_hour=$rows['diesel_hour'];
$filling_station=$rows['filling_station'];
$driver_id=$rows['driver_id'];$diesel_amount=$rows['diesel_amount'];

$t_km   =   $t_km+$running_km;
$t_hour =   $t_hour+$running_hour;
$t_qty  =   $t_qty+$diesel_qty;
$t_amount   =   $t_amount+$diesel_amount;
?>					
<tr>
<th><?php echo $sno;$sno=$sno+1;?></th>
<th><?php echo display_date($dated);?></th>
<th><?php echo display_truck($vehicle_id);?></th>
<th><?php echo display_site($site_id);?></th>
<th><?php echo $starting_km;?></th>
<th><?php echo $closing_km;?></th>
<th><?php echo $running_km;?></th>
<th><?php echo $starting_hour;?></th>
<th><?php echo $closing_hour;?></th>
<th><?php echo $running_hour;?></th>
<th><?php echo $diesel_qty;?></th>
<th><?php echo $diesel_amount;?></th>
<th><?php echo $diesel_km;?>/<?php echo $diesel_hour;?></th>
<th><?php echo display_filling_station($filling_station);?></th>
</tr>

<?php  } ?>

<tr>
<th><h3>Total</h3></th>
<th></th>
<th></th>
<th></th>
<th></th>
<th></th>
<th><b><?php echo round($t_km,2);?></b></th>
<th></th>
<th></th>
<th><b><?php echo round($t_hour,2);?></b></th>
<th><b><?php echo round($t_qty,2);?></b></th>
<th><b><?php echo round($t_amount,2);?></b></th>
<th></th>
<th></th>
</tr>
		
		

                                        </tbody>
                                    </table>
                                    <?php } ?>
                                    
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
                                <label for="exampleInput">Site Name</label>
                                <input type="text" class="form-control" name="site_name" id="exampleInput">
                              </div>
                            
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_site_name"><i class="fa fa-arrow-right"></i> Submit</button>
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

