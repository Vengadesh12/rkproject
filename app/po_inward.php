<?php include('header.php');?>
<?php
                                $inward_id=$_GET['inward_id'];
                                $querys=mysqli_query($con,"SELECT * FROM inward where id='$inward_id' ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($querys)){
                                $id=$rows['id'];
                                $inward_id=$rows['id'];
                                $po_id=$rows['po_id'];$site_id=$rows['site_id'];
                                $supplier_id=$rows['supplier_id'];
                                $notes=$rows['notes']; 
                                $dated=$rows['dated']; 
                                $amount=$rows['amount']; 
                                $invoice_date=$rows['invoice_date']; 
                                $remarks=$rows['remarks']; 
                                $notes=$rows['notes']; 
                                
                                $timed=$rows['timed']; 
                                $vehicle_no=$rows['vehicle_no']; 
                                $unit_received=$rows['unit_received']; 
                                }
                                
                                $querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($querys)){
                                $po_dated=$rows['dated'];$purchase_no=$rows['purchase_no'];
                                }
								?>
<script>
    function show_inward_item(str) {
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
  xmlhttp.open("GET","show_inward_item.php?po_id=<?php echo $po_id;?>&supplier_id=<?php echo $supplier_id;?>&inward_id=<?php echo $inward_id;?>&items_id="+str,true);
  xmlhttp.send();
}
</script>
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
      <h5 class="pagetitle" onclick='window.location.reload();'>View Inward</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      

                                <?php
                                $inward_id=$_GET['inward_id'];
                                $querys=mysqli_query($con,"SELECT * FROM inward where id='$inward_id' ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($querys)){
                                $id=$rows['id'];
                                $inward_id=$rows['id'];
                                $po_id=$rows['po_id'];$site_id=$rows['site_id'];
                                $supplier_id=$rows['supplier_id'];
                                $notes=$rows['notes']; 
                                $dated=$rows['dated']; 
                                $amount=$rows['amount']; 
                                $remarks=$rows['remarks']; 
                                $notes=$rows['notes']; 
                                $invoice_date=$rows['invoice_date'];
                                $dc_no=$rows['dc_no']; 
                                $created_by=$rows['created_by']; 
                                $created_at=$rows['created_at']; 
                                
                                $timed=$rows['timed']; 
                                $vehicle_no=$rows['vehicle_no']; 
                                $unit_received=$rows['unit_received']; $date_of_receipt=$rows['date_of_receipt']; 
                                }
                                
                                
                                
                                $querys=mysqli_query($con,"SELECT * FROM purchase_order where id='$po_id' ORDER BY id DESC");
                                WHILE($rows=mysqli_fetch_array($querys)){
                                $po_dated=$rows['dated'];$purchase_no=$rows['purchase_no'];$po_no=$rows['po_no'];$p_id=$rows['p_id'];
                                }
                                
                                $ser=mysqli_query($con,"SELECT * from purchase where id='$p_id'");
                                WHILE($rows=mysqli_fetch_array($ser)){
                                $material=$rows['material'];
                                $req_created_by=$rows['created_by'];
                                $req_created_on=$rows['created_at'];
                                }
								?>
								<div class="tripContainer">
    								    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                          <table width="100%">
                                                              
                                                              <tr>
                                                                  <td><b style="color: #000000;">Date</b></td>
                                                                  <td><?php echo display_date($dated);?> - <?php echo $timed;?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">PO No</b></td>
                                                                  <td><?php echo $po_no;?> </td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">PO Date</b></td>
                                                                  <td><?php echo display_date($po_dated);?></td>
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
                                                                  <td><b style="color: #000000;">Material</b></td>
                                                                  <td> <?php echo nl2br(htmlspecialchars($material)); ?> </td>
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
                                                                  <td><b style="color: #000000;">Invoice Date</b></td>
                                                                  <td><?php echo display_date($invoice_date);?></td>
                                                              </tr>
                                                              <tr>
                                                                  <td><b style="color: #000000;">DC No</b></td>
                                                                  <td><?php echo $dc_no;?> </td>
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
                                                    </div>
                                        </div>
                                </div>   
                                
                                <!--<a style="background-color: white !important;color: black;" class="waves-effect waves-light btn-small btn-rounded blue lighten-1 modal-trigger" href="#add_items">Add Items</a> -->
                                <div id="add_items" style="" class="modal">
                                  <div class="modal-content ">
                                        <h4 class="bot-20 sec-tit">Add Items</h4>
                                        <form action="process.php" enctype="multipart/form-data" method="post">
                                            
                                            <input type="hidden" name="po_id" value="<?php echo $po_id;?>">
                                           <input type="hidden" name="supplier_id" value="<?php echo $supplier_id;?>">
                                           <input type="hidden" name="inward_id" value="<?php echo $inward_id;?>">
                                           <input type="hidden" name="dated" value="<?php echo $dated;?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id;?>">
                                            
                                            
                                             <div class="col s12">
                                                <div class="setting-box  center ">
                                                 <lable style="color:black">Item*</lable>
                                                 <select class="form-control" name="items_id" onchange="show_inward_item(this.value)" required>
								                 <option value="">Choose</option>
    								                <?php  $sno="1";
                    								$query=mysqli_query($con,"SELECT DISTINCT items_id FROM purchase_order_items where po_id='$po_id' AND supplier_id='$supplier_id' ORDER BY id DESC");
                    								WHILE($rows=mysqli_fetch_array($query)){
                    								$items_id=$rows['items_id'];	
                    								?>
                    								<option value="<?php echo $items_id;?>"><?php echo display_item($items_id);?></option>
                    								<?php } ?>
                                            </select>
                                            </div>
                                            </div>
                                            
                                            <div id="txtHint2"></div>
                                            
                                            
                                         
                                    </div>
                                        <div class="modal-footer ">
                                        <a href="#!" style="background-color: #FF5722;color: white;"  class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                        </div>
                                        </form>
                                </div>
                                
                                    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                            <table width="100%">
                                                              <tr>
                                                                  <th align="left" style="width:5px;color: black;background-color: #ffc107;">Sno</td>
                                                                  <th align="left" style="width:60px;color: black;background-color: #ffc107;">Product</td>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">Unit</td>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">Qty</td>
                                                                  <!--<th align="right" style="width:5px;background-color: #00bcaa;">Opt</th>-->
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
                                                    <!--                  <td align="right">-->
                                                    <!--                      <form action="process.php" method="post">-->
                                            						  <!--      <input type="hidden" name="i_id" value="<?php echo $i_id;?>">-->
						                                              <!--      <input type="hidden" name="inward_id" value="<?php echo $inward_id;?>">-->
                                            						  <!--      <button class="waves-effect waves-light btn-small btn-rounded red lighten-1" onclick="return confirm('Are you sure?');" type="submit"  name="delete_inward_item" >X</button>-->
                                            						  <!--      </form>-->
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
                                        <form id="add_inward_images" enctype="multipart/form-data" method="post">
                                            <input type="hidden" name="inward_id" value="<?php echo $inward_id; ?>">
                                            <input type="hidden" name="site_id" value="<?php echo $site_id; ?>">
                                        
                                            <div class="col s12">
                                                <div class="setting-box center">
                                                    <label style="color:black">Image/Documents*</label>
                                                    <input type="file" class="form-control" name="file" id="fileInput" required>
                                                </div>
                                            </div>
                                        
                                            <!-- Progress Bar -->
                                            <div id="progressWrapper" style="display:none; margin-top:15px;">
                                                <div style="width:100%; background:#eee; border-radius:5px;">
                                                    <div id="progressBar" style="width:0%; height:15px; background:#009688; border-radius:5px;"></div>
                                                </div>
                                                <p id="progressText" style="margin-top:5px; font-size:14px; color:#555;">0%</p>
                                            </div>
                                        
                                            <div class="modal-footer">
                                                <a href="#!" style="background-color: #FF5722; color: white;" class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                                                <button name="add_inward_images" type="submit" style="background-color: #009688; color: white;" class="waves-effect waves-light btn-large bg-primary">Save</button>
                                            </div>
                                        </form>
                                </div>
                                </div>
                                
                                    <div class="row">
    								       
                                                     <div class="card gray darken-1" style="padding: 5px;">
                                                            <table width="100%">
                                                              <tr>
                                                                  <th style="width:5px;color: black;background-color: #ffc107;">Sno</td>
                                                                  <th align="" style="color: black;background-color: #ffc107;">Open</th>
                                                                  <th align="" style="color: black;background-color: #ffc107;">View</th>
                                                                  <!--<th align="right" style="background-color: #00bcaa;">Opt</th>-->
                                                              </tr>
                                                              <?php  $sno="1"; 
                                                                $querys=mysqli_query($con,"SELECT * FROM inward_uploads where inward_id='$inward_id' ORDER BY id ASC");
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
                                                                            <?php echo $file_name;?>
                                                                      </td>
                                                                      <td>
                                                                         <center> <a style="background-color: black !important;color: white;" class="waves-effect waves-light btn-small btn-rounded blue lighten-1 modal-trigger" href="#view_items<?php echo $id;?>">View</a> </center>
                                                                         </td>
                                                  <!--                    <td align="right">-->
                                                  <!--                        <form action="process.php" method="post">-->
                                            						<!--        <input type="hidden" name="inward_id" value="<?php echo $inward_id;?>">-->
                                            						<!--        <input type="hidden" name="i_id" value="<?php echo $i_id;?>">-->
                                            						<!--        <button class="waves-effect waves-light btn-small btn-rounded red lighten-1" onclick="return confirm('Are you sure?');" type="submit"  name="delete_inward_image_item" >X</button>-->
                                            						<!--        </form>-->
                                    						        <!--</td>-->
                                    						        </tr>
                                                                    
                                                                    <div id="view_items<?php echo $id;?>" style="" class="modal">
                                                                    <div class="modal-content ">
                                                                    <h4 class="bot-20 sec-tit">View Image</h4>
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
                                        </div>

 <br><br>

</div><!--.content-area-->
</div>

<script>
document.getElementById('add_inward_images').addEventListener('submit', function(e) {
    e.preventDefault(); // Stop normal form submission

    var form = document.getElementById('add_inward_images');
    var formData = new FormData(form);
    formData.append('add_inward_images', '1');

    var xhr = new XMLHttpRequest();

    xhr.open('POST', 'process.php', true);

    // Show progress bar
    document.getElementById('progressWrapper').style.display = 'block';

    // Track upload progress
    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            var percentComplete = Math.round((e.loaded / e.total) * 100);
            document.getElementById('progressBar').style.width = percentComplete + '%';
            document.getElementById('progressText').innerText = percentComplete + '%';
        }
    });

    // On upload complete
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Redirect after successful upload
            window.location.href = "po_inward.php?inward_id=<?php echo $inward_id; ?>";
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