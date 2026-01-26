<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
// debug 用
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('max_execution_time', '600'); //300 seconds = 5 minutes
ini_set ('memory_limit', '4096M');  
require '/var/www/html/vendor/autoload.php';

$client = new \Google_Client();//建立 client
$client->setApplicationName("mySheet");
$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);//使用 google sheets api
$client->setAccessType('offline');
$client->setAuthConfig('ici-biot-secret-key1.json');//這邊要設定的是你下載下來的金鑰檔
$sheets = new \Google_Service_Sheets($client);//以下是建立存取 google sheets 的範例

try{

	$spreadsheetId = "1D7FhEzTWOVXSvFTKmMGIPoHLAS3mGmzbI801d_Z1fr4";//AA22-系統維護通知設定
	$arr1 = [];
	$range = "維護通知!A2:B";
	$response = $sheets->spreadsheets_values->get($spreadsheetId,$range);
	$result = $response->getValues();
	if(!(is_null($result))){
		if(isset($result[0][0])){
			if($result[0][0] == 'TRUE'){
				if(isset($result[0][1])){
					if($result[0][1] != ''){
						print_r(json_encode($result[0][1]));
					}
				}
			}
		}
	}
}catch(Exception $e){
  echo $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile();
}



?>