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
        	                
        	                $querysf=mysqli_query($con,"SELECT * FROM purchase_order where site_id IN($emp_site) AND md_approval='1' ORDER BY id DESC");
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
        	                <a href="new_inward2.php?po_id=<?php echo $po_id;?>">
        	                <div class="tripContainer">
    							
    								    <div class="row">
    								           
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
                                                                  <td><b style="color: #000000;">Material</b></td>
                                                                  <td> <?php echo nl2br(htmlspecialchars($material)); ?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created By</b></td>
                                                                  <td><?php echo display_employee($req_created_by);?></td>
                                                              </tr>
                                                             
                                                              <tr>
                                                                  <td><b style="color: #000000;">Expected Date of Delivery</b></td>
                                                                  <td>
                                                                      <?php echo display_date($delivery_date);?>
                                                                   </td>
                                                                </tr>
                                                            
                                                            </table>
                                                          <table>
                                                              <tr>
                                                                  <td style="color: crimson;"><i>Item</i></td>
                                                                  <td style="color: crimson;"><i>PoQty</i></td>
                                                                  <td style="color: crimson;"><i>InQty</i></td>
                                                                  <td style="color: crimson;"><i>Bal</i></td>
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
                                                                  </tr>
                                                              <?php } } ?>
                                                              
                                                          </table>
                                                           
                                                    </div>
                                        </div>
                                </div>    
                                </a>
                                
        	              
        	                <?php  }  } ?>
        	                <br><br><br>
        	               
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