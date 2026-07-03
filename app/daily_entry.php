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
      <h5 class="pagetitle">Add Daily Entry</h5>
        </div>
  </div>


<div class="container over " style="padding: 0px;"> 
  <div class="section pb0">
<form action="process.php" method="post" enctype="multipart/form-data">
    

    <div class="row mb0">
<!--   Icon Section   -->
<div class="row">
   
    <div class="col s12 ">
    <div class="setting-box  center ">
          <lable>Date*</lable>
              <input type="date" class="form-control" name="dated" value="<?php echo $today;?>" required >
    </div>
    </div>
    
    <div class="col s12 ">
    <div class="setting-box  center ">
             <button name="add_transactions" type="submit" class="waves-effect waves-light btn-large bg-primary">View Items</button>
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