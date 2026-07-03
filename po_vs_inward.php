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
                                    <h1 class="custom-font"><strong>PO - Inward Stock Report</strong></h1>    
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
                                   <div class="row">
                                       <form action="process.php" enctype="multipart/form-data" method="post">
                                           <input type="hidden" name="page_name" value="<?php echo $fileName;?>">
                                            <div class="form-group col-md-6">
                                            <label for="exampleInput">Purchase Order No</label>
            								<select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="po_id" required>
            								<?php 
            								$query=mysqli_query($con,"SELECT * FROM purchase_order ORDER BY id DESC");
            								WHILE($rows=mysqli_fetch_array($query)){
            								$p_id=$rows['id'];
            								$po_no=$rows['po_no'];
            								?>	
            								<option value="<?php echo $p_id;?>"><?php echo $po_no;?></option>
                                  
            								<?php  } ?>
            							
            								</select>
                                            </div>
                                            <div class="form-group col-md-2">
                                            <button class="btn btn-success" style="margin-top:23px" type="submit" name="choose_po_id"><i class="fa fa-arrow-right"></i>Submit</button>
                                            </div>
                                            
                                       </form>
                                    </div>
  <?php if(isset($_COOKIE['choose_po_id'])){
  $choose_po_id=$_COOKIE['choose_po_id'];
  ?>         

                                     <table class="table table-custom" >
                                        <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Date</th>
                                            <th>PNo</th>
                                            <th>Purchase No</th>
                                            <th>Quote Ref No</th>
                                            <th>Site</th>
                                            <th>Supplier</th>
                                            <th>Total</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$choose_po_id' ORDER BY id DESC");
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

    $der=mysqli_query($con,"SELECT SUM(total) as total from purchase_order_items where po_id='$po_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $total=$rows['total'];
    }
    $der=mysqli_query($con,"SELECT SUM(total) as total from purchase_order_items_non where po_id='$po_id'");
    WHILE($rows=mysqli_fetch_array($der)){
    $total2=$rows['total'];
    }
$total=$total2+$total+$freight+$loading;  
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo $po_no;?></td>
<td><?php echo $purchase_no;?></td>
<td><?php echo $quote_ref_no;?></td>
<td><?php echo display_site($site_id);?></td>
<td><?php echo display_supplier($supplier_id);?></td>
<td><?php echo $total;?></td>
</tr>
<?php  } ?>
		
		

                                        </tbody>
                                    </table>
                                    
                                    <br>
                    <table class="table table-custom">
        	         <tr>
        	             <td><b>Sno</b></td>
        	             <td><b>Product</b></td>
        	             <td><b>Uom</b></td>
        	             <td><b>Quantity</b></td>
        	             <td><b>Unit Price</b></td>
        	             <td><b>Tax</b></td>
        	             <td align="right"><b>Total</b></td>
        	             <td><b>Inwarded Quantity</b></td>
        	             <td><b>Excess/Shortage</b></td>
        	             <td><b>Balance</b></td>
        	         </tr>
        	         <tr>
        	                <?php  $sno="1"; 
        	                $querys=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$po_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($querys)){
                            $items_id=$rows['items_id'];
                            $quantity=$rows['quantity'];
                            $rate=$rows['rate'];
                            $supplier_id=$rows['supplier_id'];
                            $sub_total=$rows['sub_total'];
                            $tax_rate=$rows['tax_rate'];
                            $tax_total=$rows['tax_total'];
                            $total=$rows['total'];
                            
                            
                            $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
                            WHILE($rows=mysqli_fetch_array($ser)){
                            $in_quantity=$rows['quantity'];
                            }
                            
                            $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward_excess where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
                            WHILE($rows=mysqli_fetch_array($ser)){
                            $in_quantity_excess=$rows['quantity'];
                            }
                            
                            $bal_qty=$quantity-$in_quantity;
        	                ?>
        	                <tr>
        	                       <td><?php echo $sno;$sno=$sno+1;?></td>
        	                       <td><?php echo display_item($items_id); ?></td>
        	                       <td><?php echo display_item_unit($items_id); ?></td>
        	                       <td><?php echo $quantity;?></td>
        	                       <td><?php echo display_amount($rate);?></td>
        	                       <td><?php echo display_amount($tax_rate);?></td>
        	                       <td align="right"><?php echo display_amount($total);?></td>
        	                       <td><?php echo $in_quantity;?></td>
        	                       <td><?php echo $in_quantity_excess;?></td>
        	                       <td><?php echo $bal_qty;?></td>
        	                </tr>
        	                <?php } ?>
        	                <?php  $sno="1"; 
        	                $querys=mysqli_query($con,"SELECT * FROM purchase_order_items_non where po_id='$po_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($querys)){
                            $items_id=$rows['items_id'];$p_items_id=$rows['p_items_id'];
                            $quantity=$rows['quantity'];$id=$rows['id'];
                            $rate=$rows['rate'];
                            $supplier_id=$rows['supplier_id'];
                            $sub_total=$rows['sub_total'];
                            $tax_rate=$rows['tax_rate'];
                            $tax_total=$rows['tax_total'];
                            $total=$rows['total'];
                            
                            $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward_non where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
                            WHILE($rows=mysqli_fetch_array($ser)){
                            $in_quantity=$rows['quantity'];
                            }
                            
                            $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward_excess_non where po_id='$po_id' AND items_id='$items_id' AND supplier_id='$supplier_id'");
                            WHILE($rows=mysqli_fetch_array($ser)){
                            $in_quantity_excess=$rows['quantity'];
                            }
                            
                            $bal_qty=$quantity-$in_quantity;
                            
        	                ?>
        	                <tr>
        	                       <td><?php echo $sno;$sno=$sno+1;?></td>
        	                       <td><?php echo $items_id; ?></td>
        	                       <td><?php echo display_item_unit_non($id); ?></td>
        	                       <td><?php echo $quantity;?></td>
        	                       <td><?php echo display_amount($rate);?></td>
        	                       <td><?php echo display_amount($tax_rate);?></td>
        	                       <td align="right"><?php echo display_amount($total);?></td>
        	                       <td><?php echo $in_quantity;?></td>
        	                       <td><?php echo $in_quantity_excess;?></td>
        	                       <td><?php echo $bal_qty;?></td>
        	                </tr>
        	                <?php } ?>
        	                
        	               
                            
                            
        	         </tr>
        	     </table>
    <?php } ?>                                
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

