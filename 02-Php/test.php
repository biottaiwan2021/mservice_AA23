<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
ini_set('max_execution_time', '600'); //300 seconds = 5 minutes
ini_set ('memory_limit', '4096M');  
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set("Asia/Taipei");
require '/var/www/html/vendor/autoload.php';
include_once("/var/www/html/ici/ap/AA_include/inc_db.php");

$mysqli = new mysqli($mydb_ip,$mydb_user,$mydb_pass,$mydb_db);
$mysqli->query("set names 'utf8';");

$time = date("Y-m-d H:i");

$client = new \Google_Client();//建立 client
$client->setApplicationName("mySheet");
$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);//使用 google sheets api
$client->setAccessType('offline');
$client->setAuthConfig('ici-biot-secret-key1.json');//這邊要設定的是你下載下來的金鑰檔
$sheets = new \Google_Service_Sheets($client);//以下是建立存取 google sheets 的範例

$data = [];

$sql = 'SELECT * FROM `AA07_sales_platform` WHERE sales_case_number = "AA07" ORDER BY `sales_id` ASC';
$result = $mysqli->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);

function find_a2($x) {
  $a1 = ['ali.wang','cwctw','ben','wenyuan','jason_huang','ken','chienchun_wang','kiwi_lee','menglin.hsu','johnny','sandyho','randy_wang','amy','pass'];
  $a2 = ['王小莉','周文琪','陳文賓','蔡文淵','黃桔堂','許福祿','王千純','李其曄','徐夢麟','郭光宜','何佩珊','汪家玗','廠商','廠商'];
  $key = array_search($x, $a1);
  // if($key==false)
  //   $data = '';
  // }else{
  //   $data = $a2[$key];
  // }
    if ($key !== false) {
        $data = $a2[$key];
    } else {
        $data = '';
    }
  return $data;
}

function find_case($x) {
  $a1 = ['AA01','AA02','AA04','AA06','AA07','AA08','AA09','AA10'];
  $a2 = ['碧湖畔','璞真慶城','璞真作','璞真仰睦','勤耕延吉','璞真永吉','勤美之森','IHG飯店'];
  $key = array_search($x, $a1);
  // if($key==false)
  //   $data = '';
  // }else{
  //   $data = $a2[$key];
  // }
    if ($key !== false) {
        $data = $a2[$key];
    } else {
        $data = '';
    }
  return $data;
}

foreach ($rows as $key => $value) {

	$status = '';
    if($value['sales_CR_status']=='已完成'){
          $status = '派修判斷';
        }
    if($value['sales_DO_status']=='已完成'){
          $status = '修繕指派';
        }
    if($value['sales_RA_status']=='已完成'){
          $status = '廠商聯繫';
        }
    if($value['sales_AC_status']=='已完成'){
          $status = '費用簽核';
        }
    if($value['sales_CM_status']=='已完成'){
          $status = '修繕作業';
        }
    if($value['sales_AM_status']=='已完成' && $value['sales_FM_status']=='已完成'){
          $status = '結案留存';
        }

	$data[] = [$status, // 2
		$value['sales_case_number']."-".$value['sales_list_number']."-".$value['sales_list_number2'], // 3
		find_case($value['sales_case_number']), // 4
		$value['sales_CR_date'], // 5
		$value['sales_CR_time'], // 6
		$value['sales_CR_address'], // 7
		$value['sales_CR_apply'], // 8
		$value['sales_CR_account'], // 9
		$value['sales_CR_contact'], // 10
		$value['sales_CR_contact_phone'], // 11
		$value['sales_CR_description'], // 12
		$value['sales_CR_floor'], // 13
		$value['sales_CR_area'], // 14
		'派修判斷', // 15
		$value['sales_DO_BH_date'], // 16
		$value['sales_DO_BH_time'], // 17
		find_a2($value['sales_DO_BH_account']), // 18
		$value['sales_DO_BH_account'], // 19
		$value['sales_DO_BH_dealwith'], // 20
		$value['sales_DO_BH_type'], // 21
		$value['sales_DO_BH_item'], // 22
		$value['sales_DO_BH_equipment'], // 23
		$value['sales_DO_BH_note'], // 24
		$value['sales_DO_status'], // 25
		'', // 26
		'', // 27
		'', // 28
		'', // 29
		'', // 30
		'', // 31
		'', // 32
		'', // 33
		'', // 34
		'', // 35
		'', // 36


		'確認成案', // 37
		$value['sales_DO_BE_date'], // 38
		$value['sales_DO_BE_time'], // 39
		find_a2($value['sales_DO_BE_account']), // 40
		$value['sales_DO_BE_account'], // 41
		$value['sales_DO_BE'], // 42
		$value['sales_DO_status'], // 43
		'修繕指派', // 44
		$value['sales_RA_SH_date'], // 45
		$value['sales_RA_SH_time'], // 46
		find_a2($value['sales_RA_SH_account']), // 47
		$value['sales_RA_SH_account'], // 48
		$value['sales_RA_SH_handle'], // 49
		$value['sales_RA_SH_handle'], // 50
		$value['sales_RA_SH_note'], // 51
		$value['sales_RA_status'], // 52
		'廠商聯繫', // 53
		$value['sales_AC_apply_date'], // 54
		$value['sales_AC_apply_time'], // 55
		find_a2($value['sales_AC_apply_account']), // 56
		$value['sales_AC_apply_account'], // 57
		$value['sales_AC_apply'], // 58
		$value['sales_AC_apply_inform'], // 59
		$value['sales_AC_apply_deadline'], // 60
		$value['sales_AC_apply_file_upload'], // 61
		$value['sales_AC_apply_company_name'], // 62
		$value['sales_AC_apply_company_phone'], // 63
		'', // 64
		$value['sales_AC_apply_company_email'], // 65
		'', // 66
		'', // 67
		$value["sales_AC_VE_survey"], // 68
		'', // 69
		'', // 70
		'', // 71
		'', // 72
		'', // 73
		'', // 74

		'建工派員判斷', // 75
		$value['sales_AC_apply_supervisor_date'], // 
		$value['sales_AC_apply_supervisor_time'], // 
		find_a2($value['sales_AC_apply_supervisor_account']), // 
		$value['sales_AC_apply_supervisor_account'], // 
		$value['sales_AC_apply_supervisor'], // 80
		'售服派員判斷', // 81
		$value['sales_AC_SS_date'], // 
		$value['sales_AC_SS_time'], // 
		find_a2($value['sales_AC_SS_account']), // 
		$value['sales_AC_SS_account'], // 
		$value['sales_AC_SS'], // 86
		'廠商報價', // 87
		$value['sales_AC_VE_date'], // 
		$value['sales_AC_VE_time'], // 
		'', // 
		find_a2($value['sales_AC_VE_account']), // 
		$value['sales_AC_VE_account'], // 
		$value['sales_AC_VE_note'], // 
		'', // 
		'', // 
		$value['sales_AC_VE_cost'], // 
		'', // 
		'', // 
		$value['sales_AC_VE_survey'], // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 106
		
		'費用簽核', // 107
		$value['sales_CM_apply_date'], // 
		$value['sales_CM_apply_time'], // 
		find_a2($value['sales_CM_apply_account']), // 
		$value['sales_CM_apply_account'], // 
		$value['sales_CM_apply'], // 
		$value['sales_CM_discuss_money'], // 
		$value['sales_CM_apply_supervisor'], // 
		$value['sales_CM_note'], // 115
		'費用核示', // 116
		$value['sales_CM_DM_date'], // 
		$value['sales_CM_DM_time'], // 
		find_a2($value['sales_CM_DM_account']), // 
		$value['sales_CM_DM_account'], // 
		$value['sales_CM_DM'], // 
		$value['sales_CM_DM_confirm'], // 
		$value['sales_CM_DM_note'], // 123
		'通知修繕', // 124
		$value['sales_CM_GM_date'], // 
		$value['sales_CM_GM_time'], // 
		find_a2($value['sales_CM_GM_account']), // 
		$value['sales_CM_GM_account'], // 
		$value['sales_CM_GM'], // 129
		'修繕回報', // 130
		$value['sales_AM_VE_date'], // 
		$value['sales_AM_VE_time'], // 
		'', // 
		'', // 
		$value['sales_AM_VE_account'], // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		'', // 
		$value['sales_AM_VE_confirm'], // 148
		'修繕確認', // 149
		$value['sales_AM_apply_date'], // 
		$value['sales_AM_apply_time'], // 
		find_a2($value['sales_AM_apply_account']), // 
		$value['sales_AM_apply_account'], // 
		$value['sales_AM_apply'], // 
		$value['sales_AM_apply_confirm'], // 155
		'結案留存', // 156
		$value['sales_AM_BH_date'], // 
		$value['sales_AM_BH_time'], // 
		find_a2($value['sales_AM_BH_account']), // 
		$value['sales_AM_BH_account'], // 
		$value['sales_AM_BH'], // 
		$value['sales_AM_BH_note'], // 162
		'申請刪單', // 163
		$value['sales_AP'], // 
		$value['sales_AP'], // 
		'', // 
		'', // 
		'', // 
		'確認刪單', // 169
		'', // 
		'', // 
		'', // 173
	];
}

$spreadsheetId = '1yjnNnmK51jYqmdC4645c6p-v_oeZJqxWho33RUyoigo';//AA12-一方璞真售服修繕歷史紀錄

$clearRange = '總表!B3:FQ500';
$requestBody = new Google_Service_Sheets_ClearValuesRequest();
$response = $sheets->spreadsheets_values->clear($spreadsheetId, $clearRange, $requestBody);

$updateRange = '總表!B3:FQ500';
$updateBody = new \Google_Service_Sheets_ValueRange([
	'range' => $updateRange,
	'majorDimension' => 'ROWS',
	'values' => $data,
]);

$sheets->spreadsheets_values->update(
	$spreadsheetId,
	$updateRange,
	$updateBody,
	['valueInputOption' => 'USER_ENTERED']
);

// print_r(json_encode($data));

$mysqli->close();



?>