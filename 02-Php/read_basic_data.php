<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");

// debug 用
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// db setup
include_once("../../AA_include/inc_db.php");
$mysqli = new mysqli($mydb_ip,$mydb_user,$mydb_pass,$mydb_db);
$mysqli->query("set names 'utf8';");

// 處存建物基本資料(樓層，戶數，地址等)
$data = []; 

$sql = "SELECT `AA_no1` FROM `AA_basic_case` WHERE `AA_platform_code` = 'AA22'" ; // 抓地址(璞真合和)
if($result = $mysqli->query($sql)){
    $row_num = mysqli_num_rows($result);
    if($row_num>0){
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $rows[0]['AA_no1'] = json_decode($rows[0]['AA_no1'],true);
        foreach ($rows[0]['AA_no1'] as $key => $value) {
            if($value[5] == "公設"){
                $value[5] = "00";
            }
            $data[] = array(
                'underFloor' => $value[3],
                'building' => $value[0],
                'floorStart' => $value[1],
                'floorFinish' => $value[2],
                'householdAmount' => "",
                'household' => $value[5],
                'upFloor' => $value[4],
                'address' => $value[6],
            );
        }
    }
}


print_r(json_encode($data));

?>