<?php include('connection.php'); include('functions.php');
$today=date("Y-m-d");
$timed=date("h:i:sa");
$datetime= date('Y/m/d h:i:sa', time());
$ip=$_SERVER['REMOTE_ADDR'];


if(isset($_POST['login']))
{
    $fin_year=1;
$username=$_POST['username'];
$password=$_POST['password'];
$der="SELECT * from employee where mobile_no='$username' AND password='$password' AND status=1";
$ins=mysqli_query($con,$der);
$cnt=mysqli_num_rows($ins);
if($cnt=="0")
{ 
echo "<script type='text/javascript'>\n"; 
echo "alert('Please Enter Valid Username & password');\n"; 
echo 'window.location.href = "index.html";';
echo "</script>"; 
}
else
{
WHILE($rows=mysqli_fetch_array($ins)){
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
		setcookie("login_id", $emp_id);
		setcookie("emp_desig", $emp_desig);
		setcookie("emp_department", $emp_department);
		setcookie("emp_network", $network);
		setcookie("emp_network_code", $network_code);
		setcookie("choosen_fin_year", $fin_year);
        $from_date="2020-04-01";
        $to_date="2021-03-31";
		setcookie("fin_year_from", $from_date);
		setcookie("fin_year_to", $to_date);

echo "<script type='text/javascript'>\n"; 
echo 'window.location.href = "dashboard.php";';
echo "</script>"; 

}
}

}

?>