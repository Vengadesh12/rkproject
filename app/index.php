<?php
if(isset($_COOKIE['mobile_app_login']))
{
    $mobile_app_login  = $_COOKIE['mobile_app_login'];
    header("Location:home.php"); 
}
?>
<?php include('header.php');?>
<style>
    .glow-container {
      position: relative;
      display: inline-block;
      width:100%;
    }

    .glow-container img {
      display: block;
    }

    .glow {
        z-index:-1;
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.7); /* Adjust the color and spread as needed */
      border-radius: 10px; /* Adjust the border-radius if you want rounded corners */
    }
  </style>
<body class="menu-full  isfullscreen  html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
        <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
  


  <!-- SIDEBAR - START -->

<!-- MAIN MENU - START -->



<!-- MAIN MENU - END -->



<!--  SIDEBAR - END --><!-- SIDEBAR - START -->

<!-- MAIN MENU - START -->



<!-- MAIN MENU - END -->



<div class="content-area">




  
<div class="login-bg access-register"></div>


<div class="container login-area register">
  <div class="section pb0">
      <br><br>
<div class="glow-container">
    <br>
       <center><h1 style="color: white;">Neophron Tech</h1> </center>
       <br>
  <div class="glow"></div>
  <form action="login_process.php" method="post">
     <div class="row">

    <div class="setting-box  center ">
          <lable style="color:white">Username</lable>
              <input type="text" style="color:black" name="username" required >
    </div>

    </div>

    <div class="row">

    <div class="setting-box  center ">
          <lable style="color:white">Password</lable>
              <input type="text" style="color:black" name="password" required >
    </div>
    </div>

        
<div class="row center">
  <button type="submit" name="login" class="waves-effect waves-light btn-large bg-primary">Login</button>
  <div class="spacer"></div>
  <div class="links">
</div>
</form>
</div>

    
 


    


  </div>
</div>

</div><!--.content-area-->



<?php include('footer.php');?>
