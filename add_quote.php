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


<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<style>
       .blink {
        animation: blink-animation 1s steps(2, start) infinite;
        }
        
        @keyframes blink-animation {
            to {
                visibility: hidden;
            }
        }
   </style>
<style>
    .table-scroll {
	position:relative;
	/*max-width:600px;*/
	/*margin:auto;*/
	overflow:hidden;
	border:1px solid #000;
}
.table-wrap {
	width:100%;
	overflow:auto;
}
.table-scroll table {
	width:100%;
	margin:auto;
	border-collapse:separate;
	border-spacing:0;
}
.table-scroll th, .table-scroll td {
	padding:5px 10px;
	border:1px solid #000;
	background:#fff;
	white-space:nowrap;
	vertical-align:top;
}
.table-scroll thead, .table-scroll tfoot {
	background:#f9f9f9;
}
.clone {
	position:absolute;
	top:0;
	left:0;
	pointer-events:none;
}
.clone th, .clone td {
	visibility:hidden
}
.clone td, .clone th {
	border-color:transparent
}
.clone tbody th {
	visibility:visible;
	color:red;
}
.clone .fixed-side {
	border:1px solid #000;
	background:#eee;
	visibility:visible;
}
.clone thead, .clone tfoot{background:transparent;}

.green-check{
    appearance:none; -webkit-appearance:none;
    width:20px; height:20px;
    border:2px solid #23a55a; border-radius:6px;
    cursor:pointer; position:relative; transition:0.25s;
}
.green-check:checked{ background-color:#23a55a; border-color:#23a55a; }
.green-check:checked::after{ content:"✔"; position:absolute; top:-3px; left:3px; font-size:15px; color:#fff; font-weight:bold; }

/* row highlight class */
.selected-row { background-color: aquamarine !important; }

</style>

<script>
function checkMaxValue(input, maxValue) {

    if (parseFloat(input.value) > parseFloat(maxValue)) {

        alert("Rate should not exceed " + maxValue);

        input.value = maxValue;

        input.focus();
    }
}
</script>

<script>
     function updateQuoteItem (p_id,i_id,site_id,schedule_id,items_id,quantity,quote_id,supplier_id,rate) {
         
               var txtid = "tax_included"+i_id+"and"+quote_id;
               var tax_included = document.getElementById(txtid).checked;
               
               
             $.ajax({
            url:"updatequote.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
            data: {p_id: p_id, i_id: i_id, site_id: site_id, schedule_id: schedule_id, items_id: items_id, quantity: quantity, quote_id: quote_id, supplier_id: supplier_id, rate: rate,tax_included:tax_included},
            success:function(result){
                console.log(result.abc);
            }
        });
    }
     function updateQuoteItem2 (p_id,i_id,site_id,schedule_id,items_id,quantity,quote_id,supplier_id,tax_included) {
         debugger
            var rates = "rate"+i_id+"and"+quote_id;
            var rate = document.getElementById(rates).value;
            
              var txtid = "tax_included"+i_id+"and"+quote_id;
            var tax_included = document.getElementById(txtid).checked;
            
              var txs= "selected"+i_id+"and"+quote_id;
            var selected = document.getElementById(txs).checked;
        console.log
        $.ajax({
            url:"updatequote.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
             data: {p_id: p_id, i_id: i_id, site_id: site_id, schedule_id: schedule_id, items_id: items_id, quantity: quantity, quote_id: quote_id, supplier_id: supplier_id, rate: rate,tax_included:tax_included,selected:selected},
            success:function(result){
                console.log(result.abc);
            }
        });
    }
    
      function updateQuoteItemnon (p_id,i_id,site_id,schedule_id,items_id,quantity,quote_id,supplier_id,rate) {
         
               var txtid = "tax_includednon"+i_id+"and"+quote_id;
                var tax_included = document.getElementById(txtid).checked;
             $.ajax({
            url:"updatequotenon.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
            data: {p_id: p_id, i_id: i_id, site_id: site_id, schedule_id: schedule_id, items_id: items_id, quantity: quantity, quote_id: quote_id, supplier_id: supplier_id, rate: rate,tax_included:tax_included},
            success:function(result){
                console.log(result.abc);
            }
        });
    }
    
    function updateQuoteItemnon22 (p_id,i_id,quote_id) {
         debugger
            var site_ids = "site_id"+i_id+"and"+quote_id;
            var site_id = document.getElementById(site_ids).value;
            
            var schedule_ids = "schedule_id"+i_id+"and"+quote_id;
            var schedule_id = document.getElementById(schedule_ids).value;
            
            var items_ids = "items_id"+i_id+"and"+quote_id;
            var items_id = document.getElementById(items_ids).value;
            
            var quantitys = "quantity"+i_id+"and"+quote_id;
            var quantity = document.getElementById(quantitys).value;
            
            var supplier_ids = "supplier_id"+i_id+"and"+quote_id;
            var supplier_id = document.getElementById(supplier_ids).value;
         
            var rates = "ratenon"+i_id+"and"+quote_id;
            var rate = document.getElementById(rates).value;
            
              var txtid = "tax_includednon"+i_id+"and"+quote_id;
            var tax_included = document.getElementById(txtid).checked;
            
             var txs= "selectednon"+i_id+"and"+quote_id;
            var selected = document.getElementById(txs).checked;
            
            var txsd= "taxratenon"+i_id+"and"+quote_id;
            var tax_rate = document.getElementById(txsd).value;
 
        $.ajax({
            url:"updatequotenon.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
             data: {p_id: p_id, i_id: i_id, site_id: site_id, schedule_id: schedule_id, items_id: items_id, quantity: quantity, quote_id: quote_id, supplier_id: supplier_id, rate: rate,tax_included:tax_included,selected:selected,tax_rate:tax_rate},
            success:function(result){
                console.log(result.abc);
            }
        });
    }
    
    
     function updateQuoteItemnon2 (p_id,i_id,site_id,schedule_id,items_id,quantity,quote_id,supplier_id,tax_included) {
         debugger
            var rates = "ratenon"+i_id+"and"+quote_id;
            var rate = document.getElementById(rates).value;
            
              var txtid = "tax_includednon"+i_id+"and"+quote_id;
            var tax_included = document.getElementById(txtid).checked;
            
             var txs= "selectednon"+i_id+"and"+quote_id;
            var selected = document.getElementById(txs).checked;
            
            var txsd= "taxratenon"+i_id+"and"+quote_id;
            var tax_rate = document.getElementById(txsd).value;
 
        $.ajax({
            url:"updatequotenon.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
             data: {p_id: p_id, i_id: i_id, site_id: site_id, schedule_id: schedule_id, items_id: items_id, quantity: quantity, quote_id: quote_id, supplier_id: supplier_id, rate: rate,tax_included:tax_included,selected:selected,tax_rate:tax_rate},
            success:function(result){
                console.log(result.abc);
            }
        });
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
$p_id = $_GET['p_id'];
$querys=mysqli_query($con,"SELECT * FROM purchase where id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$dated=$rows['dated']; $purchase_no=$rows['purchase_no']; 
$site=$rows['site']; $product_type=$rows['product_type'];
$site_id=$rows['site']; 
$notes=$rows['notes'];
$material=$rows['material'];
$status=$rows['status']; 
$created_by=$rows['created_by'];
$created_at=$rows['created_at']; 
$pm_approval=$rows['pm_approval']; 
$pm_approved_by=$rows['pm_approved_by']; 
$pm_approved_on=$rows['pm_approved_on']; 
$tender_approval=$rows['tender_approval']; 
$tender_approved_by=$rows['tender_approved_by']; 
$tender_approved_on=$rows['tender_approved_on']; 
$purchase_approval=$rows['purchase_approval']; 
$purchase_approved_by=$rows['purchase_approved_by']; 
$purchase_approved_on=$rows['purchase_approved_on'];
$md_approval=$rows['md_approval'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];

$priority=$rows['priority'];
                                $pm_approval_notes=$rows['pm_approval_notes'];
                                $tender_approval_notes=$rows['tender_approval_notes'];
                                $purchase_approval_notes=$rows['purchase_approval_notes'];
                                $md_approval_notes=$rows['md_approval_notes'];
}
?>

                    <!-- row -->
                    <div class="row">
                        <!-- col -->
                        <div class="col-md-12">
 <section class="tile">

                                <!-- tile header -->
                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Add Quotation Items</strong></h1>          
                                     <a class="btn btn-danger btn-xs" href="purchase.php?p_id=<?php echo $id;?>">Back</a>
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						   <a class="btn btn-success btn-xs" target="_blank" href="print_purchase.php?p_id=<?php echo $id;?>">Print</a>
						   
						   
						   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <a class="btn btn-info btn-xs" href="add_purchase.php?p_id=<?php echo $id;?>">View Purchase Items</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <a class="btn btn-success btn-xs" href="add_quote.php?p_id=<?php echo $id;?>">View Quotation</a>
                                    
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
                    
                                <table class="table table-custom">
                                        <thead>
                                        <tr>
                                            <th>Date</th><th>Indent No</th>
                                            <th>Site</th>
                                            <th>Type</th><th>Priority</th>
                                            <!--<th>Notes</th>-->
                                            <th>Material</th>
                                            <th >Status</th>
                                            <th align="">Raised By</th>
						               </tr>
                                        </thead>
										<tbody>
			                        <tr>
                                    <td><?php echo display_date($dated);?></td>
                                    <td><?php echo $purchase_no;?></td>
                                    <td><?php echo display_site($site);?></td>
                                    <td><?php echo display_product_type($product_type);?></td>
                                    <td><b class="blink" style="color:<?php echo display_priority_color($priority);?>"><?php echo display_priority($priority);?></b></td>
                                    <!--<td><?php echo $notes;?></td>-->
                                    <td> <?php echo nl2br(htmlspecialchars($material)); ?></td>
                                    <td><?php echo display_status($status);?></td>
                                    <td align=""><?php echo display_employee($created_by);?><br><i style="font-size: 11px;"><?php echo display_datetime($created_at);?></i></td>
                                   
                                    </tr>
                                  </tbody>
                                </table>
                                
        
        
                                <!-- tile body -->
                                <div class="tile-body">
                                  <hr>
                                  <h3>Add Supplier Items</h3>
                                  <div class="row">
                                       <form action="process.php" enctype="multipart/form-data" method="post">
                                           <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                           <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            <div class="form-group col-md-3">
                                            <label for="exampleInput">Supplier</label>
                                            <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="supplier_id" required>
								                <option value="">Choose</option>
                								<?php 
                								$query=mysqli_query($con,"SELECT * FROM suppliers ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$did=$rows['id'];
                                                $company_name=$rows['company_name'];
                								?>	
                								<option value="<?php echo $did;?>"><?php echo $company_name;?></option>
                                      
                								<?php } ?>
            							
            								</select>
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Quote Ref No</label>
                                            <input type="text" class="form-control"  name="quote_ref_no" >
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Expected Date Of Delivery</label>
                                            <input type="date" class="form-control" required name="expected_delivery" >
                                            </div>
                                            <div class="form-group col-md-2">
                                            <label for="exampleInput">Payment Terms</label>
                                            <input type="text" class="form-control"  name="notes" >
                                            </div>
                                                <?php  
                                                $query = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                while($rows = mysqli_fetch_array($query)){
                                                    $other_charges_master_id = $rows['id'];
                                                    $other_charges_master = $rows['other_charges_master'];
                                                    $required = $rows['required'];
                                                ?>
                                                    <div class="form-group col-md-2">
                                                        <label for="charge_<?php echo $other_charges_master_id; ?>">
                                                            <?php echo $other_charges_master; ?>
                                                        </label>
                                                        <input type="text" 
                                                               class="form-control"  
                                                               name="charges[<?php echo $other_charges_master_id; ?>]" 
                                                               id="charge_<?php echo $other_charges_master_id; ?>"
                                                               <?php if($required=="1"){ echo "required"; } ?>>
                                                    </div>
                                                <?php } ?>
                                            
                                            <div class="form-group col-md-2">
                                                <label>Files</label>
                                                <input type="file" class="form-control" name="file[]" multiple>
                                            </div>
                                            
                                            <div class="form-group col-md-8">
                                            <label for="exampleInput">Terms & Conditions</label>
                                            
                                                <textarea cols="6" name="terms" class="form-control">1) The Total Amount is inclusive of GST & Transport.
                                                2) Delivery Type : Delivery to our project site end.
                                                3) Quality : Quality is a main criteria. If there is any defect/rejection, the same should be replaced immediately at free of cost.
                                                4) Sign and return the duplicate copy of this order to us immediately as a token of your acceptance.
                                                5) Send one copy of your invoice to our Head Office and a duplicate invoice copy to our site address. Mention our Purchase Order Number in your invoice.
                                                6) Mention your GST No. and AID GST No. in your invoice.</textarea>
                                            </div>
                                             <div class="form-group col-md-2">
                                             <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_quote_supplier" ><i class="fa fa-arrow-right"></i> Save</button>
                                            </div>
                                       </form>
                                    
                                    <table class="table table-cus
                                    </div>tom">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>Supplier</th>
                            <th>Delivery Date</th>
                            <th>Quote Ref No</th>
                            <th>Notes</th>
                                                <?php  
                                                $query = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                while($rows = mysqli_fetch_array($query)){
                                                    $other_charges_master_id = $rows['id'];
                                                    $other_charges_master = $rows['other_charges_master'];
                                                    $required = $rows['required'];
                                                ?>
                                                    <th><?php echo $other_charges_master;?></th>
                                                <?php } ?>
                            <th>File</th>
							<th>Options</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$entry_id=$rows['id'];
$i_id=$rows['id'];
$p_id=$rows['p_id']; 
$site_id=$rows['site_id']; 
$supplier_id=$rows['supplier_id']; 
$notes=$rows['notes']; 
$freight=$rows['freight']; 
$loading=$rows['loading']; $terms=$rows['terms'];
$quote_ref_no=$rows['quote_ref_no'];
$quotation=$rows['quotation']; 
$expected_delivery=$rows['expected_delivery'];

$quotation = !empty($quotation)
    ? explode(",", $quotation)
    : [];
    
?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_supplier($supplier_id);?></td>
                            <td>
                                <?php echo display_date($expected_delivery);?>
                            </td>
                            <td><?php echo $quote_ref_no;?></td>
                            <td><?php echo $notes;?></td>
                                                <?php  
                                                $querydf = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                while($rows = mysqli_fetch_array($querydf)){
                                                    $other_charges_master_id = $rows['id'];
                                                    $other_charges_master = $rows['other_charges_master'];
                                                    $required = $rows['required'];
                                                       
                                                ?>
                                                    <td><?php
                                                    
                                                        $quersdys=mysqli_query($con,"SELECT * FROM purchase_quotations_other_charges where p_id='$p_id' AND purchase_quotations_id='$entry_id' AND charges_id='$other_charges_master_id' ORDER BY id ASC");
                                                        WHILE($rows=mysqli_fetch_array($quersdys)){
                                                        $value=$rows['value'] ?? 0;
                                                         echo $value;
                                                        }
                                                    
                                                    ?></td>
                                                <?php } ?>
                                <td>
                                    <?php
                                            foreach ($quotation as $file) {
                                                $file = trim($file);
                                            
                                                if ($file != '') {
                                                   echo '<a href="'.$file.'" target="_blank">..'.substr(basename($file), -20).'</a><br>';
                                                }
                                            }
                                    ?>
                                </td>
                                <td><?php if($update_f=="1"){ ?>
                                    <form action="process.php" method="post">
						        <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_quote_supplier" > Delete</button>
						        </form>
                            <?php } ?></td>
                            <td><?php if($update_f=="1"){ ?><a class="btn btn-info btn-xs" data-toggle="modal" data-target="#<?php echo $id;?>">Update</a><?php } ?></td>
                            </tr>
                            
                            <div class="modal fade" id="<?php echo $id;?>"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                        					    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
                                                <h3 class="modal-title custom-font">Edit</h3>
                                            </div>
                                            <div class="modal-body">
                                             <form role="form" method="post" action="process.php">
                                                    <input type="hidden" name="entry_id" value="<?php echo $entry_id;?>">
                        					        <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                                    <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                                    <div class="form-group col-md-12">
                                                    <label for="exampleInput">Supplier</label>
                                                    <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="supplier_id" required>
        								                <option value="">Choose</option>
                        								<?php 
                        								$query=mysqli_query($con,"SELECT * FROM suppliers ORDER BY id ASC");
                        								WHILE($rows=mysqli_fetch_array($query)){
                        								$did=$rows['id'];
                                                        $company_name=$rows['company_name'];
                        								?>	
                        								<option <?php if($supplier_id==$did){ echo "selected"; } ?> value="<?php echo $did;?>"><?php echo $company_name;?></option>
                                              
                        								<?php } ?>
                    							
                    								</select>
                                                    </div>
                                                    
                                                    <div class="form-group col-md-12">
                                                    <label for="exampleInput">Quote Ref No</label>
                                                    <input type="text" class="form-control"  name="quote_ref_no" value="<?php echo $quote_ref_no;?>" >
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                    <label for="exampleInput">Expected Date Of Delivery</label>
                                                    <input type="date" class="form-control"  name="expected_delivery" value="<?php echo $expected_delivery;?>" >
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                    <label for="exampleInput">Payment Terms</label>
                                                    <input type="text" class="form-control"  name="notes" value="<?php echo $notes;?>" >
                                                    </div>
                                                <?php  
                                                $query = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                while($rows = mysqli_fetch_array($query)){
                                                    $other_charges_master_id = $rows['id'];
                                                    $other_charges_master = $rows['other_charges_master'];
                                                    $required = $rows['required'];
                                                    
                                                        $quersdys=mysqli_query($con,"SELECT * FROM purchase_quotations_other_charges where p_id='$p_id' AND purchase_quotations_id='$id' AND charges_id='$other_charges_master_id' ORDER BY id ASC");
                                                        WHILE($rows=mysqli_fetch_array($quersdys)){
                                                        $value=$rows['value'] ?? 0;
                                                        }
                                                ?>
                                                    <div class="form-group col-md-12">
                                                        <label for="charge_<?php echo $other_charges_master_id; ?>">
                                                            <?php echo $other_charges_master; ?>
                                                        </label>
                                                        <input type="text" value="<?php echo $value;?>"
                                                               class="form-control"  
                                                               name="charges[<?php echo $other_charges_master_id; ?>]" 
                                                               id="charge_<?php echo $other_charges_master_id; ?>"
                                                               <?php if($required=="1"){ echo "required"; } ?>>
                                                    </div>
                                                <?php } ?>
                                            
                                         
                                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Terms & Conditions</label>
                                            
                                                <textarea rows="6" name="terms" class="form-control"><?php echo $terms; ?></textarea>
                                            </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="edit_quote_supplier" ><i class="fa fa-arrow-right"></i> Save</button>
                        						
                        						 </form> 
                        						 
                                                <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                                            </div>
                        					 
                                        </div>
                                    </div>
                                </div>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
                                    <br>
                                    <h3>Quotation Items</h3>  <a class="btn btn-danger btn-xs" target="_blank" href="print_quote.php?p_id=<?php echo $p_id;?>">Print Comparision Chart</a>
                                    
                                    <?php
                                    $querys=mysqli_query($con,"SELECT * FROM purchase_items where p_id='$p_id' ORDER BY id ASC");
                                    $count=mysqli_num_rows($querys);
                                    if($count!="0"){
                                    ?>
                                    <h3>Tendered Materials</h3>
                                    <table class="table table-custom">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">Sno</th>
                                            <th rowspan="2">Scehdule</th>
                                            <th rowspan="2">Category</th>
                                            <th rowspan="2">Name</th>
                                            <th rowspan="2">Approved Qty</th>
                                            <th rowspan="2">UOM</th>
                                            <th rowspan="2">BOQ Rate</th>
                                            <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            $quote_ref_no=$rows['quote_ref_no'];
                                            ?>
                                                <th colspan="4" align="center"><?php echo display_supplier($supplier_id);?>-<?php echo $quote_ref_no;?></th>
                                            <?php } ?>
						               </tr>
						               <tr>
						                    <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            ?>
                                                <td>GST</td>
                                                <td>Rate</td>
                                                <td>Tax</td>
                                                <td>Total</td>
                                            <?php } ?>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_items where p_id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$i_id=$rows['id'];
$p_id=$rows['p_id']; 
$schedule_id=$rows['schedule_id']; 
$items_id=$rows['items_id']; 
$quantity=$rows['quantity']; 
$rate=$rows['rate']; $boq_rate=$rows['rate']; 
$a_quantity=$rows['a_quantity']; 
$description=$rows['description']; 


$queryssa=mysqli_query($con,"SELECT * FROM site_items where site_schedule_id='$schedule_id' AND site_id='$site_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$actualreq_quantity=$rows['quantity'];
}

$queryfs=mysqli_query($con,"SELECT * FROM item where id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryfs)){
$tax=$rows['tax']; 
}

?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <td><?php echo display_site_schedule($schedule_id);?></td>
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?></td>
                            <td style="color: green;font-weight: bold;"><?php echo $a_quantity;?></td>
                            <td><?php echo display_item_unit($items_id);?></td>
                            <td><?php echo $rate;?></td>
                            <?php
                            $queryxs=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($queryxs)){
                            $supplier_id=$rows['supplier_id']; 
                            $quote_id=$rows['id']; 
                            
                                 $rate=""; $tax_included="1";
                                 $rate="";
                                    $tax_total="";
                                    $total="";
                                    $selected="0";
                                $fert="SELECT * from quotation_items where p_items_id='$i_id' AND p_id='$p_id' AND site_id='$site_id' AND schedule_id='$schedule_id' AND items_id='$items_id'
                                AND quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                $der=mysqli_query($con,$fert);
                                WHILE($rows=mysqli_fetch_array($der)){
                                    $rate=$rows['rate'];
                                    $tax_total=$rows['tax_total'];
                                    $total=$rows['total'];
                                    $tax_included=$rows['tax_included'];
                                    $selected=$rows['selected'];
                                }
                            ?>
                              <td class="select-cell row-<?php echo $i_id;?> supplier-<?php echo $supplier_id;?>"
                                    <?php if($selected=="1") { ?> style="background-color: aquamarine;" <?php } ?> >
                                    <input type="checkbox" id="tax_included<?php echo $i_id;?>and<?php echo $quote_id;?>"
                                           onchange="updateQuoteItem2('<?php echo $p_id;?>','<?php echo $i_id;?>','<?php echo $site_id;?>','<?php echo $schedule_id;?>','<?php echo $items_id;?>','<?php echo $a_quantity;?>','<?php echo $quote_id;?>','<?php echo $supplier_id;?>',this.value)"
                                           name="tax_included" <?php if($tax_included=="1"){ echo "checked"; }?>> <i><?php echo $tax;?>%</i>
                                </td>
                                
                                <td class="select-cell row-<?php echo $i_id;?> supplier-<?php echo $supplier_id;?>"
                                    <?php if($selected=="1") { ?> style="background-color: aquamarine;" <?php } ?> >
                                    <!-- hidden inputs ... -->
                                    <input type="number" id="rate<?php echo $i_id;?>and<?php echo $quote_id;?>" oninput="checkMaxValue(this, <?php echo $boq_rate;?>)"
                                           onfocusout="updateQuoteItem2('<?php echo $p_id;?>','<?php echo $i_id;?>','<?php echo $site_id;?>','<?php echo $schedule_id;?>','<?php echo $items_id;?>','<?php echo $a_quantity;?>','<?php echo $quote_id;?>','<?php echo $supplier_id;?>',this.value)"
                                           style="width:100px" step="0.01" value="<?php echo $rate;?>" max="<?php echo $boq_rate;?>" name="rate">
                                
                                    <input type="checkbox" 
                                           class="green-check select-one row-<?php echo $i_id;?> supplier-<?php echo $supplier_id;?>"
                                           id="selected<?php echo $i_id;?>and<?php echo $quote_id;?>"
                                           onchange="handleSingleSelect('<?php echo $i_id;?>','<?php echo $supplier_id;?>', this);
                                                     updateQuoteItem2('<?php echo $p_id;?>','<?php echo $i_id;?>','<?php echo $site_id;?>','<?php echo $schedule_id;?>','<?php echo $items_id;?>','<?php echo $a_quantity;?>','<?php echo $quote_id;?>','<?php echo $supplier_id;?>',this.value)"
                                           name="selected" <?php if($selected=="1"){ echo "checked"; }?>>
                                </td>
                                
                                <td class="select-cell row-<?php echo $i_id;?> supplier-<?php echo $supplier_id;?>"
                                    <?php if($selected=="1") { ?> style="background-color: aquamarine;" <?php } ?> >
                                    <?php echo $tax_total;?>
                                </td>
                                
                                <td class="select-cell row-<?php echo $i_id;?> supplier-<?php echo $supplier_id;?>"
                                    <?php if($selected=="1") { ?> style="background-color: aquamarine;" <?php } ?> >
                                    <?php echo $total;?>
                                </td>
                            <?php } ?>
                        
                            </tr>
<?php } ?>   

                                       <tr>
                                           <td colspan="6" align="right"><b>Sub Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            
                                            $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                            $der=mysqli_query($con,$fert);
                                            WHILE($rows=mysqli_fetch_array($der)){
                                                $rate         = $rows['rate'] ?? 0;
                                                $tax_total    = $rows['tax_total'] ?? 0;
                                                $total        = $rows['total'] ?? 0;
                                                $tax_included = $rows['tax_included'] ?? 0;
                                            }
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo $tax_total;?></td>
                                                <td><?php echo $total;?></td>
                                            <?php } ?>
						               </tr>
						               
						                        <?php  
                                                $querydf = mysqli_query($con, "SELECT * FROM other_charges_master ORDER BY id ASC");
                                                while($rows = mysqli_fetch_array($querydf)){
                                                    $other_charges_master_id = $rows['id'];
                                                    $other_charges_master = $rows['other_charges_master'];
                                                    $required = $rows['required'];
                                                       
                                                ?>
                                                        <tr>
                                                           <td colspan="6" align="right"><b><?php echo $other_charges_master;?></b></td>
                						                   <?php
                                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                                            WHILE($rows=mysqli_fetch_array($querys)){
                                                            $supplier_id=$rows['supplier_id']; $purchase_quotations_id=$rows['id'];
                                                                
                                                                $value=0;
                                                                $fert="SELECT * FROM purchase_quotations_other_charges where supplier_id='$supplier_id' AND p_id='$p_id' AND purchase_quotations_id='$purchase_quotations_id' AND charges_id='$other_charges_master_id' ORDER BY id ASC";
                                                               
                                                                $quersdys=mysqli_query($con,$fert);
                                                                WHILE($rows=mysqli_fetch_array($quersdys)){
                                                                $value=$rows['value'] ?? 0;
                                                                }
                                                            ?>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td> <?php echo $value;?></td>
                                                            <?php } ?>
                						               </tr>
                                                <?php } ?>
                                                
						               
						               <tr>
                                           <td colspan="6" align="right"><b>Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            $freight=$rows['freight']; 
                                            $loading=$rows['loading'];
                                                
                                                    $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                                    $der=mysqli_query($con,$fert);
                                                    WHILE($rows=mysqli_fetch_array($der)){
                                                    $rate         = $rows['rate'] ?? 0;
                                                    $tax_total    = $rows['tax_total'] ?? 0;
                                                    $total        = $rows['total'] ?? 0;
                                                    $tax_included = $rows['tax_included'] ?? 0;
                                                    }
                                                    
                                                    $fert="SELECT SUM(value) as value from purchase_quotations_other_charges where purchase_quotations_id='$quote_id' AND p_id='$p_id' AND supplier_id='$supplier_id'";
                                                    $der=mysqli_query($con,$fert);
                                                    WHILE($rows=mysqli_fetch_array($der)){
                                                    $other_value= $rows['value'] ?? 0;
                                                    }
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td> <?php echo (float)$total+(float)$other_value;?></td>
                                            <?php } ?>
						               </tr>


                                        </tbody>
                                    </table>
                                    <?php } ?>
                                    
                                    
                                    <?php
                                    $queryd=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND md_approval='1' ORDER BY id DESC");
    								$count=mysqli_num_rows($queryd);
    								if($count=="0"){
    							    ?>
                                    <center>
                                        
                                        <form action="" method="post">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                            <button type="submit"  name="" class="btn btn-info" onclick="return confirm('Are you sure?');">Save Quote</button>
                                        </form>
                                        
                                        <br><br>
                                        <form action="process.php" method="post">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                            <button type="submit"  name="save_quote_regenerate_po" class="btn btn-success" onclick="return confirm('Are you sure?');">Save & Update PO</button>
                                        </form>
                                    </center>
                                    <?php } ?>
                                    
                                    
<?php
$querys=mysqli_query($con,"SELECT * FROM purchase_items_non where p_id='$p_id' ORDER BY id ASC");
$count=mysqli_num_rows($querys);
if($count!="0"){
?>
<hr>
<h3>Non Tendered Materials</h3>



                                    <div id="table-scroll" class="table-scroll">
                                      <div class="table-wrap">
                                        <table class="main-table">
                                        <thead>
                                        <tr>
                                            <th class="fixed-side" scope="col" rowspan="2">Sno</th>
                                            <th class="fixed-side" scope="col" rowspan="2">Name</th>
                                            <th class="fixed-side" scope="col" rowspan="2">Type</th>
                                            <th class="fixed-side" scope="col" rowspan="2">Approved Qty</th>
                                            <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            ?>
                                                <th scope="col" colspan="5" align="center"><?php echo display_supplier($supplier_id);?></th>
                                            <?php } ?>
						               </tr>
						               <tr>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id']; 
                                            ?>
                                                <td scope="col">Tax Included?</td>
                                                <td scope="col">Tax %</td>
                                                <td scope="col">Rate</td>
                                                <td scope="col">Tax</td>
                                                <td scope="col">Total</td>
                                            <?php } ?>
						               </tr>
                                        </thead>
										<tbody>
<?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM purchase_items_non where p_id='$p_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$i_id=$rows['id'];
$p_id=$rows['p_id']; 
$schedule_id=$rows['schedule_id']; 
$items_id=$rows['items_id']; 
$quantity=$rows['quantity']; 
$a_quantity=$rows['a_quantity']; 
$description=$rows['description']; 
$type=$rows['type'];


?>
                            <tr>
                            <td class="fixed-side"><?php echo $sno;$sno=$sno+1;?></td>
                            <td class="fixed-side"><?php echo $items_id;?></td>
                             <td class="fixed-side" ><?php echo $type;?></td>
                            <td class="fixed-side" style="color: green;font-weight: bold;"><?php echo $a_quantity;?></td>
                            <?php
                            $queryxs=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                            WHILE($rows=mysqli_fetch_array($queryxs)){
                            $supplier_id=$rows['supplier_id']; 
                            $quote_id=$rows['id']; 
                            
                                 $rate=""; 
                                 $tax_included="1";
                                 $rate="";
                                    $tax_total="";
                                    $total="";
                                    $tax_rate="";
                                    $selected="0";
                                $fert="SELECT * from quotation_items_non where p_items_id='$i_id' AND p_id='$p_id' AND site_id='$site_id' 
                                AND quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                $der=mysqli_query($con,$fert);
                                WHILE($rows=mysqli_fetch_array($der)){
                                    $rate=$rows['rate'];
                                    $tax_total=$rows['tax_total'];
                                    $tax_rate=$rows['tax_rate'];
                                    $total=$rows['total'];
                                    $tax_included=$rows['tax_included'];
                                    $selected=$rows['selected'];
                                }
                            ?>
                               <td>
                                    <!--<form action="process.php" method="post">-->
                                    <input type="checkbox" id="tax_includednon<?php echo $i_id;?>and<?php echo $quote_id;?>"
                                    onchange="updateQuoteItemnon22('<?php echo $p_id;?>','<?php echo $i_id;?>','<?php echo $quote_id;?>')"
                                    name="tax_included" <?php if($tax_included=="1"){ echo "Checked"; }?>>
                               </td>
                               <td>
                                    <input type="number" id="taxratenon<?php echo $i_id;?>and<?php echo $quote_id;?>" onfocusout="updateQuoteItemnon22('<?php echo $p_id;?>','<?php echo $i_id;?>','<?php echo $quote_id;?>')" style="width:100px" step="0.01" value="<?php echo $tax_rate;?>" name="tax_rate">
                               </td>
                               <td> 
                                        <input type="hidden"  name="p_id" value="<?php echo $p_id;?>">
                                        <input type="hidden" id="p_items_id<?php echo $i_id;?>and<?php echo $quote_id;?>" name="p_items_id" value="<?php echo $i_id;?>">
                                        <input type="hidden" id="site_id<?php echo $i_id;?>and<?php echo $quote_id;?>" name="site_id" value="<?php echo $site_id;?>">
                                        <input type="hidden" id="schedule_id<?php echo $i_id;?>and<?php echo $quote_id;?>" name="schedule_id" value="<?php echo $schedule_id;?>">
                                        <input type="hidden" id="items_id<?php echo $i_id;?>and<?php echo $quote_id;?>" name="items_id" value="<?php echo $items_id;?>">
                                        <input type="hidden" id="quantity<?php echo $i_id;?>and<?php echo $quote_id;?>" name="quantity" value="<?php echo $a_quantity;?>">
                                        <input type="hidden" name="quote_id" value="<?php echo $quote_id;?>">
                                        <input type="hidden" id="supplier_id<?php echo $i_id;?>and<?php echo $quote_id;?>" name="supplier_id" value="<?php echo $supplier_id;?>">
                                        <input type="hidden" name="change_quote_rate">
                                        <input type="number" id="ratenon<?php echo $i_id;?>and<?php echo $quote_id;?>" onfocusout="updateQuoteItemnon22('<?php echo $p_id;?>','<?php echo $i_id;?>','<?php echo $quote_id;?>')" style="width:100px" step="0.01" value="<?php echo $rate;?>" name="rate">
                                     <input type="checkbox" id="selectednon<?php echo $i_id;?>and<?php echo $quote_id;?>"
                                    onchange="updateQuoteItemnon22('<?php echo $p_id;?>','<?php echo $i_id;?>','<?php echo $quote_id;?>')"
                                    name="selected" <?php if($selected=="1"){ echo "Checked"; }?>>
                                    <!--</form>-->
                                </td>
                                <td>
                                    <?php echo $tax_total;?>
                                </td>
                                <td>
                                    <?php echo display_amount($total);?>
                                </td>
                            <?php } ?>
                        
                            </tr>
                            
<?php } ?>   
 <tr>
                                           <td class="fixed-side" colspan="4" align="right"><b>Sub Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            
                                            $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items_non where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                            $der=mysqli_query($con,$fert);
                                            WHILE($rows=mysqli_fetch_array($der)){
                                                $rate=$rows['rate'];
                                                $tax_total=$rows['tax_total'];
                                                $total=$rows['total'];
                                                $tax_included=$rows['tax_included'];
                                            }
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo display_amount($tax_total);?></td>
                                                <td> <?php echo display_amount($total);?></td>
                                            <?php } ?>
						               </tr>
						               <tr>
                                           <td class="fixed-side" colspan="4" align="right"><b>Freight</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            $freight=$rows['freight']; 
                                                $loading=$rows['loading'];
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td> <?php echo display_amount($freight);?></td>
                                            <?php } ?>
						               </tr>
						               <tr>
                                           <td class="fixed-side" colspan="4" align="right"><b>Loading & Unloading</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            $freight=$rows['freight']; 
                                                $loading=$rows['loading'];
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo display_amount($loading);?></td>
                                            <?php } ?>
						               </tr>
						               <tr>
                                           <td class="fixed-side" colspan="4" align="right"><b>Total</b></td>
						                   <?php
                                            $querys=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id' ORDER BY id ASC");
                                            WHILE($rows=mysqli_fetch_array($querys)){
                                            $supplier_id=$rows['supplier_id'];
                                            $quote_id=$rows['id'];
                                            $freight=$rows['freight']; 
                                            $loading=$rows['loading'];
                                                
                                                 $fert="SELECT SUM(tax_total) as tax_total,SUM(total) as total from quotation_items_non where  quote_id='$quote_id' AND supplier_id='$supplier_id'";
                                                $der=mysqli_query($con,$fert);
                                                WHILE($rows=mysqli_fetch_array($der)){
                                                $rate=$rows['rate'];
                                                $tax_total=$rows['tax_total'];
                                                $total=$rows['total'];
                                                $tax_included=$rows['tax_included'];
                                            }
                                            ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td> <?php echo display_amount($total+$freight+$loading);?></td>
                                            <?php } ?>
						               </tr>

                                       
                                        </tbody>
                                    </table>
                                    </div>
                                    </div>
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
    jQuery(document).ready(function() {
   jQuery(".main-table").clone(true).appendTo('#table-scroll').addClass('clone');   
 });

</script>

<script>
function handleSingleSelect(rowId, supplierId, currentCheckbox) {
    // Uncheck other checkboxes in same item (row) except current
    let rowCheckboxes = document.querySelectorAll(".select-one.row-" + rowId);
    rowCheckboxes.forEach(cb => {
        if (cb !== currentCheckbox) {
            // if it was checked before, uncheck it
            cb.checked = false;
        }
    });

    // Remove highlight from ALL supplier cells for this row (clear class AND inline style)
    let allRowCells = document.querySelectorAll(".select-cell.row-" + rowId);
    allRowCells.forEach(cell => {
        cell.classList.remove("selected-row");
        // clear inline background if present
        cell.style.backgroundColor = "";
        // or, to remove any style attribute entirely:
        // cell.removeAttribute('style');
    });

    // If current is checked → add highlight only for target supplier cells
    if (currentCheckbox.checked) {
        let targetCells = document.querySelectorAll(".select-cell.row-" + rowId + ".supplier-" + supplierId);
        targetCells.forEach(cell => cell.classList.add("selected-row"));
    }
}
</script>



<script>
            $(window).load(function(){

                    
                    
                    
                var table4 = $('#advanced-usage').DataTable({
                      "paging": false,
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

