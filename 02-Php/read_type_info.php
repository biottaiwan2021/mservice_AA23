<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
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

	$data = ["","",""];

	$spreadsheetId = "1SIXxfeZOyGSUGA2v7D4KfVy1ueTyi-mnKc54f0c_O3s";//AA12-正式上線-版次說明
	$range = "ionic!A2:F500";
	$response = $sheets->spreadsheets_values->get($spreadsheetId,$range);
	$result = $response->getValues();
	$i = 0;
	$j = 0;
	for($i=count($result)-1;$i>=0;$i--){
		for($j = 0;$j<6;$j++){
			if(!(isset($result[$i][$j]))){
				$result[$i][$j] = "";
			}
		}
		if($result[$i][1] != "" && $result[$i][2] != "" && $result[$i][5] != ""){
			$data = [$result[$i][1],$result[$i][5],$result[$i][2]];
			break;
		}
	}	

	print_r(json_encode($data,true));

}catch(Exception $e){
  echo $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() . ' ' . $e->getCode;
}



?>