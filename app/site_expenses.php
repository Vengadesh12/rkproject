<?php include('header.php');?>


    <body <?php if(isset($_GET['create'])){ ?> onload="showAlert()" <?php } ?> <?php if(isset($_GET['closed'])){ ?> onload="showAlertClosed()" <?php } ?>  class="menu-full header-image html"  data-header="light" data-footer="light"  data-header_align="app"  data-menu_type="left" data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show" data-footer_menu_style="light"  >
    <div class="preloader-background">
      <div class="preloader-wrapper">
         <img src="assets/images/JOP.gif" style="width: 300%;">
      </div>
    </div>
    
    <style>
    #filePreview{
    margin-top:15px;
    display:flex;
    flex-direction:column;
    gap:10px;
}

.file-row{
    display:flex;
    align-items:center;
    border:1px solid #ccc;
    border-radius:8px;
    padding:8px;
    background:#fff;
    position:relative;
}

.file-thumb{
    width:70px;
    height:70px;
    border-radius:6px;
    object-fit:cover;
    margin-right:10px;
}

.file-icon{
    width:70px;
    height:70px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:35px;
    margin-right:10px;
}

.file-name{
    flex:1;
    font-size:13px;
    word-break:break-word;
    text-align:left;
}

.remove-btn{
    color:red;
    cursor:pointer;
    font-size:18px;
    font-weight:bold;
    margin-left:10px;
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
        gap: 10px;
        padding: 10px 12px;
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

    .approval-option input[type="radio"] {
        width: 18px;
        height: 18px;
        accent-color: #0ea5e9;
        cursor: pointer;
    }

    .approval-option span {
        font-size: 15px;
        font-weight: 500;
        color: #111827;
    }

    .pending-option input[type="radio"] {
        accent-color: #f59e0b;
    }

    .approve-option input[type="radio"] {
        accent-color: #10b981;
    }

    .reject-option input[type="radio"] {
        accent-color: #ef4444;
    }
</style>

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
      <h5 class="pagetitle" onclick='window.location.reload();'>Site Expenses</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      <form action="process.php" method="post" id="purchaseForm" enctype="multipart/form-data">
            
            <div class="col s12">
            <div class="setting-box  center ">
                  <lable>Date*</lable>
                   <input type="date" class="form-control" readonly value="<?php echo $today;?>" name="dated" id="exampleInput">
            </div>
            </div>
            
                <div class="col s12">
                <div class="setting-box  center ">
                     <lable>Site*</lable>
                      <select name="site_id" required>
                            <?php 
								$emp_network=$_COOKIE["emp_network"];
								$emp_department=$_COOKIE["emp_department"];
							    $query=mysqli_query($con,"SELECT * FROM network where id IN($emp_site)  ORDER BY id ASC"); 
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$network_n=$rows['network'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $network_n;?></option>
                      
								<?php } ?>
                      	</select>						
                </div>
                </div>
                
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Expenses</lable>
                      <input type="text" step="0.01" class="form-control"  required name="remarks" id="exampleInput">
                </div>
                </div>
                
            <input type="hidden" step="0.01" class="form-control" value="0" required name="expenses_id" id="exampleInput">
                <!--
                <div class="col s12">
                <div class="setting-box  center ">
                     <lable>Expenses Head*</lable>
                      <select name="expenses_id" required>
                          <option value="">Choose</option>
                                <?php 
                               
                                $query=mysqli_query($con,"SELECT * FROM expenses_master");
                               	WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$expenses_category=$rows['expenses_category'];
								?>	
								<option value="<?php echo $did;?>"><?php echo $expenses_category;?></option>
                                <?php } ?>
                      	</select>						
                </div>
                </div>
                
                -->
                
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Amount</lable>
                      <input type="number" step="0.01" class="form-control"  required name="amount" id="exampleInput">
                </div>
                </div>
                
                
                
                
                <div class="col s12">
                <div class="setting-box  center ">
                     <lable>GST Bill*</lable>
                      <select name="gst_bill" required>
                          <option value="1">Yes</option>
                          <option value="2">No</option>      
                      	</select>						
                </div>
                </div>
            
                <!--<div class="col s12">-->
                <!--<div class="setting-box  center ">-->
                <!--      <lable>GSTNO</lable>-->
                      <input type="hidden" step="0.01" class="form-control"  required name="gst_no" id="gst_no">
                <!--</div>-->
                <!--</div>-->
                
               <div class="col s12">
                    <div class="setting-box center">
                        <label>Attach Photos</label>
                
                        <input type="file"
                               name="photos"
                               id="photos"
                               style="display:none"
                               onchange="showPreview()"
                               required
                               accept=".pdf,.doc,.docx,.xls,.xlsx,image/jpeg,image/png">
                
                        <button type="button" onclick="openCamera()">Open Camera</button>
                        <button type="button" onclick="openGallery()">Open File</button>
                    </div>
                
                    <center>
                        <div id="filePreview"
                             style="margin-top:15px;display:flex;flex-wrap:wrap;gap:10px;justify-content:center;">
                        </div>
                    </center>
                </div>
                
                <div class="col s12">
                  <div class="setting-box center">
                    <div id="progressContainer" style="display:none;">
                      <div style="width:100%; background:#e0e0e0; height:20px; border-radius:5px;">
                        <div id="progressBar" 
                             style="width:0%; height:20px; background:#2196F3; border-radius:5px;">
                        </div>
                      </div>
                      <p id="progressText">0%</p>
                    </div>
                  </div>
                </div>
                
                    <div class="col s12 ">
                    <div class="setting-box  center ">
                        
                                <button id="submitBtn"
                                    name="add_expenses"
                                    type="submit"
                                    class="waves-effect waves-light btn-large bg-primary">
                                Save
                                </button>
                    </div>
                    </div>
            
            
      </form>
      <br><br>
  </div>
</div>



</div><!--.content-area-->

<script>
document.getElementById("purchaseForm").addEventListener("submit", function () {

    let btn = document.getElementById("submitBtn");

    btn.disabled = true;
    btn.innerHTML = "Processing...";

});
</script>

<script>
    let selectedFiles = [];

    function openCamera() {
        let input = document.getElementById('photos');
        input.setAttribute("capture", "environment");
        input.click();
    }

    function openGallery() {
        let input = document.getElementById('photos');
        input.removeAttribute("capture");
        input.click();
    }

    function showPreview() {

        let input = document.getElementById('photos');
        let preview = document.getElementById('filePreview');

        for (let i = 0; i < input.files.length; i++) {
            selectedFiles.push(input.files[i]);
        }

        renderPreview();
        updateFileInput();
    }

   function renderPreview() {

    let preview = document.getElementById('filePreview');
    preview.innerHTML = "";

    selectedFiles.forEach((file, index) => {

        let row = document.createElement("div");
        row.className = "file-row";

        // IMAGE
        if (file.type.startsWith("image/")) {

            let img = document.createElement("img");
            img.className = "file-thumb";

            let reader = new FileReader();

            reader.onload = function (e) {
                img.src = e.target.result;
            };

            reader.readAsDataURL(file);

            row.appendChild(img);

        } else {

            // DOCUMENT ICON
            let icon = "📄";

            let ext = file.name.split('.').pop().toLowerCase();

            if (ext == "pdf") {
                icon = "📕";
            }
            else if (ext == "doc" || ext == "docx") {
                icon = "📝";
            }
            else if (ext == "xls" || ext == "xlsx") {
                icon = "📊";
            }
            else if (ext == "zip" || ext == "rar") {
                icon = "🗜️";
            }

            let iconDiv = document.createElement("div");
            iconDiv.className = "file-icon";
            iconDiv.innerHTML = icon;

            row.appendChild(iconDiv);
        }

        // FILE NAME
        let fileName = document.createElement("div");
        fileName.className = "file-name";
        fileName.innerHTML = file.name;

        row.appendChild(fileName);

        // REMOVE BUTTON
        let removeBtn = document.createElement("div");
        removeBtn.className = "remove-btn";
        removeBtn.innerHTML = "✖";

        removeBtn.onclick = function () {
            removeFile(index);
        };

        row.appendChild(removeBtn);

        preview.appendChild(row);
    });
}

    function removeFile(index) {

        selectedFiles.splice(index, 1);

        renderPreview();
        updateFileInput();
    }

    function updateFileInput() {

        let dataTransfer = new DataTransfer();

        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });

        document.getElementById('photos').files = dataTransfer.files;
    }
</script>

<script>
document.querySelector("form").addEventListener("submit", function (e) {
    e.preventDefault();

    let formData = new FormData(this);
    formData.append("add_expenses", "1"); // IMPORTANT

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "process.php", true);

    document.getElementById("progressContainer").style.display = "block";

    xhr.upload.onprogress = function (e) {
        if (e.lengthComputable) {
            let percent = Math.round((e.loaded / e.total) * 100);
            document.getElementById("progressBar").style.width = percent + "%";
            document.getElementById("progressText").innerText = percent + "%";
        }
    };

    xhr.onload = function () {
        if (xhr.status === 200 && xhr.responseText.trim() === "success") {
            alert("Saved successfully");
            location.reload();
        } else {
            alert("Server Error: " + xhr.responseText);
        }
    };

    xhr.send(formData);
});
</script>

<?php include('footer_menu.php');?>


<?php include('footer.php');?>