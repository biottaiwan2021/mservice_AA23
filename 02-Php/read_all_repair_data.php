<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");

// debug 用
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// db setup
include_once("../../AA_include/inc_db.php");

$email = explode('@',$_GET['email'])[0];
$case = $_GET['case'] ?? null;

try {
	// create PDO connection
	$dsn = "mysql:host=$mydb_ip;dbname=$mydb_db;charset=utf8";
	$options = [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	];
	// db connection
	$pdo = new PDO($dsn, $mydb_user, $mydb_pass, $options);

	$sql = "SELECT * FROM AA22_sales_platform WHERE 
			sales_CR_account = :email AND sales_case_number = :case";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([':email' => $email, ':case' => $case]);

	$rows = $stmt->fetchAll();
	print_r(json_encode($rows,true));

}catch(PDOException $e) {
	echo $e->getMessage();
	print_r(json_encode('系統有誤', true));
}

$pdo = null; // 關閉PDO連接
?>