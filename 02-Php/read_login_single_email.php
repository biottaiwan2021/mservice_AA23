<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


require_once "/var/www/html/vendor/autoload.php"; // Google
$client = new \Google_Client();//建立 client
$client->setApplicationName("mySheet");

$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);//使用 google sheets api
$client->setAccessType('offline');

$client->setAuthConfig('ici-biot-secret-key1.json');//這邊要設定的是你下載下來的金鑰檔
$sheets = new \Google_Service_Sheets($client);//以下是建立存取 google sheets 的範例
$spreadsheetId = '1GYW4rjSwmJll0L8iTBudxcGH5ab0wh9voIjVBrelKxM';//AA璞真建設-基本資料及角色權限0723


$name = $_GET['name'];
$case = $_GET['case'];

$arr = array();
$range = "住戶權限總表00!B2:AT1000";
$response = $sheets->spreadsheets_values->get($spreadsheetId,$range,['majorDimension' => 'ROWS']);
$values = $response->getValues();
$num = 1;
if (empty($values)) {
    print "No data found.\n";
} else {
	foreach($values as $row){
		if($row[3]==$name && $row[0]==$case){
			$arr[] = array(
			'name' => $row[3], // 姓名
			'character' => $row[9], // 角色
			'pc_account' => $row[4], // 電腦帳號
			'pc_pass' => $row[5], // 電腦密碼
			'app_account' => $row[6], // app帳號
			'app_pass' => $row[7], // app密碼
			'case' => $row[10], // app密碼
			);
		}
	}
}
print_r(json_encode($arr));



?>