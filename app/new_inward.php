<?php include('header.php');?>


<script>
    function show_rtkm(str) {
        
            var selectElement = document.getElementById("loading_location");
            var selectedOption = selectElement.options[selectElement.selectedIndex];
            var selectedValue = selectedOption.value;
            
            var selectElementclient = document.getElementById("client");
            var selectedOptionclient = selectElementclient.options[selectElementclient.selectedIndex];
            var selectedclient = selectedOptionclient.value;
      
  if (str=="") {
    document.getElementById("txtHint5").innerHTML="";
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
         document.getElementById("txtHint5").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_rtkm.php?q="+str+"&loading_place="+selectedValue+"&client="+selectedclient,true);
  xmlhttp.send();
}
</script>
<script>
    function show_truck(str) {
  if (str=="") {
    document.getElementById("txtHint4").innerHTML="";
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
         document.getElementById("txtHint4").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_truck.php?q="+str,true);
  xmlhttp.send();
}
</script>

<script>
    function show_drivers(str) {
  if (str=="") {
    document.getElementById("txtHint4").innerHTML="";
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
       var response = xmlhttp.responseText;
       var obj = JSON.parse(response);
       var d1sal = obj.d1sal;
       var d2sal = obj.d2sal;
       var clsal = obj.clsal;
       var cl2sal = obj.cl2sal;
       
       if(d1sal=="1")
       {
           var driver1 = document.getElementById("driver1");
            driver1.style.display = "block";
       }
       else
       {
           var driver1 = document.getElementById("driver1");
            driver1.style.display = "none";
       }
       
       if(d2sal=="1")
       {
           var driver2 = document.getElementById("driver2");
            driver2.style.display = "block";
       }
       else
       {
           var driver2 = document.getElementById("driver2");
            driver2.style.display = "none";
       }
       
       if(clsal=="1")
       {
           var cleaner1 = document.getElementById("cleaner1");
            cleaner1.style.display = "block";
       }
       else
       {
           var cleaner1 = document.getElementById("cleaner1");
            cleaner1.style.display = "none";
       }
       
       if(cl2sal=="1")
       {
           var cleaner2 = document.getElementById("cleaner2");
            cleaner2.style.display = "block";
       }
       else
       {
           var cleaner2 = document.getElementById("cleaner2");
            cleaner2.style.display = "none";
       }
        
    }
  }
  xmlhttp.open("GET","show_drivers.php?q="+str,true);
  xmlhttp.send();
}
</script>
<script>
    function showAlert()
    {
        alert
           const toastElement = document.getElementById('toast');
            if (toastElement) {
                toastElement.click();
            }
    }
    
     function showAlertClosed()
    {
        alert
           const toastElement = document.getElementById('toast2');
            if (toastElement) {
                toastElement.click();
            }
    }
</script>


<script>
    function show_po_supplier(str) {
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
  xmlhttp.open("GET","show_po_supplier.php?q="+str,true);
  xmlhttp.send();
}
</script>


    <body <?php if(isset($_GET['create'])){ ?> onload="showAlert()" <?php } ?> <?php if(isset($_GET['closed'])){ ?> onload="showAlertClosed()" <?php } ?>  class="menu-full header-image html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
         <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
  

<nav class="fix_topscroll logo_on_fixed  topbar navigation">
  <div class="nav-wrapper container">
    <a id="logo-container" href="index.php" class=" brand-logo " >RK</a>    
      
    <a href="home.php" data-target="" class="waves-effect waves-circle navicon back-button htmlmode show-on-large "><i class="mdi mdi-chevron-left" data-page=""></i></a>

    <a href="#" data-target="slide-nav" class="waves-effect waves-circle navicon sidenav-trigger show-on-large"><i class="app-icon-menu61"></i></a>

 <a href="#" data-target="slide-settings" class="right" style="padding: 9px;float: right !important;font-style: italic;text-transform: capitalize;">
     <?php
        $emp_name=$_COOKIE["emp_name"]; 
        $emp_id=$_COOKIE["emp_id"];
        $emp_branch=$_COOKIE["emp_branch"];
        $emp_desig=$_COOKIE["emp_desig"];
        
       
     ?>
         <hy onClick="window.location.reload()" style="color:white"><?php echo $emp_name;?>
         <br>
        <?php echo $branch_name;?></hy>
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
      <h5 class="pagetitle" onclick='window.location.reload();'>New Inward</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      <form action="process.php" method="post" enctype="multipart/form-data">
            
            <div class="col s12">
            <div class="setting-box  center ">
                  <lable>Inward Date*</lable>
                   <input type="date" class="form-control" readonly value="<?php echo $today;?>" name="dated" id="exampleInput">
            </div>
            </div>
            
            <div class="col s12">
            <div class="setting-box  center ">
                  <lable>Inward Time*</lable>
                   <input type="time" class="form-control" readonly value="<?php echo date('H:i'); ?>"  name="timed" id="exampleInput">
            </div>
            </div>
            
                <div class="col s12">
                <div class="setting-box  center ">
                     <lable>PO No & Supplier*</lable>
                      <select onchange="show_po_supplier(this.value)" name="po_id" required>
                          <option value="">Choose</option>
                                <?php 
                                $emp_network=$_COOKIE["emp_network"];
                                $emp_department=$_COOKIE["emp_department"];
                                if($emp_department=="18")
                                {
                                    $query=mysqli_query($con,"SELECT * FROM purchase_order where status=1 ORDER BY id DESC");
                                }
                                else
                                {
                                    $query=mysqli_query($con,"SELECT * FROM purchase_order where status=1 AND site_id='$emp_network' ORDER BY id DESC");
                                }
								
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$po_no=$rows['po_no'];$supplier_id=$rows['supplier_id'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $po_no;?>-<?php echo display_supplier($supplier_id);?></option>
                                <?php } ?>
                      	</select>						
                </div>
                </div>
                <div id="txtHint2"></div>
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Invoice Value*</lable>
                     <input type="text" class="form-control" name="amount" required id="exampleInput">
                </div>
                </div>
    
                <!--<div class="col s12">-->
                <!--<div class="setting-box  center ">-->
                <!--      <lable>Material*</lable>-->
                <!--      <input type="text" class="form-control" name="remarks" required id="exampleInput">-->
                <!--</div>-->
                <!--</div>-->
                
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Invoice Ref*</lable>
                      <input type="text" class="form-control" name="notes" required id="exampleInput">
                </div>
                </div>
                
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Vehicle No*</lable>
                      <input type="text" class="form-control" name="vehicle_no" required id="exampleInput">
                </div>
                </div>
                
                <!--<div class="col s12">-->
                <!--<div class="setting-box  center ">-->
                <!--      <lable>Unit Received*</lable>-->
                <!--      <input type="text" class="form-control" name="unit_received" required id="exampleInput">-->
                <!--</div>-->
                <!--</div>-->
                
                
                    <div class="col s12 ">
                    <div class="setting-box  center ">
                             <button name="add_inward" type="submit" class="waves-effect waves-light btn-large bg-primary">Save</button>
                    </div>
                    </div>
            
            
      </form>
  </div>
</div>



</div><!--.content-area-->
<script>
    function filterTrips() {
        // Get the search input value
        var searchInput = document.getElementById("tripSearch").value.toLowerCase();

        // Get all trip containers
        var tripContainers = document.getElementsByClassName("tripContainer");

        // Loop through trip containers and hide/show based on search input
        for (var i = 0; i < tripContainers.length; i++) {
            var tripContent = tripContainers[i].textContent.toLowerCase();
            if (tripContent.includes(searchInput)) {
                tripContainers[i].style.display = "block";
            } else {
                tripContainers[i].style.display = "none";
            }
        }
    }
</script>

<?php include('footer_menu.php');?>


<?php include('footer.php');?>