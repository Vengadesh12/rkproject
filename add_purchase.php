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
      input::-webkit-outer-spin-button,
      input::-webkit-inner-spin-button {
         -webkit-appearance: none;
      }
   </style>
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
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

<script>
     function updateQuoteItem (p_id,i_id,a_quantity) {
            var txtid = "desc"+i_id;
            var description = document.getElementById(txtid).value;
        $.ajax({
            url:"updatepurchase.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
            data: {p_id: p_id, i_id: i_id, a_quantity: a_quantity,description:description,type:1},
            success:function(result){
                console.log(result.abc);
            }
        });
    }
    
    function updateQuoteItem2 (p_id,i_id,description) {
            var txtid = "a_quantity"+i_id;
            var a_quantity = document.getElementById(txtid).value;
        $.ajax({
            url:"updatepurchase.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
            data: {p_id: p_id, i_id: i_id, a_quantity: a_quantity,description:description,type:1},
            success:function(result){
                console.log(result.abc);
            }
        });
    }
    
     function updateQuoteItemnon (p_id,i_id,a_quantity) {
            var txtid = "descnon"+i_id;
            var description = document.getElementById(txtid).value;
        $.ajax({
            url:"updatepurchase.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
            data: {p_id: p_id, i_id: i_id, a_quantity: a_quantity,description:description,type:2},
            success:function(result){
                console.log(result.abc);
            }
        });
    }
    
    function updateQuoteItem2non (p_id,i_id,description) {
            var txtid = "a_quantitynon"+i_id;
            var a_quantity = document.getElementById(txtid).value;
        $.ajax({
            url:"updatepurchase.php",    //the page containing php script
            type: "post",    //request type,
            dataType: 'json',
            data: {p_id: p_id, i_id: i_id, a_quantity: a_quantity,description:description,type:2},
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
$id=$rows['id'];$purchase_id=$rows['id'];
$dated=$rows['dated']; $purchase_no=$rows['purchase_no']; 
$site=$rows['site'];
$product_type=$rows['product_type']; 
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
                                    <h1 class="custom-font"><strong>Add Purchase Items</strong></h1>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-danger btn-xs" href="purchase.php?p_id=<?php echo $id;?>">Back</a>
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						                <a class="btn btn-success btn-xs" target="_blank" href="print_purchase.php?p_id=<?php echo $id;?>">Print</a>
                                    
                                    
                                    
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <a class="btn btn-success btn-xs" href="add_purchase.php?p_id=<?php echo $id;?>">View Purchase Items</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <a class="btn btn-info btn-xs" href="add_quote.php?p_id=<?php echo $id;?>">View Quotation</a>
                                    
                                    
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <?php if($update_f=="1"){ ?>
                                 
                                    
                                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <button class="btn btn-info"   data-toggle="modal" data-target="#restoreModel2">Update Purchase Type</button>
                                    
                                    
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
                    <?php if($read_f=="1") { ?>
                    
                                <table class="table table-custom">
                                        <thead>
                                        <tr>
                                            <th>Date</th><th>Indent No</th>
                                            <th>Site</th><th>Type</th><th>Priority</th>
                                            <!--<th>Notes</th>-->
                                            <th>Material</th>
                                            <th>Status</th>
                                            <th align="center">Raised By</th>
                                            <th align="center">PM/PD Approval</th>
                                            <th align="center">Admin Approval</th>
                                            <!--<th align="center">Pur Approval</th>-->
                                            <!--<th align="center">MD Approval</th>-->
						               </tr>
                                        </thead>
										<tbody>
			                        <tr>
                                    <td><?php echo display_date($dated);?></td>
                                    <td><?php echo $purchase_no;?></td>
                                    <td><?php echo display_site($site);?></td>
                                    <td><?php echo display_product_type($product_type);?></td>
                                    <td><b  class="<?php if($priority == 2) echo 'blink'; ?>"style="color:<?php echo display_priority_color($priority);?>"><?php echo display_priority($priority);?></b></td>
                                    <!--<td><?php echo $notes;?></td>-->
                                    <td> <?php echo nl2br(htmlspecialchars($material)); ?></td>
                                    <td><?php echo display_status($status);?></td>
                                    <td align="center"><?php echo display_employee($created_by);?><br><i style="font-size: 11px;"><?php echo display_datetime($created_at);?></i></td>
                                    <td align="center"> 
                                        <a  data-toggle="modal" data-target="#myModal1">  
                                            <?php if($pm_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
                                            <br>
                                            <?php echo display_employee($pm_approved_by);?>
                                            <br><i style="font-size: 11px;"><?php echo $pm_approval_notes;?>
                                            <br><i style="font-size: 11px;"><?php echo display_datetime($pm_approved_on);?>
                                        </a>
                                    </td> 
                                    
                                    <td align="center"> 
                                            
                                                <a <?php if($emp_department==19) { ?> data-toggle="modal" data-target="#myModal2" <?php } ?> >
                                               
                                                <?php if($tender_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
                                                <br>
                                                <?php echo display_employee($tender_approved_by);?>
                                                <br><i style="font-size: 11px;"><?php echo $tender_approval_notes;?>
                                                <br><i style="font-size: 11px;"><?php echo display_datetime($tender_approved_on);?>
                                             
                                                </a>
                                    </td> 
                                    <!--<td align="center"> -->
                                      
                                    <!--    <a <?php if($emp_department==20) { ?> data-toggle="modal" data-target="#myModal3" <?php } ?> > -->
                                    <!--        <?php if($purchase_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> -->
                                    <!--        <br>-->
                                    <!--        <?php echo display_employee($purchase_approved_by);?>-->
                                    <!--        <br><i style="font-size: 11px;"><?php echo display_datetime($purchase_approved_on);?>-->
                                    <!--    </a>-->
                                    <!--</td> -->
                                    <!--<td align="center">-->
                                       
                                    <!--        <a <?php if($emp_department==18) { ?> data-toggle="modal" data-target="#myModal4" <?php } ?> > -->
                                    <!--        <?php if($md_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?>-->
                                    <!--        <br>-->
                                    <!--        <?php echo display_employee($md_approved_by);?>-->
                                    <!--        <br><i style="font-size: 11px;"><?php echo $md_approval_notes;?>-->
                                    <!--        <br><i style="font-size: 11px;"><?php echo display_datetime($md_approved_on);?>-->
                                    <!--        </a>-->
                                    <!--</td> -->
                                    </tr>
                                  </tbody>
                                </table>

        
        <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Tender Approval</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                           <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                           
                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Approval Status</label>
                                            <select class="form-control" data-show-subtext="true" data-live-search="true" name="tender_approval" required>
								                
                								<?php if($tender_approval=="0"){?>
                								    <option value="0">Not Approved</option>
                								    <option value="1">Approved</option>
                								<?php }else{ ?>
                								    <option value="1">Approved</option>
                								    <option value="0">Not Approved</option>
                								<?php } ?>
            							
            								</select>
                                            </div> 
                                            
                                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Admin Approval Notes</label>
                                            <input type="text" class="form-control" name="tender_approval_notes" value="<?php echo $tender_approval_notes;?>">
                                            </div>
                                           
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="approve_tender_approval"><i class="fa fa-arrow-right"></i> Submit</button>
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Project Manager Approval</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                           <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                           
                            <div class="form-group col-md-12">
                                            <label for="exampleInput">Approval Status</label>
                                            <select class="form-control" data-show-subtext="true" data-live-search="true" name="pm_approval" required>
								                
                								<?php if($pm_approval=="0"){?>
                								    <option value="0">Not Approved</option>
                								    <option value="1">Approved</option>
                								<?php }else{ ?>
                								    <option value="1">Approved</option>
                								    <option value="0">Not Approved</option>
                								<?php } ?>
            							
            								</select>
                                            </div>  
                                            
                                            <div class="form-group col-md-12">
                                            <label for="exampleInput">PM Approval  Notes</label>
                                            <input type="text" class="form-control" name="pm_approval_notes" value="<?php echo $pm_approval_notes;?>">
                                            </div>
                                           
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="approve_pm_approval"><i class="fa fa-arrow-right"></i> Submit</button>
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>
                                
                                <!-- tile body -->
                                <div class="tile-body">
                                  <hr>
                                  	<div class="modal fade" id="myModalItem" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h3 class="modal-title custom-font">Add New</h3>
                                                            </div>
                                                            <div class="modal-body">
                                                             <form role="form" method="post" action="process.php">
                                                                  <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                        							<div class="form-group col-md-12">
                                                                        <label for="exampleInput">Category</label>
                                        								<select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="category" required>
                                        								<?php 
                                        								$query=mysqli_query($con,"SELECT * FROM item_category ORDER BY id ASC");
                                        								WHILE($rows=mysqli_fetch_array($query)){
                                        								$did=$rows['id'];
                                        								$name_n=$rows['cname'];	
                                        								?>	
                                        								<option value="<?php echo $did;?>"><?php echo $name_n;?></option>
                                                              
                                        								<?php } ?>
                                        							
                                        								</select>
                                                                    </div>
                                                                    <div class="form-group col-md-12">
                                                                        <label for="exampleInput">Item Code</label>
                                                                        <input type="text" class="form-control" name="item_code" value="<?php echo $item_code;?>" id="exampleInput">
                                                                      </div>
                                                                      <div class="form-group col-md-12">
                                                                        <label for="exampleInput">Item Name</label>
                                                                        <input type="text" class="form-control" name="item_name" id="exampleInput">
                                                                      </div>
                                                                      
                                                                        <div class="form-group col-md-12">
                                                                        <label for="exampleInput">Unit</label>
                                        								<select class="chosen-select chosen-transparent form-control" name="unit" required>
                                        								    <option value="">Choose</option>
                                        								<?php 
                                        								$query=mysqli_query($con,"SELECT * FROM uom ORDER BY id ASC");
                                        								WHILE($rows=mysqli_fetch_array($query)){
                                        								$did=$rows['id'];
                                        								$code=$rows['code'];	
                                        								?>	
                                        								<option value="<?php echo $did;?>"><?php echo $code;?></option>
                                                              
                                        								<?php } ?>
                                        							
                                        								</select>
                                                                        </div>
                                                                        <div class="form-group col-md-12">
                                                                        <label for="exampleInput">Tax</label>
                                        								<select class="chosen-select chosen-transparent form-control" name="tax" required>
                                        								    <option value="">Choose</option>
                                        								<?php 
                                        								$query=mysqli_query($con,"SELECT * FROM tax ORDER BY id ASC");
                                        								WHILE($rows=mysqli_fetch_array($query)){
                                        								$tax_name=$rows['tax_name'];
                                        								$tax_percent=$rows['tax_percent'];	
                                        								?>	
                                        								<option value="<?php echo $tax_percent;?>"><?php echo $tax_name;?></option>
                                                              
                                        								<?php } ?>
                                        							
                                        								</select>
                                                                        </div>
                                                                        
                                                                </div>
                                                            <div class="modal-footer">
                                                                <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_item_master"><i class="fa fa-arrow-right"></i> Submit</button>
                                                                <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                                                            </div>
                                        					  </form> 
                                                        </div>
                                                    </div>
                                                </div>


                                  <h3>Add Tendered Items	<button class="btn btn-success btn-xs" data-toggle="modal" data-target="#myModalItem">Add New Item Master</button> </h3> 
                                  <div class="row">
                                      <?php if($product_type=="0"){ ?> 
                                      &nbsp;&nbsp;&nbsp;<h3>Update the Product Type/Assets <button class="btn btn-info btn-xs"   data-toggle="modal" data-target="#restoreModel2">Update Purchase Type</button></h3> 
                                      <?php } else{ ?>
                                              <?php if($pm_approval=="1") { ?>
                                               
                                                    <form action="process.php" method="post">  
                                                    <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                                   <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                                    <div class="form-group col-md-3">
                                                    <label for="exampleInput">Choose Item</label>
                                                        
                                                        <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="items_id" required>
        								                <option value="">Choose</option>
                        								<?php 
                        								$query=mysqli_query($con,"SELECT * FROM item ORDER BY id ASC");
                        								WHILE($rows=mysqli_fetch_array($query)){
                        								$did=$rows['id'];
                        								$category=$rows['category'];
                                                        $item_name=$rows['item_name'];	
                        								?>	
                        								<option value="<?php echo $did;?>"><?php echo display_item_category($category);?> - <?php echo $item_name;?></option>
                                              
                        								<?php } ?>
                    							
                    								</select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                    <label for="exampleInput">Specification</label>
                                                    <input type="text" class="form-control" name="specification" id="exampleInput">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                    <label for="exampleInput">Quantity</label>
                                                    <input type="number" step="0.01" class="form-control"   name="quantity" id="exampleInput">
                                                    </div>
                                                    
                                                    <div class="form-group col-md-2">
                                                    <label for="exampleInput">BOQ Rate</label>
                                                    <input type="number" step="0.01" class="form-control"   name="rate" id="exampleInput">
                                                    </div>
                                                    
                                                     <div class="form-group col-md-2">
                                                     <button style="margin-top:25px" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="add_purchase_items" ><i class="fa fa-arrow-right"></i> Save</button>
                                                    </div>
                                               </form>
                                               <?php } ?>
                                       <?php } ?>
                                    </div>
                                    
                                    <table class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <!--<th>Schedule</th>-->
                            <th>Category</th>
                            <th>Name</th>
                            <!--<th>Actual Qty</th>-->
                            <!--<th>Previous Qty</th>-->
                            <th>BOQ Rate</th>
                            <th>Qty</th>
                             <th>Unit</th>
                            <th>Approved Qty</th>
                            <th>Remarks</th>
                            <!--<th>Upto Date Qty</th>-->
                           
							<th>Options</th>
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
$rate=$rows['rate']; 
$a_quantity=$rows['a_quantity']; 
$description=$rows['description']; 
$specification=$rows['specification'];
$actualreq_quantity="";

$queryssa=mysqli_query($con,"SELECT * FROM site_items where site_schedule_id='$schedule_id' AND site_id='$site_id' AND items_id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$actualreq_quantity=$rows['quantity'];
}
$raised_qty="";$raised_qtybf="";$raised_qtyaf="";
$queryssa=mysqli_query($con,"SELECT SUM(a_quantity) as raised_qty FROM purchase_items where schedule_id='$schedule_id' AND items_id='$items_id' AND id!='$i_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$raised_qtybf=$rows['raised_qty'];
}

$queryssa=mysqli_query($con,"SELECT SUM(a_quantity) as raised_qty FROM purchase_items where schedule_id='$schedule_id' AND items_id='$items_id' ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryssa)){
$raised_qtyaf=$rows['raised_qty'];
}

?>
                            <tr>
                            <td><?php echo $sno;$sno=$sno+1;?></td>
                            <!--<td><?php echo display_site_schedule($schedule_id);?></td>-->
                            <td><?php echo display_item_categoryitem($items_id);?></td>
                            <td><?php echo display_item($items_id);?> - <?php if($specification!=''){ echo "<br><i>"; echo $specification; echo "</i>"; } ?> </td>
                            <td><?php echo $rate;?></td>
                            
                            </td>
                            <!--<td style="color: green;font-weight: bold;">-->
                            <!--     <?php if($emp_department=="18" || $emp_department=="19") { ?>-->
                            <!--    <?php echo $actualreq_quantity;?>-->
                            <!--    <?php } ?>-->
                            <!--</td>-->
                            <!--<td style="color: crimson;font-weight: bold;"><?php echo $raised_qtybf; ?></td>-->
                            <td style="color: crimson;font-weight: bold;"><?php echo $quantity; ?></td>
                            <td><?php echo display_item_unit($items_id);?></td>
                            <td>
                                <?php if($update_f=="1"){ ?>
                                <!--<form action="process.php" method="post">-->
                                    <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
						            <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						            <input type="text" name="a_quantity" id="a_quantity<?php echo $i_id;?>" onfocusout="updateQuoteItem('<?php echo $p_id;?>','<?php echo $i_id;?>',this.value)" onkeypress="updateQuoteItem('<?php echo $p_id;?>','<?php echo $i_id;?>',this.value)" value="<?php echo $a_quantity;?>">
						            <!--<input type="hidden"  name="change_approval_quantity">-->
                  <!--              </form>-->
                                <?php }else{ ?>
                                        <?php echo $a_quantity;?>
                                <?php }?>
                            </td>
                            <td>
                                    <?php if($update_f=="1"){ ?>
                                <!--<form action="process.php" method="post">-->
                                    <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
						            <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						            <input type="text" name="description" id="desc<?php echo $i_id;?>" onfocusout="updateQuoteItem2('<?php echo $p_id;?>','<?php echo $i_id;?>',this.value)" onkeypress="updateQuoteItem2('<?php echo $p_id;?>','<?php echo $i_id;?>',this.value)" value="<?php echo $description;?>">
						            <!--<input type="hidden" name="change_approval_remarks">-->
                                    <!--              </form>-->
                                    <?php }else{ ?>
                                        <?php echo $description;?>
                                    <?php }?>
                            </td>
                            <!--<td style="color: crimson;font-weight: bold;"><?php echo $raised_qtyaf; ?></td>-->
                           
                            <td><?php if($update_f=="1"){ ?>
                                    <form action="process.php" method="post">
						        <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">
						        <button class="btn btn-lightred btn-xs" onclick="return confirm('Are you sure?');" type="submit"  name="delete_purchase_item" > Delete</button>
						        </form>
                            <?php } ?></td>
                            </tr>
<?php } ?>                            

                                        </tbody>
                                    </table>
                                    
                                    <br><br><br>
                                    <h3>Uploads</h3>
                                   <table class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                            <th>Sno</th>
                            <th>File Name</th>
                            <th>Photo</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
 $querys=mysqli_query($con,"SELECT * FROM purchase_uploads where purchase_id='$p_id' ORDER BY id ASC");
                                                                WHILE($rows=mysqli_fetch_array($querys)){
                                                                $id=$rows['id'];$i_id=$rows['i_id'];
                                                                $file_path=$rows['file_path'];
                                                                 $file_name = basename($file_path);
?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo $file_name;?></td>
    <td>
                                                                           <?php
                                                                            $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                                                                            
                                                                            $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                                                            
                                                                            if(in_array($file_extension, $image_extensions)){
                                                                            ?>
                                                                            
                                                                                <a target="_blank" href="app/<?php echo $file_path; ?>">
                                                                                    <img style="width:100px;height:auto;" src="app/<?php echo $file_path; ?>">
                                                                                </a>
                                                                            
                                                                            <?php
                                                                            }else{
                                                                            ?>
                                                                            
                                                                                <a target="_blank" href="app/<?php echo $file_path; ?>">
                                                                                    <img style="width:50px;height:auto;" src="app/icons/document.png">
                                                                                </a>
                                                                            
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                      </td>
                                                                      
                <!--<a target="_blank" href="app/<?php echo $file_path;?>"><img style="width:100px" src="app/<?php echo $file_path;?>" ></a>-->

<td>
                                                                            <?php
                                                                            $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                                                                            
                                                                            $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                                                            
                                                                            if(in_array($file_extension, $image_extensions)){
                                                                            ?>
                                                                            
                                                                               <a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#<?php echo $id;?>">View</a>
                                                                            
                                                                            <?php
                                                                            }else{
                                                                            ?>
                                                                            
                                                                                <a target="_blank" href="app/<?php echo $file_path; ?>">
                                                                                    <img style="width:50px;height:auto;" src="app/icons/document.png">
                                                                                </a>
                                                                            
                                                                            <?php
                                                                            }
                                                                            ?>
</td>
</tr>
<div class="modal fade" id="<?php echo $id;?>"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
					    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
                        <h3 class="modal-title custom-font">Edit</h3>
                    </div>
                    <div class="modal-body">
                     
                     
                     <div class="col s12">
                                                                        <div class="setting-box  center ">
                                                                             <lable style="color:black">Image*</lable>
                                                                             <img style="width: 100%;" src="app/<?php echo $file_path;?>" >
                                                                        </div>
                                                                        </div>
						 
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					 
                </div>
            </div>
        </div>
	
<?php  } ?>
		


                                        </tbody>
                                    </table>   
                                    
                                    <center>                    <?php if($emp_desig=="1"){ ?>
                                    <br><br><br>
                                                                            <form action="process.php" method="post">
                                            						        <input type="hidden" name="purchase_id" value="<?php echo $purchase_id;?>">
                                            						        <button class="btn btn-danger" onclick="return confirm('Are you sure?');" type="submit"  name="delete_purchase" >Delete Purchase</button>
                                            						        </form>
                                                                <?php } ?>
                                                                            
                                    </center>
                                </div>
                                
                                
         <div class="modal fade" id="rejectModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Reject Purchase</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
						 <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Rejection Notes</label>
                                <input type="text" class="form-control" required name="rejection_notes" id="exampleInput">
                              </div>
                              
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="reject_purchase"><i class="fa fa-arrow-right"></i> Submit</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="restoreModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Restore Purchase</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
						 <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Restore Notes</label>
                                <input type="text" class="form-control" required name="rejection_notes" id="exampleInput">
                              </div>
                              
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="restore_purchase"><i class="fa fa-arrow-right"></i> Submit</button>
                    </div>
					  </form> 
                </div>
            </div>
        </div>
        
    
        <div class="modal fade" id="restoreModel2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Restore Purchase</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
						 <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                              
                                <div class="form-group col-md-12">
                                     <lable>Product Type*</lable>
                                      <select class="form-control" name="product_type" required>
                                                <?php 
                							    $query=mysqli_query($con,"SELECT * FROM product_type where id='$product_type' ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$did=$rows['id'];
                								$product_typen=$rows['product_type'];	
                								?>	
                								<option value="<?php echo $did;?>"><?php echo $product_typen;?></option>
                                      
                								<?php } ?>
                								<?php 
                							    $query=mysqli_query($con,"SELECT * FROM product_type where id!='$product_type' ORDER BY id ASC");
                								WHILE($rows=mysqli_fetch_array($query)){
                								$did=$rows['id'];
                								$product_typen=$rows['product_type'];	
                								?>	
                								<option value="<?php echo $did;?>"><?php echo $product_typen;?></option>
                                      
                								<?php } ?>
                                      	</select>						
                                </div>
                              
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="update_purchase_details"><i class="fa fa-arrow-right"></i> Submit</button>
                    </div>
					  </form> 
                </div>
            </div>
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

