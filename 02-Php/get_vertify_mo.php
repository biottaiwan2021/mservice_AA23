<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once '../../AA_include/inc_db.php';
include_once '/var/www/html/ici/ap/inc_mailer/mailer.php';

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
            'function' => '售服修繕-註冊驗證碼',
            'name'     => '自動發送',
            'note'     => '',
            'mail'     => array(
                'head'    => $subject,
                'body'    => $mailbody,
                'subject' => $subject,
                'address' => [$email], // 收件人
            ),
        );

        if ($mail->Send($mailInfo)) {
            sleep(10);

            return true;
        } else {
            return false;
        }
    } catch (Exception $e) {
        echo 'Exception: ' . $e->getMesssage();

        return false;
    }
}

// initialize PDO
try {
    $dsn = "mysql:host=$mydb_ip;dbname=$mydb_db;charset=utf8";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO($dsn, $mydb_user, $mydb_pass, $options);
}catch(PDOException $e) {
    die('Connection failed: '. $e->getMessage());
}

$case_number = $_POST['case'];
$user_email  = strtolower(trim($_POST['email']));

$other_information = json_encode(array(
    'code' => 'AA',
    'file_path' => __FILE__,
    'user_email' => $user_email,
), JSON_UNESCAPED_UNICODE);

try {

    $result = '';

    // 檢查信箱格式
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $result = '請輸入完整信箱!';
        $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證','未輸入完整信箱', $other_information, '');
        print_r(json_encode($result, true));
        exit;
    }

    // 有無註冊紀錄
    $sql = "SELECT * FROM AA01_user_data WHERE 
            user_email = :user_email AND case_number = :case_number";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_email' => $user_email, ':case_number' => $case_number]);
    $row_num = $stmt->fetchColumn();

    if ($row_num > 0) {
        $result = '帳號已存在，請勿重複註冊';
        $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', '重複註冊', $other_information, '');
        print_r(json_encode($result, true));
        exit;
    }

    $verify = bin2hex(random_bytes(3)); //驗證碼生成
    $sql     = "INSERT INTO AA01_user_vertify (case_number, user_email, user_state, user_verification_code, timestamp_apply)
                VALUES (:case_number, :user_email, '已開通', :verify, :time)";
    $stmt = $pdo->prepare($sql);
    $params = [
        ':case_number' => $case_number,
        ':user_email' => $user_email,
        ':verify' => $verify,
        ':time' => $time,
    ];
    
    if ($stmt->execute($params)) {
            $mailbody = '<html>
	            <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
	            <head></head><body>';
            $mailbody .= '<table style="font-family:\'微軟正黑體\';">';
            $mailbody .= '</body></html>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">您好：</p>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">您收到這封郵件，是因為在【璞真榮華 建築管理平台】新用戶信箱驗證</p><br/>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">我們需要對您註冊的有效性進行驗證以避免垃圾郵件或地址被濫用。</p></br>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">請點選下方連結進行驗證，謝謝。</p></br>';
            $mailbody .= '<a href="https://ici-biot.com/ici/ap/ionic_app/mservice_AA21/vertify_done.php?email=' . $user_email . '&vertify=' . $verify . '"><p style="font-family:\'微軟正黑體\';font-size:14px;">進行驗證</p></a>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">本郵件是由「璞真榮華 建築管理平台 02-2741-7335」系統自動寄發，請勿直接回覆。</p>';

            $subject = '璞真榮華-信箱驗證';
            if ( ! sendMail($mailbody, $subject, $user_email)) { 
                throw new Exception('最後階段寄信失敗');
            }
            
            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', '信箱驗證信發送成功', $other_information, '');
            print_r(json_encode('驗證信發送成功!'));
        } else { //發送驗證碼失敗

            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', 'Fail SQL', $other_information, '');
            print_r(json_encode('驗證信發送失敗，請再試一次'));
        }
    
} catch (PDOException $e) {
    // 寫入log
    $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '註冊信箱驗證', $e->getMessage(), $other_information, '');
    print_r(json_encode('系統有誤', true));
}

$pdo = null;
?>