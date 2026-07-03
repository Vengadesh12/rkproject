<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->

<?php
include('connection.php');include('functions.php');
?>

    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title><?php echo $company_name;?></title>
        <link rel="icon" type="image/ico" href="assets/images/favicon.ico" />
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">




        <!-- ============================================
        ================= Stylesheets ===================
        ============================================= -->
        <!-- vendor css files -->
        <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/vendor/animate.css">
        <link rel="stylesheet" href="assets/css/vendor/font-awesome.min.css">
        <link rel="stylesheet" href="assets/js/vendor/animsition/css/animsition.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datetimepicker/css/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/datatables.bootstrap.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/ColReorder/css/dataTables.colReorder.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/Responsive/css/dataTables.responsive.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/ColVis/css/dataTables.colVis.min.css">
        <link rel="stylesheet" href="assets/js/vendor/datatables/extensions/TableTools/css/dataTables.tableTools.min.css">

        <!-- project main css files -->
        <link rel="stylesheet" href="assets/css/main.css">
        <!--/ stylesheets -->
        <script src="assets/js/vendor/modernizr/modernizr-2.8.3-respond-1.4.2.min.js"></script>
        <!--/ modernizr -->
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <style>
            .dashboard-container{
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
                gap: 8px;
                margin-bottom: 15px;
                width: 100%;
            }
            
            .dash-card{
                position: relative;
                overflow: hidden;
                border-radius: 12px;
                padding: 10px 5px;
                text-align: center;
                color: #fff;
                box-shadow: 0 3px 10px rgba(0,0,0,.12);
                transition: all .3s ease;
            }
                        
            .dash-card:hover{
                transform:translateY(-3px);
            }
            
            .dash-card::before{
                content:'';
                position:absolute;
                top:-20px;
                right:-20px;
                width:60px;
                height:60px;
                border-radius:50%;
                background:rgba(255,255,255,.15);
            }
            
            .dash-icon{
                width:32px;
                height:32px;
                margin:auto;
                border-radius:8px;
                background:rgba(255,255,255,.18);
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:14px;
                margin-bottom:6px;
            }
            
            .dash-content h2{
                margin:0;
                font-size:22px;
                font-weight:700;
                line-height:1;
                color:#fff;
            }
            
            .dash-content h4{
                margin:4px 0 0;
                font-size:11px;
                font-weight:600;
                line-height:1.2;
                color:#fff;
            }
            
            .total-card{
                background:linear-gradient(135deg,#0f172a,#334155);
            }
            
            .total-card .dash-icon{
                background:rgba(255,255,255,.15);
            }
            
            /* Tablet */
            @media(max-width:1200px){
                .dashboard-container{
                    grid-template-columns:repeat(5,1fr);
                }
            }
            
            /* Mobile */
            @media(max-width:768px){
                .dashboard-container{
                    grid-template-columns:repeat(2,1fr);
                }
            }
            </style>
        
        <style>
        .column-search{
            width:80%;
            height:28px;
            padding:3px 5px;
            font-size:12px;
            box-sizing:border-box;
        }
        </style>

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


    </head>





    <body id="minovate" class="appWrapper">

        <!-- ====================================================
        ================= Application Content ===================
        ===================================================== -->
        <div id="wrap" class="animsition">






            <!-- ===============================================
            ================= HEADER Content ===================
            ================================================ -->
         <?php include('header.php'); ?>
		 <!--/ HEADER Content  -->





            <!-- =================================================
            ================= CONTROLS Content ===================
            ================================================== -->
           <?php include('menu.php'); ?>
		   <!--/ CONTROLS Content -->




            <!-- ====================================================
            ================= CONTENT ===============================
            ===================================================== -->
            <section id="content">

                <div class="page page-ui-modals">

                  

                    <!-- row -->
                    <div class="row">
                        <!-- col -->
                        <div class="col-md-12">
 <section class="tile">

                                <!-- tile header -->
                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Dashboard</strong></h1>                                    
                                    
                                    <?php
                                    $querys=mysqli_query($con,"SELECT * FROM purchase where status IN(1,2,3,4,5) AND priority='1' ORDER BY id DESC"); 
                                    $normal=mysqli_num_rows($querys);
                                    
                                    $querys=mysqli_query($con,"SELECT * FROM purchase where status IN(1,2,3,4,5) AND priority='2' ORDER BY id DESC"); 
                                    $urgent=mysqli_num_rows($querys);
                                    ?>
                                    &nbsp;&nbsp;&nbsp;
                                    <a href="purchase.php?priority=2"> <b  class="blink" style="color:crimson">Urgent : <?php echo $urgent;?></b> </a>
                                     &nbsp;&nbsp;&nbsp;
                                    <a href="purchase.php?priority=1"><b  style="color:green">Normal : <?php echo $normal;?></b> 
                                    
                                    <ul class="controls">
                                        <li class="dropdown">

                                            <a role="button" tabindex="0" class="dropdown-toggle settings" data-toggle="dropdown">
                                                <i class="fa fa-cog"></i>
                                                <i class="fa fa-spinner fa-spin"></i>
                                            </a>

                                            <ul class="dropdown-menu pull-right with-arrow animated littleFadeInUp">
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-toggle">
                                                        <span class="minimize"><i class="fa fa-angle-down"></i>&nbsp;&nbsp;&nbsp;Minimize</span>
                                                        <span class="expand"><i class="fa fa-angle-up"></i>&nbsp;&nbsp;&nbsp;Expand</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-refresh">
                                                        <i class="fa fa-refresh"></i> Refresh
                                                    </a>
                                                </li>
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-fullscreen">
                                                        <i class="fa fa-expand"></i> Fullscreen
                                                    </a>
                                                </li>
                                            </ul>

                                        </li>
                                        <li class="remove"><a role="button" tabindex="0" class="tile-close"><i class="fa fa-times"></i></a></li>
                                    </ul>
                                </div>
                                <!-- /tile header -->
                                <!-- tile body -->
                                <div class="tile-body">
                                    
                                    <div class="row">
                                    <!-- col -->
                                    <div class="col-md-12">
                                        <?php
                                        // ====================== PURCHASE STATUS DASHBOARD ======================
                                        
                                        $status_qry = mysqli_query($con,"
                                        SELECT
                                            ps.status,
                                            ps.status_name,
                                            COUNT(p.id) AS total
                                        FROM purchase_status ps
                                        LEFT JOIN purchase p ON p.status = ps.status
                                        GROUP BY ps.status, ps.status_name
                                        ORDER BY ps.status
                                        ");
                                        
                                        $total_purchase = mysqli_fetch_assoc(
                                            mysqli_query($con,"SELECT COUNT(*) AS total FROM purchase")
                                        );
                                        
                                        $colors = [
                                            1 => 'linear-gradient(135deg,#4facfe,#00f2fe)', // Raised
                                            2 => 'linear-gradient(135deg,#667eea,#764ba2)', // PM Approved
                                            3 => 'linear-gradient(135deg,#f093fb,#f5576c)', // Admin Approved
                                            4 => 'linear-gradient(135deg,#43e97b,#38f9d7)', // Quotation
                                            5 => 'linear-gradient(135deg,#fa709a,#fee140)', // PO Issued
                                            6 => 'linear-gradient(135deg,#30cfd0,#330867)', // PO Approved
                                            7 => 'linear-gradient(135deg,#f6d365,#fda085)', // Delivery
                                            8 => 'linear-gradient(135deg,#11998e,#38ef7d)'  // Completed
                                        ];
                                        
                                        $icons = [
                                            1 => 'fa-file-circle-plus',
                                            2 => 'fa-user-check',
                                            3 => 'fa-shield-halved',
                                            4 => 'fa-file-invoice',
                                            5 => 'fa-file-signature',
                                            6 => 'fa-circle-check',
                                            7 => 'fa-truck-fast',
                                            8 => 'fa-trophy'
                                        ];
                                        ?>
                                    
                                                <div class="dashboard-container" style="padding:12px;">

                                                    <?php
                                                    while($row=mysqli_fetch_assoc($status_qry))
                                                    {
                                                        $color = $colors[$row['status']] ?? 'linear-gradient(135deg,#6c757d,#495057)';
                                                        $icon  = $icons[$row['status']] ?? 'fa-circle';
                                                    
                                                    ?>
                                                    
                                                        <a href="purchase.php?status=<?php echo $row['status']; ?>" target="_blank" style="text-decoration:none;">
                                                        
                                                            <div class="dash-card" style="background:<?php echo $color; ?>">
                                                        
                                                                <div class="dash-icon">
                                                                    <i class="fa-solid <?php echo $icon; ?>"></i>
                                                                </div>
                                                        
                                                                <div class="dash-content">
                                                                    <h2><?php echo $row['total']; ?></h2>
                                                                    <h4><?php echo strtoupper($row['status_name']); ?></h4>
                                                                </div>
                                                        
                                                            </div>
                                                        
                                                        </a>
                                                    
                                                    <?php } ?>
                                                    
                                                    </div>
                                            
                                    </div>
                                
                                    <table class="table table-custom" id="advanced-usae">
                                        <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Date</th>
                                            <th>Required Date</th>
                                            <th>Indent No</th>
                                            <th>Priority</th>
                                            <th>Purpose</th>
                                            <th>Status</th>
                                            <th align="center">Raised By</th>
                                            <th align="center">PM/PD Approval</th>
                                            <th align="center">Quote</th>	
                							<th align="center">Options</th>	
						               </tr>
						               <tr class="filters">

                                            <th></th>
                                        
                                            <th><input type="text" class="column-search" placeholder="Date"></th>
                                        
                                            <th><input type="text" class="column-search" placeholder="Required Date"></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                        
                                        
                                            <th><select class="column-search" style="width: 150px;"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th><select class="column-search"><option value="">All</option></select></th>
                                        
                                            <th></th>
                                        
                                        </tr>
                                        </thead>
										<tbody>
                                        <?php  $sno="1";
$emp_network=$_COOKIE["emp_network"];
								
$querys=mysqli_query($con,"SELECT * FROM purchase where status IN(1,2,3,4,5) ORDER BY id DESC"); 
//$querys=mysqli_query($con,"SELECT * FROM purchase ORDER BY id DESC");
WHILE($rows=mysqli_fetch_array($querys)){
$id=$rows['id'];$p_id=$rows['id'];
$dated=$rows['dated']; 
$site=$rows['site'];
$purchase_no=$rows['purchase_no']; $required_date=$rows['required_date']; 
$notes=$rows['notes']; 
$status=$rows['status']; 
$created_by=$rows['created_by'];
$product_type=$rows['product_type'];
$created_at=$rows['created_at']; 
$pm_approval=$rows['pm_approval']; 
$pm_approved_by=$rows['pm_approved_by']; 
$pm_approved_on=$rows['pm_approved_on']; 
$tender_approval=$rows['tender_approval']; 
$tender_approved_by=$rows['tender_approved_by']; 
$tender_approved_on=$rows['tender_approved_on']; 
$purchase_approval=$rows['purchase_approval']; 
$purchase_approved_by=$rows['purchase_approved_by']; 
$purchase_approved_on=$rows['purchase_approved_on'];
$md_approval=$rows['md_approval'];$material=$rows['material'];
$md_approved_by=$rows['md_approved_by'];
$md_approved_on=$rows['md_approved_on'];
$priority=$rows['priority']; 

?>					
<tr>
<td><?php echo $sno;$sno=$sno+1;?></td>
<td><?php echo display_date($dated);?></td>
<td><?php echo display_date($required_date);?></td>
<td><?php echo $purchase_no;?></td>
<td><b  class="<?php if($priority == 2) echo 'blink'; ?>"  style="color:<?php echo display_priority_color($priority);?>"><?php echo display_priority($priority);?></b></td>
<td><?php echo $notes;?></td>
<td><?php echo display_status($status);?></td>
<td align="center"><?php echo display_employee($created_by);?><br><i style="font-size: 11px;"><?php echo display_datetime($created_at);?></i></td>
<td align="center"> 
    <?php if($pm_approval==0){ echo "<img src='assets/images/red.png' style='height:17px;width:17px;'>"; }else{ echo "<img src='assets/images/green.png' style='height:17px;width:17px;'>"; } ?> 
    <br><i style="font-size: 11px;"><?php echo display_datetime($pm_approved_on);?>
</td> 

<th align="center"><a class="btn btn-info btn-xs" href="add_quote.php?p_id=<?php echo $id;?>">Quote</a></th>
<th align="center"><a class="btn btn-danger btn-xs" href="add_purchase.php?p_id=<?php echo $id;?>">View Items</a></th>
</tr>
<?php  } ?>
		
		

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /tile body -->

                            </section>
                        
                            </div>
                        <!-- /col -->
                    </div>
                    <!-- /row -->


                </div>
                
            </section>
            <!--/ CONTENT -->





        </div>
        <!--/ Application Content -->



        <!-- Modal -->
        

    
        <!-- ============================================
        ============== Vendor JavaScripts ===============
        ============================================= -->
        <script src="assets/jquery.min.js"></script>
        <script>window.jQuery || document.write('<script src="assets/js/vendor/jquery/jquery-1.11.2.min.js"><\/script>')</script>

        <script src="assets/js/vendor/bootstrap/bootstrap.min.js"></script>

        <script src="assets/js/vendor/jRespond/jRespond.min.js"></script>

        <script src="assets/js/vendor/sparkline/jquery.sparkline.min.js"></script>

        <script src="assets/js/vendor/slimscroll/jquery.slimscroll.min.js"></script>

        <script src="assets/js/vendor/animsition/js/jquery.animsition.min.js"></script>

        <script src="assets/js/vendor/screenfull/screenfull.min.js"></script>
        <!--/ vendor javascripts -->


        <script src="assets/js/vendor/datatables/js/jquery.dataTables.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/Responsive/js/dataTables.responsive.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/ColVis/js/dataTables.colVis.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
        <script src="assets/js/vendor/datatables/extensions/dataTables.bootstrap.js"></script>



        <!-- ============================================
        ============== Custom JavaScripts ===============
        ============================================= -->
        <script src="assets/js/main.js"></script>
        <!--/ custom javascripts -->


        <script>
            $(document).ready(function () {

                    if ($.fn.DataTable.isDataTable('#advanced-usae')) {
                        $('#advanced-usae').DataTable().destroy();
                    }
                
                    var table = $('#advanced-usae').DataTable({
                        pageLength: -1,
                        orderCellsTop: true,
                        fixedHeader: true,
                        destroy: true,
                
                        columnDefs: [
                            {
                                targets: [9,10],
                                orderable: false
                            }
                        ]
                    });
                
                    // Text Filters
                    $('#advanced-usae thead tr.filters input').on('keyup change', function () {
                
                        var index = $(this).closest('th').index();
                
                        table.column(index)
                            .search(this.value)
                            .draw();
                    });
                
                    // Dropdown Filters
                    table.columns().every(function () {
                
                        var column = this;
                        var index = column.index();
                
                        var select = $('#advanced-usae thead tr.filters th')
                            .eq(index)
                            .find('select');
                
                        if (select.length) {
                
                            var uniqueData = [];
                
                            column.data().unique().sort().each(function (d) {
                
                                d = $('<div>').html(d).text().trim();
                
                                if (d !== '' && $.inArray(d, uniqueData) === -1) {
                                    uniqueData.push(d);
                                }
                
                            });
                
                            $.each(uniqueData, function (i, val) {
                                select.append(
                                    '<option value="' + val + '">' + val + '</option>'
                                );
                            });
                
                            select.on('change', function () {
                
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                
                                column.search(
                                    val ? '^' + val + '$' : '',
                                    true,
                                    false
                                ).draw();
                
                            });
                
                        }
                
                    });
                
                });
        </script>

        <!-- ===============================================
        ============== Page Specific Scripts ===============
        ================================================ -->
        <script>
            $(window).load(function(){

            });
        </script>
        <!--/ Page Specific Scripts -->

    </body>
</html>

