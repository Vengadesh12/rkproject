<?php include('header.php');?>

    <body <?php if(isset($_GET['create'])){ ?> onload="showAlert()" <?php } ?> <?php if(isset($_GET['closed'])){ ?> onload="showAlertClosed()" <?php } ?>  class="menu-full header-image html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
         <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
  

<nav class="fix_topscroll logo_on_fixed  topbar navigation">
  <div class="nav-wrapper container">
    <a id="logo-container" href="index.php" class=" brand-logo " >KonguNadu Roadlines</a>    
      
    <a href="home.php" data-target="" class="waves-effect waves-circle navicon back-button htmlmode show-on-large "><i class="mdi mdi-chevron-left" data-page=""></i></a>

    <a href="#" data-target="slide-nav" class="waves-effect waves-circle navicon sidenav-trigger show-on-large"><i class="app-icon-menu61"></i></a>

 <a href="#" data-target="slide-settings" class="right" style="padding: 9px;float: right !important;font-style: italic;text-transform: capitalize;">
     <?php
        $emp_name=$_COOKIE["emp_name"]; 
        $emp_id=$_COOKIE["emp_id"];
        $emp_branch=$_COOKIE["emp_branch"];
        $emp_desig=$_COOKIE["emp_desig"];
     
     ?>
         <hy onClick="window.location.reload()" style="color:white"><?php echo $emp_name;?></hy>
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
      <h5 class="pagetitle" onclick='window.location.reload();'>View Orders</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      
        <form id="tripSearchForm">
            <label for="tripSearch" style="color:white">Search</label>
            <input type="text" style="width:95%" id="tripSearch" oninput="filterTrips()">
        </form>

       <a onclick="M.toast({html: 'Trip Closed Successfully!!', classes: 'rounded red lighten-2 white-text'});" id="toast2" style="display:none" class="btn btn-rounded red lighten-2 white-text">Toast!</a>
       <a onclick="M.toast({html: 'Trip Created Successfully!!', classes: 'rounded red lighten-2 white-text'});" id="toast" style="display:none" class="btn btn-rounded red lighten-2 white-text">Toast!</a>
                                <?php
                                    $querys=mysqli_query($con,"SELECT * FROM orders where company_id='$emp_id' ORDER BY dated DESC LIMIT 50");
                                    WHILE($rows=mysqli_fetch_array($querys)){
                                    $id=$rows['id'];
                                    $dated=$rows['dated'];
                                    $total=$rows['total'];
                                    
                                
								?>
								<div class="tripContainer">
    								    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                          <table width="100%">
                                                              <tr>
                                                                  <td><b style="color: #009688;">Date</b></td>
                                                                  <td><?php echo $trip_no;?>ORD-<?php echo $id;?> -- <?php echo display_date($dated);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #009688;">Total</b></td>
                                                                  <td><?php echo $total;?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td>
                                                                      <a href="process.php?select_date=<?php echo $dated;?>&type=edit" type="submit" style="text-align: center;background-color: crimson;color: white;height: 24px;line-height: 24px"  class="btn btn-primary">Edit</a>
                                                                  </td>
                                                                  <td align="right"> 
                                                                      <a href="process.php?select_date=<?php echo $dated;?>&type=view" type="submit" style="text-align: center;background-color: green;color: white;height: 24px;line-height: 24px"  class="btn btn-primary">View</a>
                                                                  </td>
                                                              </tr>
                                                          </table>
                                                     </div>
                                        </div>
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