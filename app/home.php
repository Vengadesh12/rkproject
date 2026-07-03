<?php include('header.php');?>
<script>
    function mainalert()
    {
        alert
           const toastElement = document.getElementById('mainalert');
            if (toastElement) {
                toastElement.click();
            }
    }
</script>

<style>
    .dashboard-card{
    display: block;
    text-decoration: none;
    color: #fff;
    border-radius: 10px;
    padding: 5px 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .15);
    margin-bottom: 8px;
    }

.blue-card{
    background:#2196F3;
}

.orange-card{
    background:#FF9800;
}
.card-top{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    margin-bottom:6px;
}

.card-top i{
    font-size:20px;
}

.card-count{
    font-size:20px;
    font-weight:700;
    line-height:1;
}

.card-title{
    text-align:center;
    font-size:10px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.4px;
}
</style>

    <body <?php if(isset($_GET['m_id'])){ ?> onload="mainalert()" <?php } ?> class="menu-full header-image html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
         <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
  

<nav class="fix_topscroll logo_on_fixed  topbar navigation">
  <div class="nav-wrapper container">
    <a id="logo-container" href="index.html" class=" brand-logo " >Neophron</a>    
      
    <a href="#" data-target="" class="waves-effect waves-circle navicon back-button htmlmode show-on-large "><i class="mdi mdi-chevron-left" data-page=""></i></a>

    <a href="#" data-target="slide-nav" class="waves-effect waves-circle navicon sidenav-trigger show-on-large"><i class="app-icon-menu61"></i></a>

 <a href="#" data-target="slide-settings" class="right" style="padding: 9px;float: right !important;font-style: italic;text-transform: capitalize;">
     <?php
        $emp_name=$_COOKIE["emp_name"]; 
        $emp_id=$_COOKIE["emp_id"];
        $emp_branch=$_COOKIE["emp_branch"];
        $emp_desig=$_COOKIE["emp_desig"];
        

     ?>
         <hy onClick="window.location.reload()" onClick="window.location.reload()" style="color:white"><?php echo $emp_name;?>
         <br></hy>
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
      <h5 class="pagetitle">Home</h5>
      
        </div>
  </div>
  


<div class="container over" style="height:900px !important">
  <div class="section pb0">

    <div class="row mb0">
        
        <?php
        $emp_name=$_COOKIE["emp_name"]; 
        $emp_id=$_COOKIE["emp_id"];
        $emp_branch=$_COOKIE["emp_branch"];
        $emp_desig=$_COOKIE["emp_desig"];
        
     ?>
        <center>
             <b style="color:white">Welcome <?php echo $emp_name;?></b><br>
        </center>
            
    
<!--   Icon Section   -->

    
    <?php
    
    $ferty="SELECT * FROM purchase where site IN($emp_site) AND id NOT IN(SELECT p_id from purchase_order) ORDER BY id DESC";
	$querys=mysqli_query($con,$ferty);
	$no_of_purchase=mysqli_num_rows($querys);
	
	$ferty="SELECT COUNT(*) AS total
        FROM (
            SELECT
                po.id,
                COALESCE(SUM(poi.quantity),0) AS po_qty,
                COALESCE((
                    SELECT SUM(pi.quantity)
                    FROM po_inward pi
                    WHERE pi.po_id = po.id
                      AND pi.site_id = po.site_id
                      AND pi.supplier_id = po.supplier_id
                ),0) AS inward_qty
            FROM purchase_order po
            LEFT JOIN purchase_order_items poi
                ON poi.po_id = po.id
            WHERE po.site_id IN($emp_site)
              AND po.md_approval='1'
            GROUP BY po.id
            HAVING po_qty > inward_qty
        ) t;";
	$querys=mysqli_query($con,$ferty);
	$no_of_inward=mysqli_num_rows($querys);
	
	$query = mysqli_query($con,"
    SELECT SUM(amount) AS closing_balance
    FROM site_ledger
        WHERE site_id='$emp_site'
    ");
    
    $row = mysqli_fetch_assoc($query);
    $overall_closing = $row['closing_balance'];
    
    
                                $ferty="SELECT SUM(amount) AS closing_balance FROM site_expenses where site_id IN($emp_site) AND (approval_status=0 OR accounts_approval_status=0) ORDER BY id DESC";
							    $no_of_pending_expenses=mysqli_num_rows($querys);
	                        
	
    ?>

<div class="row">

    <div class="col s6">
        <a href="purchase.php" class="dashboard-card blue-card" style="background: #ffc107;">

            <div class="card-top">
                <i class="mdi mdi-file-document"></i>
                <span class="card-count"><?php echo $no_of_purchase; ?></span>
            </div>

            <div class="card-title">Requests</div>

        </a>
    </div>

    <div class="col s6">
        <a href="new_inward_overview.php" class="dashboard-card orange-card" style="background: #ffc107;">

            <div class="card-top">
                <i class="mdi mdi-truck"></i>
                <span class="card-count"><?php echo $no_of_inward; ?></span>
            </div>

            <div class="card-title">Pending Delivery</div>

        </a>
    </div>
    
     <div class="col s6">
        <a href="daybook.php" class="dashboard-card orange-card" style="background: #ffc107;">

            <div class="card-top">
              <i class="mdi mdi-wallet"></i>
                <span class="card-count"><?php echo $overall_closing; ?></span>
            </div>

            <div class="card-title">Closing Balance</div>

        </a>
    </div>
    
    <div class="col s6">
        <a href="view_pending_expenses.php" class="dashboard-card orange-card" style="background: #ffc107;">

            <div class="card-top">
               <i class="mdi mdi-cash-multiple"></i>
                <span class="card-count"><?php echo $no_of_pending_expenses; ?></span>
            </div>

            <div class="card-title">Pending Approval</div>

        </a>
    </div>

</div>

<div class="row">

    <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="new_purchase.php">
                  <i class="mdi mdi-google-maps"></i>
                <h6>Create Request</h6>
              </a>
    </div>
    </div>
 
    
    <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="purchase.php">
                  <i class="mdi mdi-information-variant"></i>
                <h6>Track Request</h6>
              </a>
    </div>
    </div>
    
     
    <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="new_inward_overview.php">
                  <i class="mdi mdi-cash-multiple"></i>
                <h6>Update Delivery</h6>
              </a>
    </div>
    </div>
    
    <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="view_inward.php">
                  <i class="mdi mdi-information-variant"></i>
                <h6>Stock Overview</h6>
              </a>
    </div>
    </div>
    
     <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="site_expenses.php">
                  <i class="mdi mdi-cash-multiple"></i>
                <h6>Site Expenses</h6>
              </a>
    </div>
    </div>
    
    <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="view_expenses.php">
                  <i class="mdi mdi-cash-100"></i>
                <h6>View Expenses</h6>
              </a>
    </div>
    </div>
    
    <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="daybook.php">
                  <i class="mdi mdi-cash"></i>
                <h6>Daybook</h6>
              </a>
    </div>
    </div>
  
   
     <div class="col s6 ">
    <div class="setting-box  center ">
                <a href="process.php?logout=1">
                  <i class="mdi mdi-logout"></i>
                <h6>Logout</h6>
              </a>
    </div>
    </div>
    
</div>


    </div>
    </div>
    




  </div>
</div>



</div><!--.content-area-->


<?php include('footer_menu.php');?>


<?php include('footer.php');?>