<?php

include('../connection.php'); 

                                $query=mysqli_query($con,"SELECT * FROM trip_n where rtkm_master='' ORDER BY id DESC");
								WHILE($rows=mysqli_fetch_array($query)){
								    	$trip_id=$rows['id'];
								    echo $trip_id; echo "-"; echo "<br>";
								}