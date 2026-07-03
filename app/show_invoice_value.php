<?php
$supplier_id = $_GET['supplier_id'];
$q = $_GET['q'];
include '../connection.php';include '../functions.php';

$q = mysqli_real_escape_string($con, $q);
$supplier_id = mysqli_real_escape_string($con, $supplier_id);

$query = mysqli_query($con,"
    SELECT id
    FROM inward 
    WHERE remarks = '$q' AND supplier_id = '$supplier_id'
");

if(mysqli_num_rows($query) > 0)
{
    echo "exists";
}
else
{
    echo "not_exists";
}

?>