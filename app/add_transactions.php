<?php include('header.php');?>

<script>
    function showUser1(str) {
      if (str=="") {
        document.getElementById("txtHint1").innerHTML="";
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
          document.getElementById("txtHint1").innerHTML=xmlhttp.responseText;
        }
      }
      xmlhttp.open("GET","show_cust_discount.php?q="+str,true);
      xmlhttp.send();
    }
</script>

    <body class="menu-full header-image html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
         <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
  
<?php
$t_id=$_GET['t_id']; $grand_total="0";
$company_id=$_COOKIE['company_id'];
$querys=mysqli_query($con,"SELECT * FROM transactions where id='$t_id' ORDER BY dated DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$emp_id=$rows['emp_id'];
$dated=$rows['dated'];
}
?>

<nav class="fix_topscroll logo_on_fixed  topbar navigation">
  <div class="nav-wrapper container">
    <a id="logo-container" href="index.php" class=" brand-logo " >Gas Valley</a>    
      
    <a href="view_trip.php" data-target="" class="waves-effect waves-circle navicon back-button htmlmode show-on-large "><i class="mdi mdi-chevron-left" data-page=""></i></a>

    <a href="#" data-target="slide-nav" class="waves-effect waves-circle navicon sidenav-trigger show-on-large"><i class="app-icon-menu61"></i></a>
    
    <a href="#" data-target="slide-settings" class="right" style="margin-top: 60px;float: right !important;font-style: italic;text-transform: capitalize;">
     <?php
        $emp_name=$_COOKIE["emp_name"]; 
        $emp_id=$_COOKIE["emp_id"];
        $emp_branch=$_COOKIE["emp_branch"];
        $emp_desig=$_COOKIE["emp_desig"];
     ?>
        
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
      
<div class="row">
    <center style="color:white">
        <b style="color:white">Date :</b> <?php echo display_date($dated); ?> &nbsp;&nbsp;&nbsp;&nbsp;<b style="color:white">Employee  :</b> <?php echo display_emp($emp_id); ?>
    </center>
     
                            <form action="process.php" method="post">
                            <input type="hidden" class="form-control" name="dated" value="<?php echo $dated;?>"  id="exampleInput" required>
                            <input type="hidden" class="form-control" name="t_id" value="<?php echo $t_id;?>"  id="exampleInput" required>
                            <input type="hidden" class="form-control" name="emp_id" value="<?php echo $emp_id;?>"  id="exampleInput" required>

                            <div class="col s12 ">
                            <div class="setting-box  center ">
                            <label for="exampleInput">Customer ID</label>
			                <select class="chosen-select chosen-transparent form-control" onchange="showUser1(this.value)" id="client" name="customer_id" required>
                            <option value="">Choose</option>                           
                            <?php  $sno="1";
                            $query=mysqli_query($con,"SELECT * FROM customers where company_id='$company_id' ORDER BY company_name");
                            WHILE($rows=mysqli_fetch_array($query)){
                            $mn=$rows['id'];
                            $company_name=$rows['company_name'];	
                            $consumer_no=$rows['consumer_no'];
                            ?>	
                            <option value="<?php echo $mn;?>"><?php echo $company_name;?>-<?php echo $consumer_no;?></option>
                      
							<?php } ?>
						    </select>
                            </div>
                            </div>
                            <div id="txtHint1"></div>

                            <div class="col s6 ">
                                <div class="setting-box  center ">
                                <label for="exampleInput">Product</label>
			                    <select class="chosen-select chosen-transparent form-control" id="single" name="product_id" required>
                            <?php  $sno="1";
                            $query=mysqli_query($con,"SELECT * FROM products where company_id='$company_id'");
                            WHILE($rows=mysqli_fetch_array($query)){
                            $mn=$rows['id'];
                            $product_name=$rows['product_name'];	
                            ?>	
                            <option value="<?php echo $mn;?>"><?php echo $product_name;?></option>
                      
							<?php } ?>
						                          </select>
                            </div></div>
                            
                            
                           <div class="col s6">
                            <div class="setting-box  center ">
                           <label for="exampleInput">Sales</label>
                           <input type="number" class="form-control" name="sales" value="0"  id="exampleInput" required>
                           </div></div>
   
                           <div class="col s6 ">
                            <div class="setting-box  center ">
                           <label for="exampleInput">Debit</label>
                           <input type="number" class="form-control" name="debit" value="0" readonly id="exampleInput" required>
                           </div></div>
   
                           <div class="col s6 ">
                            <div class="setting-box  center ">
                           <label for="exampleInput">Credit</label>
                           <input type="number" class="form-control" name="credit" value="0"  id="exampleInput" required>
                           </div></div>
   
                           <div class="col s6 ">
                            <div class="setting-box  center ">
                           <label for="exampleInput">New Connections</label>
                           <input type="number" class="form-control" name="nc" value="0"  id="exampleInput" required>
                           </div></div>
   
   <div class="col s6 ">
    <div class="setting-box  center ">
   <label for="exampleInput">Loading</label>
   <input type="number" class="form-control" name="loading" value="0"  id="exampleInput" required>
   </div></div>
   
   <div class="col s6 ">
    <div class="setting-box  center ">
   <label for="exampleInput">Return Cylinder</label>
   <input type="number" class="form-control" name="return_cylinder" value="0"  id="exampleInput" required>
   </div></div>
   
   <div class="col s6 ">
    <div class="setting-box  center ">
   <label for="exampleInput">Balance</label>
   <input type="number" class="form-control" name="balance" value="0"  id="exampleInput" required>
   </div></div>

   <div class="col s12 ">
    <div class="setting-box  center ">
   <button name="add_dom_entries" type="submit" class="waves-effect waves-light btn-large bg-primary">Save</button>
   </div></div>


</form>                
</div>


    </div>
    </div>
    

     <div class="section pb0" id="expenses">
            <b style="color: white;padding: 5px;font-size: 18px;">Add Expenses</b>
           
                             <table style="margin-top:10px;background-color:#2596be;color:white;border: 1px solid black;"  width="100%">
                                                              <tr>
                                                                  <td><b  width="10%">Sno</b></td>
                                                                  <td width="20%">Customer</td>
                                                                  <td width="20%">Product</td>
                                                                  <td width="20%">Total Ctd</td>
                                                                  <td width="20%">Total Amt</td>
                                                                  <td width="20%">Update</td>
                                                              </tr>
<?php  $vc="1";
$querys=mysqli_query($con,"SELECT * FROM dom_entries where t_id='$t_id' AND company_id='$company_id'");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$entry_id=$rows['id'];
$dated=$rows['dated'];
$emp_id=$rows['emp_id'];
$t_id=$rows['t_id'];
$customer_id=$rows['customer_id'];
$product_id=$rows['product_id'];
$sales=$rows['sales'];
$debit=$rows['debit'];
$credit=$rows['credit'];
$nc=$rows['nc'];
$total_cylinders=$rows['total_cylinders'];
$amount=$rows['amount'];
$total=$rows['total'];$tax_amount=$rows['tax_amount'];
$discount=$rows['discount'];
$total_discount=$rows['total_discount'];
$total_amount=$rows['total_amount'];
$tips=$rows['tips'];
$grand_total=$grand_total+$total_amount;

$loading=$rows['loading'];
$return_cylinder=$rows['return_cylinder'];
$balance=$rows['balance'];
?>
     <tr>
        <td><b style="font-size: 12px;"><?php echo $vc;$vc=$vc+1;?></b></td>
        <td><v style="font-size: 10px;"><?php display_customer($customer_id);?></v></td>
        <td><center><a style="font-size: 12px;color:white" class="modal-trigger" href="#ggg<?php echo $entry_id;?>"><?php display_product($product_id);?></a></center></td>
        <td><center><a style="font-size: 12px;color:white" class="modal-trigger" href="#ggg<?php echo $entry_id;?>"><?php echo $total_cylinders;?></a></center></td>
        <td><center><a style="font-size: 12px;color:white" class="modal-trigger" href="#ggg<?php echo $entry_id;?>"><?php echo $total_amount-$tips;?></a></center></td>
        <td><center><a style="font-size: 12px;color:white" class="modal-trigger" href="#ggg<?php echo $entry_id;?>"><img src="assets/images/eye.png" width="20px"></a></center></td>
     </tr>
                                                              
                         <div id="ggg<?php echo $entry_id;?>" class="modal">
                             <div class="modal-content ">
                             <h4 class="bot-20 sec-tit">Update</h4>
                                    <div class="row">
                                       <form role="form" method="post" action="process.php">
					                    <input type="hidden" class="form-control" value="<?php echo $id;?>" name="id">
                                        <input type="hidden" class="form-control" name="dated" value="<?php echo $dated;?>"  id="exampleInput" required>
                                        <input type="hidden" class="form-control" name="t_id" value="<?php echo $t_id;?>"  id="exampleInput" required>
                                        <input type="hidden" class="form-control" name="emp_id" value="<?php echo $emp_id;?>"  id="exampleInput" required>
                                        <input type="hidden" class="form-control" name="customer_id" value="<?php echo $customer_id;?>"  id="exampleInput" required>
                                    
                                    <div class="col s12 ">
                                         <div class="setting-box  center ">
                                                                    <label style="color:black" for="exampleInput">Product</label>
                                    			<select class="chosen-select chosen-transparent form-control" name="product_id" required>
                                                     <?php  $sno="1";
                                    $query=mysqli_query($con,"SELECT * FROM products where id='$product_id' AND company_id='$company_id'");
                                    WHILE($rows=mysqli_fetch_array($query)){
                                    $mn=$rows['id'];
                                    $product_name=$rows['product_name'];	
                                    ?>	
                                    <option value="<?php echo $mn;?>"><?php echo $product_name;?></option>
                              
        							<?php } ?>
                                   <?php  $sno="1";
                                        $query=mysqli_query($con,"SELECT * FROM products where id!='$product_id' AND company_id='$company_id'");
                                        WHILE($rows=mysqli_fetch_array($query)){
                                        $mn=$rows['id'];
                                        $product_name=$rows['product_name'];	
                                        ?>	
                                    <option value="<?php echo $mn;?>"><?php echo $product_name;?></option>
                              
        							<?php } ?>
        						                          </select>
                                    </div></div>
                                    
                                   <div class="col s12 ">
                                        <div class="setting-box  center ">
                                   <label for="exampleInput" style="color:black">Sales</label>
                                   <input type="number" class="form-control" name="sales" value="<?php echo $sales;?>"  id="exampleInput" required>
                                   </div></div>
                                   
                                   <div class="col s12 ">
                                        <div class="setting-box  center ">
                                   <label for="exampleInput" style="color:black">Debit</label>
                                   <input type="number" class="form-control" name="debit" value="<?php echo $debit;?>"  readonly id="exampleInput" required>
                                   </div></div>
                                   
                                   <div class="col s12 ">
                                        <div class="setting-box  center ">
                                   <label for="exampleInput" style="color:black">Credit</label>
                                   <input type="number" class="form-control" name="credit" value="<?php echo $credit;?>"  id="exampleInput" required>
                                   </div></div>
                                   
                                   <div class="col s12 ">
                                        <div class="setting-box  center ">
                                   <label for="exampleInput" style="color:black">New Connections</label>
                                   <input type="number" class="form-control" name="nc" value="<?php echo $nc;?>"  id="exampleInput" required>
                                   </div></div>
                                   
                                   <div class="col s12 ">
                                        <div class="setting-box  center ">
                                   <label for="exampleInput" style="color:black">TIPS</label>
                                   <input type="number" class="form-control" name="tips" value="<?php echo $tips;?>"  id="exampleInput" required>
                                   </div></div>
                                   
                                   <div class="col s12 ">
                                       <center>
                                           <button name="edit_dom_entries" type="submit" style="background-color: green;color: white;" class="modal-close waves-effect waves-green btn-flat">Save</button>
                                       </center>
                                   </div>
                                    </form>
                                </div>
                                <br><br>
                                <div class="row">
                                    <div class="col s12 ">
                                        <center>
                                            <form action="process.php" method="post">
                                            <input type="hidden" name="t_id" value="<?php echo $t_id;?>">
                                            <input type="hidden" name="id" value="<?php echo $id;?>">
                                            <button type="submit" name="delete_dom_entries"  style="background-color: #FF5722;color: white;" class="modal-close waves-effect waves-red btn-flat">Delete</button>
                                            </form>
                                        </center>
                                    </div>
                                </div>
                             </div>
                            <div class="modal-footer " >
                            <a href="#!" style="background-color: #FF5722;color: white;" class="modal-close waves-effect waves-red btn-flat">Cancel</a>
                               
                            </div>
                        </div>
                        <?php } ?>
                       
          </table>      
    </div> 
<br>
<br>
<br>

<?php  $vc="1";
$querys=mysqli_query($con,"SELECT * FROM transactions where id='$t_id' AND company_id='$company_id'");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];
$loan=$rows['loan'];
$a=$rows['a'];
$b=$rows['b'];
$c=$rows['c'];$d=$rows['d'];$e=$rows['e'];$f=$rows['f'];$g=$rows['g'];$h=$rows['h'];$i=$rows['i'];$j=$rows['j'];$k=$rows['k'];
}
?>

<div class="container over " style="padding: 14px;"> 
      <div class="section pb0">
         <div data-ng-app="" ng-init="a=<?php echo $a;?>;b=<?php echo $b;?>;c=<?php echo $c;?>;d=<?php echo $d;?>;e=<?php echo $e;?>;f=<?php echo $f;?>;g=<?php echo $g;?>;h=<?php echo $h;?>;i=<?php echo $i;?>;j=<?php echo $j;?>;k=<?php echo $k;?>;gg=<?php echo $loan;?>;balance=<?php echo $grand_total;?>;">                     
                                    <form  action="process.php" method="post" enctype="multipart/form-data">
        							
        					<div class="col-md-12 form-group">
                                        <label >Loan</label>
          <input type="hidden" class="form-control"  name="t_id" value="<?php echo $t_id;?>" required>
                                              <input type="number" class="form-control"  ng-model="gg" name="gg" required>
         <input type="hidden" class="form-control" value="<?php echo $grand_total;?>" name="sub_total" required>
                                         </div>	
                                         <div class="col-md-12 form-group">
                                        <label >Total</label>
                                               <input type="number" class="form-control"  ng-model="tt" value="{{gg+balance}}" required>
                                         </div>	
        <table width="100%">
        <tr><td style="padding-top:10px">2000 X</td><td>  <input autocomplete="off" type="number" ng-model="a" name="a" required></td><td>  <input type="number" value="{{a*2000}}" readonly></td></tr>
        <tr><td style="padding-top:10px">1000 X</td><td>  <input autocomplete="off" type="number" ng-model="b" name="b" readonly required></td><td>  <input type="number" value="{{b*1000}}" readonly></td></tr>
        <tr><td style="padding-top:10px">500 X</td><td>  <input autocomplete="off" type="number" ng-model="c" name="c" required></td><td>  <input type="number" value="{{c*500}}" readonly></td></tr>
        <tr><td style="padding-top:10px">200 X</td><td>  <input autocomplete="off" type="number" ng-model="d" name="d" required></td><td>  <input type="number" value="{{d*200}}" readonly></td></tr>
        <tr><td style="padding-top:10px">100 X</td><td>  <input autocomplete="off" type="number" ng-model="e" name="e" required></td><td>  <input type="number" value="{{e*100}}" readonly></td></tr>
        <tr><td style="padding-top:10px">50 X</td><td>  <input autocomplete="off" type="number" ng-model="f" name="f" required></td><td>  <input type="number" value="{{f*50}}" readonly></td></tr>
        <tr><td style="padding-top:10px">20 X</td><td>  <input autocomplete="off" type="number" ng-model="g" name="g" required></td><td>  <input type="number" value="{{g*20}}" readonly></td></tr>
        <tr><td style="padding-top:10px">10 X</td><td>  <input autocomplete="off" type="number" ng-model="h" name="h" required></td><td>  <input type="number" value="{{h*10}}" readonly></td></tr>
        <tr><td style="padding-top:10px">5 X</td><td>  <input autocomplete="off" type="number" ng-model="i" name="i" required></td><td>  <input type="number" value="{{i*5}}" readonly></td></tr>
        <tr><td style="padding-top:10px">2 X</td><td>  <input autocomplete="off" type="number" ng-model="j" name="j" required></td><td>  <input type="number" value="{{j*2}}" readonly></td></tr>
        <tr><td style="padding-top:10px">1 X</td><td>  <input autocomplete="off" type="number" ng-model="k" name="k" required></td><td>  <input type="number" value="{{k*1}}" readonly></td></tr>
        </table>
        
        				
        							
        														<div class="form-group col-md-6">
                                        <label >Total</label>
                                      
                                            <input type="number"  class="form-control" value="{{(a*2000) + (b*1000) +(c*500) + (d*200) +(e*100) + (f*50) + (g*20) + (h*10) + (i*5) + (j*2) + (k*1) }}" name="total" required readonly>
                                                                       
                                    </div>
        
        														<div class="form-group col-md-6">
                                        <label >Balance</label>
                                      
                                            <input type="number" class="form-control" value="{{(gg+balance)-((a*2000) +(b*1000) + (c*500) + (d*200) +(e*100) + (f*50) + (g*20) + (h*10) + (i*5) + (j*2) + (k*1)) }}" name="balance" min="0" max="0" required readonly>
                                        
                                       
                                    </div>
        												
        							 
        							
                                    <div class="form-group">
                                     <center>
                                            <button type="submit" name="add_denom" class="btn btn-danger">Save & Exit</button>
                                 </center>
                                    </div>
                                </form>
        </div>
    </div>
</div>

<br>
<br>
<br>
<br>
  </div>
</div>




</div><!--.content-area-->

  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.4/angular.min.js"></script>
  
<?php include('footer_menu.php');?>


<?php include('footer.php');?>