<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once("../../AA_include/inc_db.php");
require '../fire_proof/google-sheets-master/vendor/autoload.php';
use Google\Spreadsheet\DefaultServiceRequest;
use Google\Spreadsheet\ServiceRequestFactory;


$split_code = explode('_',$_GET['id']);



$character = $split_code[0]; // HH
$phase = $split_code[1]; // CR


$arr = array();
$i = 0;

try{
	$client = new \Google_Client();//建立 client
	$client->setApplicationName("mySheet");
	$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);//使用 google sheets api
	$client->setAccessType('offline');
	$client->setAuthConfig('ici-biot-secret-key1.json');//這邊要設定的是你下載下來的金鑰檔
	$sheets = new \Google_Service_Sheets($client);//以下是建立存取 google sheets 的範例

	$spreadsheetId = '1LsT5gYr5X3TLlA2rLK5upV4Dd3bxjZhIu8rcHxYecxQ'; //AA22-通知管理 
	$range = "叫修平台-通知設定!A2:S100";
	$response = $sheets->spreadsheets_values->get($spreadsheetId,$range,['majorDimension' => 'ROWS']);
	$values = $response->getValues();

	foreach ($values as $key => $value) {
		for($i = 0;$i < 19;$i++){
			if(!(isset($values[$key][$i]))){
				$values[$key][$i] = "";
			}
		}
		if($values[$key][5]==$character && $values[$key][3]==$phase){
			$arr[] = array(
				'email' => $values[$key][10], // 寄給主辦
				'email_copy' => $values[$key][16],
				'reply_content' => $values[$key][6],
				'inform_content' => $values[$key][11],
				'stage' => $values[$key][2],
				'character' => $values[$key][4],
				'push_notification' => $values[$key][12],
				'clean_code' => $character."_".$phase,
			);
		}
	}

}catch(Exception $e){
  echo $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() . ' ' . $e->getCode;
}

print_r(json_encode($arr,true));





?>