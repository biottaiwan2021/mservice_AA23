<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');

// debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// db setup
include_once '../../AA_include/inc_db.php';
// mail config
include_once '/var/www/html/ici/ap/inc_mailer/mailer.php';
// write log
require_once '/var/www/html/ici/ap/AA_include/load/vendor/autoload.php';
use app\Config\Config;
use app\MySQL;

$config = new Config('biot');
$mysql  = new MySQL($config);

$mail = new mailer();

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
    }
}

try {
    // PDO setup
    $dsn     = "mysql:host=$mydb_ip;dbname=$mydb_db;charset=utf8";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    // db connection
    $pdo = new PDO($dsn, $mydb_user, $mydb_pass, $options);

    $user_email        = strtolower(trim($_POST['email']));
    $other_information = json_encode(array(
        'code'       => 'AA',
        'file_path'  => __FILE__,
        'user_email' => $user_email,
    ), JSON_UNESCAPED_UNICODE);

    $case_number = 'AA21';
    $time        = date('Y-m-d H:i:s');

    $sql = 'SELECT * FROM AA01_user_data WHERE
            user_email = :user_email AND case_number = :case_number';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_email' => $user_email, ':case_number' => $case_number]);
    $result = $stmt->fetchAll();

    if (count($result) > 0) { // 有註冊
        // 生成信箱對應編碼
        $verify = bin2hex(random_bytes(3));

        $sql = 'INSERT INTO AA01_user_forget
                (case_number, user_email, email_token, timestamp_apply) VALUES
                (:case_number, :user_email, :verify, :time)';
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([':case_number' => $case_number, ':user_email' => $user_email, ':verify' => $verify, ':time' => $time])) {
            $mailbody = '<html><meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
                   <head></head><body>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">您好:</p>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">您收到這封郵件，是因為在【璞真榮華 建築管理平台】設定新密碼</p><br/>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:14px;">請點選下方連結設定新密碼，謝謝。</p></br>';
            //    https://ici-biot.com/ici/ap/ionic_app/mservice_AA21/index.html#/adjust-secret/
            $mailbody .= '<a href="https://ici-biot.com/ici/ap/ionic_app/mservice_AA21/index.html#/adjust-secret/' . $verify . '"><p style="font-family:\'微軟正黑體\';font-size:14px;">設定新密碼</p></a>';
            $mailbody .= '</body></html>';
            $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:16px;">本郵件是由「璞真榮華-住戶APP 」 02-2741-7335 系統自動寄發，請勿直接回覆。</p>';

            $subject = '璞真榮華-設定新密碼';
            if ( ! sendMail($mailbody, $subject, $user_email)) {
                throw new Exception('寄送新密碼郵件失敗!');
            }
            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '忘記密碼', '成功發送設定連結', $other_information, '');
            print_r(json_encode('連結已寄出，請留意信箱，謝謝。'));
        } else {
            $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '忘記密碼', '系統有誤', $other_information, '');
            print_r(json_encode('系統有誤!請稍後再試'));
        }
    } else { // 無註冊
        $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '忘記密碼', '無註冊紀錄', $other_information, '');
        print_r(json_encode('無註冊紀錄!請先進行註冊'));
    }
} catch (PDOException $e) {
    $mysql->logAbnormalOperation('AA', '璞真榮華-售服手機', '忘記密碼', '系統有誤', $other_information, '');
    print_r(json_encode('系統有誤!請稍後再試'));
}

$pdo = null; // 關閉PDO連接
?>