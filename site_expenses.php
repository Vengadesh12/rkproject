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
                                    <h1 class="custom-font"><strong>Site Expenses</strong></h1>                                    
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
                                    
                                    <?php
                                    $sno = 1;

                                        $querys = mysqli_query($con,"
                                        SELECT
                                        s.*,
                                        n.network,
                                        e.expenses_category,
                                        c.emp_name AS created_name,
                                        a.emp_name AS approved_name
                                        FROM site_expenses s
                                        LEFT JOIN network n ON n.id = s.site_id
                                        LEFT JOIN expenses_master e ON e.id = s.expenses_id
                                        LEFT JOIN employee c ON c.id = s.created_by
                                        LEFT JOIN employee a ON a.id = s.apporved_by
                                        ORDER BY s.id DESC
                                        LIMIT 500
                                        ");
                                    ?>
                                    
                                    <table class="table table-custom table-bordered" id="advanced-usage">
                                        <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Date</th>
                                            <th>Site</th>
                                            <th>Requested Amount</th>
                                            <th>Amount</th>
                                            <th>Remarks</th>
                                            <th>GST?</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th>Approved By</th>
                                            <th>Accounts</th>
                                            <th>Approve</th>
                                            <th>Edit</th>
                                        </tr>
                                        </thead>
                                    
                                        <tbody>
                                    
                                        <?php while($row=mysqli_fetch_assoc($querys)){ ?>
                                    
                                        <tr>
                                    
                                            <td><?= $sno++ ?></td>
                                    
                                            <td><?= display_date($row['dated']) ?></td>
                                    
                                            <td><?= $row['network'] ?></td>
                                    
                                    
                                            <td><?= number_format($row['amountn'],2) ?></td>
                                            
                                            <td><?= number_format($row['amount'],2) ?></td>
                                    
                                            <td><?= $row['remarks'] ?></td>
                                    
                                            <td>
                                                <?= ($row['gst_bill']=="1") ? "Yes" : "No"; ?>
                                            </td>
                                    
                                            <td><?= $row['created_name'] ?></td>
                                    
                                            <td>
                                                <?php
                                                if($row['approval_status']=="0"){
                                                    echo '<span class="badge bg-warning">Pending</span>';
                                                }
                                                elseif($row['approval_status']=="1"){
                                                    echo '<span class="badge bg-success">Approved</span>';
                                                }
                                                else{
                                                    echo '<span class="badge bg-danger">Rejected</span>';
                                                }
                                                ?>
                                            </td>
                                    
                                            <td><?= $row['approved_name'] ?></td>
                                            
                                            <td>
                                                <?php
                                                if($row['accounts_approval_status']=="0"){
                                                    echo '<span class="badge bg-warning">Pending</span>';
                                                }
                                                elseif($row['approval_status']=="1"){
                                                    echo '<span class="badge bg-success">Approved</span>';
                                                }
                                                else{
                                                    echo '<span class="badge bg-danger">Rejected</span>';
                                                }
                                                ?>
                                            </td>
                                    
                                            <td>
                                    
                                                <?php if($update_f=="1"){ ?>
                                    
                                                <button
                                                    class="btn btn-success btn-xs approveBtn"
                                    
                                                    data-id="<?= $row['id'] ?>"
                                                    data-status="<?= $row['accounts_approval_status'] ?>"
                                                    data-photo="<?= $row['photo'] ?>"
                                    
                                                    data-toggle="modal"
                                                    data-target="#approveModal">
                                    
                                                    Update Approval
                                    
                                                </button>
                                    
                                                <?php } ?>
                                    
                                            </td>
                                    
                                            <td>
                                    
                                                <?php if($update_f=="1" && $row['approval_status']=="0"){ ?>
                                    
                                                <button
                                                    class="btn btn-danger btn-xs editBtn"
                                    
                                                    data-id="<?= $row['id'] ?>"
                                                    data-date="<?= $row['dated'] ?>"
                                                    data-expense="<?= $row['expenses_id'] ?>"
                                                    data-amountn="<?= $row['amountn'] ?>"
                                                    data-amount="<?= $row['amount'] ?>"
                                                    data-remarks="<?= htmlspecialchars($row['remarks']) ?>"
                                    
                                                    data-toggle="modal"
                                                    data-target="#editModal">
                                    
                                                    Update
                                    
                                                </button>
                                    
                                                <?php } ?>
                                    
                                            </td>
                                    
                                        </tr>
                                    
                                        <?php } ?>
                                    
                                        </tbody>
                                    </table>
                                    
                                    <div class="modal fade" id="approveModal">
                                        
                                        <div class="modal-dialog">
                                        <div class="modal-content">
                                        
                                        <form method="post" action="process.php">
                                        
                                        <div class="modal-header">
                                            <h4>Approval</h4>
                                        </div>
                                        
                                        <div class="modal-body">
                                        
                                            <input type="hidden"
                                                   name="id"
                                                   id="approve_id">
                                        
                                            <div class="form-group">
                                        
                                                <label>Status</label>
                                        
                                                <select
                                                    name="accounts_approval_status"
                                                    id="approval_status"
                                                    class="form-control">
                                        
                                                    <option value="0">Pending</option>
                                                    <option value="1">Approve</option>
                                                    <option value="2">Reject</option>
                                        
                                                </select>
                                        
                                            </div>
                                        
                                            <br>
                                        
                                            <img
                                                id="expense_photo"
                                                src=""
                                                width="100%">
                                        
                                        </div>
                                        
                                        <div class="modal-footer">
                                        
                                            <button
                                                type="submit"
                                                name="approve_site_expenses"
                                                class="btn btn-success">
                                        
                                                Save
                                        
                                            </button>
                                        
                                        </div>
                                        
                                        </form>
                                        
                                        </div>
                                        </div>
                                        </div>
                                        
                                        
                                        <div class="modal fade" id="editModal">

                                            <div class="modal-dialog">
                                            <div class="modal-content">
                                            
                                            <form method="post" action="process.php">
                                            
                                            <div class="modal-header">
                                                <h4>Edit Expense</h4>
                                            </div>
                                            
                                            <div class="modal-body">
                                            
                                            <input type="hidden"
                                                   name="id"
                                                   id="edit_id">
                                            
                                            <div class="form-group">
                                                <label>Date</label>
                                                <input type="date"
                                                       class="form-control"
                                                       name="dated"
                                                       id="edit_date">
                                            </div>
                                        
                                            <div class="form-group">
                                                <label>Requested Amount</label>
                                                <input type="number"
                                                       step="0.01"
                                                       class="form-control"
                                                       name="amountn" readonly
                                                       id="edit_amountn">
                                            </div>
                                            
                                            <div class="form-group">
                                                <label>Approved Amount</label>
                                                <input type="number"
                                                       step="0.01"
                                                       class="form-control"
                                                       name="amount"
                                                       id="edit_amount">
                                            </div>
                                            
                                            <div class="form-group">
                                                <label>Remarks</label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="remarks"
                                                       id="edit_remarks">
                                            </div>
                                            
                                            </div>
                                            
                                            <div class="modal-footer">
                                            
                                            <button
                                                type="submit"
                                                name="edit_site_expenses"
                                                class="btn btn-success">
                                            
                                                Save
                                            
                                            </button>
                                            
                                            </div>
                                            
                                            </form>
                                            
                                            </div>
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
                                <input type="date" class="form-control" name="dated" id="exampleInput">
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
                                <label for="exampleInput">Amount</label>
                                <input type="number" step="0.01" class="form-control" name="amount" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Remarks</label>
                                <input type="text" class="form-control" name="remarks" id="exampleInput">
                              </div>
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_site_expenses"><i class="fa fa-arrow-right"></i> Submit</button>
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

            $(document).ready(function(){
            
                $('.approveBtn').click(function(){
            
                    $('#approve_id').val(
                        $(this).data('id')
                    );
            
                    $('#approval_status').val(
                        $(this).data('status')
                    );
            
                    $('#expense_photo').attr(
                        'src',
                        'app/' + $(this).data('photo')
                    );
            
                });
            
                $('.editBtn').click(function(){
            
                    $('#edit_id').val(
                        $(this).data('id')
                    );
            
                    $('#edit_date').val(
                        $(this).data('date')
                    );
            
                    $('#edit_category').val(
                        $(this).data('expense')
                    );
                    
                     $('#edit_amountn').val(
                        $(this).data('amountn')
                    );
            
                    $('#edit_amount').val(
                        $(this).data('amount')
                    );
            
                    $('#edit_remarks').val(
                        $(this).data('remarks')
                    );
            
                });
            
            });
            </script>


        <script>
            $(window).load(function(){

                    
                    
                    
                var table4 = $('#advanced-usage').DataTable({
                    "iDisplayLength": -1,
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

