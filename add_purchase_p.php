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
        function show_product(str,supplier) {
          if (str=="") {
            document.getElementById("txtHint4").innerHTML="";
            return;
          } 
          if (window.XMLHttpRequest) {
            xmlhttp=new XMLHttpRequest();
          } else { 
            xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
          }
          xmlhttp.onreadystatechange=function() {
            if (xmlhttp.readyState==4 && xmlhttp.status==200) {
                 document.getElementById("txtHint4").innerHTML=xmlhttp.responseText;
            }
          }
          xmlhttp.open("GET","show_product_s.php?q="+str+"&supplier="+supplier,true);
          xmlhttp.send();
        }
        </script>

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

                  
<?php
$p_id=$_GET['p_id'];
$queryl=mysqli_query($con,"SELECT * FROM purchase_p where id='$p_id'");
WHILE($rows=mysqli_fetch_array($queryl)){
$id=$rows['id'];$order_id=$rows['id'];
$dated=$rows['dated'];$dateds=$rows['dated'];
$invoice_no=$rows['invoice_no'];$invoice_type=$rows['invoice_type'];
$supplier=$rows['supplier'];
$branch=$rows['branch'];
$notes=$rows['notes'];$status=$rows['status'];
$transport=$rows['transport'];
$received_date=$rows['received_date'];$invoice_date=$rows['invoice_date'];$lrn_no=$rows['lrn_no'];
}

$querys=mysqli_query($con,"SELECT * FROM suppliers where id='$supplier'");
WHILE($rows=mysqli_fetch_array($querys)){
$company_name=$rows['company_name'];
$contact_name=$rows['contact_name'];
$branch=$rows['branch'];
$address=$rows['address'];
$phone_no=$rows['phone_no'];
$mobile_no=$rows['mobile_no'];
$email_id=$rows['email_id'];
$gst_no=$rows['gst_no'];
}

                        $dfg=mysqli_query($con,"SELECT * FROM ledger where ref_id='$supplier' AND type=2");
                        $count=mysqli_num_rows($dfg);
                        if($count==1){
                            WHILE($rows=mysqli_fetch_array($dfg)){
                                $ledger_id=$rows['id'];
                            }
                        }
?>
                    <!-- row -->
                    <div class="row">
                        <!-- col -->
                        <div class="col-md-12">
 <section class="tile">

                                <!-- tile header -->
                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Add Purchase Items  For Invoice NO<b> :<?php echo $invoice_no;?></b></strong></h1>                                    
								
									<br><span>Supplier :<b><?php echo $company_name;?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                	Dated : <b> <?php echo date('d/m/Y',strtotime($dated)); ?></b> </span>
                                	
                                	<a href="#myModal" role="button" class="btn btn-cyan" data-toggle="modal">Edit/Update</a>
                                    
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
                                    	<form action="process_pp.php" method="post" >
					 <input  type="hidden" name="purchase_id" value="<?php echo $p_id;?>" required>
					 <input  type="hidden" name="dated" value="<?php echo $dated;?>" required>
                    <input  type="hidden" name="invoice_type" value="<?php echo $invoice_type;?>" required>
					 <input  type="hidden" name="supplier" value="<?php echo $supplier;?>" required>
					 <input  type="hidden" name="branch" value="<?php echo $branch;?>" required>


                      <div class="form-group col-sm-3">
                        <label for="exampleInputEmail">Choose Product  </label> 
                       <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" onchange="show_product(this.value,<?php echo $supplier;?>)" name="product" autofocus required>
                            <option value="">Choose</option>
                                                                        <?php 
                                        								$query=mysqli_query($con,"SELECT * FROM item ORDER BY item_code ASC");
                                        								WHILE($rows=mysqli_fetch_array($query)){
                                        								$did=$rows['id'];
                                        								$item_name=$rows['item_name'];
                                        								$item_code=$rows['item_code'];
                                        								?>	
                                        								<option value="<?php echo $did;?>"><?php echo $item_code;?> - <?php echo $item_name;?></option>
                                                               
                                        							    <?php } ?>
							                          </select>
                      </div>
                      
                      
		                <div class="form-group col-sm-3">
                        <label for="exampleInputEmail">Quantity</label>
                      <input  class="chosen-transparent form-control" type="number" step="0.001" name="quantity" required>
                      </div>
                        <div class="form-group col-sm-2">
                        <label for="exampleInputEmail">Unit Price</label>
                      <input  class="chosen-transparent form-control" type="number" value="" step="0.01" name="price" >
                      </div>  
                        
					   <div class="form-group col-sm-2">
                        <label for="exampleInputEmail">Notes</label>
                      <input  class="chosen-transparent form-control" type="text"  name="notes" >
                      </div>
                        <div class="form-group col-sm-2">
                        <label for="exampleInputEmail"></label>
                     <button type="submit" style="margin-top:15px" name="add_purchase_items" class="btn btn-green">Enter</button>
                      </div>
                    </div>
            

</form>


    
                      <table  class="table table-datatable table-custom" >
                        <thead>
                          <tr>
                            <th class="sort-alpha">Sno</th>
                            <th class="sort-alpha">Product</th>
							<th class="sort-alpha">Quantity</th>
							<th class="sort-alpha">Expiry</th>
							<th class="sort-alpha">UOM</th>
                            <th class="sort-alpha">Price</th>
                            <th class="sort-alpha">Discount</th>
                            <th class="sort-alpha">Taxable Value</th>
                            <th class="sort-alpha">SGST %</th>
                            <th class="sort-alpha">SGST AMT</th>
                            <th class="sort-alpha">CGST %</th>
                            <th class="sort-alpha">CGST AMT</th>
                            <th class="sort-alpha">IGST %</th>
                            <th class="sort-alpha">IGST AMT</th>
                            <th class="sort-alpha">Total</th>
                            <th class="sort-amount">Options</th>
                            <th class="sort-amount">Options</th>
                         
                          </tr>
                        </thead>
                        <tbody>
<?php   $sno="1";$tot="0";$s_tot="0";$i_tot="0";$tot_tot="0";$c_tot="0";$subtotal_tot="0";
$sdf=mysqli_query($con,"SELECT * FROM  purchase_items_p where purchase_id='$p_id' ORDER BY id asc");
WHILE($rows=mysqli_fetch_array($sdf)){
$id=$rows['id'];$items_id=$rows['id'];$entry_id=$rows['id'];
$product=$rows['product'];$barcode=$rows['barcode'];
$quantity=$rows['quantity'];$expiry_date=$rows['expiry_date'];
$sub_total=$rows['sub_total'];$taxable_value=$rows['taxable_value'];
$price=$rows['price'];
$size=$rows['size'];
$cgstp=$rows['cgstp'];
$cgsta=$rows['cgsta'];
$sgstp=$rows['sgstp'];
$sgsta=$rows['sgsta'];$discount=$rows['discount'];
$igstp=$rows['igstp'];
$igsta=$rows['igsta'];
$total=$rows['total'];
$product_option=$rows['product_option'];


?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_items($product);?></td>
<td align="center"><?php echo $quantity;$tot=$quantity+$tot; ?>
<td><?php echo display_date($expiry_date);?></td>
<td><?php echo display_item_uom($product);?></td>
<td><?php echo $price; ?></td>
<td><?php echo $discount; ?></td>
<td><?php echo $taxable_value; $subtotal_tot=$subtotal_tot+$taxable_value;?></td>
<td><?php echo $sgstp; ?></td>
<td><?php echo $sgsta;$s_tot=$s_tot+$sgsta; ?></td>
<td><?php echo $cgstp; ?></td>
<td><?php echo $cgsta;$c_tot=$c_tot+$cgsta; ?></td>
<td><?php echo $igstp; ?></td>
<td><?php echo $igsta;$i_tot=$i_tot+$igsta; ?></td>
<td><?php echo $total; $tot_tot=$total+$tot_tot;?></td>
<td>
 <form role="form" action="process_pp.php" method="POST">
                              <input type="hidden" name="p_id" value="<?php echo $p_id;?>" >
							  <input type="hidden" name="items_id" value="<?php echo $items_id;?>" >
					 <button type="submit" onClick="return confirm('Are you sure? you want to delete?')" name="delete_purchase_items" class="btn btn-danger btn-xs">Delete</button></form>

</td>
<td><a class="btn btn-info btn-xs" data-toggle="modal" data-target="#<?php echo $entry_id;?>">Update</a></td>
</tr>


            <div class="modal fade" id="<?php echo $entry_id;?>"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
					    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
                        <h3 class="modal-title custom-font">Edit</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process_pp.php">
					             <input type="hidden" class="form-control" value="<?php echo $entry_id;?>" name="entry_id">
                                 <input  type="hidden" name="purchase_id" value="<?php echo $p_id;?>" required>
            					 <input  type="hidden" name="dated" value="<?php echo $dated;?>" required>
                                 <input  type="hidden" name="invoice_type" value="<?php echo $invoice_type;?>" required>
            					 <input  type="hidden" name="supplier" value="<?php echo $supplier;?>" required>
            					 <input  type="hidden" name="branch" value="<?php echo $branch;?>" required>
					 
                                    <div class="form-group col-sm-12">
                                    <label for="exampleInputEmail">Choose Product</label>
                                    <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="product" onchange="show_product(this.value,<?php echo $supplier;?>)" autofocus required>
                                    <option value="">Choose</option>
                                                                                <?php 
                                                								$query=mysqli_query($con,"SELECT * FROM item ORDER BY item_code ASC");
                                                								WHILE($rows=mysqli_fetch_array($query)){
                                                								$did=$rows['id'];
                                                								$item_namen=$rows['item_name'];
                                                								$item_coden=$rows['item_code'];
                                                								$sizen=$rows['size'];
                                                								?>	
                                                								<option <?php if($product==$did){ echo "Selected"; }?> value="<?php echo $did;?>"><?php echo $item_namen;?> - <?php echo $item_coden;?> - <?php echo $sizen;?></option>
                                                                       
                                                							    <?php } ?>
        							                          </select>
                                    </div>
                                    
                                    
            		                <div class="form-group col-sm-12">
                                    <label for="exampleInputEmail">Quantity</label>
                                    <input  class="chosen-transparent form-control" type="number" step="0.001" name="quantity" value="<?php echo $quantity;?>" required>
                                    </div>
                                    <div class="form-group col-sm-12">
                                    <label for="exampleInputEmail">Unit Price</label>
                                  <input  class="chosen-transparent form-control" type="number" step="0.01" name="price" value="<?php echo $price;?>">
                                  </div>  
            
            					   <div class="form-group col-sm-12">
                                    <label for="exampleInputEmail">Notes</label>
                                  <input  class="chosen-transparent form-control" type="text"  name="notes" value="<?php echo $notes;?>">
                                  </div>
								
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="edit_purchase_items" ><i class="fa fa-arrow-right"></i> Save</button>
						 </form> 
                      </div>
					 
                </div>
            </div>
        </div>

<?php  } ?>

<tr>
<td style="display:none"> <?php echo $sno;$sno=$sno+1;?></td>
<td colspan="3" align="right"><b>Total</b></td>
<td align="center"><?php echo $tot; ?>
<td></td><td></td><td></td>
<td><?php echo $subtotal_tot; ?></td>
<td></td>
<td><b><?php echo $s_tot; ?></b></td>
<td></td>
<td><b><?php echo $c_tot; ?></b></td>
<td></td>
<td><b><?php echo $i_tot; ?></b></td>
<td><b><?php echo $tot_tot; ?></b></td>
<td>
</td> 
</tr>
</tbody>
</table>
<?php
$querys=mysqli_query($con,"SELECT * FROM purchase where id='$p_id'");
WHILE($rows=mysqli_fetch_array($querys)){
$freight=$rows['freight'];
$other_charges=$rows['other_charges'];
$discount_p=$rows['discount_p'];
$discount=$rows['discount'];
}
?>
<?php 
$grand_total=$subtotal_tot+$c_tot+$s_tot+$i_tot+$freight+$other_charges;

$grand_total=round((float)$grand_total,2);

$total=round((float)$grand_total-(float)$discount,0);

$round_off=(float)$total-(float)$grand_total+(float)$discount;
$round_off=round((float)$round_off,2);

$update=mysqli_query($con,"UPDATE purchase_p set sub_total='$subtotal_tot',cgst='$c_tot',sgst='$s_tot',igst='$i_tot',freight='$freight',other_charges='$other_charges',grand_total='$grand_total',round_off='$round_off',total='$total' where id='$p_id'");
?>



<div class="row">
<div class="col-md-6"></div>
<div class="col-md-6">
<table style="width:100%">
<tr><td style="width:50%"><h4>Sub Total</h4></td><td style="width:50%"><h4></b><?php echo $subtotal_tot;?></b></h4></td></tr>
<tr><td style="width:50%"><h4>CGST</h4></td><td style="width:50%"><h4></b><?php echo $c_tot;?></b></h4></td></tr>
<tr><td style="width:50%"><h4>SGST</h4></td><td style="width:50%"><h4></b><?php echo $s_tot;?></b></h4></td></tr>
<tr><td style="width:50%"><h4>IGST</h4></td><td style="width:50%"><h4></b><?php echo $i_tot;?></b></h4></td></tr>
<tr><td style="width:50%"><h4>FREIGHT</h4></td><td style="width:50%"><h4><form action="process_pp.php" method="post">
<input type="text" name="freight" value="<?php echo $freight;?>" required>
<input type="hidden" name="update_freight_p" value="<?php echo $freight;?>" >
<input type="hidden" name="p_id" value="<?php echo $p_id;?>" >
</form></h4></td></tr>
<tr><td style="width:50%"><h4>OTHER CHARGES</h4></td><td style="width:50%"><h4><form action="process_pp.php" method="post">
<input type="text" name="other_charges" value="<?php echo $other_charges;?>" required>
<input type="hidden" name="update_ot_p"  >
<input type="hidden" name="p_id" value="<?php echo $p_id;?>" >
</form></h4></td></tr>

<tr><td style="width:50%"><h4>DISCOUNT %</h4></td><td style="width:50%"><h4><form action="process_pp.php" method="post">
<input type="hidden" name="grand_total" value="<?php echo $grand_total;?>" required>
<input type="text" name="discount_p" value="<?php echo $discount_p;?>" required>
<input type="hidden" name="update_discount_p"  >
<input type="hidden" name="p_id" value="<?php echo $p_id;?>" >
</form></h4></td></tr>

<tr><td style="width:50%"><h4>DISCOUNT</h4></td><td style="width:50%"><h4></b>-<?php echo $discount;?></b></h4></td></tr>


<tr><td style="width:50%"><h4>ROUND OFF</h4></td><td style="width:50%"><h4></b><?php echo $round_off;?></b></h4></td></tr>
<tr><td style="width:50%"><h4>TOTAL</h4></td><td style="width:50%"><h4></b><?php echo $total;?></b></h4></td></tr>
</table>
</div>
</div>

                                        <?php
                                        


                                        $sel=mysqli_query($con,"select * from fin_year where status=1");
                                        WHILE($rows=mysqli_fetch_array($sel)){
                                        $fin_year=$rows['id'];
                                        }
                                        
                                        $dfg=mysqli_query($con,"SELECT * FROM ledger where ref_id='$supplier' AND type=2");
                                        $count=mysqli_num_rows($dfg);
                                        if($count==1){
                                            WHILE($rows=mysqli_fetch_array($dfg)){
                                                $ledger_id=$rows['id'];
                                            }
                                        }
                                        
                                        $datetime= date('Y/m/d h:i:s a', time());
                                        $select=mysqli_query($con,"SELECT * from ledger_accounts where ledger_id='$ledger_id' AND type=2 AND ref_id='$p_id'");
                                        $count=mysqli_num_rows($select);
                                        if($count==0)
                                        {
                                        $insert=mysqli_query($con,"INSERT into ledger_accounts(`id`, `branch`, `dated`, `ledger_id`, `particulars`, `credit`, `debit`, `type`, `ref_id`, `datetime`, `fin_year`, `status`) values(DEFAULT,'1','$invoice_date','$ledger_id','Invoice No:$invoice_no','$total',
                                        '0','2','$p_id','$datetime','$fin_year','1')");
                                        }
                                        else
                                        {
                                        $update=mysqli_query($con,"UPDATE ledger_accounts SET particulars='Invoice No:$invoice_no',debit='0',credit='$total',dated='$invoice_date' where ledger_id='$ledger_id' AND type=2 AND ref_id='$p_id'");
                                        }
                                        ?> 
                                    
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
            
                                        <?php
                                        


                                        $sel=mysqli_query($con,"select * from fin_year where status=1");
                                        WHILE($rows=mysqli_fetch_array($sel)){
                                        $fin_year=$rows['id'];
                                        }
                                        
                                        $dfg=mysqli_query($con,"SELECT * FROM ledger where ref_id='$supplier' AND type=2");
                                        $count=mysqli_num_rows($dfg);
                                        if($count==1){
                                            WHILE($rows=mysqli_fetch_array($dfg)){
                                                $ledger_id=$rows['id'];
                                            }
                                        }
                                        
                                        $datetime= date('Y/m/d h:i:s a', time());
                                        $select=mysqli_query($con,"SELECT * from ledger_accounts where ledger_id='$ledger_id' AND type=2 AND ref_id='$p_id'");
                                        $count=mysqli_num_rows($select);
                                        if($count==0)
                                        {
                                        $insert=mysqli_query($con,"INSERT into ledger_accounts values(DEFAULT,'1','$dateds','$ledger_id','Invoice No:$invoice_no','$total',
                                        '0','2','$p_id','$datetime','$fin_year','1')");
                                        }
                                        else
                                        {
                                        $update=mysqli_query($con,"UPDATE ledger_accounts SET debit='0',credit='$total',dated='$dateds' where ledger_id='$ledger_id' AND type=2 AND ref_id='$p_id'");
                                        }
                                        ?> 

	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Add New</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" action="process_pp.php" method="POST">
                               <input  type="hidden" name="p_id" value="<?php echo $p_id;?>" required>
                                 <input  type="hidden" name="old_supplier" value="<?php echo $supplier;?>" required>
                                
                                 <div class="form-group col-md-4">
                                                                <label for="exampleInput">Date</label>
                                 <input  type="date" name="dated" class="form-control" value="<?php echo $dateds;?>" required>
                                </div>
                                 <div class="form-group col-md-4">
                                                                <label for="exampleInput">Invoice No</label>
                                 <input  type="text" name="invoice_no" class="form-control" value="<?php echo $invoice_no;?>" required>
                                </div>
                                <div class="form-group col-md-4">
                                                                <label for="exampleInput">Invoice Date</label>
                                 <input  type="text" name="invoice_date" class="form-control" value="<?php echo $invoice_date;?>" required>
                                </div>
        
                              <div class="form-group">
                                <label for="exampleInput">Suppliers</label>
                              <select name="supplier" class="form-control selectpicker" data-show-subtext="true" data-live-search="true" required>
                                <?php
                                $query=mysqli_query($con,"SELECT * FROM suppliers where id='$supplier'");		
                                WHILE($rows=mysqli_fetch_array($query)){
                                $cu_id=$rows['id'];
                                $co_name=$rows['company_name'];$mobile_no=$rows['mobile_no'];	
                                
                                ?>	
                                <option value="<?php echo $cu_id;?>"><?php echo $co_name;?></option>
                                <?php } ?>
                                <?php
                                $query=mysqli_query($con,"SELECT * FROM suppliers where id!='$supplier'");		
                                WHILE($rows=mysqli_fetch_array($query)){
                                $cust_id=$rows['id'];
                                $co_name=$rows['company_name'];$mobile_no=$rows['mobile_no'];	
                                
                                ?>	
                                <option value="<?php echo $cust_id;?>"><?php echo $co_name;?>-<?php echo $mobile_no;?></option>
                                <?php } ?>
                                </select>
                              </div>
                            <div class="form-group col-md-4">
                                <label for="exampleInput">Transporter</label>
                                <input type="text" class="form-control" name="transport"  value="<?php echo $transport;?>" id="exampleInput">
                              </div>
                            <div class="form-group col-md-4">
                                <label for="exampleInput">Received Date</label>
                                <input type="date" class="form-control" name="received_date" value="<?php echo $received_date;?>"  id="exampleInput">
                              </div>
                            <div class="form-group col-md-4">
                                <label for="exampleInput">LRN NO</label>
                                <input type="text" class="form-control" name="lrn_no" value="<?php echo $lrn_no;?>"  id="exampleInput">
                              </div>
                           
                          </div>
                          <div class="modal-footer">
                              <button type="submit" name="change_purchase_customer" class="btn btn-green">Save</button>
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

