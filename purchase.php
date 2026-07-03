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
            width:80%;
            height:28px;
            padding:3px 5px;
            font-size:12px;
            box-sizing:border-box;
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
                                    <h1 class="custom-font"><strong>Purchase</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
									<?php if($create_f=="1"){ ?>	<button class="btn btn-success" data-toggle="modal" data-target="#myModal">Add New</button> <?php } ?>
                                    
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
                                            <th>Indent No</th>
                                            <th>Site</th>
                                            <th>Type</th>
                                            <th>Priority</th>
                                            <th style="width: 100px;">Material Req</th>
                                            <th>Status</th>
                                            <th align="center">Raised By</th>
                                            <th align="center">PM/PD Approval</th>
                                            <th align="center">Quote</th>	
                							<th align="center">Options</th>	
						               </tr>
						               <tr class="filters">

                                            <th></th>
                                        
                                            <th><input type="text" class="column-search" placeholder="Date"></th>
                                        
                                        
                                            <th><input type="text" class="column-search" placeholder="Indent NO"></th>
                                        
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th style="width: 100px;"><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th></th>
                                        
                                        </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$emp_network=$_COOKIE["emp_network"];
								
if(isset($_GET['status']))
{
    $status=$_GET['status'];
    $querys=mysqli_query($con,"SELECT * FROM purchase where status='$status' ORDER BY id DESC"); 
}
else if(isset($_GET['priority']))
{
    $priority=$_GET['priority'];
    $querys=mysqli_query($con,"SELECT * FROM purchase where priority='$priority' ORDER BY id DESC"); 
}
else
{
    $querys=mysqli_query($con,"SELECT * FROM purchase ORDER BY id DESC"); 
}
//$querys=mysqli_query($con,"SELECT * FROM purchase ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$p_id=$rows['id'];
$dated=$rows['dated']; 
$site=$rows['site'];
$purchase_no=$rows['purchase_no']; $required_date=$rows['required_date']; 
$notes=$rows['notes']; 
$status=$rows['status']; 
$created_by=$rows['created_by'];
$product_type=$rows['product_type'];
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
$md_approval=$rows['md_approval'];$material=$rows['material'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];
$priority=$rows['priority']; 


// $ferty=mysqli_query($con,"SELECT * FROM purchase_quotations where p_id='$p_id'");
// $count=mysqli_num_rows($ferty);
// if($count==1)
// {
//     $update=mysqli_query($con,"UPDATE purchase SET status='4' where id='$p_id'");
// }

// $ferty=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND md_approval='0'");
// $count=mysqli_num_rows($ferty);
// if($count==1)
// {
//     $update=mysqli_query($con,"UPDATE purchase SET status='5' where id='$p_id'");
// }

// $ferty=mysqli_query($con,"SELECT * FROM purchase_order where p_id='$p_id' AND md_approval='1'");
// $count=mysqli_num_rows($ferty);
// if($count==1)
// {
//     $update=mysqli_query($con,"UPDATE purchase SET status='6' where id='$p_id'");
// }


// $ferty=mysqli_query($con,"SELECT * FROM po_inward where po_id IN(SELECT id FROM purchase_order where p_id='$p_id' AND md_approval='1')");
// $count=mysqli_num_rows($ferty);
// if($count==1)
// {
//     $update=mysqli_query($con,"UPDATE purchase SET status='7' where id='$p_id'");
// }

?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo $purchase_no;?></td>
<td><?php echo display_site($site);?></td>
<td><?php echo display_product_type($product_type);?></td> 
<td><b  class="<?php if($priority == 2) echo 'blink'; ?>"  style="color:<?php echo display_priority_color($priority);?>"><?php echo display_priority($priority);?></b></td>
<td style="width: 100px;"><?php echo $notes;?><br><?php echo $material;?></td>
<td><?php echo display_status($status);?></td>
<td align="center"><?php echo display_employee($created_by);?><br><i style="font-size: 11px;"><?php echo display_datetime($created_at);?></i></td>
<td align="center"> 
    <?php if($pm_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
    <br><i style="font-size: 11px;"><?php echo display_datetime($pm_approved_on);?>
</td> 
<th align="center"><?php if($update_f=="1"){ ?><a class="btn btn-info btn-xs" href="add_quote.php?p_id=<?php echo $id;?>">Quote</a><?php } ?></th>
<th align="center"><?php if($update_f=="1"){ ?><a class="btn btn-danger btn-xs" href="add_purchase.php?p_id=<?php echo $id;?>">View Items</a><?php } ?></th>
</tr>
<?php  } ?>
		
		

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
                                <label for="exampleInput">Site</label>
								<select class="chosen-select chosen-transparent form-control" name="site" required>
								<?php 
								$emp_network=$_COOKIE["emp_network"];
								if($emp_department=='23')
								{
								    $query=mysqli_query($con,"SELECT * FROM network where id='$emp_network' ORDER BY id ASC");
								}
								else
								{
								   $query=mysqli_query($con,"SELECT * FROM network ORDER BY id ASC"); 
								}
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_n=$rows['network'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_n;?></option>
                      
								<?php } ?>
							
								</select>
                            </div>
                            
                                <div class="form-group col-md-12">
                                <label for="exampleInput">Required Date</label>
                                <input type="date" class="form-control" name="required_date" id="exampleInput">
                              </div>
                              
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Product Type</label>
								<select class="chosen-select chosen-transparent form-control" name="product_type" required>
								<?php 
								
								$query=mysqli_query($con,"SELECT * FROM product_type ORDER BY id ASC"); 
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$product_typen=$rows['product_type'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $product_typen;?></option>
                      
								<?php } ?>
							
								</select>
                            </div>
                              
                            <div class="form-group col-md-12">
                                <label for="exampleInput">Type</label>
								<select class="chosen-select chosen-transparent form-control" name="type" required>
								
								<option value="1">Tendered</option>
                                <option value="2">Non Tendered</option>
							
								</select>
                            </div>
                         
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Purpose Of Indent</label>
                                <input type="text" class="form-control" name="notes" id="exampleInput">
                              </div>
                              
                                
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_purchase"><i class="fa fa-arrow-right"></i> Submit</button>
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

    // Destroy if already initialized
    if ($.fn.DataTable.isDataTable('#advanced-usage')) {
        $('#advanced-usage').DataTable().destroy();
    }

    var table = $('#advanced-usage').DataTable({

        pageLength: -1,
        orderCellsTop: true,
        fixedHeader: true,
        destroy: true,

        "aoColumnDefs": [
            { 'bSortable': false, 'aTargets': [10,11] }
        ]

    });

    // TEXT FILTERS
    $('#advanced-usage thead tr.filters input').on('keyup change', function () {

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

            var uniqueData = [];

            column.data().unique().sort().each(function (d) {

                d = $('<div>').html(d).text().trim();

                if (d !== '' && $.inArray(d, uniqueData) === -1) {

                    uniqueData.push(d);

                }

            });

            $.each(uniqueData, function (i, val) {

                select.append(
                    '<option value="' + val + '">' + val + '</option>'
                );

            });

            // FILTER CHANGE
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

