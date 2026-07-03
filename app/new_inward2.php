<?php include('header.php');?>
<script>
window.onload = function () {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        alert("Geolocation is not supported by this browser.");
    }
};

function showPosition(position) {
    document.getElementById("latitude").value = position.coords.latitude;
    document.getElementById("longitude").value = position.coords.longitude;
}

function showError(error) {
    switch(error.code) {
        case error.PERMISSION_DENIED:
            alert("User denied the request for Geolocation.");
            break;
        case error.POSITION_UNAVAILABLE:
            alert("Location information is unavailable.");
            break;
        case error.TIMEOUT:
            alert("The request to get user location timed out.");
            break;
        case error.UNKNOWN_ERROR:
            alert("An unknown error occurred.");
            break;
    }
}

function checkDuplicateInvoice(str,supplier_id) {

  if (str=="") {
    document.getElementById("txtHint2").innerHTML="";
    return;
  } 

  if (window.XMLHttpRequest) {
    xmlhttp = new XMLHttpRequest();
  } else {
    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
  }

  xmlhttp.onreadystatechange = function() {

    if (xmlhttp.readyState==4 && xmlhttp.status==200) {

      if(xmlhttp.responseText == 'exists')
      {
        document.getElementById("txtHint2").innerHTML =
        "Invoice Value Already Exists";

        document.getElementById("invoice_value").value = '';

        document.getElementById("invoice_value").focus();
      }
      else
      {
        document.getElementById("txtHint2").innerHTML = "";
      }

    }
  }

  xmlhttp.open("GET","show_invoice_value.php?q="+encodeURIComponent(str)+"&supplier_id="+supplier_id,true);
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
      <h5 class="pagetitle" onclick='window.location.reload();'>Update Delivery</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
        
        <form id="tripSearchForm">
            <label for="tripSearch" style="color:white">Search</label>
            <input type="text" style="width:95%" id="tripSearch" oninput="filterTrips()">
        </form>
    
        	                <?php  $sno="1"; 
        	                $po_id=$_GET['po_id'];
        	                $querysf=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' AND site_id IN($emp_site) AND md_approval='1' ORDER BY id DESC");
                            WHILE($rows=mysqli_fetch_array($querysf)){
                            $po_no=$rows['po_no'];
                            $po_id=$rows['id'];
                            $supplier_id=$rows['supplier_id'];
        	                $site_id=$rows['site_id'];
        	                $po_dated=$rows['dated'];
        	                $delivery_date=$rows['delivery_date'];
        	                
        	                $p_id=$rows['p_id'];
        	               
        	                $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM purchase_order_items where po_id='$po_id'");
                            WHILE($rows=mysqli_fetch_array($ser)){
                            $quantity=$rows['quantity'];
                            }
        	             
                            $ser=mysqli_query($con,"SELECT * from purchase where id='$p_id'");
                            WHILE($rows=mysqli_fetch_array($ser)){
                            $material=$rows['material'];$material=$rows['material'];
                            
                            $req_created_by=$rows['created_by'];
                            $req_created_on=$rows['created_at'];
                            
                            }
                            
                            $in_quantity=0;
                            $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward where site_id='$site_id' AND po_id='$po_id' AND supplier_id='$supplier_id'");
                            WHILE($rows=mysqli_fetch_array($ser)){
                            $in_quantity=$rows['quantity'];
                            }
                            
                            $balance=$quantity-$in_quantity;
                            if($balance>0){

        	                ?>
        	                
        	                <div class="tripContainer">
    							
    								    <div class="row">
    								       <form action="process.php" id="purchaseForm" method="post" enctype="multipart/form-data">
    								           
    								           <input name="po_id" type="hidden" value="<?php echo $po_id;?>">
    								           <input name="site_id" type="hidden" value="<?php echo $site_id;?>">
    								           <input name="supplier_id" type="hidden" value="<?php echo $supplier_id;?>">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                          <table width="100%">
                                                             
                                                              <tr>
                                                                  <td><b style="color: #000000;">Site</b></td>
                                                                  <td><?php echo display_site($site_id);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Supplier</b></td>
                                                                  <td><?php echo display_supplier($supplier_id);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Supplier Contact</b></td>
                                                                  <td><?php echo display_supplier_mobile_no($supplier_id);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">PO No</b></td>
                                                                  <td><?php echo $po_no;?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">PO Date</b></td>
                                                                  <td><?php echo display_date($po_dated);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Material</b></td>
                                                                  <td> <?php echo nl2br(htmlspecialchars($material)); ?> </td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created By</b></td>
                                                                  <td><?php echo display_employee($req_created_by);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created On</b></td>
                                                                  <td><?php echo display_datetime($req_created_on);?></td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Invoice No</b></td>
                                                                  <td>
                                                                       <input name="invoice_no" required  oninput="checkDuplicateInvoice(this.value,<?php echo $supplier_id;?>)" style="width: 130px;height: 33px;margin-top: 5px;" type="text">
                                                                        <div id="txtHint2" style="color:red;font-size:13px;"></div>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Invoice Value</b></td>
                                                                  <td>
                                                                       <input name="invoice_value"  style="width: 130px;height: 33px;margin-top: 5px;" type="text">
                                                                       
                                                                  </td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Invoice Date</b></td>
                                                                  <td>
                                                                       <input name="invoice_date" required style="width: 130px;height: 33px;margin-top: 5px;" type="date">
                                                                       
                                                                  </td>
                                                              </tr>
                                                              
                                                               <tr>
                                                                  <td><b style="color: #000000;">DC No</b></td>
                                                                  <td>
                                                                       <input name="dc_no" style="width: 130px;height: 33px;margin-top: 5px;" type="text">
                                                                  </td>
                                                                </tr>
                                                              
                                                                <tr>
                                                                  <td><b style="color: #000000;">Vehicle No</b></td>
                                                                  <td>
                                                                       <input required name="vehicle_no" style="width: 130px;height: 33px;margin-top: 5px;" type="text">
                                                                  </td>
                                                                </tr>
                                                                <tr>
                                                                  <td><b style="color: #000000;">Date</b></td>
                                                                  <td>
                                                                       <input required readonly name="dated" min="<?php echo $today;?>" value="<?php echo $today;?>" style="width: 130px;height: 33px;margin-top: 5px;" type="date">
                                                                  </td>
                                                                </tr>
                                                                <tr>
                                                                  <td><b style="color: #000000;">Time</b></td>
                                                                  <td>
                                                                       <input 
                                                                            required 
                                                                            readonly 
                                                                            type="text" 
                                                                            value="<?php echo date('h:i A'); ?>" 
                                                                            name="time" 
                                                                            style="width:150px;height:33px;margin-top:5px;"
                                                                        >
                                                                  </td>
                                                                </tr>
                                                                <tr>
                                                                  <td><b style="color: #000000;">Expected Date of Delivery</b></td>
                                                                  <td>
                                                                      <?php echo display_datetime($delivery_date);?>
                                                                  </td>
                                                                </tr>
                                                                <tr>
                                                                  <td><b style="color: #000000;">Note/Remarks</b></td>
                                                                  <td>
                                                                       <textarea required name="notes" style="color:black;background-color: #ffffff;width: 130px;height: 100px;margin-top: 5px;"></textarea>
                                                                  </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b style="color: #000000;">Vehicle Photo</b>
                                                                        <input name="file_vehicle" style="width: 130px;height: 33px;margin-top: 5px;" required type="file">
                                                                    </td>
                                                                    <td>
                                                                        <b style="color: #000000;">Invoice Photo</b>
                                                                        <input name="file_invoice" style="width: 130px;height: 33px;margin-top: 5px;" required type="file">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <b style="color: #000000;">DC Photo</b>
                                                                        <input name="file_dc" style="width: 130px;height: 33px;margin-top: 5px;" type="file">
                                                                    </td>
                                                                    <td>
                                                                       
                                                                    </td>
                                                                </tr>
                                                              
                                                            </table>
                                                          <table>
                                                              <tr>
                                                                  <td style="color: crimson;"><i>Item</i></td>
                                                                  <td style="color: crimson;"><i>PoQty</i></td>
                                                                  <td style="color: crimson;"><i>InQty</i></td>
                                                                  <td style="color: crimson;"><i>Bal</i></td>
                                                                  <td style="color: crimson;"><i>Qty</i></td>
                                                              </tr>
                                                              <?php
                                                              $querys=mysqli_query($con,"SELECT * FROM purchase_order_items where po_id='$po_id' ORDER BY id ASC");
                                                                 WHILE($rows=mysqli_fetch_array($querys)){
                                                                 $items_id=$rows['items_id'];
                                                                 $quantity=$rows['quantity'];
                                                                 
                                                                 
                                                                    $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM purchase_order_items where items_id='$items_id' AND po_id='$po_id'");
                                                                    WHILE($rows=mysqli_fetch_array($ser)){
                                                                    $quantity=$rows['quantity'];
                                                                    }
                                                                    
                                                                    $in_quantity=0;
                                                                    $ser=mysqli_query($con,"SELECT SUM(quantity) as quantity FROM po_inward where items_id='$items_id' AND site_id='$site_id' AND po_id='$po_id' AND supplier_id='$supplier_id'");
                                                                    WHILE($rows=mysqli_fetch_array($ser)){
                                                                    $in_quantity=$rows['quantity'];
                                                                    }
                                                                    
                                                                    $balance=$quantity-$in_quantity;
                                                                    if($balance>0){
                                                              ?>
                                                                  <tr>
                                                                      <td colspan="5"><?php echo display_item($items_id); ?> - <?php echo display_item_unit($items_id); ?></td>
                                                                  </tr>
                                                                  <tr>
                                                                      <td></td>
                                                                      <td><?php echo $quantity;?></td>
                                                                      <td><?php echo $in_quantity;?></td>
                                                                      <td><?php echo $balance;?></td>
                                                                      <td>
                                                                           <input name="items_id[]" type="hidden" value="<?php echo $items_id;?>">
                                        	                               <input name="quantity[]" style="width: 85px;height: 33px;margin-top: 5px;" type="number">
                                                                      </td>
                                                                  </tr>
                                                              <?php } } ?>
                                                              
                                                          </table>
                                                          
                                                            <input type="hidden" name="latitude" id="latitude">
                                                            <input type="hidden" name="longitude" id="longitude">                         
                                                          <center>
                                                              <input name="add_inward_new" type="hidden">
                                                                <button id="submitBtn"
                                                                    name="add_inward_new"
                                                                    type="submit"
                                                                    class="waves-effect waves-light btn-large bg-primary">
                                                                Save Inward
                                                                </button>
                                     </center>
                                                           
                                                         </form>
                                                    </div>
                                        </div>
                                </div>    
                                
                                
        	              
        	                <?php  }  } ?>
        	                <br><br><br>
        	               
  </div>
</div>



</div><!--.content-area-->

<script>
document.getElementById("purchaseForm").addEventListener("submit", function () {

    let btn = document.getElementById("submitBtn");

    btn.disabled = true;
    btn.innerHTML = "Processing...";

});
</script>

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