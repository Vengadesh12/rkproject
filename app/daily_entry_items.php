<?php include('header.php');?>
<?php 
$company_id = $_COOKIE['company_id'];
$selected_date = $_COOKIE['selected_date'];
$select = mysqli_query($con,"SELECT * FROM orders where dated='$selected_date' AND company_id='$company_id'");
$count=mysqli_num_rows($select);
if($count==0)
{
    $insert=mysqli_query($con,"INSERT into orders values(DEFAULT,'$selected_date','$company_id','0','1')");
    $select = mysqli_query($con,"SELECT * FROM orders ORDER by id DESC limit 1");
    WHILE($rows=mysqli_fetch_array($select)){
    $order_id=$rows['id'];
    }
}
else
{
    WHILE($rows=mysqli_fetch_array($select)){
    $order_id=$rows['id'];
    }
}
if(isset($_COOKIE['selected_type']))
{
    $selected_type=$_COOKIE['selected_type'];
}
else
{
    $selected_type='edit';
}
?>
<script>
    function showUser1(str) {
      if (str=="") {
        document.getElementById("total_value").innerHTML="";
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
          document.getElementById("total_value").innerHTML=xmlhttp.responseText;
        }
      }
      xmlhttp.open("GET","show_order_total.php?order_id="+str,true);
      xmlhttp.send();
    }
</script>
<script>
    function updateTotal(productId, rate, order_id,quanti,company_id,category_id,dated) {
        
        
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp=new XMLHttpRequest();
          } else { // code for IE6, IE5
            xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
          }
          xmlhttp.onreadystatechange=function() {
            if (xmlhttp.readyState==4 && xmlhttp.status==200) {
                showUser1(order_id);
            }
          }
          xmlhttp.open("GET","show_update_order_item.php?productId="+productId+"&rate="+rate+"&order_id="+order_id+"&quantity="+quanti+"&company_id="+company_id+"&category_id="+category_id+"&dated="+dated,true);
          xmlhttp.send();
      
        
        // Get the input element
        let quantityInput = document.getElementById('quantity-' + productId);
        
        // Get the quantity value
        let quantity = quantityInput.value;
        
        // Calculate the total
        let total = quantity * rate;
        
        // Display the updated total
        document.getElementById('total-' + productId).innerText = total.toFixed(2);
    }
</script>

    <body onload="showUser1(<?php echo $order_id;?>)"  class="menu-full header-image html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
         <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
  

<nav class="fix_topscroll logo_on_fixed  topbar navigation">
  <div class="nav-wrapper container">
    <a id="logo-container" href="index.php" class=" brand-logo " >Neophron Tech</a>    
      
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
      <h5 class="pagetitle" onclick='window.location.reload();'></v></h5>
        </div>
  </div>
  
							

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
    <center><b style="color:white">OrderID : ORD-<?php echo $order_id;?></b></center>
    <center><b style="color:white">Date : <?php echo display_date($selected_date);?></b></center>
                            <form action="process.php" method="post">
                            
                            <input type="hidden" name="choose_category">
                            
                            
                            <div class="col s12 ">
                            <div class="setting-box  center ">
                            <label for="exampleInput">Choose Category</label>
			                <select class="chosen-select chosen-transparent form-control" onchange="this.form.submit()" id="client" name="category_id" required>
			                <?php if(isset($_COOKIE['selected_category'])){ 
			                $selected_category = $_COOKIE['selected_category'];
			                ?>
			                    <?php  
                                $query=mysqli_query($con,"SELECT * FROM category where id='$selected_category' ORDER BY status ASC");
                                WHILE($rows=mysqli_fetch_array($query)){
                                $mn=$rows['id'];
                                $category=$rows['category'];	
                                ?>	
                                <option value="<?php echo $mn;?>"><?php echo $category;?></option>
                          
    							<?php } ?>
			                <?php }else{ ?>
                                <option value="">Choose</option>    
                            <?php } ?>
                                <?php  
                                $query=mysqli_query($con,"SELECT * FROM category where parent_id='0' AND id!='$selected_category' ORDER BY status ASC");
                                WHILE($rows=mysqli_fetch_array($query)){
                                $mn=$rows['id'];
                                $category=$rows['category'];	
                                ?>	
                                <option value="<?php echo $mn;?>"><?php echo $category;?></option>
                          
    							<?php } ?>
    							<option value="0">All</option>
						    </select>
                            </div>
                            </div>
                            
                            </form>
                            
                            <br>
                            <form id="tripSearchForm">
                                <label for="tripSearch" style="color:white">Search</label>
                                <input type="text" style="width:95%" id="tripSearch" oninput="filterTrips()">
                            </form>
                            <table style="width:100%">
                                <tr>
                                    <td style="width:70%">
                                        Item name
                                    </td>
                                    <td style="width:30%">
                                        Quantity
                                    </td>
                                </tr>
                                <?php
                                if(isset($_COOKIE['selected_category'])){
                                $query=mysqli_query($con,"SELECT * FROM category where id='$selected_category' ORDER BY status ASC");
                                }
                                else
                                {
                                $query=mysqli_query($con,"SELECT * FROM category where parent_id='0' ORDER BY status ASC");
                                }
                                WHILE($rows=mysqli_fetch_array($query)){
                                $mn=$rows['id'];
                                $category=$rows['category'];
                                ?>
                                <tr>
                                    <td  style="width:100%" colspan="2">
                                        <Center><b style="color:crimson"><?php echo $category;?></b></Center>
                                    </td>
                                </tr>
                            
                                    <?php
                                    $queryas=mysqli_query($con,"SELECT * FROM products where category='$mn' AND status=1 ORDER BY sort_order ASC");
                                    WHILE($rows=mysqli_fetch_array($queryas)){
                                    $product_id=$rows['id'];
                                    $category=$rows['category'];
                                    $rate=$rows['rate'];
                                    $product_name=$rows['product_name'];
                                        
                                         $quantity="";
                                         $total="";
                                         $seleft=mysqli_query($con,"SELECT * FROM order_items where order_id='$order_id' AND product_id='$product_id'");
                                         $count=mysqli_num_rows($seleft);
                                         WHILE($rows=mysqli_fetch_array($seleft)){
                                            $quantity=$rows['quantity'];
                                            $total=$rows['total'];
                                         }
                                         if($selected_type=='edit'){ $count=1; }
                                         if($count>0){
                                    ?>
                                        <tr class="tripContainer">
                                            <td style="width:70%">
                                                <?php echo $product_name;?><br>
                                                <i style="color:crimson">Price : <?php echo $rate;?></i>
                                            </td>
                                            <td style="width:30%;padding:5px">
                                                <input style="height: 2rem;width: 6rem;" min="0" id="quantity-<?php echo $product_id;?>" value="<?php echo $quantity;?>" type="number" oninput="updateTotal(<?php echo $product_id;?>, <?php echo $rate;?>, <?php echo $order_id;?>,this.value, <?php echo $company_id;?>, <?php echo $category;?>,<?php echo $selected_date;?>)">
                                                <i style="color:green">Total : <span id="total-<?php echo $product_id;?>"><?php echo $total;?></span></i>
                                            </td>
                                        </tr>
                                    <?php  } } ?>
                                
                                <?php } ?>
                            </table>
                            
                            <center>
                                
                                <h3 id="total_value" style="color:crimson"></h3>
                            </center>
                            
                            
                            <a href="home.php" type="submit" style="position: fixed;bottom: 71px;left: 50%;transform: translateX(-50%);text-align: center;background-color: crimson;color: white;" value="submit" class="btn btn-primary submit_order_form">Save Order</a>
                            
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            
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