<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('AccessControl-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');

// debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// db setup using PDO
include_once '../../AA_include/inc_db.php';

// write log
require_once '/var/www/html/ici/ap/AA_include/load/vendor/autoload.php';
use app\Config\Config;
use app\MySQL;
$config = new Config('biot');
$mysql = new MySQL($config);

$time = date('Y-m-d H:i:s');
$vertify    = $_GET['vertify']; // 抓連結的vertify query
$user_email = $_GET['email'];

$other_information = json_encode(array(
    'code' => 'AA',
    'file_path' => __FILE__,
    'user_email' => $user_email,
), JSON_UNESCAPED_UNICODE);

// 從資料庫裡撈對應使用者的query，比對是否一致
try {

    $dsn = "mysql:host=$mydb_ip;dbname=$mydb_db;charset=utf8";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $pdo = new PDO($dsn, $mydb_user, $mydb_pass, $options);

    // 參數化查詢防止sql注入
    $sql = "SELECT * FROM AA01_user_vertify WHERE user_email= :user_email AND user_verification_code = :vertify";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_email' => $user_email, ':vertify' => $vertify]);

    $row_num = $stmt->rowCount();

    if ($row_num > 0) { // 有資料
            // 更新驗證時間
            $sql_update = "UPDATE AA01_user_vertify SET timestamp_vertify = :time WHERE user_email = :user_email AND user_verification_code = :vertify";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([':time' => $time, ':user_email' => $user_email, ':vertify' => $vertify]);


            if ($stmt_update->rowCount() > 0) { 

                $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', '驗證成功', $other_information, '');
                echo '驗證成功!請回到註冊頁面完成註冊，謝謝。';
            } else {

                $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', '驗證失敗', $other_information, '');
                echo '驗證失敗，驗證碼不對，請重新發送驗證碼，謝謝。';
            }
    } else {
            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', '無驗證碼', $other_information, '');
            echo '無驗證申請紀錄!請重新發送驗證碼，謝謝。';
    }
    
} catch (PDOException $e) {
    $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', $e->getMessage(), $other_information, '');
    echo '系統有誤: '. $e->getMessage();
}

$pdo = null; // 關閉PDO連接
?>
