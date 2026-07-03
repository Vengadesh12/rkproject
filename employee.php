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
        <link rel="stylesheet" href="assets/js/vendor/colorpicker/css/bootstrap-colorpicker.min.css">
        <link rel="stylesheet" href="assets/js/vendor/touchspin/jquery.bootstrap-touchspin.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datetimepicker/css/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" href="assets/js/vendor/chosen/chosen.css">
        <link rel="stylesheet" href="assets/js/vendor/summernote/summernote.css">

        <!-- project main css files -->
        <link rel="stylesheet" href="assets/css/main.css">
        <!--/ stylesheets -->



        <!-- ==========================================
        ================= Modernizr ===================
        =========================================== -->
        <script src="assets/js/vendor/modernizr/modernizr-2.8.3-respond-1.4.2.min.js"></script>
        <!--/ modernizr -->


<script>
    
function show_network(str) {
  if (str=="") {
    document.getElementById("txtHint1").innerHTML="";
    return;
  } 
  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (xmlhttp.readyState==4 && xmlhttp.status==200) {
      document.getElementById("txtHint1").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_network.php?q="+str,true);
  xmlhttp.send();
}

function show_designation(str) {
  if (str=="") {
    document.getElementById("txtHint2").innerHTML="";
    return;
  } 
  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (xmlhttp.readyState==4 && xmlhttp.status==200) {
      document.getElementById("txtHint2").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_designation.php?q="+str,true);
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

                  

                    <!-- row -->
                    <div class="row">
                        <!-- col -->
                        <div class="col-md-12">
 <section class="tile">

                                <!-- tile header -->
                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Employee</strong></h1>                                    
									&nbsp;&nbsp;&nbsp;&nbsp;
								<?php if($create_f=="1"){ ?>	<button class="btn btn-success" data-toggle="modal" data-target="#myModal">Add New</button>  <?php } ?>
                                 	<?php if($create_f=="1"){ ?>	&nbsp;&nbsp;&nbsp;&nbsp;	&nbsp;&nbsp;&nbsp;&nbsp;	&nbsp;&nbsp;&nbsp;&nbsp;	<a href="export_employee.php" class="btn btn-danger">Export</a>  <?php } ?>   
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
                            <th>Code</th>
                            <th>Name</th>
                            <th>Mobile No</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Status</th>
                            <th>File</th>
                            <th>Permissions</th>
							<th>Options</th>
						               </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$queryss=mysqli_query($con,"SELECT * FROM employee ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryss)){
$id=$rows['id'];
$emp_code=$rows['emp_code']; 
$emp_name=$rows['emp_name'];
$mobile_no=$rows['mobile_no']; 
$mobile_no2=$rows['mobile_no2'];
$network=$rows['network']; 
$network_type=$rows['network_type']; 
$department=$rows['department'];
$designation=$rows['designation'];
$dob=$rows['dob']; 
$doj=$rows['doj'];
$email_id=$rows['email_id'];
$gender=$rows['gender'];
$aadhaar_no=$rows['aadhaar_no'];
$pan_no=$rows['pan_no']; 
$pf_no=$rows['pf_no'];
$father_name=$rows['father_name'];
$father_mobile_no=$rows['father_mobile_no'];
$basic_pay=$rows['basic_pay'];
$bank_account_no=$rows['bank_account_no'];
$bank_name=$rows['bank_name'];
$bank_branch=$rows['bank_branch'];
$uniform_issued_on=$rows['uniform_issued_on']; 
$remarks1=$rows['remarks1']; 
$remarks2=$rows['remarks2'];
$ifsc_code=$rows['ifsc_code'];
$status=$rows['status'];


$selected_networks = [];

if (isset($rows['network']) && $rows['network'] !== '') {
    $selected_networks = array_map('trim', explode(',', (string)$rows['network']));
}


?>					
<tr>
<th><?php echo $sno;$sno=$sno+1;?></th>
<th><?php echo $emp_code;?></th>
<th><?php echo $emp_name;?></th>
<th><?php echo $mobile_no;?></th>
<th><?php echo display_department($department);?></th>
<th><?php echo display_designation($designation);?></th>
<th><?php if($status=="1"){echo "Active";}else{echo "InActive";}?></th>
<th><?php if($update_f=="1"){ ?><a class="btn btn-info btn-xs" href="add_emp_doc.php?id=<?php echo $id;?>">File</a> <?php } ?></th>
<th><?php if($update_f=="1"){ ?><a class="btn btn-success btn-xs" target="_blank" href="page_permissions.php?id=<?php echo $id;?>">Permissions</a> <?php } ?></th>
<th><?php if($update_f=="1"){ ?><a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#<?php echo $id;?>">Update</a> <?php } ?></th>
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
                            
					 
                               <div class="form-group col-md-6">
                                <label for="exampleInput">Emp Code*</label>
                                <input type="text" class="form-control" name="emp_code" value="<?php echo $emp_code;?>"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Emp Name*</label>
                                <input type="text" class="form-control" name="emp_name"  value="<?php echo $emp_name;?>"  id="exampleInput">
                              </div>
							  
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Personal Mob No*</label>
                                <input type="text" class="form-control" name="mobile_no" pattern="[6789][0-9]{9}" value="<?php echo $mobile_no;?>"  id="exampleInput">
                              </div>
							  
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Office Mob No*</label>
                                <input type="text" class="form-control" name="mobile_no2" value="<?php echo $mobile_no2;?>"  id="exampleInput">
                              </div>
                             
                                        <div class="form-group col-md-12">
                                                <label for="exampleInput">Choose Site</label>
                                                <select multiple="" name="network[]" tabindex="3" required class="form-control chosen-select">
                                                    <?php 
                            								$query=mysqli_query($con,"SELECT * FROM network ORDER BY id ASC");
                            								WHILE($rows=mysqli_fetch_array($query)){
                            								$did=$rows['id'];
                            								$network_n=$rows['network'];	
                            								?>	
                            								<option value="<?php echo $did; ?>"
                                                            <?php if (in_array($did, $selected_networks)) echo 'selected'; ?>>
                                                                <?php echo $network_n; ?>
                                                            </option>
                                                  
                            								<?php } ?>
                                                </select>
                                        </div>
                                        
                              <div class="form-group col-md-6">
                                <label for="exampleInput">Department*</label>
								<select class="chosen-select chosen-transparent form-control" name="department" >
								<?php  
								$query=mysqli_query($con,"SELECT * FROM department where id='$department' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$department_n=$rows['department'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $department_n;?></option>
                      
								<?php } ?>
								<?php  
								$query=mysqli_query($con,"SELECT * FROM department where id!='$department' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$department_n=$rows['department'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $department_n;?></option>
                      
								<?php } ?>
								</select>
                            </div>
							<div class="form-group col-md-6">
                                <label for="exampleInput">Designation*</label>
								<select class="chosen-select chosen-transparent form-control" name="designation" >
								<?php 
								$query=mysqli_query($con,"SELECT * FROM designation where id='$designation' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$designation_n=$rows['designation'];$department=$rows['department'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo display_department($department);?>-<?php echo $designation_n;?></option>
                      
								<?php } ?>
								<?php
								$query=mysqli_query($con,"SELECT * FROM designation where id!='$designation' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$designation_n=$rows['designation'];$department=$rows['department'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo display_department($department);?>-<?php echo $designation_n;?></option>
                      
								<?php } ?>
								</select>
                            </div>
							<div class="form-group col-md-6">
                                <label for="exampleInput">Date OF Birth*</label>
                                <input type="date" class="form-control" name="dob" value="<?php echo $dob;?>"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Date Of Joining*</label>
                                <input type="date" class="form-control" name="doj" value="<?php echo $doj;?>"  id="exampleInput">
                              </div> 
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Email ID</label>
                                <input type="text" class="form-control" name="email_id" value="<?php echo $email_id;?>" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Gender</label>
								<select class="chosen-select chosen-transparent form-control" name="gender" >
								<option value="<?php echo $gender;?>"><?php echo $gender;?></option>
								<option value="Male">Male</option>
								<option value="Female">Female</option>
							
								</select>
                            </div>
							<div class="form-group col-md-6">
                                <label for="exampleInput">Aadhaar No*</label>
                                <input type="text" class="form-control" name="aadhaar_no" value="<?php echo $aadhaar_no;?>"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">PAN No</label>
                                <input type="text" class="form-control" name="pan_no" value="<?php echo $pan_no;?>" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">PF No</label>
                                <input type="text" class="form-control" name="pf_no" value="<?php echo $pf_no;?>"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Father/Spouse Name*</label>
                                <input type="text" class="form-control" name="father_name" value="<?php echo $father_name;?>"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Father/Spouse Mobile No*</label>
                                <input type="text" class="form-control" name="father_mobile_no" value="<?php echo $father_mobile_no;?>"  id="exampleInput">
                              </div>
							   <div class="form-group col-md-6">
                                <label for="exampleInput">Basic Pay*</label>
                                <input type="text" class="form-control" name="basic_pay" value="<?php echo $basic_pay;?>"  id="exampleInput">
                              </div>
							<div class="form-group col-md-6">
                                <label for="exampleInput">Bank Account No</label>
                                <input type="text" class="form-control" name="bank_account_no" value="<?php echo $bank_account_no;?>" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Bank Name</label>
                                <input type="text" class="form-control" name="bank_name" value="<?php echo $bank_name;?>" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Bank Branch</label>
                                <input type="text" class="form-control" name="bank_branch" value="<?php echo $bank_branch;?>" id="exampleInput">
                              </div>
                              <div class="form-group col-md-6">
                                <label for="exampleInput">IFSC Code</label>
                                <input type="text" class="form-control" name="ifsc_code" value="<?php echo $ifsc_code;?>" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Uniform Issued On</label>
                                <input type="date" class="form-control" name="uniform_issued_on" value="<?php echo $uniform_issued_on;?>" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Remarks 1</label>
                                <input type="text" class="form-control" name="remarks1" value="<?php echo $remarks1;?>" id="exampleInput">
                              </div>
							   <div class="form-group col-md-12">
                                <label for="exampleInput">Remarks 2</label>
                                <input type="text" class="form-control" name="remarks2" value="<?php echo $remarks2;?>" id="exampleInput">
                              </div>
                               <div class="form-group col-md-12">
                                <label for="exampleInput">Password Change(Default Mobile NO)</label>
								<select class="chosen-select chosen-transparent form-control" name="password_change" >
							
								<option value="1">No</option>
								<option value="2">Yes</option>
							
								
							
								</select>
                            </div>
                              <div class="form-group col-md-12">
                                <label for="exampleInput">Status</label>
								<select class="chosen-select chosen-transparent form-control" name="status" >
								<?php if($status=="1")
								{ ?>
								<option value="1">Active</option>
								<option value="2">InActive</option>
								<?php }else{ ?>
								<option value="2">InActive</option>
								<option value="1">Active</option>
								<?php } ?>
								
								
							
								</select>
                            </div>
								
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit"  name="edit_employee" ><i class="fa fa-arrow-right"></i> Save</button>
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
<?php $emp_code="0";
$queryss=mysqli_query($con,"SELECT * FROM employee ORDER BY id DESC limit 1");
WHILE($rows=mysqli_fetch_array($queryss)){
$id=$rows['id'];
}
$emp_code=$id+1;
if($emp_code>="10")
{
    $emp_code="".$emp_code;
}
else
{
    $emp_code="".$emp_code;
}

?>
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Add New</h3>
                    </div>
                    <div class="modal-body">
                     <form role="form" method="post" action="process.php">
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Emp Code*</label>
                                <input type="text" class="form-control" name="emp_code" value="<?php echo $emp_code;?>"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Emp Name*</label>
                                <input type="text" class="form-control" name="emp_name"   id="exampleInput">
                              </div>
							  
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Personal Mob No*</label>
                                <input type="text" class="form-control" name="mobile_no" pattern="[6789][0-9]{9}"  id="exampleInput">
                              </div>
							  
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Office Mob No*</label>
                                <input type="text" class="form-control" name="mobile_no2"  id="exampleInput">
                              </div>
							  
							  
							            <div class="form-group col-md-12">
                                                <label for="exampleInput">Choose Site</label>
                                                <select multiple="" name="network[]" tabindex="3" required class="form-control chosen-select">
                                                    <?php 
                            								$query=mysqli_query($con,"SELECT * FROM network ORDER BY id ASC");
                            								WHILE($rows=mysqli_fetch_array($query)){
                            								$did=$rows['id'];
                            								$network_n=$rows['network'];	
                            								?>	
                            								<option value="<?php echo $did;?>"><?php echo $network_n;?></option>
                                                  
                            								<?php } ?>
                                                </select>
                                        </div>
                                        
						
							  <div class="form-group  col-md-12">
                                <label for="exampleInput">Department*</label>
								<select class="chosen-select chosen-transparent form-control" onchange="show_designation(this.value)" name="department" >
								<option value="">Choose</option>
								<?php  $sno="1";
								$query=mysqli_query($con,"SELECT * FROM department ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$department=$rows['department'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $department;?></option>
                      
							<?php } ?>
								</select>
                            </div>
                            
                             <div id="txtHint2"></div>
						
							<div class="form-group col-md-6">
                                <label for="exampleInput">Date OF Birth*</label>
                                <input type="date" class="form-control" name="dob"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Date Of Joining*</label>
                                <input type="date" class="form-control" name="doj"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Email ID</label>
                                <input type="text" class="form-control" name="email_id" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Gender*</label>
								<select class="chosen-select chosen-transparent form-control" name="gender" >
								<option value="">Choose</option>
								<option value="Male">Male</option>
								<option value="Female">Female</option>
							
								</select>
                            </div>
							<div class="form-group col-md-6">
                                <label for="exampleInput">Aadhaar No*</label>
                                <input type="text" class="form-control" name="aadhaar_no"  id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">PAN No</label>
                                <input type="text" class="form-control" name="pan_no" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">PF No</label>
                                <input type="text" class="form-control" name="pf_no" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Father/Spouse Name*</label>
                                <input type="text" class="form-control" name="father_name"   id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Father/Spouse Mobile No*</label>
                                <input type="text" class="form-control" name="father_mobile_no"  id="exampleInput">
                              </div>
							   <div class="form-group col-md-6">
                                <label for="exampleInput">Basic Pay*</label>
                                <input type="text" class="form-control" name="basic_pay"   id="exampleInput">
                              </div>
							<div class="form-group col-md-6">
                                <label for="exampleInput">Bank Account No</label>
                                <input type="text" class="form-control" name="bank_account_no" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Bank Name</label>
                                <input type="text" class="form-control" name="bank_name" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Bank Branch</label>
                                <input type="text" class="form-control" name="bank_branch" id="exampleInput">
                              </div>
                              <div class="form-group col-md-6">
                                <label for="exampleInput">IFSC Code</label>
                                <input type="text" class="form-control" name="ifsc_code" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Uniform Issued On</label>
                                <input type="date" class="form-control" name="uniform_issued_on" id="exampleInput">
                              </div>
							  <div class="form-group col-md-6">
                                <label for="exampleInput">Remarks 1</label>
                                <input type="text" class="form-control" name="remarks1" id="exampleInput">
                              </div>
							   <div class="form-group col-md-12">
                                <label for="exampleInput">Remarks 2</label>
                                <input type="text" class="form-control" name="remarks2" id="exampleInput">
                              </div>
							 
                        </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-ef btn-ef-3 btn-ef-3c" type="submit" name="add_employee"><i class="fa fa-arrow-right"></i> Submit</button>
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
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
        <script>window.jQuery || document.write('<script src="assets/js/vendor/jquery/jquery-1.11.2.min.js"><\/script>')</script>

        <script src="assets/js/vendor/bootstrap/bootstrap.min.js"></script>

        <script src="assets/js/vendor/jRespond/jRespond.min.js"></script>

        <script src="assets/js/vendor/sparkline/jquery.sparkline.min.js"></script>

        <script src="assets/js/vendor/slimscroll/jquery.slimscroll.min.js"></script>

        <script src="assets/js/vendor/animsition/js/jquery.animsition.min.js"></script>

        <script src="assets/js/vendor/screenfull/screenfull.min.js"></script>

        <script src="assets/js/vendor/slider/bootstrap-slider.min.js"></script>

        <script src="assets/js/vendor/colorpicker/js/bootstrap-colorpicker.min.js"></script>

        <script src="assets/js/vendor/touchspin/jquery.bootstrap-touchspin.min.js"></script>

        <script src="assets/js/vendor/daterangepicker/moment.min.js"></script>

        <script src="assets/js/vendor/datetimepicker/js/bootstrap-datetimepicker.min.js"></script>

        <script src="assets/js/vendor/chosen/chosen.jquery.min.js"></script>

        <script src="assets/js/vendor/filestyle/bootstrap-filestyle.min.js"></script>

        <script src="assets/js/vendor/summernote/summernote.min.js"></script>
        <!--/ vendor javascripts -->




        <!-- ============================================
        ============== Custom JavaScripts ===============
        ============================================= -->
        <script src="assets/js/main.js"></script>
        <!--/ custom javascripts -->






        <!-- ===============================================
        ============== Page Specific Scripts ===============
        ================================================ -->
        <script>
            $(window).load(function(){
                $('#ex1').slider({
                    formatter: function(value) {
                        return 'Current value: ' + value;
                    }
                });
                $("#ex1").on("slide", function(slideEvt) {
                    $("#ex1SliderVal").text(slideEvt.value);
                });

                $("#ex2, #ex3, #ex4, #ex5").slider();

                //load wysiwyg editor
                $('#summernote').summernote({
                    height: 200   //set editable area's height
                });
                //*load wysiwyg editor
            });
        </script>
        <!--/ Page Specific Scripts -->


    </body>
</html>    