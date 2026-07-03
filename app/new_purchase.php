<?php include('header.php');?>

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
      <h5 class="pagetitle" onclick='window.location.reload();'>Create Request</v></h5>
        </div>
  </div>
  
                           
								

<div class="container over " style="padding: 12px;"> 
  <div class="section pb0">
      <form action="process.php" method="post" id="purchaseForm" enctype="multipart/form-data">
            
            <div class="col s12">
            <div class="setting-box  center ">
                  <lable>Date*</lable>
                  <input type="datetime-local" readonly class="form-control"  value="<?php echo date('Y-m-d\TH:i'); ?>" name="dated" id="exampleInput">
            </div>
            </div>
            
                <div class="col s12">
                <div class="setting-box  center">
                     <lable>Site*</lable>
                      <select name="site" required>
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
                <div class="setting-box  center">
                     <lable>Priority*</lable>
                      <select name="priority" required>
                                <?php 
								$query=mysqli_query($con,"SELECT * FROM priority ORDER BY id ASC");
								WHILE($rows=mysqli_fetch_array($query)){
								$did=$rows['id'];
								$priority_name=$rows['priority_name'];	
								?>	
								<option value="<?php echo $did;?>"><?php echo $priority_name;?></option>
                      
								<?php } ?>
                      	</select>						
                </div>
                </div>
                
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Required Date*</lable>
                      <input type="date" class="form-control"  required name="required_date" min="<?php echo $today;?>" id="exampleInput">
                </div>
                </div>
                
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Purpose Of PR*</lable>
                      <input type="text" class="form-control"  required name="notes" id="exampleInput">
                </div>
                </div>
                
                 <input type="hidden" class="form-control"  required name="product_type" value="1">
            
                
                <div class="col s12">
                <div class="setting-box  center ">
                      <lable>Material Required*</lable>
                      <textarea style="height: 105px;background-color: #ffffff;border-radius: 11px;color: #000000;" row="6" name="material"></textarea>
                </div>
                </div>
                
                <div class="col s12">
                    <div class="setting-box center">
                        <label>Attach Photos</label>
                
                        <input type="file"
                               name="photos[]"
                               id="photos"
                               style="display:none"
                               onchange="showPreview()"
                               multiple
                               accept=".pdf,.doc,.docx,.xls,.xlsx,image/jpeg,image/png">
                
                        <!--<button type="button" onclick="openCamera()">Open Camera</button>-->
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
                                    name="add_purchase"
                                    type="submit"
                                    class="waves-effect waves-light btn-large bg-primary">
                                Save
                                </button>
                    </div>
                    </div>
            
            
      </form>
      <br> <br>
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
    formData.append("add_purchase", "1"); // IMPORTANT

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
            alert("Purchase Request saved successfully");
            location.reload();
        } else {
            alert("Server Error: " + xhr.responseText);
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