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

        <style>
        .column-search{
            width:60%;
            height:28px;
            padding:3px 5px;
            font-size:12px;
            box-sizing:border-box;
        }
        </style>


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
                                    <h1 class="custom-font"><strong>Purchase Order</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
									<?php if($create_f=="1"){ ?>	<button class="btn btn-success" data-toggle="modal" data-target="#myModal">Add New</button> <?php } ?>
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a class="btn btn-lightred btn-xs" href="purchase.php" >Back</a>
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
                                        <div class="col-md-6"><div id="tableTools"></div></div>
                                        <div class="col-md-6"><div id="colVis"></div></div>
                                    </div>
                                    <table class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                                        <th>Sno</th>
                                        <th>Date</th>
                                        <th>Po.No</th>
                                        <th>Indent No</th>
                                        <th>Quote Ref No</th>
                                        <th>Site</th>
                                        <th>Supplier</th>
                                        <th>Total</th><th>Status</th>
                                        <th align="center">MD Approval</th>
                                        <th align="center">Update</th>
            							<th align="center">Print</th>
            							<!--<th align="center">Payments</th>-->
						               </tr>
						               
						                        <tr class="filters">
                                                    <th></th>
                                                    <th><input type="text" class="column-search"></th>
                                                
                                                    <th><select class="column-search"><option value="">All</option></select></th>
                                                    <th><select class="column-search"><option value="">All</option></select></th>
                                                    <th><select class="column-search"><option value="">All</option></select></th>
                                                    <th><select class="column-search"><option value="">All</option></select></th>
                                                    <th><select class="column-search"><option value="">All</option></select></th>
                                                
                                                    <th><input type="text" class="column-search"></th>
                                                
                                                    <th><select class="column-search"><option value="">All</option></select></th>
                                                    <th><select class="column-search"><option value="">All</option></select></th>
                                                
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_order ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$po_id=$rows['id'];
$dated=$rows['dated'];
$po_no=$rows['po_no']; 
$purchase_no=$rows['purchase_no']; 
$dated=$rows['dated']; $p_id=$rows['p_id']; $pq_id=$rows['pq_id']; 
$quote_ref_no=$rows['quote_ref_no'];
$payment_terms=$rows['payment_terms'];
$delivery_date=$rows['delivery_date'];
$due_date=$rows['due_date'];
$supplier_id=$rows['supplier_id']; 
$site_id=$rows['site_id'];
$md_approval=$rows['md_approval'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];
$md_approval_notes=$rows['md_approval_notes'];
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
    
    $value=0;
    $quersdys=mysqli_query($con,"SELECT sum(value) as value FROM purchase_quotations_other_charges where supplier_id='$supplier_id' AND p_id='$p_id' AND purchase_quotations_id='$pq_id' ORDER BY id ASC");
    WHILE($rows=mysqli_fetch_array($quersdys)){
    $value=$rows['value'] ?? 0;
    }
    
$total=(float)$total2+(float)$total+(float)$value; 

if($md_approval=="2"){ $color="#ffbfbf"; } else{ $color=""; }
?>					
<tr>
<td style="background-color:<?php echo $color;?>"><?php echo $sno;$sno=$sno+1;?></td>
<td style="background-color:<?php echo $color;?>"><?php echo display_date($dated);?></td>
<td style="background-color:<?php echo $color;?>"><?php echo $po_no;?></td>
<td style="background-color:<?php echo $color;?>"><?php echo $purchase_no;?></td>
<td style="background-color:<?php echo $color;?>"><?php echo $quote_ref_no;?></td>
<td style="background-color:<?php echo $color;?>"><?php echo display_site($site_id);?></td>
<td style="background-color:<?php echo $color;?>"><?php echo display_supplier($supplier_id);?></td>
<td style="background-color:<?php echo $color;?>"><?php if($update_f=="1"){ ?><?php echo display_amount($total);?><?php } ?></td>
<td style="background-color:<?php echo $color;?>"><?php if($md_approval=="0"){ echo "Not Approved"; } if($md_approval=="1"){ echo "Approved"; } if($md_approval=="2"){ echo "Cancelled"; } ?></td>
<td style="background-color:<?php echo $color;?>" align="center"> 
    <a <?php if($emp_department==18) { ?> data-toggle="modal" data-target="#myModal4<?php echo $po_id;?>" <?php } ?> >
    <?php if($md_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?>
    <br><i style="font-size: 11px;"><?php echo display_datetime($md_approved_on);?>
    </a>
</td>
<th style="background-color:<?php echo $color;?>" align="center"><?php if($update_f=="1"){ ?>

<!--<a data-toggle="modal" data-target="#myModal5<?php echo $po_id;?>" class="btn btn-info btn-xs" >Update</a>-->
<a class="btn btn-danger btn-xs" target="_blank" href="print_purchase.php?po_id=<?php echo $po_id;?>">Print Request</a>

<?php } ?></th>
<th style="background-color:<?php echo $color;?>" align="center"><?php if($update_f=="1"){ ?>

<a class="btn btn-success btn-xs" target="_blank" href="print_po.php?po_id=<?php echo $po_id;?>">Print PO</a>

<?php } ?></th>
<!--<th align="center"><?php if($update_f=="1"){  if($md_approval==1){ ?><a class="btn btn-warning btn-xs" target="_blank" href="po_payments.php?po_id=<?php echo $po_id;?>">Payments</a><?php } } ?></th>-->
</tr>



 <div class="modal fade" id="myModal4<?php echo $po_id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">MD Approval</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
                                            <input type="hidden" name="po_id" value="<?php echo $po_id;?>">
                                           
                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Approval Status</label>
                                            <select class="form-control" data-show-subtext="true" data-live-search="true" name="md_approval" required>
								                
                								<?php if($md_approval=="0"){?>
                								    <option value="0">Not Approved</option>
                								    <option value="1">Approved</option>
                								    <option value="2">Cancelled</option>
                								<?php }elseif($md_approval=="1"){ ?>
                								    <option value="1">Approved</option>
                								    <option value="0">Not Approved</option>
                								    <option value="2">Cancelled</option>
                								<?php }elseif($md_approval=="2"){ ?>
                								    <option value="2">Cancelled</option>
                								    <option value="1">Approved</option>
                								    <option value="0">Not Approved</option>
                								<?php } ?>
            							
            								</select>
                                            </div>    
                                            
                                            
                                            <div class="form-group col-md-12">
                                                <label for="exampleInput">MD Approval Notes</label>
                                                <input type="text" class="form-control" name="md_approval_notes" value="<?php echo $md_approval_notes;?>" id="exampleInput">
                                            </div>
                                           
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="approve_md_approval_po"><i class="fa fa-arrow-right"></i> Submit</button>
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>
<?php  } ?>
		
		
		 <div class="modal fade" id="myModal5<?php echo $po_id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">MD Approval</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
                            <input type="hidden" name="po_id" value="<?php echo $po_id;?>">
                            <div class="form-group col-md-12">
                                <label for="exampleInput">Quote Ref No</label>
                                <input type="text" class="form-control" name="quote_ref_no" value="<?php echo $quote_ref_no;?>" id="exampleInput">
                            </div>
                            <div class="form-group col-md-12">
                                <label for="exampleInput">Payment Terms</label>
                                <input type="text" class="form-control" name="payment_terms" value="<?php echo $payment_terms;?>" id="exampleInput">
                            </div>
                            <div class="form-group col-md-12">
                                <label for="exampleInput">Expected Delivery Date</label>
                                <input type="date" class="form-control" name="delivery_date" value="<?php echo $delivery_date;?>" id="exampleInput">
                            </div>
                            <div class="form-group col-md-12">
                                <label for="exampleInput">Due Date</label>
                                <input type="date" class="form-control" name="due_date" value="<?php echo $due_date;?>" id="exampleInput">
                            </div>
                                           
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="update_purchase_order_info"><i class="fa fa-arrow-right"></i> Submit</button>
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>
		

                                        </tbody>
                                    </table>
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
								<select class="form-control selectpicker" data-show-subtext="true" data-live-search="true"  name="p_id" required>
								<?php 
								$query=mysqli_query($con,"SELECT * FROM purchase where tender_approval='1' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];$p_id=$rows['id'];
								$purchase_no=$rows['purchase_no'];	$notes=$rows['notes'];	
								
    								$queryd=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND md_approval='1' ORDER BY id DESC");
    								$count=mysqli_num_rows($queryd);
    								if($count=="0"){
								    
								?>	
								<option value="<?php echo $did;?>"><?php echo $purchase_no;?>-<?php echo $notes;?></option>
                      
								<?php } } ?>
							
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

$(document).ready(function () {

    // Destroy old table
    if ($.fn.DataTable.isDataTable('#advanced-usage')) {
        $('#advanced-usage').DataTable().destroy();
    }

    var table = $('#advanced-usage').DataTable({
        pageLength: -1,
        orderCellsTop: true,
        fixedHeader: true,
        destroy: true
    });

    // TEXT FILTERS
    $('#advanced-usage thead tr.filters th input').on('keyup change', function () {

        let index = $(this).closest('th').index();

        table
            .column(index)
            .search(this.value)
            .draw();

    });

    // DROPDOWN FILTERS
    table.columns().every(function () {

        var column = this;
        var index = column.index();

        var select = $('#advanced-usage thead tr.filters th')
            .eq(index)
            .find('select');

        if (select.length) {

            var data = [];

            column.data().unique().sort().each(function (d) {

                d = $('<div>').html(d).text().trim();

                if (d !== '') {
                    data.push(d);
                }

            });

            $.each(data, function (i, val) {

                select.append(
                    '<option value="' + val + '">' + val + '</option>'
                );

            });

            select.on('change', function () {

                var val = $.fn.dataTable.util.escapeRegex($(this).val());

                column
                    .search(val ? '^' + val + '$' : '', true, false)
                    .draw();

            });

        }

    });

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

