<?php include('header.php');?>


    
    <body class="menu-full header-image html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
         <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
  

<nav class="fix_topscroll logo_on_fixed  topbar navigation">
  <div class="nav-wrapper container">
    <a id="logo-container" href="index.php" class=" brand-logo " >Gas Valley</a>    
      
    <a href="view_trip.php" data-target="" class="waves-effect waves-circle navicon back-button htmlmode show-on-large "><i class="mdi mdi-chevron-left" data-page=""></i></a>

    <a href="#" data-target="slide-nav" class="waves-effect waves-circle navicon sidenav-trigger show-on-large"><i class="app-icon-menu61"></i></a>
    
    <a href="#" data-target="slide-settings" class="right" style="padding: 9px;float: right !important;font-style: italic;text-transform: capitalize;">
     <?php
        $emp_name=$_COOKIE["emp_name"]; 
        $emp_id=$_COOKIE["emp_id"];
        $emp_branch=$_COOKIE["emp_branch"];
        $emp_desig=$_COOKIE["emp_desig"];
     ?>
         <hy onClick="window.location.reload()" style="color:white"><?php echo $emp_name;?>
       </hy>
    </a>
    
  </div>
</nav>

<?php include('side_menu.php');?>


<div class="menu-close"><i class="mdi mdi-close"></i></div>


<div class="content-area">

  <div class="pagehead-bg   primary-bg" >
    </div> 

  <div class="container has-pagehead is-pagetitle">
    <div class="section">
      <h5 class="pagetitle">Add Transactions</h5>
        </div>
  </div>

<div class="container over " style="padding: 0px;"> 
  <div class="section pb0">
<form action="process.php" method="post" enctype="multipart/form-data">
    

    <div class="row mb0">
<!--   Icon Section   -->
<div class="row">
    <div class="col s6 ">
    <div class="setting-box  center ">
        <lable>Branch*</lable>
        <select name="branch_id" required>
                            <?php  
								$query=mysqli_query($con,"SELECT * FROM branch where id='$emp_branch' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$branch_name=$rows['branch_name'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $branch_name;?></option>
                      
							    <?php } ?>
        </select>
    </div>
    </div>
    
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Incharge*</lable>
          <select name="login_id" required>
                                <?php 
								$query=mysqli_query($con,"SELECT * FROM users where id='$emp_id' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$namen=$rows['name'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $namen;?></option>
                      
    							<?php } ?>
    	</select>						
    </div>
    </div>
    <div class="col s6 ">
    <div class="setting-box  center">
         <lable>Trip Type*</lable>
          <select name="trip_type" onchange="change_trip_type(this.value)" required>
            	<option value="1" <?php if($selected_trip_type=="1") { echo "Selected"; }?> >Business</option>
            	<option value="2" <?php if($selected_trip_type=="2") { echo "Selected"; }?> >Non Business</option>
            	<option value="3" <?php if($selected_trip_type=="3") { echo "Selected"; }?> >Attached</option>
          	</select>						
    </div>
    </div>
    <?php if($selected_trip_type=="1") { ?>
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Priority*</lable>
          <select name="trip_priority" required>
                <option value="3">Low</option>
            	<option value="1">High</option>
            	<option value="2">Medium</option>
          	</select>						
    </div>
    </div>
    <?php }else{ ?>
         <input type="hidden"  readonly required name="trip_priority" value="2">
    <?php } ?>

    
     <div class="col s6 ">
    <div class="setting-box  center ">
          <lable>Trip No*</lable>
              <input type="text" style="background-color:burlywood" readonly required name="trip_no" value="<?php echo $trip_no;?>">
    </div>
    </div>
    <div class="col s6 ">
    <div class="setting-box  center ">
          <lable>Loading Date*</lable>
              <input type="date" required name="loading_date">
    </div>
    </div>
    
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Truck*</lable>
         
              <select id="single" required onchange="show_drivers(this.value)" name="vehicle_id">
                  <option value="">Select</option>
                            <?php 
								$query=mysqli_query($con,"SELECT * FROM truck where branch='$emp_branch' AND status=1 ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$truck_no=$rows['truck_no'];
								
								$dert=mysqli_query($con,"SELECT * FROM trip_n where vehicle_id='$did' AND status='1'");
								$count=mysqli_num_rows($dert);
								if($count=="0"){
								?>	
								<option value="<?php echo $did;?>"><?php echo $truck_no;?></option>
                      
							<?php } } ?>
            </select>
    </div>
    </div>
    
       <?php if($selected_trip_type!="2") { ?> 
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Client*</lable>
          <select onchange="show_truck(this.value)" id="client" required name="client_id">
              <option value="">Select</option>
                                <?php 
								$query=mysqli_query($con,"SELECT * FROM clients where branch='$emp_branch' ORDER BY company_name ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$short_name=$rows['short_name'];
								$city=$rows['city'];
								?>	
								<option value="<?php echo $did;?>"><?php echo $short_name;?>-<?php echo $city;?></option>
                      
    							<?php } ?>
    	</select>						
    </div>
    </div>
    	<?php } ?>
    	 <?php if($selected_trip_type=="2") { ?> 
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Client*</lable>
          <select id="client" required name="client_id">
                                <?php 
								$query=mysqli_query($con,"SELECT * FROM clients where id='63' ORDER BY company_name ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$short_name=$rows['short_name'];
								$city=$rows['city'];
								?>	
								<option value="<?php echo $did;?>" selected><?php echo $short_name;?>-<?php echo $city;?></option>
                      
    							<?php } ?>
    	</select>						
    </div>
    </div>
    	<?php } ?>
    
    <?php if($selected_trip_type!="2") { ?> 
    <div class="col s6 ">
    <div class="setting-box  center ">
          <lable>Loading Quantity*</lable>
              <input type="number" step="0.001" required id="loadingQty" name="loading_quantity">
    </div>
    </div>
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>LR No*</lable>
              <input type="text" required name="lr_no">
    </div>
    </div>
    <?php } ?>
 
    
    <?php if($selected_trip_type!="3") { ?>
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Start KM</lable>
              <input type="number" id="start_km" required name="start_km">
    </div>
    </div>
    <?php } ?>
    
 
        <div class="col s6 " >
        <div class="setting-box  center " required style="display:none" id="cdriver1" >
             <lable>Driver*</lable>
                  <select id="driver1" name="driver1">
                        <option value="">Select</option>
                                    <?php  
    								$query=mysqli_query($con,"SELECT * FROM driver where branch='$emp_branch' AND type=1 AND status=1 ORDER BY name ASC");
    								WHILE($rows=mysqli_fetch_array($query)){
    								$did=$rows['id'];
    								$name=$rows['name'];
    								
    								?>	
    								<option value="<?php echo $did;?>"><?php echo $name;?></option>
                          
    							    <?php } ?>
            </select>
        </div>
        </div>
        
        <div class="col s6 " >
        <div class="setting-box  center " style="display:none" id="cdriver2" >
             <lable>Driver 2</lable>
                  <select id="driver2" name="driver2">
                       <option value="">Select</option>
                <?php  
    								$query=mysqli_query($con,"SELECT * FROM driver where branch='$emp_branch' AND type=1 AND status=1 ORDER BY name ASC");
    								WHILE($rows=mysqli_fetch_array($query)){
    								$did=$rows['id'];
    								$name=$rows['name'];
    								
    								?>	
    								<option value="<?php echo $did;?>"><?php echo $name;?></option>
                          
    							    <?php } ?>
            </select>
        </div>
        </div>
    
        <div class="col s6 ">
        <div class="setting-box  center " style="display:none" id="ccleaner1" >
             <lable>Cleaner</lable>
                  <select id="cleaner1" name="cleaner1">
               <?php  
    								$query=mysqli_query($con,"SELECT * FROM driver where branch='$emp_branch' AND type=2 AND status=1 ORDER BY name ASC");
    								WHILE($rows=mysqli_fetch_array($query)){
    								$did=$rows['id'];
    								$name=$rows['name'];
    								
    								?>	
    								<option value="<?php echo $did;?>"><?php echo $name;?></option>
                          
    							    <?php } ?>
            </select>
        </div>
        </div>
        
        <div class="col s6 " >
        <div class="setting-box  center " style="display:none" id="ccleaner2" >
             <lable>Cleaner 2</lable>
                  <select id="cleaner2" name="cleaner2">
               <?php  
    								$query=mysqli_query($con,"SELECT * FROM driver where branch='$emp_branch' AND type=2 AND status=1 ORDER BY name ASC");
    								WHILE($rows=mysqli_fetch_array($query)){
    								$did=$rows['id'];
    								$name=$rows['name'];
    								
    								?>	
    								<option value="<?php echo $did;?>"><?php echo $name;?></option>
                          
    							    <?php } ?>
            </select>
        </div>
        </div>
   
     <?php if($selected_trip_type=="1") { ?>
     <div id="txtHint4"></div>
     <?php } ?>
       <?php if($selected_trip_type=="3") { ?> 
      
        <div class="col s12 ">
    <div class="setting-box  center ">
         <lable>Loading Location</lable>
              <select id="loading_location" name="loading_location" required>
                   <option value="">Select</option>
                  <?php  
									
										$qusery=mysqli_query($con,"SELECT * FROM loading_place where branch='$emp_branch' ANd geofencing_type='5' ORDER BY loading_place ASC");
								        WHILE($rows=mysqli_fetch_array($qusery)){
									    $loading_placen=$rows['loading_place'];
								        $loading_place=$rows['id'];
								?>	
								<option value="<?php echo $loading_place;?>"><?php echo $loading_placen;?></option>
                 <?php } ?>
           
        </select>
    </div>
    </div>

     <div class="col s12 ">
    <div class="setting-box  center ">
         <lable>End Location</lable>
              <select name="unloading_location" required>
           <option value="">Select</option>
                   <?php  
									
										$qusery=mysqli_query($con,"SELECT * FROM loading_place where branch='$emp_branch' ANd geofencing_type='6' ORDER BY loading_place ASC");
								        WHILE($rows=mysqli_fetch_array($qusery)){
									    $loading_placen=$rows['loading_place'];
								        $loading_place=$rows['id'];
								?>	
								<option value="<?php echo $loading_place;?>"><?php echo $loading_placen;?></option>
                 <?php } ?>
        </select>
    </div>
    </div>
    
    <?php } ?>
   <?php if($selected_trip_type=="1") { ?>
    <div id="txtHint5"></div>
    <div id="txtHint7"></div>
    <?php } ?>
      <?php if($selected_trip_type=="2") { ?> 
      
        <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Start Location</lable>
         
             <input type="text" required name="loading_location">
             
           
    </div>
    </div>

     <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>End Location</lable>
         <input type="text" required name="unloading_location">
    
    </div>
    </div>
    
    <div class="col s12 ">
    <div class="setting-box  center ">
         <lable>RTKM</lable>
              <select name="rtkm_id"  required>
            <option value="">Select</option>
             
                                <?php  
								$query=mysqli_query($con,"SELECT * FROM client_rtkm where client_id='63' ORDER BY route_name ASC");
								WHILE($rows=mysqli_fetch_array($query)){
									$route_name=$rows['route_name'];	
									$id=$rows['id'];
								
								?>	
								<option value="<?php echo $id;?>"><?php echo $route_name;?></option>
                                <?php } ?>
                                
             
        </select>
    </div>
    </div>
    
     <div class="col s6 ">
    <div class="setting-box  center ">
          <lable>Total Advance*</lable>
              <input type="text" style="background-color:burlywood"  required name="total_advance">
    </div>
    </div>
    
     <div class="col s6 ">
    <div class="setting-box  center ">
          <lable>Total Fuel*</lable>
              <input type="text" style="background-color:burlywood"  required name="total_fuel">
    </div>
    </div>
    <?php } ?>
    
     <?php if($selected_trip_type!="2") { ?> 
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>Invoice No*</lable>
               <input type="text" required name="invoice_no">
    </div>
    </div>
    
    <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>File*</lable>
             <input type="file" required accept=".pdf, image/*"  name="invoice_file">
    </div>
    </div>
    
      <div class="col s6 ">
    <div class="setting-box  center ">
         <lable>File2</lable>
             <input type="file" accept=".pdf, image/*"  name="invoice2_file">
    </div>
    </div>
    <div class="col s6 " >
        <div class="setting-box  center"  >
             <lable>No Of Unloading Points</lable>
                  <select name="no_of_unloading">
               <?php  
    								$query=mysqli_query($con,"SELECT * FROM no_of_unloading");
    								WHILE($rows=mysqli_fetch_array($query)){
    								$did=$rows['id'];
    								
    								?>	
    								<option value="<?php echo $did;?>"><?php echo $did;?></option>
                          
    							    <?php } ?>
            </select>
        </div>
        </div>
    
    <?php } ?>
    
    
    <div class="col s12 ">
    <div class="setting-box  center ">
             <button name="add_trip" type="submit" class="waves-effect waves-light btn-large bg-primary">Save</button>
    </div>
    </div>

</div>
</form>
<br><br><br><br>
    </div>
    </div>
    




  </div>
</div>



</div><!--.content-area-->


<?php include('footer_menu.php');?>


<?php include('footer.php');?>