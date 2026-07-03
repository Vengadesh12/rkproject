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
      <h5 class="pagetitle" onclick='window.location.reload();'>DayBook</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      
       

                        
								<div class="tripContainer">
    							
    								    <div class="row">
    								       <?php
                                            if(isset($_COOKIE['account_from_date']))
                                            {
                                                $account_from_date=$_COOKIE['account_from_date'];
                                                $account_to_date=$_COOKIE['account_to_date'];
                                                
                                            }
                                            else
                                            {
                                               $account_from_date = date('Y-m-01');

                                                // Current date
                                                $account_to_date = date('Y-m-d');
                                            }
                                             $account_select_site_account=$_COOKIE['emp_network'];
                                            ?>
                                            <form action="process.php" method="post">
                                            <div class="col s6">
                                                <div class="setting-box  center ">
                                                            <lable>From Date*</lable>
                                                            <input type="date" class="form-control"  required name="from_date" value="<?php echo $account_from_date; ?>" id="exampleInput">
                                                </div>
                                            </div>
                                        
                                            <div class="col s6">
                                                <div class="setting-box  center ">
                                                            <lable>To Date*</lable>
                                                            <input type="date" class="form-control"  required name="to_date" value="<?php echo $account_to_date; ?>" id="exampleInput">
                                                </div>
                                            </div>
                                            <div class="col s12">
                                                 <center><button name="view_site_account_details" type="submit" class="waves-effect waves-light btn-large bg-primary">View</button></center>
                                            </div>    
                                            </form>
                                        <table class="table table-custom">
                                        <thead>
                                        <tr>
                                            <th style="text-align: left !important;">Sno</th>
                                            <th style="text-align: left !important;">Date</th>
                                            <th style="text-align: left !important;">Remarks</th>
                                            <th style="text-align: right !important;">Income</th>
                                            <th style="text-align: right !important;">Expense</th>
						               </tr>
                                        </thead>
										<tbody>
										<?php $sno=1;
                                        $queradsys=mysqli_query($con,"SELECT SUM(amount) as amount FROM site_ledger where site_id='$account_select_site_account' AND dated<'$account_from_date'");
                                        WHILE($rows=mysqli_fetch_array($queradsys)){
                                        $opening_amount=$rows['amount'];
                                        }
                                        ?>
										<tr>
                                        <td><?php echo $sno;$sno=$sno+1;?></td>
                                        <td></td>
                                        <td><b style="color:crimson">Opening</b></td>
                                        <td  align="right"><?php  echo indian_number_format($opening_amount); ?></td>
                                        <td  align="right"></td>
                                        </tr>
                    
                                        <?php  
                                        $querys=mysqli_query($con,"SELECT * FROM site_ledger where site_id='$account_select_site_account' AND dated BETWEEN '$account_from_date' AND '$account_to_date' ORDER BY id ASC");
                                        WHILE($rows=mysqli_fetch_array($querys)){
                                        $id=$rows['id'];$entry_id=$rows['id'];
                                        $dated=$rows['dated'];
                                        $amount=$rows['amount'];
                                        $remarks=$rows['remarks'];
                                        $type=$rows['type'];
                                        $ref_id=$rows['ref_id'];
                                        ?>					
                                        <tr>
                                        <td><?php echo $sno;$sno=$sno+1;?></td>
                                        <td><?php echo display_date($dated);?></td>
                                        <td><?php echo $remarks;?></td>
                                        <td  align="right" style="color:green"><?php if($amount>0){ echo indian_number_format($amount); } ;?></td>
                                        <td  align="right" style="color:crimson"><?php if($amount<0){ echo indian_number_format($amount); } ;?></td>
                                        </tr>
                                        
                                        <?php  } ?>

                                    <?php
                                        $queradsys=mysqli_query($con,"SELECT SUM(amount) as amount FROM site_ledger where site_id='$account_select_site_account' AND dated<='$account_to_date'");
                                        WHILE($rows=mysqli_fetch_array($queradsys)){
                                        $closing_amount=$rows['amount'];
                                        }
                                    ?>
                                    
                                        <tr>
                                        <td><?php echo $sno;$sno=$sno+1;?></td>
                                        <td></td>
                                        <td><b style="color:crimson">Closing</b></td>
                                        <td  align="right" style="color:green"><b><?php if($closing_amount>0){ echo indian_number_format($closing_amount); } ;?></b></td>
                                        <td  align="right" style="color:crimson"><b><?php if($closing_amount<0){ echo indian_number_format($closing_amount); } ;?></b></td>
                                        </tr>

		
		

                                        </tbody>
                                    </table>
                                    <br><br><br><br><br><br>
                                        </div>
                                    </a>   
                                </div>    
                              
        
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