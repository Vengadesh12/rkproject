<?php
include('connection.php');include('functions.php');


// $queryss=mysqli_query($con,"SELECT * FROM vt_entries ORDER BY id ASC");
// WHILE($rows=mysqli_fetch_array($queryss)){
// $id=$rows['id'];
// $vt_id=$rows['vt_id'];

//     $queryssss=mysqli_query($con,"SELECT * FROM vehcile_transfers where id='$vt_id' ORDER BY id ASC");
//     WHILE($rows=mysqli_fetch_array($queryssss)){
//     $transfer_to=$rows['transfer_to'];
//     }

//     $update=mysqli_query($con,"UPDATE vt_entries SET network='$transfer_to' where id='$id'");

// }


$queryss=mysqli_query($con,"SELECT * FROM vehicle_acc ORDER BY id ASC");
WHILE($rows=mysqli_fetch_array($queryss)){
$id=$rows['id'];
$rid=$rows['rid'];

    $queryssc=mysqli_query($con,"SELECT * FROM vehicle_selection where id='$rid' ORDER BY id ASC");
    WHILE($rows=mysqli_fetch_array($queryssc)){
    $network=$rows['network'];
    }
    $update=mysqli_query($con,"UPDATE vehicle_acc SET network='$network'");
}
?>
