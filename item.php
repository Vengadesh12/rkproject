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

        .filters input,
        .filters select{
            width:60%;
            height:30px;
            font-size:12px;
            padding:3px;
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
                                    <h1 class="custom-font"><strong>Item Master</strong></h1>                                    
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
                                        <th>Category</th>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>Unit</th> 
                                        <th>Tax</th>
                                        <th>Status</th>
            							<th>Options</th>
						               </tr>
						               
						               <tr class="filters">

                                            <th>
                                                <input type="text" class="column-search" placeholder="Sno">
                                            </th>
                                        
                                            <th>
                                                <select class="column-search">
                                                    <option value="">All</option>
                                                </select>
                                            </th>
                                        
                                            <th>
                                                <input type="text" class="column-search" placeholder="Code">
                                            </th>
                                        
                                            <th>
                                                <input type="text" class="column-search" placeholder="Name">
                                            </th>
                                        
                                            <th>
                                                <select class="column-search">
                                                    <option value="">All Unit</option>
                                                </select>
                                            </th>
                                        
                                            <th>
                                                <select class="column-search">
                                                    <option value="">All</option>
                                                </select>
                                            </th>
                                        
                                            <th>
                                                <select class="column-search">
                                                    <option value="">All</option>
                                                </select>
                                            </th>
                                        
                                            <th></th>
                                        
                                        </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM item ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$category=$rows['category']; 
$item_code=$rows['item_code']; 
$item_name=$rows['item_name']; 
$unit=$rows['unit']; $tax=$rows['tax']; 
$status=$rows['status']; 
?>					
<tr>
<th><?php echo $sno;$sno=$sno+1;?></th>
<th><?php echo display_item_category($category);?></th>
<th><?php echo $item_code;?></th>
<th><?php echo $item_name;?></th>
<th><?php echo display_uom($unit);?></th>
<th><?php echo $tax;?></th>
<th><?php if($status=="1"){echo "Active";}else{echo "InActive";}?></th>
<th><?php if($update_f=="1"){ ?><a class="btn btn-danger btn-xs" href="edit_item.php?id=<?php echo $id;?>">Update</a><?php } ?></th>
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
<?php
$querys=mysqli_query($con,"SELECT * FROM item ORDER BY id DESC limit 1");
WHILE($rows=mysqli_fetch_array($querys)){
$item_code=$rows['item_code'];
}
$item_code=(float)$item_code+1;
?>
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Add New</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
							<div class="form-group col-md-12">
                                <label for="exampleInput">Category</label>
								<select class="chosen-select chosen-transparent form-control" name="category" required>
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
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_item"><i class="fa fa-arrow-right"></i> Submit</button>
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

    if ($.fn.DataTable.isDataTable('#advanced-usage')) {
        $('#advanced-usage').DataTable().destroy();
    }

    var table = $('#advanced-usage').DataTable({

        pageLength: -1,
        orderCellsTop: true,
        fixedHeader: true,
        destroy: true,

        "aoColumnDefs": [
            { 'bSortable': false, 'aTargets': [7] }
        ]

    });

    // Populate dropdowns
    table.columns().every(function () {

        var column = this;
        var index = column.index();

        var select = $('.filters th')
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

        }

    });

    // Common Search
    $('#advanced-usage thead').on('keyup change', '.column-search', function () {

        let index = $(this).closest('th').index();

        let value = $(this).val();

        // Dropdown exact search
        if ($(this).is('select')) {

            value = value
                ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$'
                : '';

            table
                .column(index)
                .search(value, true, false)
                .draw();

        }

        // Text search
        else {

            table
                .column(index)
                .search(value)
                .draw();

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

