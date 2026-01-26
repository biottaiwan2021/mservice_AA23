<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once '../../AA_include/inc_db.php'; // db setup
include_once '/var/www/html/ici/ap/inc_mailer/mailer.php'; // mail config

// $mysqli = new mysqli($mydb_ip, $mydb_user, $mydb_pass, $mydb_db);
// $mysqli->query("set names 'utf8';");

require_once '/var/www/html/ici/ap/AA_include/load/vendor/autoload.php';
use app\Config\Config;
use app\MySQL;
$config = new Config('biot');
$mysql = new MySQL($config);

$mail = new mailer();
$time = date('Y-m-d H:i:s');

// 寄郵件的function
function sendMail(
    $mailbody,
    $subject,
    $email
) {
    try {
        global $mail;

        $mailInfo = array(
            'platform' => '璞真建設管理平台',
            'function' => '售服修繕-註冊',
            'name'     => '自動發送',
            'note'     => '',
            'mail'     => array(
                'head'    => $subject,
                'body'    => $mailbody,
                'subject' => $subject,
                'address' => [$email],
            ),
        );

        if ($mail->Send($mailInfo)) {
            sleep(10);

            return true;
        } else {
            return false;
        }
    } catch (Exception $e) {
        echo 'Exception: ' . $e->getMessage();

        return false;
    }
}

$other_information = json_encode(array(
    'code' => 'AA',
    'file_path' => __FILE__,
    'user_email' => '',
), JSON_UNESCAPED_UNICODE);

try {

    $dsn = "mysql:host=$mydb_ip;dbname=$mydb_db;charset=utf8";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    // 資料庫連線
    $pdo = new PDO($dsn, $mydb_user, $mydb_pass, $options);

    $result = '';
    $user_email    = strtolower(trim($_POST['email']));
    $case_number   = $_POST['case'];
    $user_address  = $_POST['address'];
    $user_name     = $_POST['name'];
    $user_floor    = $_POST['floor'];
    $user_password = md5($_POST['password']);
    $user_line     = $_POST['line'];
    $user_phone    = $_POST['phone'];

    $other_information = json_encode(array(
        'code' => 'AA',
        'file_path' => __FILE__,
        'user_email' => $user_email,
    ), JSON_UNESCAPED_UNICODE);

    // 檢查信箱格式
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $result = '請輸入完整信箱!';
        $mysql->logAbnornalOperation('AA', '璞真榮華-註冊', '輸入不完整信箱', $other_information, '');
        print_r(json_encode($result, true));
        exit;
    }
    // 有無註冊紀錄
    $sql = "SELECT * FROM AA01_user_data WHERE 
    user_email = :user_email AND case_number = :case_number";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_email' => $user_email, ':case_number' => $case_number]);

    if ($stmt->rowCount() > 0) {
        $result = '帳號已存在。請勿重複註冊!';
        $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊', '重複註冊', $other_information, '');
        print_r(json_encode($result, true));
        exit;
    }

    // 檢查驗證碼是否過期，是否一致
    $sql = "SELECT * FROM AA01_user_vertify WHERE
    user_email= :user_email AND case_number = :case_number
    ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_email' => $user_email, ':case_number' => $case_number]);
    $rows = $stmt->fetchAll();

    if (count($rows) > 0) {
        // 沒有驗證碼or沒有進行信箱驗證
        if ((empty($rows[0]['user_verification_code'])) || empty($rows[0]['timestamp_vertify'])) {
            $result = '無信箱驗證!驗證碼無效!';
            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊', '無驗證碼', $other_information, '');
            print_r(json_encode($result, true));
            exit;
        }
    } else {
        $result = '信箱尚未驗證!';
        $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊', '信箱未驗證', $other_information, '');
        print_r(json_encode($result, true));
        exit;
    }
    

    // 發送註冊成功訊息
        $sql = "INSERT INTO AA01_user_data (
                case_number, user_character, user_name, user_email, user_password, user_address, user_floor, user_phone, user_line, user_destination, user_register_date, user_register_time, user_state, no_use1, no_use2) 
                VALUES (
                ?, '住戶', ?, ?, ?, ?, ?, ?, ?, 'http://ici-biot.com/ap/ionic_app/mservice/index.html#/history/HH_CR', '', ?, '已開通', '', '')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$case_number, $user_name, $user_email, $user_password, $user_address, $user_floor, $user_phone, $user_line, $time]);
        $mailbody = '<html>
                <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
                <head></head><body>';
        $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:20px;">您好：</h2>';
        $mailbody .= '<h3 style="font-family:\'微軟正黑體\';font-size:17px;">您已成功註冊「璞真榮華--售服管理平台」，謝謝。</h3>';
        $mailbody .= '<a href="https://ici-biot.com/ici/ap/ionic_app/AA_platform_test/index.html><img src="https://ici-biot.com/ici/ap/ionic_app/mservice/image/river_animal.png" style="width:128px; height:128px" title="White flower" alt="Flower"></a>';
        $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:12px;">本郵件由系統發送，請勿直接回覆</p>';

        $subject = '璞真榮華-註冊申請';
        if ( ! sendMail($mailbody, $subject, $user_email)) { 
            throw new Exception('註冊郵件寄送失敗!');
        }
        $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊', '註冊成功', $other_information, '');
        print_r(json_encode('註冊成功!'));
        

} catch (PDOException $e) {

    $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊', $e->getMessage(), $other_information, '');
    print_r(json_encode($e->getmessage()));
}

$pdo = null;
?>