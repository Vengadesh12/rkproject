<?php
$q = $_GET['q'];
include '../connection.php';include '../functions.php';
?>

                                <div class="col s12">
                                <div class="setting-box  center">
                                <lable style="color:black">Unit*</lable>
                                <input type="text" class="form-control" value="<?php echo display_item_unit($q);?>" readonly id="exampleInput">
                                </div></div>