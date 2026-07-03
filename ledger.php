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
                                    <h1 class="custom-font"><strong>Ledger</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
							<?php if($create_f=="1"){ ?>		<button class="btn btn-success" data-toggle="modal" data-target="#myModal">Add New</button> <?php } ?>
                                    
                                    
                                   
            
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
                                    
                                    <!--
                                     <div class="row">
                                         <center>
                                             
                                         
                                        <div class="col-md-5">
                                            <form action="process.php" method="post">
                                                
                                            <input type="hidden" name="choose_lg">
                                            <div class="form-group col-md-12">
                                                    <label for="exampleInput">Choose Ledger Group</label>
                                                   <select class="form-control selectpicker" onchange="this.form.submit()" data-show-subtext="true" data-live-search="true" name="lg" autofocus required>
                                                    <?php if(isset($_COOKIE['selected_lg'])){ ?>
                                                                        <?php 
                                                                        $selected_lg=$_COOKIE['selected_lg'];
                                                                        $dfg=mysqli_query($con,"SELECT * FROM lg where id='$selected_lg' ORDER BY id DESC");
                                                                        WHILE($rows=mysqli_fetch_array($dfg)){
                                                                        $id=$rows['id'];
                                                                        $under=$rows['under'];
                                                                        $lg=$rows['lg'];
                                                                        ?>
                                                                            <option value="<?php echo $id;?>">--<?php echo $lg;?></option>
                                                                      <?php } ?>
                                                    <?php }else{ ?>
                                                    <option value="">Choose</option>
                                                    <?php } ?>
                                                    
                            						<option value="0">All</option>
                                    				<?php 
                            
                                                $df=mysqli_query($con,"SELECT * FROM lg where under='0' ORDER BY id DESC");
                                                WHILE($rows=mysqli_fetch_array($df)){
                                                $id=$rows['id'];
                                                $under=$rows['under'];
                                                $lg=$rows['lg'];
                                                				?>
                                                                            <option value="<?php echo $id;?>"><?php echo $lg;?></option>
                                                                      <?php 
                                                
                                                $dfg=mysqli_query($con,"SELECT * FROM lg where under='$id' ORDER BY id DESC");
                                                WHILE($rows=mysqli_fetch_array($dfg)){
                                                $id=$rows['id'];
                                                $under=$rows['under'];
                                                $lg=$rows['lg'];
                                                	?>
                                                                            <option value="<?php echo $id;?>">--<?php echo $lg;?></option>
                                                                      <?php } ?>
                                                <?php } ?>
                                                							                          </select>
                                                </div>
                                            </form>
                                        </div>
                                        </center>
                                    </div>
                                    -->
                                    
                                    <div class="row">
                                        <div class="col-md-6"><div id="tableTools"></div></div>
                                        <div class="col-md-6"><div id="colVis"></div></div>
                                    </div>
                                    
                                    
                                 
                                    <table class="table table-custom" id="advanced-usage">
                                        <thead>
                                        <tr>
                             <th class="sort-alpha">Sno</th>
                            <th class="sort-alpha">Ledger Name</th>
                            <th class="sort-alpha">Group</th>
                            <th class="sort-alpha" align="right">Closing Balance</th> <th class="sort-amount">Status</th>
                            <th class="sort-amount">Status</th>
                            <th class="sort-amount">Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                <?php  
                                $sno = 1;
                                
                                $where = "WHERE l.status != 2";
                                if(isset($_COOKIE['selected_lg'])){
                                    $selected_lg = mysqli_real_escape_string($con, $_COOKIE['selected_lg']);
                                    $where .= " AND l.lg = '$selected_lg'";
                                }
                                
                                $query = mysqli_query($con, "
                                    SELECT 
                                        l.id,
                                        l.ledger_name,l.status,
                                        l.lg,
                                        lg.lg AS lgn,
                                        COALESCE(SUM(la.credit),0) AS wcredit,
                                        COALESCE(SUM(la.debit),0) AS wdebit
                                    FROM ledger l
                                    LEFT JOIN ledger_accounts la ON la.ledger_id = l.id
                                    LEFT JOIN lg ON lg.id = l.lg
                                    $where
                                    GROUP BY l.id
                                    ORDER BY l.id ASC
                                ");
                                
                                while($row = mysqli_fetch_assoc($query)){
                                
                                    $closing_balance = $row['wcredit'] - $row['wdebit'];
                                
                                    if($closing_balance > 0){
                                        $pr = "CR";
                                    } else {
                                        $pr = "DB";
                                        $closing_balance = abs($closing_balance);
                                    }
                                    if($closing_balance==0)
                                    {
                                        $pr="";
                                    }
                                ?>
                                <tr>
                                    <td><?php echo $sno++; ?></td>
                                    <td><?php echo $row['ledger_name']; ?></td>
                                    <td><?php echo $row['lgn']; ?></td>
                                    <td align="right"><?php echo indian_number_format($closing_balance,2) . " " . $pr; ?></td>
                                    <td>
                                        <form action="view_ledgern.php" method="post">
                                            <input type="hidden" name="ledger_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="view_ledger" class="btn btn-green btn-xs">View</button>
                                        </form>
                                    </td>
                                    <td><?php if($row['status']=="1"){echo "Active";}else{echo "InActive";}?></td>
                                    <td>
                                        <a href="edit_ledger.php?ledger_id=<?php echo $row['id']; ?>" class="btn btn-info btn-xs">Edit</a>
                                    </td>
                                </tr>
                                <?php } ?>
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
                                <label for="exampleInput">Ledger Name</label>
                                <input type="text" class="form-control" name="ledger_name" id="exampleInput">
                              </div>
 <div class="form-group col-md-12">
                        <label for="exampleInputEmail">Choose Ledger Group</label>
                       <select class="form-control selectpicker" data-show-subtext="true" data-live-search="true" name="lg" autofocus required>
                            <option value="">Choose</option>
						
				<?php 

                                $df=mysqli_query($con,"SELECT * FROM lg where under='0' ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($df)){
                                $id=$rows['id'];
                                $under=$rows['under'];
                                $lg=$rows['lg'];
                                				?>
                                                            <option value="<?php echo $id;?>"><?php echo $lg;?></option>
                                                      <?php 
                                
                                $dfg=mysqli_query($con,"SELECT * FROM lg where under='$id' ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($dfg)){
                                $id=$rows['id'];
                                $under=$rows['under'];
                                $lg=$rows['lg'];
                                	?>
                                                            <option value="<?php echo $id;?>">--<?php echo $lg;?></option>
                                                      <?php } ?>
                                <?php } ?>
                                							                          </select>
                                                      </div>
                                  <div class="form-group col-md-12">
                                                                <label for="exampleInput">Branch</label>
                                			<select class="chosen-select chosen-transparent form-control" name="branch" required>
                                    <?php  
                                $query=mysqli_query($con,"SELECT * FROM branches ORDER BY id DESC"); 
                                WHILE($rows=mysqli_fetch_array($query)){
                                $id=$rows['id'];
                                $branch_name=$rows['branch_name'];	
                                ?>	
                            <option value="<?php echo $id;?>"><?php echo $branch_name;?></option>
                      
							<?php } ?>
                          </select>
                            </div>

							   <div class="form-group col-md-6">
                                <label for="exampleInput">Address</label>
                                <textarea rows="6" name="address" class="form-control" ></textarea>
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Credit</label>
                                <input type="number"  step="0.01" class="form-control"  name="credit" id="exampleInput">
                              </div>
	  <div class="form-group col-md-6">
                                <label for="exampleInput">Debit</label>
                                <input type="number"  step="0.01" class="form-control"  name="debit" id="exampleInput">
                              </div>
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_ledger"><i class="fa fa-arrow-right"></i> Submit</button>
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
                        },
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

