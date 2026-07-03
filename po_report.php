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


        <Style>
            #poFilter,
            #siteFilter{
                min-width:200px;
                border:1px solid #ced4da;
                border-radius:6px;
                padding:8px 12px;
            }
        </Style>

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
  <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script>
    function ExportToExcel2(type, fn, dl) {
       var elt = document.getElementById('tendered');
       var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
       return dl ?
         XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
         XLSX.writeFile(wb, fn || ('Tendered Stock.' + (type || 'xlsx')));
    }
</script>
<script>
    function ExportToExcel(type, fn, dl) {
       var elt = document.getElementById('nontendered');
       var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
       return dl ?
         XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
         XLSX.writeFile(wb, fn || ('Non Tendered Stock.' + (type || 'xlsx')));
    }
</script>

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
                                    <h1 class="custom-font"><strong>PO Report</strong></h1>    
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
                                       <form action="po_report.php" enctype="multipart/form-data" method="post">
                                           
                                           
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">From Date</label>
                                            <input type="date" name="from_date" class="form-control">
                                            </div>
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">To Date</label>
                                            <input type="date" name="to_date" class="form-control">
                                            </div>
                                          
                                            
                                            
                                            <div class="form-group col-md-2">
                                            <button class="btn btn-success" style="margin-top:23px" type="submit" name="choose_site_id_closing_stock"><i class="fa fa-arrow-right"></i>Submit</button>
                                            </div>
                                            
                                       </form>
                                    </div>
  <?php if(isset($_POST['choose_site_id_closing_stock'])){
  $from_date=$_POST['from_date'];
  $to_date=$_POST['to_date'];
  ?>         
  <center>
      <h3><?php echo display_date($from_date);?> to <?php echo display_date($to_date);?></h3>
  </center>
                                   <center>
                                          <button class="btn btn-danger" onclick="ExportToExcel2('xlsx')">Export Excel</button>
                                      </center>
                                     
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <select id="poFilter" class="form-select">
                                                <option value="">All PO Numbers</option>
                                            </select>
                                        </div>
                                    
                                        <div class="col-md-3">
                                            <select id="siteFilter" class="form-select">
                                                <option value="">All Sites</option>
                                            </select>
                                        </div>
                                    </div>
                            
                                    <table id="tendered" class="table table-custom">
                                        <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>PO DATE</th>
                                            <th>PO NO</th>
                                            <th>REQUIRED DATE</th>
                                            <th>SUPPLIER NAME</th>
                                            <th>SITE</th>
                                            <th>SUPPLY MATERIAL</th>
                                            <th>UOM</th>
                                            <th>PO QTY</th>
                                            <th>PO RATE</th>
                                            <th>TAX %</th>
                                            <th>TAX AMOUNT</th>
                                                                <?php  
                                                                $query = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                                while($rows = mysqli_fetch_array($query)){
                                                                    $other_charges_master_id = $rows['id'];
                                                                    $other_charges_master = $rows['other_charges_master'];
                                                                    $required = $rows['required'];
                                                                ?>
                                                                    <th><?php echo $other_charges_master;?></th>
                                                                <?php } ?>
                                            <th>TOTAL</th>
                                            <th>INVOICE NO</th>
                                            <th>INVOICE DATE</th>
                                            <th>DC NO</th>
                                            <th>INWARD NOTES</th>
                                            <th>DELIVERY DATE</th>
                                            <th>VEHICLE NO</th>
                                            <th>INWARD QUANTITY</th>
                                            <th>BALANCE QUANTITY</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  
                                        $sno=1;
                                    $quer12ys=mysqli_query($con,"SELECT * FROM purchase_order where dated BETWEEN '$from_date' AND '$to_date' ORDER BY id DESC");
                                    WHILE($rows=mysqli_fetch_array($quer12ys)){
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
                                    
                                                        $queryss=mysqli_query($con,"SELECT * FROM purchase where id='$p_id' ORDER BY id DESC");
                                                        WHILE($rows=mysqli_fetch_array($queryss)){
                                                        $required_date=$rows['required_date'];
                                                        }
                                    
                                    
                                                    $querys=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$po_id' ORDER BY id ASC");
                                                    WHILE($rows=mysqli_fetch_array($querys)){
                                                    $items_id=$rows['items_id'];
                                                    $quantity=$rows['quantity'];
                                                    $rate=$rows['rate'];
                                                    $sub_total=$rows['sub_total'];
                                                    $tax_rate=$rows['tax_rate'];
                                                    $tax_total=$rows['tax_total'];
                                                    $total=$rows['total'];
                                                    
                                                        
                                                    
                                                        $queryss=mysqli_query($con,"SELECT * FROM inward where po_id='$po_id' ORDER BY id DESC");
                                                        WHILE($rows=mysqli_fetch_array($queryss)){
                                                        $id=$rows['id'];$inward_id=$rows['id'];
                                                        $inwarddated=$rows['dated'];
                                                        $invoice_date=$rows['invoice_date'];
                                                        $po_id=$rows['po_id']; 
                                                        $site_id=$rows['site_id']; 
                                                        $dated=$rows['dated']; $notes=$rows['notes']; 
                                                        $vehicle_no=$rows['vehicle_no']; 
                                                        $dc_no=$rows['dc_no'];
                                                        $supplier_id=$rows['supplier_id'];$amount=$rows['amount'];
                                                        $amount=$rows['amount']; $amount=$rows['amount'];
                                                        $remarks=$rows['remarks'];
                                                        }
                                                       
                                                        
                                                                    
                                                                    $in_quantity=0;
                                                                    $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward where items_id='$items_id' AND site_id='$site_id' AND po_id='$po_id' AND supplier_id='$supplier_id'");
                                                                    WHILE($rows=mysqli_fetch_array($ser)){
                                                                    $in_quantity=$rows['quantity'];
                                                                    }
                                                                    
                                                        $balance=$quantity-$in_quantity;
                                        ?>	
                                                            <tr>
                                                                <td><?php echo $sno; $sno=$sno+1;?></td>
                                                                <td><?php echo display_date($dated);?></td>
                                                                <td><?php echo $po_no;?></td>
                                                                <td><?php echo display_date($required_date);?></td>
                                                                <td><?php echo display_supplier($supplier_id);?></td>
                                                                <td><?php echo display_site($site_id);?></td>
                                                                <td><?php echo display_item($items_id); ?></td>
                                                                <td><?php echo display_item_unit($items_id); ?></td>
                                                                <td><?php echo $quantity;?></td>
                                                                <td><?php echo display_amount($rate);?></td>
                                                                <td><?php echo display_amount($tax_rate);?></td>
                                                                <td><?php echo $tax_total;?></td>
                                                                <?php  
                                                                $query = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                                while($rows = mysqli_fetch_array($query)){
                                                                    $other_charges_master_id = $rows['id'];
                                                                    $other_charges_master = $rows['other_charges_master'];
                                                                    
                                                                    $value=0;
                                                                    $fert="SELECT * FROM purchase_quotations_other_charges where supplier_id='$supplier_id' AND p_id='$p_id' AND purchase_quotations_id='$pq_id' AND charges_id='$other_charges_master_id' ORDER BY id ASC";
                                                                   
                                                                    $quersdys=mysqli_query($con,$fert);
                                                                    WHILE($rows=mysqli_fetch_array($quersdys)){
                                                                    $value=$rows['value'] ?? 0;
                                                                    }
                                                                ?>
                                                                    <td><?php echo $value;?></td>
                                                                <?php } ?>
                                                                <td><?php echo $total;?></td>
                                                                <td><?php echo $remarks;?></td>
                                                                <td><?php echo display_date($invoice_date);?></td>
                                                                <td><?php echo $notes;?></td>
                                                                <td><?php echo $dc_no;?></td>
                                                                <td><?php echo display_date($inwarddated);?></td>
                                                                <td><?php echo $vehicle_no;?></td>
                                                                <td><?php echo $in_quantity;?></td>
                                                                <td><?php echo $balance;?></td>
                                                            </tr>
                                            <?php  }  } ?>
		
		
    
                                        </tbody>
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
                <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
     $(document).ready(function(){

      $('#tendered').DataTable({
        "pageLength": -1,
        "lengthMenu": [[-1], ["All"]]
    });

    var poList = [];
    var siteList = [];

    $('#tendered tbody tr').each(function(){

        var po = $(this).find('td:eq(2)').text().trim();
        var site = $(this).find('td:eq(5)').text().trim();

        if(po && poList.indexOf(po) === -1){
            poList.push(po);
            $('#poFilter').append('<option value="'+po+'">'+po+'</option>');
        }

        if(site && siteList.indexOf(site) === -1){
            siteList.push(site);
            $('#siteFilter').append('<option value="'+site+'">'+site+'</option>');
        }

    });

    $('#poFilter').change(function(){
        var po = $(this).val();

        $('#tendered tbody tr').show();

        if(po!=''){
            $('#tendered tbody tr').each(function(){
                if($(this).find('td:eq(2)').text().trim()!=po){
                    $(this).hide();
                }
            });
        }
    });

    $('#siteFilter').change(function(){

        var site = $(this).val();

        $('#tendered tbody tr').show();

        if(site!=''){
            $('#tendered tbody tr').each(function(){
                if($(this).find('td:eq(5)').text().trim()!=site){
                    $(this).hide();
                }
            });
        }
    });

});</script>
        <!-- ============================================
        ============== Custom JavaScripts ===============
        ============================================= -->
        <script src="assets/js/main.js"></script>
        <!--/ custom javascripts -->

    </body>
</html>

