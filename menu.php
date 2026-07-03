   <div id="controls">
              <!-- ================================================
                ================= SIDEBAR Content ===================
                ================================================= -->
                <aside id="sidebar">


                    <div id="sidebar-wrap">

                        <div class="panel-group slim-scroll" role="tablist">
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" href="#sidebarNav">
                                            Navigation <i class="fa fa-angle-up"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div id="sidebarNav" class="panel-collapse collapse in" role="tabpanel">
                                    <div class="panel-body">
                                
                                
                                
                                    <?php
                                    $uri = $_SERVER['REQUEST_URI'];
                                    $file_name = basename(parse_url($uri, PHP_URL_PATH));
                                    ?>

                                        <!-- ===================================================
                                        ================= NAVIGATION Content ===================
                                        ==================================================== -->
                                        <ul id="navigation">
                                            <li <?php if($file_name=="dashboard.php"){ ?>class="active"<?php } ?>   ><a href="dashboard.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
                                            
                                            <li <?php if($file_name=="network_type.php" || $file_name=="network.php"){ ?>class="active"<?php } ?>>
                                                <a role="button" tabindex="0"><i class="fa fa-magic"></i> <span>Masters</span></a>
                                                <ul>
												
											    <li <?php if($file_name=="network_type.php"){ ?>class="active"<?php } ?>><a href="network_type.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Site Type</a></li>
                                                            <li <?php if($file_name=="network.php"){ ?>class="active"<?php } ?>><a href="network.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Site</a></li>
                                                            
                                                             
                                                             <li <?php if($file_name=="category.php"){ ?>class="active"<?php } ?>><a href="category.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Item Category</a></li>
                                                             <li <?php if($file_name=="uom.php"){ ?>class="active"<?php } ?>><a href="uom.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Item UOM</a></li>
                                                             <li <?php if($file_name=="item.php"){ ?>class="active"<?php } ?>><a href="item.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Item Master</a></li>
                                                             <li <?php if($file_name=="work_master.php"){ ?>class="active"<?php } ?>><a href="work_master.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Work Master</a></li>
                                                             <li <?php if($file_name=="labour_type.php"){ ?>class="active"<?php } ?>><a href="labour_type.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Labour Type</a></li>
                                                             <li <?php if($file_name=="vehicle_type.php"){ ?>class="active"<?php } ?>><a href="vehicle_type.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Vehicle Type</a></li>
                                                             <li <?php if($file_name=="trucks.php"){ ?>class="active"<?php } ?>><a href="trucks.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Trucks</a></li>
                                                             <li <?php if($file_name=="filling_stations.php"){ ?>class="active"<?php } ?>><a href="filling_stations.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Filling Stations</a></li>
                                                             <li <?php if($file_name=="expenses_master.php"){ ?>class="active"<?php } ?>><a href="expenses_master.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Expenses Master</a></li>
                                                    
                                                 </ul>
                                            </li>
                                            
                                            <li <?php if($file_name=="department.php" || $file_name=="designation.php" || $file_name=="employee.php" || $file_name=="pages.php"){ ?>class="active"<?php } ?>>
                                                        <a role="button" tabindex="0"><i class="fa fa-caret-right"></i>People</a>
                                                        <ul>
                                                            <li <?php if($file_name=="department.php"){ ?>class="active"<?php } ?>><a href="department.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Department</a></li>
                                                            <li <?php if($file_name=="designation.php"){ ?>class="active"<?php } ?>><a href="designation.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Designation</a></li>
                                                            <li <?php if($file_name=="client.php"){ ?>class="active"<?php } ?>><a href="client.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Client</a></li>
                                                             <li <?php if($file_name=="suppliers.php"){ ?>class="active"<?php } ?>><a href="suppliers.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Suppliers</a></li>
                                                             <li <?php if($file_name=="labourer.php"){ ?>class="active"<?php } ?>><a href="labourer.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Labourer</a></li>
                                                             
                                                        </li>
                                                        <li <?php if($file_name=="employee.php"){ ?>class="active"<?php } ?>><a href="employee.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Employee</a></li>
                                                           <li <?php if($file_name=="pages.php"){ ?>class="active"<?php } ?>><a href="pages.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Pages</a></li>
                                                        </ul>
                                                    </li>
                                                    
                                                    
                                                    <li <?php if($file_name=="purchase.php" || $file_name=="add_purchase.php" || $file_name=="purchase_order.php" || $file_name=="inward.php"){ ?>class="active"<?php } ?>>
                                                        <a role="button" tabindex="0"><i class="fa fa-magic"></i> <span>Purchase</span></a>
                                                        <ul>
        												
        											    <li <?php if($file_name=="purchase.php"){ ?>class="active"<?php } ?>><a href="purchase.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Purchase Indent</a></li>
                                                        <li <?php if($file_name=="purchase_order.php"){ ?>class="active"<?php } ?>><a href="purchase_order.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Purchase Order</a></li>
                                                        <li <?php if($file_name=="purchase_p.php"){ ?>class="active"<?php } ?>><a href="purchase_p.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Purchase Entries</a></li>
                                                         </ul>
                                                    </li>
                                                    
                                                    <li <?php if($file_name=="labour_e.php"){ ?>class="active"<?php } ?>>
                                                        <a role="button" tabindex="0"><i class="fa fa-magic"></i> <span>Labourer</span></a>
                                                        <ul>
                                                        <li <?php if($file_name=="labour_e.php"){ ?>class="active"<?php } ?>><a href="labour_e.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Labourer Entry</a></li>
                                                         <li <?php if($file_name=="labour_bills.php"){ ?>class="active"<?php } ?>><a href="labour_bills.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Labourer Bills</a></li>
        												   </ul>
                                                    </li>
                                                    
                                                    <li <?php if($file_name=="stock.php"){ ?>class="active"<?php } ?>>
                                                        <a role="button" tabindex="0"><i class="fa fa-magic"></i> <span>Stock</span></a>
                                                        <ul>
                                                            <li <?php if($file_name=="inward.php"){ ?>class="active"<?php } ?>><a href="inward.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Inward</a></li>
                                                        <li <?php if($file_name=="outward.php"){ ?>class="active"<?php } ?>><a href="outward.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Outward</a></li>
                                                        <li <?php if($file_name=="stock_adjustments.php"){ ?>class="active"<?php } ?>><a href="stock_adjustments.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Stock Adjustments</a></li>
                                                         <li <?php if($file_name=="ho_stock.php"){ ?>class="active"<?php } ?>><a href="ho_stock.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>HO Stock</a></li>
                                                         <li <?php if($file_name=="stock_adjustments_non.php"){ ?>class="active"<?php } ?>><a href="stock_adjustments_non.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Stock Adjustments Non Tendered</a></li>
        												 <li <?php if($file_name=="stock_transfer.php"){ ?>class="active"<?php } ?>><a href="stock_transfer.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Stock Transfer</a></li>
        												 <li <?php if($file_name=="stock_transfer_non.php"){ ?>class="active"<?php } ?>><a href="stock_transfer.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Stock Transfer Non Tendered</a></li>
        												<li <?php if($file_name=="stock.php"){ ?>class="active"<?php } ?>><a href="stock.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Closing Stock</a></li>
                                                        </ul>
                                                    </li>
                                                    
                                                    <li <?php if($file_name=="site_stock_report.php"){ ?>class="active"<?php } ?>>
                                                        <a role="button" tabindex="0"><i class="fa fa-magic"></i> <span>Reports</span></a>
                                                        <ul>
                                                        <li <?php if($file_name=="po_report.php"){ ?>class="active"<?php } ?>><a href="po_report.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>PO Report</a></li>
                                                        <li <?php if($file_name=="site_stock_report.php"){ ?>class="active"<?php } ?>><a href="site_stock_report.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Site Closing Stock</a></li>
                                                        <li <?php if($file_name=="site_expenses_diff.php"){ ?>class="active"<?php } ?>><a href="site_expenses_diff.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Site Expenses Diffrence</a></li>
                                                        <li <?php if($file_name=="po_vs_inward.php"){ ?>class="active"<?php } ?>><a href="po_vs_inward.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>PO vs Inward Report</a></li>
                                                        <li <?php if($file_name=="due_payment_list.php"){ ?>class="active"<?php } ?>><a href="due_payment_list.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Due Payment List</a></li>
                                                        <li <?php if($file_name=="vendor_balance.php"){ ?>class="active"<?php } ?>><a href="vendor_balance.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Vendor balance Report</a></li>
                                                        <li <?php if($file_name=="unused_report.php"){ ?>class="active"<?php } ?>><a href="unused_report.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Unused Material Report</a></li>
                                                        <li <?php if($file_name=="po_pending_report.php"){ ?>class="active"<?php } ?>><a href="po_pending_report.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Pending Purchase Report</a></li>
                                                        <li <?php if($file_name=="tnt_report.php"){ ?>class="active"<?php } ?>><a href="tnt_report.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Tendered/Non Tendered Report</a></li>
                                                        <li <?php if($file_name=="labour_returnable_report.php"){ ?>class="active"<?php } ?>><a href="labour_returnable_report.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Labourer Retunnable Report</a></li>
                                                        <li <?php if($file_name=="purchase_history.php"){ ?>class="active"<?php } ?>><a href="purchase_history.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Purchase history</a></li>
                                                        </ul>
                                                    </li>
                                                      <li <?php if($file_name=="ledger.php"){ ?>class="active"<?php } ?>>
                                                        <a role="button" tabindex="0"><i class="fa fa-magic"></i> <span>Accounts</span></a>
                                                        <ul>
                                                        <li <?php if($file_name=="site_account.php"){ ?>class="active"<?php } ?>><a href="site_account.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Site Account</a></li>
                                                        <li <?php if($file_name=="site_expenses.php"){ ?>class="active"<?php } ?>><a href="site_expenses.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Site Expenses</a></li>
                                                        <li <?php if($file_name=="ledger.php"){ ?>class="active"<?php } ?>><a href="ledger.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Ledger</a></li>
                                                         <li <?php if($file_name=="ledger_lab.php"){ ?>class="active"<?php } ?>><a href="ledger_lab.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Ledger Labourer</a></li>
                                                          <li <?php if($file_name=="labourer_payment_request.php"){ ?>class="active"<?php } ?>><a href="labourer_payment_request.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Labourer Payment Request</a></li>
                                                        
                                                        </ul>
                                                    </li>
                                                    
                                                    <li <?php if($file_name=="daily_entries.php"){ ?>class="active"<?php } ?>>
                                                        <a role="button" tabindex="0"><i class="fa fa-magic"></i> <span>Transport</span></a>
                                                        <ul>
                                                        <li <?php if($file_name=="daily_entries.php"){ ?>class="active"<?php } ?>><a href="daily_entries.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Daily Entries</a></li>
                                                        <li <?php if($file_name=="daily_entries_report.php"){ ?>class="active"<?php } ?>><a href="daily_entries_report.php" role="button" tabindex="0"><i class="fa fa-caret-right"></i>Daily Entries Report</a></li>
                                                        </ul>
                                                    </li>
                                                
                                               
													
												
                                                    
                                                 </ul>
                                            </li>
                                                    
                                                 
                                          
                                                                                  </ul>
                                        <!--/ NAVIGATION Content -->


                                    </div>
                                </div>
                            </div>

                            
                          </div>

                    </div>


                </aside>
                <!--/ SIDEBAR Content -->

            </div>