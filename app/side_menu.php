<?php include('connection.php');?>
<ul id="slide-nav" class="sidenav sidemenu">
  <li class="user-wrap">
    <div class="user-view row">
     <?php
        $emp_name=$_COOKIE["emp_name"]; 
        $emp_id=$_COOKIE["emp_id"];
        $emp_branch=$_COOKIE["emp_branch"];
        $emp_desig=$_COOKIE["emp_desig"];
        
     ?>
         <h1 style="color:white">Neophron Tech</h1>
         <b style="color:white"><?php echo $emp_name;?></b><br>
    </div>
      
  </li>


  <li class="menulinks">
    <ul class="collapsible">
      <!-- Menu Data Start-->
                        
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="home.php">
                            <i class="mdi mdi-home"></i>
                            <span class="title">Home</span></a>
                            </div>
                        </li>
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="new_purchase.php">
                            <i class="mdi mdi-information-variant"></i>
                            <span class="title">Create Request</span></a>
                            </div>
                        </li>
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="purchase.php">
                            <i class="mdi mdi-library"></i>
                            <span class="title">Track Request</span></a>
                            </div>
                        </li>
                        
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="new_inward_overview.php">
                            <i class="mdi mdi-information-variant"></i>
                            <span class="title">Update Delivery</span></a>
                            </div>
                        </li>
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="view_inward.php">
                            <i class="mdi mdi-library"></i>
                            <span class="title">Stock Overview</span></a>
                            </div>
                        </li>
                        
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="site_expenses.php">
                            <i class="mdi mdi-library"></i>
                            <span class="title">Site Expenses</span></a>
                            </div>
                        </li>
                        
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="view_expenses.php">
                            <i class="mdi mdi-library"></i>
                            <span class="title">View Expenses</span></a>
                            </div>
                        </li>
                        
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="daybook.php">
                            <i class="mdi mdi-library"></i>
                            <span class="title">Daybook</span></a>
                            </div>
                        </li>
                        <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="change_password.php">
                            <i class="mdi mdi-library"></i>
                            <span class="title">Change Password</span></a>
                            </div>
                        </li>
                        
                         <li class="lvl1">
                            <div class=" waves-effect index" >
                            <a href="process.php?logout=1">
                            <i class="mdi mdi-library"></i>
                            <span class="title">Logout</span></a>
                            </div>
                        </li>
                        
                       
                       
                       <center>
                           
                        </center>
                     <!-- Menu Data End-->


</ul>
</li>


<li class="copy-spacer"></li>
<li class="copy-wrap">

  </ul>
  <!-- END navigation -->