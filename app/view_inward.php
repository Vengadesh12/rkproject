<?php include('header.php');?>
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
      <h5 class="pagetitle" onclick='window.location.reload();'>Stock Overview</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      
        <form id="tripSearchForm">
            <label for="tripSearch" style="color:white">Search</label>
            <input type="text" style="width:95%" id="tripSearch" oninput="filterTrips()">
        </form>

                                <?php  $sno="1";
                                $querysdfs=mysqli_query($con,"SELECT * FROM inward where site_id IN($emp_site) ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($querysdfs)){
                                $id=$rows['id'];
                                $inward_id=$rows['id'];
                                $po_id=$rows['po_id'];$site_id=$rows['site_id'];
                                $supplier_id=$rows['supplier_id'];
                                $notes=$rows['notes']; 
                                $dated=$rows['dated']; 
                                $amount=$rows['amount']; 
                                $remarks=$rows['remarks']; 
                                $notes=$rows['notes']; 
                                
                                $created_by=$rows['created_by']; 
                                $created_at=$rows['created_at']; 
                                
                                $timed=$rows['timed']; 
                                $vehicle_no=$rows['vehicle_no']; 
                                $unit_received=$rows['unit_received']; $date_of_receipt=$rows['date_of_receipt'];
                                
                        
                                $querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($querys)){
                                $po_dated=$rows['dated'];
                                $purchase_no=$rows['purchase_no'];
                                $po_no=$rows['po_no'];
                                $p_id=$rows['p_id'];
                                }
                                
                                $ser=mysqli_query($con,"SELECT * from purchase where id='$p_id'");
                                WHILE($rows=mysqli_fetch_array($ser)){
                                $material=$rows['material'];
                                $req_created_by=$rows['created_by'];
                                $req_created_on=$rows['created_at'];
                                }
                                ?>
								<div class="tripContainer">
    								<a  href="po_inward.php?inward_id=<?php echo $id;?>">
    								    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                          <table width="100%">
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Inward Date & Time</b></td>
                                                                  <td><?php echo display_date($dated);?> - <?php echo $timed;?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">PO Order No</b></td>
                                                                  <td><?php echo $po_no;?> </td>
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
                                                                  <td><b style="color: #000000;">Received By</b></td>
                                                                  <td><?php echo display_employee($created_by);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Received On</b></td>
                                                                  <td><?php echo display_datetime($created_at);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Site</b></td>
                                                                  <td><?php echo display_site($site_id);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Supplier</b></td>
                                                                  <td><?php echo display_supplier($supplier_id);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Supplier Contact</b></td>
                                                                  <td><?php echo display_supplier_mobile_no($supplier_id);?></td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Invoice No</b></td>
                                                                  <td><?php echo $remarks;?> </td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Invoice Value</b></td>
                                                                  <td><?php echo $amount;?> </td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Expected Date of Delivery</b></td>
                                                                  <td><?php echo display_date($date_of_receipt);?></td>
                                                                </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Notes</b></td>
                                                                  <td><?php echo $notes;?> </td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Vehicle No</b></td>
                                                                  <td><?php echo $vehicle_no;?> </td>
                                                              </tr>
                                                              
                                                            </table>
                                                            
                                                            <table width="100%">
                                                              <tr>
                                                                  <th align="left" style="width:5px;background-color: #00bcaa;">Sno</td>
                                                                  <th align="left" style="width:60px;background-color: #00bcaa;">Product</td>
                                                                  <th style="width:5px;background-color: #00bcaa;">Unit</td>
                                                                  <th style="width:5px;background-color: #00bcaa;">Qty</td>
                                                              </tr>
                                                              <?php  $sno="1"; 
                                                               $querys=mysqli_query($con,"SELECT * FROM po_inward where inward_id='$inward_id' ORDER BY id DESC");
                                                            WHILE($rows=mysqli_fetch_array($querys)){
                                                            $id=$rows['id'];$i_id=$rows['id'];
                                                            $items_id=$rows['items_id'];
                                                            $quantity=$rows['quantity'];
                                                                ?>
                                                                    <tr>
                                                                      <td><?php echo $sno;$sno=$sno+1;?></td>
                                                                      <td><?php echo display_item($items_id);?></td>
                                                                      <td><?php echo display_item_unit($items_id);?></td>
                                                                      <td align="center"><?php echo $quantity;?></td>
                                                                      
                                                                    </tr>
                                                                <?php } ?>
                                                              
                                                            </table>
                                                            
                                                          <table>
                                                              <tr>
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