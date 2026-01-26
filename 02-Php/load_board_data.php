<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");

// debug 用
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "/var/www/html/vendor/autoload.php"; // Google
$client = new \Google_Client();//建立 client
$client->setApplicationName("mySheet");

$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);//使用 google sheets api
$client->setAccessType('offline');

$client->setAuthConfig('ici-biot-secret-key1.json');//這邊要設定的是你下載下來的金鑰檔
$sheets = new \Google_Service_Sheets($client);//以下是建立存取 google sheets 的範例
$spreadsheetId = '1JlpJPyBkBhJM4UNdOSHOyGl_2iyILEcIfR2turprIRc';//AA22-通知管理(目前舊的資料為榮華)
$range = "叫修平台-一般公告!E2:G100";
$response = $sheets->spreadsheets_values->get($spreadsheetId,$range);
$values = $response->getValues();
$num = 1;
$arr = [];
 if (empty($values)) {
    print "No data found.\n";
} else {
    foreach($values as $row){
    	if($row[0]!=''){
    		$arr[] = $row;
    	}	
    }
}

print_r(json_encode($arr));
?>