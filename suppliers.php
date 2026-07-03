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
                                    <h1 class="custom-font"><strong>Suppliers</strong></h1>                                    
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
                            <th>Name</th> 
                            <th>Contact Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>GST</th>
                            <th>Address</th>
                             <th>Status</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$querys=mysqli_query($con,"SELECT * FROM suppliers ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$company_name=$rows['company_name']; 
$contact_name=$rows['contact_name']; 
$address=$rows['address'];
$city=$rows['city'];
$mobile_no=$rows['mobile_no']; 
$mobile_no2=$rows['mobile_no2']; 
$email_id=$rows['email_id']; 
$pan_no=$rows['pan_no']; 
$gst_no=$rows['gst_no']; 
$bank_details=$rows['bank_details']; 
$status=$rows['status'];

$state=$rows['state'];
$pincode=$rows['pincode'];

?>					
<tr>
<th><?php echo $sno;$sno=$sno+1;?></th>
<th><?php echo $company_name;?></th>
<th><?php echo $contact_name;?></th>
<th><?php echo $mobile_no;?></th>
<th><?php echo $email_id;?></th>
<th><?php echo $gst_no;?></th>
<th><?php echo $address;?></th>
<th><?php if($status=="1"){echo "Active";}else{echo "InActive";}?></th>
<th><?php if($update_f=="1"){ ?><a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#<?php echo $id;?>">Update</a><?php } ?></th>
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
					     <input type="hidden" class="form-control" value="<?php echo $id;?>" name="id">
                            
						
                                <div class="form-group col-md-12">
                                <label for="exampleInput">Company Name</label>
                                <input type="text" class="form-control" name="company_name" value="<?php echo $company_name;?>" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Contact Name</label>
                                <input type="text" class="form-control" value="<?php echo $contact_name;?>" name="contact_name" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Addresss</label>
                                <input type="text" class="form-control" value="<?php echo $address;?>" name="address" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">City</label>
                                <input type="text" class="form-control" value="<?php echo $city;?>" name="city" id="exampleInput">
                              </div>
                              
                              <div class="form-group col-md-12">
                                <label for="exampleInput">State</label>
                                <input type="text" class="form-control" value="<?php echo $state;?>" name="state" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Pincode</label>
                                <input type="text" class="form-control" value="<?php echo $pincode;?>" name="pincode" id="exampleInput">
                              </div>
                              
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Mobile NO</label>
                                <input type="text" class="form-control" value="<?php echo $mobile_no;?>" name="mobile_no" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Mobile NO 2</label>
                                <input type="text" class="form-control" value="<?php echo $mobile_no2;?>" name="mobile_no2" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Email Id</label>
                                <input type="text" class="form-control" value="<?php echo $email_id;?>" name="email_id" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">PAN NO</label>
                                <input type="text" class="form-control" value="<?php echo $pan_no;?>" name="pan_no" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">GSTIN</label>
                                <input type="text" class="form-control" value="<?php echo $gst_no;?>" name="gst_no" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Bank Details</label>
                                <input type="text" class="form-control" value="<?php echo $bank_details;?>" name="bank_details" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Remarks</label>
                                <input type="text" class="form-control" value="<?php echo $remarks;?>" name="remarks" id="exampleInput">
                              </div>
                             
                                <div class="form-group col-md-12">
                                <label for="exampleInput">Status</label>
								<select class="chosen-select chosen-transparent form-control" name="status" required>
								<?php 
								if($status=="1")
								{
								?>	
								<option value="1">Active</option>
                                <option value="0">InActive</option>
								<?php }else{
								?>	
								<option value="0">InActive</option>
								<option value="1">Active</option>
                                
								<?php } ?>
							
								</select>
                                </div>
								
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="edit_supplier" ><i class="fa fa-arrow-right"></i> Save</button>
							<?php if($delete_f=="1") { ?>
							 <form action="process.php">
						    <input type="hidden" name="id" value="<?php echo $id;?>">
						     <button class="btn btn-lightred btn-ef btn-ef-3 btn-ef-3c" type="submit" suppliers name="delete_supplier" > Delete</button>
						</form>
							<?php } ?>
						
						 </form> 
						 
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
					 
                </div>
            </div>
        </div>
	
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
                                <label for="exampleInput">Company Name</label>
                                <input type="text" class="form-control" name="company_name" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Contact Name</label>
                                <input type="text" class="form-control" value="" name="contact_name" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Addresss</label>
                                <input type="text" class="form-control" value="" name="address" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">City</label>
                                <input type="text" class="form-control" value="" name="city" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">State</label>
                                <input type="text" class="form-control" value="" name="state" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Pincode</label>
                                <input type="text" class="form-control" value="" name="pincode" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Mobile NO</label>
                                <input type="text" class="form-control" value="" name="mobile_no" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Mobile NO 2</label>
                                <input type="text" class="form-control" value="" name="mobile_no2" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Email Id</label>
                                <input type="text" class="form-control" value="" name="email_id" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">PAN NO</label>
                                <input type="text" class="form-control" value="" name="pan_no" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">GSTIN</label>
                                <input type="text" class="form-control" value="" name="gst_no" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Bank Details</label>
                                <input type="text" class="form-control" value="" name="bank_details" id="exampleInput">
                              </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Remarks</label>
                                <input type="text" class="form-control" value="" name="remarks" id="exampleInput">
                              </div>
                              
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_supplier"><i class="fa fa-arrow-right"></i> Submit</button>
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

