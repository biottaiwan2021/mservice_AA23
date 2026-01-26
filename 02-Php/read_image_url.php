<?php 
header ("Access-Control-Allow-Origin: *"); 
include_once("/var/www/html/ici/ap/AA_include/inc_db.php");

// debug用
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$arr = array();
$date_arr = array();
foreach (glob("images/"."*.*") as $filename) {

    if(explode('_', explode('/',$filename)[1])[0] == $_GET['id']){ //取sales_id一致者
		$arr[] = array(
			
			'url' => 'https://ici-biot.com/ici/ap/ionic_app/mservice_AA22/images/'.explode('/',$filename)[1]
			// https://ici-biot.com/ici/ap/ionic_app/mservice_AA21/images/19_AA21_2024-08-02_construction_test.jpg
		);
    }
}
print_r(json_encode($arr));

?>