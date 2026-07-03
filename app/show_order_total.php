<h4 style="color:crimson">
Total : <?php
$order_id = $_GET['order_id'];
include '../connection.php';
    $total=0;
                                    $queryas=mysqli_query($con,"SELECT SUM(total) as total FROM order_items where order_id='$order_id'");
                                    WHILE($rows=mysqli_fetch_array($queryas)){
                                    $total=$rows['total'];
                                    }
                                    $update=mysqli_query($con,"UPDATE orders SET total='$total' where id='$order_id'");
                                    echo $total;
                                    ?>
                                    </h4>