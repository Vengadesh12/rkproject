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
                                    <h1 class="custom-font"><strong>Site Accounts - Details</strong></h1>                                    
							     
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
                                    <?php
                                    if(isset($_COOKIE['account_from_date']))
                                    {
                                        $account_from_date=$_COOKIE['account_from_date'];
                                        $account_to_date=$_COOKIE['account_to_date'];
                                        
                                    }
                                    else
                                    {
                                        $account_from_date=$today;
                                        $account_to_date=$today;
                                    }
                                     $account_select_site_account=$_COOKIE['account_select_site_account'];
                                    ?>
                                    
                                    <div class="row">
                                        <form action="process.php" method="post">
                                                <div class="form-group col-md-3">
                                                <label for="exampleInput">From Date</label>
                                                <input type="date" class="form-control" value="<?php echo $account_from_date;?>" name="from_date" id="exampleInput">
                                                </div>
                                                <div class="form-group col-md-3">
                                                <label for="exampleInput">To Date</label>
                                                <input type="date" class="form-control" value="<?php echo $account_to_date;?>" name="to_date" id="exampleInput">
                                                </div>
                                                
                                                <div class="form-group col-md-3">
                                                    <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="view_site_account_details" ><i class="fa fa-arrow-right"></i>View</button>
                                                </div>
                                        </form>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6"><div id="tableTools"></div></div>
                                        <div class="col-md-6"><div id="colVis"></div></div>
                                    </div>
                                    <?php
                                        $queradsys=mysqli_query($con,"SELECT SUM(amount) as amount FROM site_ledger where site_id='$account_select_site_account' AND dated<'$account_from_date'");
                                        WHILE($rows=mysqli_fetch_array($queradsys)){
                                        $opening_amount=$rows['amount'];
                                        }
                                    ?>
                                    <table class="table table-custom">
                                        <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Site</th>
                                            <th>Date</th>
                                            <th>Remarks</th>
                                            <th>Info</th>
                                            <th style="text-align: right !important;">Income &nbsp;&nbsp;&nbsp;</th>
                                            <th style="text-align: right !important;">Expense &nbsp;&nbsp;&nbsp;</th>
						               </tr>
                                        </thead>
										<tbody>
										    
										<tr>
                                        <td><?php echo $sno;$sno=$sno+1;?></td>
                                        <td></td>
                                        <td></td>
                                        <td><b>Opening Balance</b></td>
                                        <td  align="right"><?php  echo indian_number_format($opening_amount); ?></td>
                                        <td  align="right"></td>
                                        </tr>

                                        <?php  $sno="1";
$quersdys=mysqli_query($con,"SELECT * FROM site_ledger where site_id='$account_select_site_account' AND dated BETWEEN '$account_from_date' AND '$account_to_date' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($quersdys)){
$id=$rows['id'];$entry_id=$rows['id'];
$dated=$rows['dated'];
$amount=$rows['amount'];
$remarks=$rows['remarks'];
$type=$rows['type'];
$ref_id=$rows['ref_id'];
?>		

<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_network($account_select_site_account);?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo $remarks;?></td>
<td>
    <?php if($type=="1"){ 
    $querys=mysqli_query($con,"SELECT * FROM site_income where id='$ref_id'");
    WHILE($rows=mysqli_fetch_array($querys)){
    $from_account=$rows['from_account'];$to_account=$rows['to_account'];
    $payment_mode=$rows['payment_mode'];
    $created_by=$rows['created_by'];
    $created_on=$rows['created_on'];
    }
    ?>
    <i>From:<?php echo display_ledger($from_account);?></i>,<i><?php echo display_payment_type($payment_mode);?></i><br>
    <i>To : <?php echo display_employee($to_account);?> </i> <br>
    <i>By <?php echo display_employee($created_by);?></i> On <?php echo display_datetime($created_on);?>
    <?php  } ?>
    
    <?php if($type=="2"){ 
    $querys=mysqli_query($con,"SELECT * FROM site_expenses where id='$ref_id'");
    WHILE($rows=mysqli_fetch_array($querys)){
    $created_by=$rows['created_by'];
    $created_on=$rows['created_on']; $amountn=$rows['amountn'];
    $apporved_by=$rows['apporved_by'];
    $approved_on=$rows['approved_on'];
    }
    ?>
    <i>Requested : <?php echo $amountn;?></i> <br>
    <i>Created : <?php echo display_employee($created_by);?></i> On <?php echo display_datetime($created_on);?><br>
    <i>Approved : <?php echo display_employee($apporved_by);?></i> On <?php echo display_datetime($approved_on);?>
    <?php  } ?>
</td>
<td  align="right" style="color:green"><?php if($amount>0){ echo indian_number_format($amount); } ;?></td>
<td  align="right" style="color:crimson"><?php if($amount<0){ echo indian_number_format($amount); } ;?></td>
</tr>

<?php  } ?>

                                    <?php
                                        $queradsys=mysqli_query($con,"SELECT SUM(amount) as amount FROM site_ledger where site_id='$account_select_site_account' AND dated<='$account_to_date'");
                                        WHILE($rows=mysqli_fetch_array($queradsys)){
                                        $closing_amount=$rows['amount'];
                                        }
                                    ?>
                                    
                                        <tr>
                                        <td><?php echo $sno;$sno=$sno+1;?></td>
                                        <td></td>
                                        <td></td>
                                        <td><b>Closing Balance</b></td>
                                        <td></td>
                                        <td  align="right" style="color:green"><b><?php if($closing_amount>0){ echo indian_number_format($closing_amount); } ;?></b></td>
                                        <td  align="right" style="color:crimson"><b><?php if($closing_amount<0){ echo indian_number_format($closing_amount); } ;?></b></td>
                                        </tr>

		
		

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
                    "iDisplayLength":"1000"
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

