<?php include('../connection.php'); include('../functions.php');
$today=date("Y-m-d");
$timed=date("h:i:sa");
$datetime= date('Y/m/d h:i:sa', time());
$ip=$_SERVER['REMOTE_ADDR'];


if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];
$querys=mysqli_query($con,"SELECT * from employee where mobile_no='$username' AND password='$password' AND status=1");
$count=mysqli_num_rows($querys);
if($count=="0")
{
    echo "<script type='text/javascript'>\n"; 
    echo "alert('Worng Credentials');\n"; 
    echo 'window.location.href = "index.php";';
    echo "</script>"; 
}
else
{
    WHILE($rows=mysqli_fetch_array($querys)){

    $emp_id=$rows['id'];
    $emp_name=$rows['emp_name'];
    $emp_desig=$rows['designation'];
    $emp_department=$rows['department'];
    $network=$rows['network'];
    
    $queryui=mysqli_query($con,"SELECT * FROM network where id='$network'");
    WHILE($rows=mysqli_fetch_array($queryui)){
    $network_code=$rows['code'];
    }

    

		setcookie("emp_name", $emp_name);
		setcookie("emp_id", $emp_id);
		setcookie("emp_desig", $emp_desig);
		setcookie("mobile_app_login", 1);
		setcookie("company_id", $company_id);
		setcookie("emp_department", $emp_department);
		setcookie("emp_network", $network);
		setcookie("emp_network_code", $network_code);
		setcookie("company_name", "Neophron Tech");
        echo "<script type='text/javascript'>\n"; 
        echo "alert('Welcome');\n"; 
        echo 'window.location.href = "home.php";';
        echo "</script>"; 
    }
}

}

?>