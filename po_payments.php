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
$inward_id=$_GET['inward_id'];

$querys=mysqli_query($con,"SELECT * FROM inward where id='$inward_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$inward_id=$rows['id'];
$dated=$rows['dated'];
$po_id=$rows['po_id']; 
$site_id=$rows['site_id']; 
$dated=$rows['dated']; $notes=$rows['notes']; 
$supplier_id=$rows['supplier_id'];
$amount=$rows['amount'];
$remarks=$rows['remarks'];
}
$total = $amount;
$querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$po_id=$rows['id'];
$dated=$rows['dated'];
$po_no=$rows['po_no']; 
$purchase_no=$rows['purchase_no']; 
$dated=$rows['dated']; 
$quote_ref_no=$rows['quote_ref_no'];
$payment_terms=$rows['payment_terms'];
$delivery_date=$rows['delivery_date'];
$supplier_id=$rows['supplier_id']; 
$site_id=$rows['site_id'];
$md_approval=$rows['md_approval'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];

$freight=$rows['freight'];
$loading=$rows['loading'];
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
                                    <h1 class="custom-font"><strong>PO Payments</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
									<b>PO Date :</b> <?php echo display_date($dated);?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<b>Supplier :</b> <?php echo display_supplier($supplier_id);?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<b>PO No :</b> <?php echo $po_no;?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<b>Total Amount :</b> <?php echo $total;?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<a class="btn btn-lightred btn-xs" href="purchase_order.php" >Back</a>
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
                                  <h3>Add Payments</h3>
                                  
                                  <div class="row">
                                       <form action="process.php" enctype="multipart/form-data" method="post">
                                           <input type="hidden" name="po_id" value="<?php echo $inward_id;?>">
                                           <input type="hidden" name="supplier_id" value="<?php echo $supplier_id;?>">
                                           <div class="form-group col-md-2">
                                            <label for="exampleInput">Payment Date</label>
                                            <input type="date" class="form-control" required name="dated" min="<?php echo $min_date_i;?>" max="<?php echo $today;?>" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Amount</label>
                                            <input type="text" class="form-control"  name="amount" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Reference No</label>
                                            <input type="text" class="form-control"  name="reference_no" id="exampleInput">
                                            </div>
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">Payment Mode</label>
                                            <select class="form-control" name="payment_mode" required>
								                <option value="">Choose</option>
                								<option value="NEFT/RTGS">NEFT/RTGS</option>
                								<option value="Cheque/DD">Cheque/DD</option>
                								<option value="Cash">Cash</option>
                                            </select>
                                            </div>
                                            
                                             <div class="form-group col-md-2">
                                             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_po_payments" ><i class="fa fa-arrow-right"></i> Save</button>
                                            </div>
                                       </form>
                                    </div>
                                  
                                    <table class="table table-custom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Date</th>
                            <th>Supplier</th>
                            <th>Reference NO</th>
                            <th>Mode</th>
                            <th>Amount</th>
                            <th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1"; $total_paid="0";
$querys=mysqli_query($con,"SELECT * FROM po_payments where po_id='$inward_id' ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$po_id=$rows['id'];
$po_id=$rows['po_id'];
$supplier_id=$rows['supplier_id']; 
$dated=$rows['dated']; 
$amount=$rows['amount']; 
$reference_no=$rows['reference_no'];
$payment_mode=$rows['payment_mode'];  

$total_paid=$total_paid+$amount;
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo display_supplier($supplier_id);?></td>
<td><?php echo $reference_no;?></td>
<td><?php echo $payment_mode;?></td>
<td><?php echo $quote_ref_no;?></td>
<td><?php echo $amount;?></td>

</tr>
<?php  } ?>
		
		
    
                                        </tbody>
                                    </table>
                                    <center>
                                        <h3>Total Paid : <?php echo $total_paid;?></h3>
                                        <h3>Balance : <?php echo $total-$total_paid;?></h3>
                                    </center>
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

