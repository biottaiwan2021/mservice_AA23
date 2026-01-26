<?php 
header ("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
ini_set('memory_limit', '4096M');
include_once("../../AA_include/inc_db.php");
$mysqli = new mysqli($mydb_ip,$mydb_user,$mydb_pass,$mydb_db);
$mysqli->query("set names 'utf8';");

$case_name = $_GET['case_name'];
if(preg_match('/F/i',$_GET['floor'])){
	$floor = substr('L'.substr('0'.$_GET['floor'],-3),0,3);
}else{
	$floor = $_GET['floor'];
}
$area = $_GET['area'];

$data1 = ['其它'];

$sql = "SELECT * FROM `BIM_AA22` WHERE `AA_area` = '". $area ."'" ;
if($result = $mysqli->query($sql)){
	$row_num = mysqli_num_rows($result);
	if($row_num>0){
		$rows = $result->fetch_all(MYSQLI_ASSOC);
		foreach($rows as $row){
			if(preg_match('/'.$floor.'/i',$row['AA_floor'])){
				if(!(in_array($row['AA_equip_name'], $data1))){
					$data1[] = $row['AA_equip_name'];
				}
			}	
		}
	}
}

print_r(json_encode($data1));

?>