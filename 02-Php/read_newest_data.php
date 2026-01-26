<?php 
header ("Access-Control-Allow-Origin: *"); 
include_once("../../AA_include/inc_db.php");

$mysqli = new mysqli($mydb_ip,$mydb_user,$mydb_pass,$mydb_db);
$mysqli->query("set names 'utf8';");

$email = explode('@',$_GET['email'])[0]; // 取得@符號前的文字串
$case = $_GET['case'];
$sales_id = $_GET['sales_id'];

$sql = "select * from AA22_sales_platform where sales_CR_account='".$email."' and sales_case_number='" .$case. "'  and sales_id='" .$sales_id. "' order by sales_id DESC limit 1";
$result = $mysqli->query($sql);

$rows = array(); 
if(mysqli_num_rows($result) > 0){ 
	$rows = $result->fetch_all(MYSQLI_ASSOC);
}
print_r(json_encode($rows,true));


$mysqli->close();

?>