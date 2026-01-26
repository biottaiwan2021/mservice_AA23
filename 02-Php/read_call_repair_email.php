<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');

// debug 用
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once '/var/www/html/ici/ap/AA_include/inc_db.php'; // db config
$mysqli = new mysqli($mydb_ip, $mydb_user, $mydb_pass, $mydb_db);
$mysqli->query("set names 'utf8';");

// google sheet
require '/var/www/html/ici/ap/ionic_app/fire_proof/google-sheets-master/vendor/autoload.php'; // Google
$client = new \Google_Client(); // 建立client
$client->setApplicationName('mySheet');
$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]); // 使用google sheet api
$client->setAccessType('offline');
$client->setAuthConfig('ici-biot-secret-key1.json');
$sheets = new \Google_Service_Sheets($client);
$mysqli->begin_transaction();
$mysqli->autocommit(false);

// write log config
require_once '/var/www/html/ici/ap/AA_include/load/vendor/autoload.php';
use app\Config\Config;
use app\MySQL;
$config = new Config('biot');
$mysql  = new MySQL($config);

$time              = date('Y-m-d H:i');
$other_information = json_encode(array(
    'code'       => 'AA',
    'file_path'  => __FILE__,
    'user_email' => '',
), JSON_UNESCAPED_UNICODE);

// 璞真人員透過平台帳號登入
try {
    $email    = isset($_GET['email']) ? $_GET['email'] : null; // 使用者輸入帳號
    $password = isset($_GET['password']) ? $_GET['password'] : null; // 使用者輸入密碼

    if (is_null($email) || is_null($password)) {
        print_r(json_encode($password, true));
        exit;
    }

    $spreadsheetId = '1Yy3hgGUuKKi9e5zp1Wi2uqpTFOqY7Togy0hYHGASEbk'; // 璞真人員通訊錄表單
    $range         = '同仁!A2:L77';
    $response      = $sheets->spreadsheets_values->get($spreadsheetId, $range);
    $values        = $response->getValues();

    if (empty($values)) {
        print_r(json_encode('此帳號尚未註冊!', true));
        exit;
    } else { // 姓名，角色，帳號，密碼，網址
        foreach ($values as $row) {
            for ($i = 0; $i < count($values); $i++) {
                if ( ! isset($row[$i])) {
                    $row[$i] = '';
                }
            }
            $arr[] = array(
                'name'              => $row[1], // 中文姓名
                'character'         => $row[4], // 職稱
                'platform_account'  => $row[5], // 平台帳號
                'platform_password' => $row[6], // 平台密碼
                'phone'             => $row[9], // 電話
                'email'             => $row[11], // 電子郵件
                'destination'       => 'http://ici-biot.com/ap/ionic_app/mservice_AA26/index.html#/history/HH_CR', // 登入頁面連結

            );
        }
        if (count($arr) === 0) {
            print_r(json_encode('此帳號尚未註冊2!', true));
            exit;
        } else {
            $data = []; // 要回傳前端的資料
            foreach ($arr as $key => $value) {
                if ($email === $value['platform_account'] && $password === $value['platform_password']) {
                    $data = $value;
                    print_r(json_encode($data, true));
                    exit;
                }
            }
            print_r(json_encode('帳號或密碼輸入錯誤，請重新輸入。', true));
        }
    }
} catch (Exception $e) {
    print_r(json_encode('資料庫連接錯誤' . $mysqli->error));
}
// 透過註冊按鈕建立帳號

// try{

//     $dsn = "mysql:host=$mydb_ip;dbname=$mydb_db;charset=utf8";
//     $options = [
//         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//     ];

//     // 資料庫連線
//     $pdo = new PDO($dsn, $mydb_user, $mydb_pass, $options);

//     $case_number = $_GET['case_number'];
//     $email = strtolower(trim($_GET['email']));
//     $password =  md5($_GET['password']);

//     $other_information = json_encode(array(
//         'code' => 'AA',
//         'file_path' => __FILE__,
//         'user_email' => $email,
//     ), JSON_UNESCAPED_UNICODE);

//     // 檢查有無註冊紀錄
//     $sql = "SELECT * FROM AA01_user_data
//             WHERE user_email = :user_email
//             OR user_email = CONCAT(:user_email, '@pj.com.tw')
//             OR user_email = CONCAT(:user_email, '@gmail.com')
//             AND case_number = :case_number";
//     $stmt = $pdo->prepare($sql);
//     $stmt->execute([':user_email' => $email, ':case_number' => $case_number]);
//     $rows = $stmt->fetchAll();

//     if (count($rows) > 0) { // 已註冊
//         if ($rows[0]['user_password'] == $password) { // 輸入密碼正確
//             if ($rows[0]['user_state'] == '已開通') { // 帳號為已開通狀態
//                 $data = array(
//                     'name' => $rows[0]['user_name'], // 姓名
//                     'character' =>$rows[0]['user_character'], // 角色
//                     'pc_account' => $rows[0]['user_email'], // 電腦帳號
//                     'pc_pass' => $rows[0]['user_password'], // 電腦密碼
//                     'destination' => $rows[0]['user_destination'], // 電腦網址
//                 );
//                 $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '登入', '登入成功', $other_information, '');
//                 print_r(json_encode($data));
//             }else {
//                 $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '登入', '帳號未開通', $other_information, '');
//                 print_r(json_encode('帳號尚未開通，請洽詢開通人員，謝謝。'));
//             }
//         }else {
//             $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '登入', '密碼錯誤', $other_information, '');
//             print_r(json_encode('輸入密碼錯誤，請再試一次，謝謝。'));
//         }

//     }else {// 未註冊
//         $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '登入', '尚未註冊', $other_information, '');
//         print_r(json_encode('此帳號尚未註冊!請先註冊再登入，謝謝。'));
//     }

// }catch(PDOException $e){

//   $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '登入', $e->getMessage(), $other_information, '');
//   print_r(json_encode($e->getMessage()));
// }

// $pdo = null; // 關閉連接
