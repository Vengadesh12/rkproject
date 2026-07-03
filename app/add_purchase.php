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
    function show_product(str) {
  if (str=="") {
    document.getElementById("txtHint2").innerHTML="";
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
      document.getElementById("txtHint2").innerHTML=xmlhttp.responseText;
    }
  }
  xmlhttp.open("GET","show_product.php?q="+str,true);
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
      <h5 class="pagetitle" onclick='window.location.reload();'>View Purchase Request</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      

                                <?php
                                $emp_network=$_COOKIE["emp_network"];
                                $emp_desig=$_COOKIE["emp_desig"];
                                $p_id=$_GET["p_id"];
								$querys=mysqli_query($con,"SELECT * FROM purchase where id='$p_id' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($querys)){
                                $id=$rows['id'];
                                $dated=$rows['dated']; 
                                $site=$rows['site'];
                                $purchase_no=$rows['purchase_no']; $required_date=$rows['required_date']; 
                                $notes=$rows['notes'];  $product_type=$rows['product_type'];
                                $status=$rows['status']; $status=$rows['status']; 
                                $pm_approval=$rows['pm_approval']; 
                                $purchase_approval=$rows['purchase_approval'];
                                $tender_approval=$rows['tender_approval']; 
                                $md_approval=$rows['md_approval']; 
                                $material=$rows['material']; 
                                $created_by=$rows['created_by']; 
                                $created_at=$rows['created_at'];
                                $priority=$rows['priority'];
                                
                                $pm_approval_notes=$rows['pm_approval_notes'];
                                $tender_approval_notes=$rows['tender_approval_notes'];
                                $purchase_approval_notes=$rows['purchase_approval_notes'];
                                $md_approval_notes=$rows['md_approval_notes'];
                                
                                $pm_approved_by=$rows['pm_approved_by'];
                                $tender_approved_by=$rows['tender_approved_by'];
                                $md_approved_by=$rows['md_approved_by'];
                                
								}
								?>
								<div class="tripContainer">
    							
    								    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                          <table width="100%">
                                                              
                                                              <!--<tr>-->
                                                              <!--    <td><b style="color: #000000;">Date</b></td>-->
                                                              <!--    <td><?php echo display_date($dated);?> </td>-->
                                                              <!--</tr>-->
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created On</b></td>
                                                                  <td><?php echo display_datetime($created_at);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Created By</b></td>
                                                                  <td><?php echo display_employee($created_by);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Request No</b></td>
                                                                  <td><?php echo $purchase_no;?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Site</b></td>
                                                                  <td><?php echo display_site($site);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Required Date</b></td>
                                                                  <td><?php echo display_date($required_date);?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Material</b></td>
                                                                  <td> <?php echo nl2br(htmlspecialchars($material)); ?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">Priority</b></td>
                                                                  <td><b class="blink" style="color:<?php echo display_priority_color($priority);?>"><?php echo display_priority($priority);?></b></td>
                                                              </tr>
                                                              <!--<tr>-->
                                                              <!--    <td><b style="color: #000000;">Type</b></td>-->
                                                              <!--    <td><?php echo display_product_type($product_type);?> </td>-->
                                                              <!--</tr>-->
                                                              <tr>
                                                                  
                                                                  <td><b style="color: #000000;">PM Approval</b></td>
                                                                  <td>
                                                                     <?php if($emp_desig=="15" || $emp_desig=="19"){ ?>
                                                                        <?php if($pm_approval==0){ ?>  <a class="modal-trigger" href="#pm_approval"><img src='../assets/images/red.png' style='height:17px;width:17px;'></a><?php }else{ ?> <a class="modal-trigger" href="#pm_approval"><img src='../assets/images/green.png' style='height:17px;width:17px;'></a> <?php } ?> 
                                                                        &nbsp;&nbsp;&nbsp;&nbsp; <?php echo $pm_approval_notes;?> -- <?php echo display_employee($pm_approved_by);?>
                                                                     <?php }else{ ?>
                                                                         <?php if($pm_approval==0){ ?> <img src='../assets/images/red.png' style='height:17px;width:17px;'><?php }else{ ?> <img src='../assets/images/green.png' style='height:17px;width:17px;'><?php } ?> 
                                                                        &nbsp;&nbsp;&nbsp;&nbsp; <?php echo $pm_approval_notes;?> -- <?php echo display_employee($pm_approved_by);?>
                                                                     <?php } ?>
                                                                     
                                                                  </td>
                                                              </tr>
                                                            
                                                              
                                                              <!--<tr>-->
                                                              <!--    <td><b style="color: #000000;">MD Approval</b></td>-->
                                                              <!--    <td>-->
                                                              <!--    <?php if($md_approval==0){ ?>  <a class="modal-trigger" href="#md_approval"><img src='../assets/images/red.png' style='height:17px;width:17px;'></a><?php }else{ ?> <a class="modal-trigger" href="#md_approval"><img src='../assets/images/green.png' style='height:17px;width:17px;'></a>  <?php } ?> -->
                                                                  
                                                              <!--    &nbsp;&nbsp;&nbsp;&nbsp; <?php echo $md_approval_notes;?> -- <?php echo display_employee($md_approved_by);?>-->
                                                              <!--    </td>-->
                                                              <!--</tr>-->
                                                              
                                                              
                                                              
                                                          </table>
                                                    </div>
                                        </div>
                                    
                                </div>   
                                
                                
                                <div id="md_approval" style="" class="modal">
                                  <div class="modal-content ">
                                        <h4 class="bot-20 sec-tit">MD Approval</h4>
                                        <form action="process.php" enctype="multipart/form-data" method="post">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Approval*</lable>
                                                    <select required name="md_approval">
                                                        <?php if($md_approval==0){ ?>
                                                            <option value="0">Not Approved</option>
                                                            <option value="1">Approved</option>
                                                        <?php }else{ ?>
                                                            <option value="1">Approved</option>
                                                            <option value="0">Not Approved</option>
                                                        <?php } ?>
                                                    </select>
                                            </div>
                                            </div>
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">MD Approval Notes*</lable>
                                                 <input type="text" class="form-control" value="<?php echo $md_approval_notes;?>" name="md_approval_notes" >
                                            </div>
                                            </div>
                                            
                                         
                                    </div>
                                        <div class="modal-footer ">
                                        <a href="#!" style="background-color: #FF5722;color: white;"  class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                        <button name="add_purchase_md_approval" type="submit" style="background-color: #009688;color: white;" class="waves-effect waves-light btn-large bg-primary">Save</button>
                                        </div>
                                        </form>
                                </div>
                                
                                <div id="admin_approval" style="" class="modal">
                                  <div class="modal-content ">
                                        <h4 class="bot-20 sec-tit">Admin Approval</h4>
                                        <form action="process.php" enctype="multipart/form-data" method="post">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Approval*</lable>
                                                    <select required name="tender_approval">
                                                        <?php if($tender_approval==0){ ?>
                                                            <option value="0">Not Approved</option>
                                                            <option value="1">Approved</option>
                                                        <?php }else{ ?>
                                                            <option value="1">Approved</option>
                                                            <option value="0">Not Approved</option>
                                                        <?php } ?>
                                                    </select>
                                            </div>
                                            </div>
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Admin Approval Notes*</lable>
                                                 <input type="text" class="form-control" value="<?php echo $tender_approval_notes;?>" name="tender_approval_notes" >
                                            </div>
                                            </div>
                                            
                                         
                                    </div>
                                        <div class="modal-footer ">
                                        <a href="#!" style="background-color: #FF5722;color: white;"  class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                        <button name="add_purchase_tender_approval" type="submit" style="background-color: #009688;color: white;" class="waves-effect waves-light btn-large bg-primary">Save</button>
                                        </div>
                                        </form>
                                </div>
                                
                                 <div id="pm_approval" style="" class="modal">
                                  <div class="modal-content ">
                                        <h4 class="bot-20 sec-tit">PM Approval</h4>
                                        <form action="process.php" enctype="multipart/form-data" method="post">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            
                                            
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Material*</lable>
                                                 <textarea class="form-control" style="height: 100px;" name="material" rows="6"><?php echo $material;?></textarea>
                                            </div>
                                            </div>
                                            
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Approval*</lable>
                                                    <select required name="pm_approval">
                                                        <?php if($pm_approval==0){ ?>
                                                            <option value="0">Not Approved</option>
                                                            <option value="1">Approved</option>
                                                        <?php }else{ ?>
                                                            <option value="1">Approved</option>
                                                            <option value="0">Not Approved</option>
                                                        <?php } ?>
                                                    </select>
                                            </div>
                                            </div>
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">PM Approval Notes*</lable>
                                                 <input type="text" class="form-control" value="<?php echo $pm_approval_notes;?>" name="pm_approval_notes" >
                                            </div>
                                            </div>
                                            
                                         
                                    </div>
                                        <div class="modal-footer ">
                                        <a href="#!" style="background-color: #FF5722;color: white;"  class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                        <button name="add_purchase_pm_approval" type="submit" style="background-color: #009688;color: white;" class="waves-effect waves-light btn-large bg-primary">Save</button>
                                        </div>
                                        </form>
                                </div>
                                
                                <!--<a style="background-color: white !important;color: black;" class="waves-effect waves-light btn-small btn-rounded blue lighten-1 modal-trigger" href="#add_items">Add Items</a> -->
                                <div id="add_items" style="" class="modal">
                                  <div class="modal-content ">
                                        <h4 class="bot-20 sec-tit">Add Items</h4>
                                        <form action="process.php" enctype="multipart/form-data" method="post">
                                            <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Item*</lable>
                                                    <select required onchange="show_product(this.value)" id="product" name="items_id">
                                                        <option value="">Choose</option>
                                                        <?php 
                        								$query=mysqli_query($con,"SELECT * FROM item ORDER BY id ASC");
                        								WHILE($rows=mysqli_fetch_array($query)){
                        								$did=$rows['id'];
                        								$category=$rows['category'];
                                                        $item_name=$rows['item_name'];	
                        								?>	
                        								<option value="<?php echo $did;?>"><?php echo display_item_category($category);?> - <?php echo $item_name;?></option>
                                              
                        								<?php } ?>
                                                    </select>
                                            </div>
                                            </div>
                                            
                                            <div id="txtHint2"></div>
                                            
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Specification*</lable>
                                                 <input type="text" class="form-control" name="specification" >
                                            </div>
                                            </div>
                                            
                                            <div class="col s12">
                                            <div class="setting-box  center ">
                                                 <lable style="color:black">Quantity*</lable>
                                                 <input type="number" step="0.01" class="form-control"   name="quantity" >
                                            </div>
                                            </div>
                                     
                                         
                                    </div>
                                        <div class="modal-footer ">
                                        <a href="#!" style="background-color: #FF5722;color: white;"  class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                        <button name="add_purchase_items" type="submit" style="background-color: #009688;color: white;" class="waves-effect waves-light btn-large bg-primary">Save</button>
                                        </div>
                                        </form>
                                </div>
                                
                                    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                            <table width="100%">
                                                              <tr>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">Sno</td>
                                                                  <th style="width:60px;color: black;background-color: #ffc107;">Product</td>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">Unit</td>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">Qty</td>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">AQty</td>
                                                                  <!--<th align="right" style="width:5px;color: black;background-color: #ffc107;">Opt</th>-->
                                                              </tr>
                                                              <?php  $sno="1"; 
                                                                $querys=mysqli_query($con,"SELECT * FROM purchase_items where p_id='$p_id' ORDER BY id ASC");
                                                                WHILE($rows=mysqli_fetch_array($querys)){
                                                                $id=$rows['id'];
                                                                $i_id=$rows['id'];
                                                                $p_id=$rows['p_id']; 
                                                                $schedule_id=$rows['schedule_id']; 
                                                                $items_id=$rows['items_id']; 
                                                                $quantity=$rows['quantity']; 
                                                                $a_quantity=$rows['a_quantity']; 
                                                                $description=$rows['description']; 
                                                                $specification=$rows['specification'];
                                                                $actualreq_quantity="";
                                                                ?>
                                                                    <tr>
                                                                      <td><?php echo $sno;$sno=$sno+1;?></td>
                                                                      <td><?php echo display_item($items_id);?></td>
                                                                      <td><?php echo display_item_unit($items_id);?></td>
                                                                      <td align="center"><?php echo $quantity;?></td>
                                                                      <td align="center"><?php echo $a_quantity;?> </td>
                  <!--                                                    <td align="right">-->
                  <!--                                                        <form action="process.php" method="post">-->
                  <!--                          						        <input type="hidden" name="p_id" value="<?php echo $p_id;?>">-->
                  <!--                          						        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">-->
                  <!--                          						        <button class="waves-effect waves-light btn-small btn-rounded red lighten-1" onclick="return confirm('Are you sure?');" type="submit"  name="delete_purchase_item" >X</button>-->
                  <!--                          						        </form>-->
    						        <!--</td>-->
                                                                    </tr>
                                                                <?php } ?>
                                                              
                                                            </table>
                                                     </div>
                                    </div>
                                    
                                    
                                  <br>
                                <!--<a style="background-color: white !important;color: black;" class="waves-effect waves-light btn-small btn-rounded blue lighten-1 modal-trigger" href="#add_itemsc">Add Images</a> -->
                                <div id="add_itemsc" style="" class="modal">
                                  <div class="modal-content ">
                                        <h4 class="bot-20 sec-tit">Add Image</h4>
                                            <form id="add_purchase_images" enctype="multipart/form-data" method="post">
                                                <input type="hidden" name="p_id" value="<?php echo $p_id; ?>">
                                                <input type="hidden" name="site_id" value="<?php echo $site_id; ?>">
                                            
                                                <div class="col s12">
                                                    <div class="setting-box center">
                                                        <label style="color:black">Image*</label>
                                                        <input type="file" class="form-control" name="file" id="purchaseFile" accept="image/*" required>
                                                    </div>
                                                </div>
                                            
                                                <!-- Progress Bar -->
                                                <div id="progressWrapper2" style="display:none; margin-top:15px;">
                                                    <div style="width:100%; background:#eee; border-radius:5px;">
                                                        <div id="progressBar2" style="width:0%; height:15px; background:#009688; border-radius:5px;"></div>
                                                    </div>
                                                    <p id="progressText2" style="margin-top:5px; font-size:14px; color:#555;">0%</p>
                                                </div>
                                            
                                                <div class="modal-footer">
                                                    <a href="#!" style="background-color: #FF5722; color: white;" class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                                    <button name="add_purchase_images" type="submit" style="background-color: #009688; color: white;" class="waves-effect waves-light btn-large bg-primary">Save</button>
                                                </div>
                                            </form>
                                    </div>
                                </div>
                                
                                    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                            <table width="100%">
                                                              <tr>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">Sno</td>
                                                                  <th align="left" style="color: black;background-color: #ffc107;">File</th>
                                                                  <th align="left" style="color: black;background-color: #ffc107;">View</th>
                                                                  <!--<th align="left" style="color: black;background-color: #ffc107;">Opt</th>-->
                                                              </tr>
                                                              <?php  $sno="1"; 
                                                                $querys=mysqli_query($con,"SELECT * FROM purchase_uploads where purchase_id='$p_id' ORDER BY id ASC");
                                                                WHILE($rows=mysqli_fetch_array($querys)){
                                                                $id=$rows['id'];$i_id=$rows['id'];
                                                                $file_path=$rows['file_path'];
                                                                
                                                                $file_name = basename($file_path);
                                                                ?>
                                                                    <tr>
                                                                      <td><?php echo $sno;$sno=$sno+1;?></td>
                                                                      <td>
                                                                           <?php
                                                                            $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                                                                            
                                                                            $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                                                            
                                                                            if(in_array($file_extension, $image_extensions)){
                                                                            ?>
                                                                            
                                                                                <a target="_blank" href="<?php echo $file_path; ?>">
                                                                                    <img style="width:100px;height:auto;" src="<?php echo $file_path; ?>">
                                                                                </a>
                                                                            
                                                                            <?php
                                                                            }else{
                                                                            ?>
                                                                            
                                                                                <a target="_blank" href="<?php echo $file_path; ?>">
                                                                                    <img style="width:50px;height:auto;" src="icons/document.png">
                                                                                </a>
                                                                            
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                            <br>
                                                                            <?php echo $file_name;?>
                                                                      </td>
                                                                      <td>
                                                                           <?php
                                                                            $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                                                                            
                                                                            $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                                                            
                                                                            if(in_array($file_extension, $image_extensions)){
                                                                            ?>
                                                                                <center> <a style="background-color: black !important;color: white;" class="waves-effect waves-light btn-small btn-rounded blue lighten-1 modal-trigger" href="#view_items<?php echo $id;?>">View</a> </center>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                      </td>
                                                  <!--                    <td align="">-->
                                                  <!--                        <form action="process.php" method="post">-->
                                            						<!--        <input type="hidden" name="p_id" value="<?php echo $p_id;?>">-->
                                            						<!--        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">-->
                                            						<!--        <button class="waves-effect waves-light btn-small btn-rounded red lighten-1" onclick="return confirm('Are you sure?');" type="submit"  name="delete_image_item" >X</button>-->
                                            						<!--        </form>-->
                                    						        <!--</td>-->
                                    						        </tr>
                                                                    
                                                                    <div id="view_items<?php echo $id;?>" style="" class="modal">
                                                              <div class="modal-content ">
                                                                    <h4 class="bot-20 sec-tit">Add Image</h4>
                                                                    <form action="process.php" enctype="multipart/form-data" method="post">
                                                                        <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                                                                        <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                                                        
                                                                        
                                                                        <div class="col s12">
                                                                        <div class="setting-box  center ">
                                                                             <lable style="color:black">Image*</lable>
                                                                             <img style="width:100%" src="<?php echo $file_path;?>" >
                                                                        </div>
                                                                        </div>
                                                                        
                                                                </div>
                                                                    <div class="modal-footer ">
                                                                    <a href="#!" style="background-color: #FF5722;color: white;"  class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                                                     </div>
                                                            </div>
                                
                                                                <?php } ?>
                                                              
                                                            </table>
                                                     </div>
                                                     <br><br><br>
                                    </div>
                                
                               
        
  </div>
</div>





</div><!--.content-area-->


<script>
document.getElementById('add_purchase_images').addEventListener('submit', function(e) {
    e.preventDefault(); // Stop normal form submission

    var form = document.getElementById('add_purchase_images');
    var formData = new FormData(form);
    formData.append('add_purchase_images', '1');

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'process.php', true);

    // Show progress bar
    document.getElementById('progressWrapper2').style.display = 'block';

    // Track upload progress
    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            var percentComplete = Math.round((e.loaded / e.total) * 100);
            document.getElementById('progressBar2').style.width = percentComplete + '%';
            document.getElementById('progressText2').innerText = percentComplete + '%';
        }
    });

    // On upload complete
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Redirect after successful upload
            window.location.href = "add_purchase.php?p_id=<?php echo $p_id; ?>";
        } else {
            alert('Upload failed. Please try again.');
        }
    };

    xhr.send(formData);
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