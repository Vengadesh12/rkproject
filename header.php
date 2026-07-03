<?php
include('connection.php');
$today=date("Y-m-d");
$login_id=$_COOKIE["login_id"];
$emp_id=$_COOKIE["emp_id"];
$emp_name=$_COOKIE["emp_name"];
$emp_desig=$_COOKIE["emp_desig"];
$emp_department=$_COOKIE["emp_department"];
$emp_network=$_COOKIE["emp_network"];
$emp_network_code=$_COOKIE["emp_network_code"];
$fileName =basename($_SERVER['SCRIPT_NAME']);

if(!isset($_COOKIE['emp_id']))
{
echo "<script type='text/javascript'>\n"; 
echo 'window.location.href = "index.php";';
echo "</script>"; 
}


?>

 <section id="header">
                <header class="clearfix">

                    <!-- Branding -->
                    <div class="branding">
                        <a class="brand" href="dashboard.php">
                            <span><strong>Neophron</strong>Tech</span>
                        </a>
                        <a role="button" tabindex="0" class="offcanvas-toggle visible-xs-inline"><i class="fa fa-bars"></i></a>
                    </div>
                    <!-- Branding end -->



                    <!-- Left-side navigation -->
                    <ul class="nav-left pull-left list-unstyled list-inline">
                        <li class="sidebar-collapse divided-right">
                            <a role="button" tabindex="0" class="collapse-sidebar">
                                <i class="fa fa-outdent"></i>
                            </a>
                        </li>
                        </ul>
                    <!-- Left-side navigation end -->




               




                    <!-- Right-side navigation -->
                    <ul class="nav-right pull-right list-inline">
                       
                        <li class="dropdown notifications">

                            <a href class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-bell"></i>
                            </a>

                            <div class="dropdown-menu pull-right with-arrow panel panel-default animated littleFadeInLeft">

                              

                                <ul class="list-group">

                                

                                    
                                </ul>

                                <div class="panel-footer">
                                    <a href="vehicle_request.php" tabindex="0">Show all Vehicle Request <i class="fa fa-angle-right pull-right"></i></a>
                                </div>

                            </div>

                        </li>

                        <li class="dropdown nav-profile">

                            <a href class="dropdown-toggle" data-toggle="dropdown">
                                <img src="assets/images/profile-photo.jpg" alt="" class="img-circle size-30x30">
                                <span><?php  echo $emp_name;?><i class="fa fa-angle-down"></i></span>
                            </a>

                            <ul class="dropdown-menu animated littleFadeInRight" role="menu">

                                
                                
                               
                                <li class="divider"></li>
                                <li>
                                        <a href="#changepassword" role="button"  data-toggle="modal"><i class="fa fa-calendar"></i> Change Password</a>
                                        </li>
                                <li>
                                    <a role="button" href="index.html" tabindex="0">
                                        <i class="fa fa-sign-out"></i>Logout
                                    </a>
                                </li>

                            </ul>

                        </li>

                       <!-- <li class="toggle-right-sidebar">
                            <a role="button" tabindex="0">
                                <i class="fa fa-comments"></i>
                            </a>
                        </li>-->
                    </ul>
                   <!--  Right-side navigation end -->

                    <div class="modal fade" id="changepassword" tabindex="-1" role="dialog" aria-labelledby="modalConfirmLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">Close</button>
                            <h3 class="modal-title" id="modalConfirmLabel"><strong></strong>Change Password</h3>
                          </div>
                          <div class="modal-body">
                            <form role="form" action="process.php" method="POST">
                               <input type="hidden" class="form-control" name="emp_id" value="<?php echo $emp_id;?>" >
                              <div class="form-group">
                                <label for="exampleInput">Enter Current Password</label>
                                <input type="password" class="form-control" name="current_password" >
                              </div>
                            <div class="form-group">
                                <label for="exampleInput">New Password</label>
                                <input type="password" class="form-control" name="new_password" required>
                              </div>

                           
                          </div>
                          <div class="modal-footer">
                              <button type="submit" name="update_password" class="btn btn-green">Update</button>
                          </div>
						   </form>
                        </div><!-- /.modal-content -->
                      </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->  

                </header>

            </section>