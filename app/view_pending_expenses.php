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

<style>
    .approval-card {
        width: 260px;
        background: #ffffff;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
        font-family: Arial, sans-serif;
    }

    .approval-title {
        font-size: 18px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 15px;
        display: block;
    }

    .approval-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border-radius: 10px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid #d1d5db;
        background: #f9fafb;
    }

    .approval-option:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
    }

    /* Hide Default Radio */
    .approval-option input[type="radio"] {
        display: none;
    }

    /* Custom Single Dot */
    .custom-radio {
        width: 18px;
        height: 18px;
        border: 2px solid #9ca3af;
        border-radius: 50%;
        position: relative;
        flex-shrink: 0;
    }

    .approval-option input[type="radio"]:checked + .custom-radio::after {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
    }

    .pending-option input[type="radio"]:checked + .custom-radio::after {
        background: #f59e0b;
    }

    .approve-option input[type="radio"]:checked + .custom-radio::after {
        background: #10b981;
    }

    .reject-option input[type="radio"]:checked + .custom-radio::after {
        background: #ef4444;
    }

    .approval-option span.text {
        font-size: 15px;
        font-weight: 500;
        color: #111827;
    }
</style>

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
    <a id="logo-container" href="index.php" class=" brand-logo " >Neophron</a>    
      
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
      <h5 class="pagetitle" onclick='window.location.reload();'>View Expenses</v></h5>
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
							   
							    $ferty="SELECT * FROM site_expenses where site_id IN($emp_site) AND (approval_status=0 OR accounts_approval_status=0) ORDER BY id DESC";
							    $querys=mysqli_query($con,$ferty);
								WHILE($rows=mysqli_fetch_array($querys)){
                                $id=$rows['id'];$p_id=$rows['id'];
                                $dated=$rows['dated']; 
                                $site_id=$rows['site_id'];
                                $expenses_id=$rows['expenses_id']; 
                                $amount=$rows['amount']; $amountn=$rows['amountn']; 
                                $remarks=$rows['remarks']; 
                                $gst_bill=$rows['gst_bill']; 
                                $photo=$rows['photo'];
                                $created_by=$rows['created_by']; 
                                $created_on=$rows['created_on']; 
                                $apporved_by=$rows['apporved_by'];
                                $approved_on=$rows['approved_on'];
                                $approval_status=$rows['approval_status'];
                                $approval_notes=$rows['approval_notes'];
                                
                                $accounts_apporved_by=$rows['accounts_apporved_by'];
                                $accounts_approved_on=$rows['accounts_approved_on'];
                                $accounts_approval_status=$rows['accounts_approval_status'];
                                $accounts_approval_notes=$rows['accounts_approval_notes'];
                                
                                $quesdry=mysqli_query($con,"SELECT * FROM expenses_master where id='$expenses_id'");
                               	WHILE($rows=mysqli_fetch_array($quesdry)){
								    $expenses_category=$rows['expenses_category'];
                               	}
                                
								?>
								<div class="tripContainer">
    								    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                          <table width="100%">
                                                              <tr>
                                                                  <td><b style="color: #000000;">Date</b></td>
                                                                  <td><?php echo display_date($dated);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Site</b></td>
                                                                  <td><?php echo display_site($site_id);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created On</b></td>
                                                                  <td><?php echo display_datetime($created_on);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Expenses</b></td>
                                                                  <td><?php echo $remarks;?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Amount</b></td>
                                                                  <td><?php echo $amountn;?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Approved Amount</b></td>
                                                                  <td><?php echo $amount;?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">GST Bill</b></td>
                                                                  <td><?php if($gst_bill=="1"){ echo "Yes"; } if($gst_bill=="0"){ echo "No"; }?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created By</b></td>
                                                                  <td><?php echo display_employee($created_by);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">PM Approval</b></td>
                                                                  <td>
                                                                     <?php if($emp_desig=="15"){ ?>
                                                                        <?php if($approval_status!=1){ ?>  <a class="modal-trigger" href="#pm_approval<?php echo $id;?>"><img src='../assets/images/red.png' style='height:17px;width:17px;'></a><?php }else{ ?> <a class="modal-trigger" href="#pm_approval<?php echo $id;?>"><img src='../assets/images/green.png' style='height:17px;width:17px;'></a> <?php } ?> 
                                                                        &nbsp;&nbsp;&nbsp;&nbsp; By - <?php echo display_employee($apporved_by);?>
                                                                     <?php }else{ ?>
                                                                         <?php if($approval_status!=1){ ?> <img src='../assets/images/red.png' style='height:17px;width:17px;'><?php }else{ ?> <img src='../assets/images/green.png' style='height:17px;width:17px;'><?php } ?> 
                                                                        &nbsp;&nbsp;&nbsp;&nbsp; By - <?php echo display_employee($apporved_by);?>
                                                                     <?php } ?>
                                                                  </td>
                                                              </tr>
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Accounts Approval</b></td>
                                                                  <td>
                                                                      
                                                                       <?php if($accounts_approval_status!=1){ ?> 
                                                                        <img src='../assets/images/red.png' style='height:17px;width:17px;'>
                                                                       <?php }else{ ?> 
                                                                       <img src='../assets/images/green.png' style='height:17px;width:17px;'>
                                                                       &nbsp;&nbsp;&nbsp;&nbsp; By - <?php echo display_employee($accounts_apporved_by);?>
                                                                       <?php } ?> 
                                                                        
                                                                   
                                                                  </td>
                                                              </tr>
                                                             
                                                              <tr>
                                                                  <td><b style="color: #000000;">Accounts Notes</b></td>
                                                                  <td>
                                                                      
                                                                       <?php echo $accounts_approval_notes;?>
                                                                   
                                                                  </td>
                                                              </tr>
                                                              
                                                                <div id="pm_approval<?php echo $id;?>" class="modal">
    
                                                                    <form action="process.php" method="POST" enctype="multipart/form-data">
                                                                        
                                                                        <div class="modal-content">
                                                                            <h4 class="bot-20 sec-tit">PM Approval</h4>
                                                                
                                                                            <input type="hidden" name="id" value="<?php echo $p_id;?>">
                                                                            
                                                                   
                                                                            
                                                                            <div class="col s12">
                                                                                <div class="setting-box center">
                                                                                    <label style="color:black">Remarks</label>
                                                                                    <input type="text" class="form-control"
                                                                                        value="<?php echo $remarks;?>" required name="remarks">
                                                                                </div>
                                                                            </div>
                                                                
                                                                            <div class="col s12">
                                                                                <div class="setting-box center">
                                                                                    <label style="color:black">Amount</label>
                                                                                    <input type="number" step="0.01" class="form-control"
                                                                                        value="<?php echo $amountn;?>" readonly name="amountn">
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col s12">
                                                                                <div class="setting-box center">
                                                                                    <label style="color:black">Approved Amount</label>
                                                                                    <input type="number" step="0.01" class="form-control"
                                                                                        value="<?php echo $amount;?>" name="amount">
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col s12">
                                                                                <div class="setting-box center">
                                                                                    <label style="color:black">Approval notes</label>
                                                                                    <input type="text" class="form-control" value="<?php echo $approval_notes;?>"   name="approval_notes">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col s12">
                                                                                       <label class="approval-option pending-option">
                                                                                            <input type="radio" 
                                                                                                   name="approval_status" 
                                                                                                   value="0"
                                                                                                   <?php if($approval_status=="0") echo "checked"; ?> 
                                                                                                   required>
                                                                                            <!--<span class="custom-radio"></span>-->
                                                                                            <span class="text">Pending</span>
                                                                                        </label>
                                                                            </div>
                                                                             <div class="col s12">
                                                                                           <label class="approval-option approve-option">
                                                                                                <input type="radio" 
                                                                                                       name="approval_status" 
                                                                                                       value="1"
                                                                                                       <?php if($approval_status=="1") echo "checked"; ?>>
                                                                                                <!--<span class="custom-radio"></span>-->
                                                                                                <span class="text">Approve</span>
                                                                                            </label>
                                                                            </div> 
                                                                             <div class="col s12">
                                                                                       <label class="approval-option reject-option">
                                                                                            <input type="radio" 
                                                                                                   name="approval_status" 
                                                                                                   value="2"
                                                                                                   <?php if($approval_status=="2") echo "checked"; ?>>
                                                                                            <!--<span class="custom-radio"></span>-->
                                                                                            <span class="text">Reject</span>
                                                                                        </label>
                                                                                    
                                                                            </div> 
                                                                        </div>
                                                                
                                                                        <div class="modal-footer">
                                                                            <a href="#!" class="modal-close waves-effect waves-red btn-flat"
                                                                               style="background-color:#FF5722;color:white;">Cancel</a>
                                                                
                                                                            <button type="submit" name="approve_site_expenses"
                                                                                class="waves-effect waves-light btn-large"
                                                                                style="background-color:#009688;color:white;">
                                                                                Save
                                                                            </button>
                                                                        </div>
                                                                
                                                                    </form>
                                                                </div>
                                                             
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