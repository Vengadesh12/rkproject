<?php include('header.php');?>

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
      <h5 class="pagetitle" onclick='window.location.reload();'>Track Request</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      
        <form id="tripSearchForm">
            <label for="tripSearch" style="color:white">Search</label>
            <input type="text" style="width:95%" id="tripSearch" oninput="filterTrips()">
        </form>
                        <?php
                                $emp_network=$_COOKIE["emp_network"];
                                
                                $emp_department=$_COOKIE["emp_department"];
							    
							    $ferty="SELECT * FROM purchase where site IN($emp_site) AND id NOT IN(SELECT p_id from purchase_order) ORDER BY id DESC";
							    $querys=mysqli_query($con,$ferty);
								WHILE($rows=mysqli_fetch_array($querys)){
                                $id=$rows['id'];
                                $dated=$rows['dated']; 
                                $site=$rows['site'];
                                $purchase_no=$rows['purchase_no']; $required_date=$rows['required_date']; 
                                $notes=$rows['notes']; 
                                $status=$rows['status']; $product_type=$rows['product_type'];
                                $pm_approval=$rows['pm_approval']; 
                                $tender_approval=$rows['tender_approval']; 
                                $md_approval=$rows['md_approval'];
                                $priority=$rows['priority'];$created_at=$rows['created_at'];$created_by=$rows['created_by'];
                                
                                 $pm_approval_notes=$rows['pm_approval_notes'];
                                $tender_approval_notes=$rows['tender_approval_notes'];
                                $purchase_approval_notes=$rows['purchase_approval_notes'];
                                $md_approval_notes=$rows['md_approval_notes'];
                                $material=$rows['material'];
                                $pm_approved_by=$rows['pm_approved_by'];
                                $tender_approved_by=$rows['tender_approved_by'];
                                $md_approved_by=$rows['md_approved_by'];
                                
								?>
								<div class="tripContainer">
    								<a  href="add_purchase.php?p_id=<?php echo $id;?>">
    								    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                          <table width="100%">
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created On</b></td>
                                                                  <td><?php echo display_datetime($created_at);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created By</b></td>
                                                                  <td><?php echo display_employee($created_by);?></td>
                                                              </tr>
                                                              
                                                              <!--<tr>-->
                                                              <!--    <td><b style="color: #000000;">Request No</b></td>-->
                                                              <!--    <td><?php echo $purchase_no;?> </td>-->
                                                              <!--</tr>-->
                                                              <tr>
                                                                  <td><b style="color: #000000;">Site</b></td>
                                                                  <td><?php echo display_site($site);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Required Date</b></td>
                                                                  <td><?php echo display_date($required_date);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Purpose</b></td>
                                                                  <td> <?php echo $notes; ?> </td>
                                                              </tr>
                                                               <tr>
                                                                  <td><b style="color: #000000;">Material</b></td>
                                                                  <td> <?php echo nl2br(htmlspecialchars($material)); ?> </td>
                                                              </tr>
                                                              <!--<tr>-->
                                                              <!--    <td><b style="color: #000000;">Type</b></td>-->
                                                              <!--    <td><?php echo display_product_type($product_type);?> </td>-->
                                                              <!--</tr>-->
                                                               <tr>
                                                                  <td><b style="color: #000000;">Priority</b></td>
                                                                  <td><b class="blink" style="color:<?php echo display_priority_color($priority);?>"><?php echo display_priority($priority);?></b></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">PM Approval</b></td>
                                                                  <td><?php if($pm_approval==0){ echo "<img src='../assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='../assets/images/green.png' style='height:17px;width:17px;'>"; } ?> </td>
                                                              </tr>
                                                              
                                                            
                                                              
                                                              <!--<tr>-->
                                                              <!--    <td><b style="color: #000000;">MD Approval</b></td>-->
                                                              <!--    <td><?php if($md_approval==0){ echo "<img src='../assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='../assets/images/green.png' style='height:17px;width:17px;'>"; } ?></td>-->
                                                              <!--</tr>-->
                                                            
                                                              
                                                          </table>
                                                          <table>
                                                              <tr>
                                                                  <td>
                                                                        <a  class="waves-effect waves-light btn-small btn-rounded red lighten-1"><?php echo display_status($status);?></a>
                                                                  </td>
                                                                  <td style="text-align: end;">
                                                                       <a  class="waves-effect waves-light btn-small btn-rounded green lighten-1">View</a>
                                                                  </td>
                                                              </tr>
                                                          </table>
                                                         
                                                    </div>
                                        </div>
                                    </a>   
                                </div>    
                                <?php
								}
                                ?>
        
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