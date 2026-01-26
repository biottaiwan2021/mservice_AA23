<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-ALlow-Headers: Origin, X-Requested-With, Content-Type, Accept');

// debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// import db setup and write log setup
include_once '../../AA_include/inc_db.php';
require_once '/var/www/html/ici/ap/AA_include/load/vendor/autoload.php';
use app\Config\Config;
use app\MySQL;

// initialize write log config
$config = new Config('biot');
$mysql = new MySQL($config);

// get POST query
$verify = $_POST['verify'] ?? null;
$password = md5($_POST['password'] ?? ''); // password encoded

if (empty($verify)) {
    // 驗證碼為空，返回錯誤訊息
    print_r(json_encode('驗證碼不得為空', true));
    exit;
}

$time = date('Y-m-d H:i:s');
$other_information = json_encode(array(
    'code' => 'AA',
    'file_path' => __FILE__,
    'email_token' => $verify,
), JSON_UNESCAPED_UNICODE);


try {

    // create PDO connection
    $dsn = "mysql:host=$mydb_ip;dbname=$mydb_db;charset=utf8";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    // db connection
    $pdo = new PDO($dsn, $mydb_user, $mydb_pass, $options);

    // 確認是否超過申請時間期限(10mins)
    $sql = "SELECT * FROM AA01_user_forget 
            WHERE email_token = :verify  
            AND TIMESTAMPDIFF(MINUTE, timestamp_apply, NOW()) <= 10
            ORDER BY id DESC 
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':verify' => $verify]);

    if ($stmt->rowCount() == 1) {
        // 根據信箱編碼找到申請者
        $sql = "SELECT user_email from AA01_user_forget 
                WHERE email_token = :verify
                ORDER BY id DESC 
                limit 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':verify' => $verify]);
        $user_email = $stmt->fetchColumn();

        if ($user_email) {
            // 更新使用者密碼
            $sql = "UPDATE AA01_user_data SET user_password = :password
                    WHERE user_email = :user_email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':password' => $password, ':user_email' => $user_email]);
            
            // 更新忘記密碼時間戳記
            $sql = "UPDATE AA01_user_forget SET timestamp_change = :time
                    WHERE email_token = :verify";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':time' => $time, ':verify' => $verify]);

            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '設定新密碼', '更新成功', $other_information, '');
            print_r(json_encode('更新密碼成功', true));
        }else {
            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '設定新密碼', '更新失敗', $other_information, '');
            print_r(json_encode('無法找到對應郵件', true));
        }
    }else {
        $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '設定新密碼', '超過設定時間', $other_information, '');
        print_r(json_encode('超過設定時間，請重新發送申請', true));
    }
    
}catch(PDOException $e) {
    $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '設定新密碼', $e->getMessage(), $other_information, '');
    echo $e->getMessage();
    print_r(json_encode('系統有誤', true));
}

$pdo = null; // 關閉PDO連接
?>