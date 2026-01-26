<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once '../../AA_include/inc_db.php'; // db setup
include_once '/var/www/html/ici/ap/inc_mailer/mailer.php'; // mail config
// include_once '../../PHPMailerAutoload.php';
// include_once '../../AA_include/inc_Mail.php';

// require_once '/var/www/html/vendor/autoload.php'; // Google
// $client = new \Google_Client(); //建立 client
// $client->setApplicationName('mySheet');
// $client->setScopes([\Google_Service_Sheets::SPREADSHEETS]); //使用 google sheets api
// $client->setAccessType('offline');
// $client->setAuthConfig('ici-biot-secret-key1.json'); //這邊要設定的是你下載下來的金鑰檔
// $sheets = new \Google_Service_Sheets($client); //以下是建立存取 google sheets 的範例

$mysqli = new mysqli($mydb_ip, $mydb_user, $mydb_pass, $mydb_db);
$mysqli->query("set names 'utf8';");

$mail = new mailer();

require_once '/var/www/html/ici/ap/AA_include/load/vendor/autoload.php';
use app\Config\Config;
use app\MySQL;
$config = new Config('biot'); 
$mysql  = new MySQL($config);

$id     = '';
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
            'name' => '自動發送',
            'note' => '',
            'mail' => array(
                'head' => $subject,
                'body' => $mailbody,
                'subject' => $subject,
                'address' => [$email],
            ),
        );
        if ($mail->Send($mailInfo)) {
            sleep(10);

            return true;
        }else {
            return false;
        }
    }catch(Exception $e) {
        echo 'Exception: ' . $e->getMessage();
        
        return false;
    }
    
}


try {

    $user_email  = strtolower(trim($_POST['email']));
    $other_information = json_encode(array(
        'code' => 'AA',
        'file_path' => __FILE__,
        'user_email' => $user_email,
    ), JSON_UNESCAPED_UNICODE);

    
    $case_number = 'AA21';

    $date = date('Y-m-d');
    $time = date('H:i');

    // $number = 2;
    // $i      = 0;

    // $pass  = '';
    $check = false;

    $sql = "select * from AA01_user_data where user_email='" . $user_email . "' and case_number = '" . $case_number . "'";
    if ($result = $mysqli->query($sql)) {
        $row_num = mysqli_num_rows($result);
        if ($row_num > 0) { // 有註冊
            $check = true;
        }else { // 無註冊
            $mysql->logAbnormalOperation('AA', '璞真榮華-忘記密碼', '無註冊紀錄', $other_information, '');
            print_r(json_encode("無註冊紀錄!請先進行註冊"));
        }
    }

    if ($check) {
        // 發給申請者
        try {

            $sql = "INSERT INTO `AA01_user_forget` 
            (`id`, `case_number`, `user_email`, `user_apply_date`, `user_apply_time`, `user_change_date`, `user_change_time`) VALUES 
            (NULL, 'AA21', '" . $user_email . "', '" . $date . "', '" . $time . "', '', '');";
            if ($mysqli->query($sql)) {
                $sql = "SELECT * FROM `AA01_user_forget` where 
                user_email='" . $user_email . "' and case_number = '" . $case_number . "' ORDER BY `AA01_user_forget`.`id` DESC limit 1";
                if ($result = $mysqli->query($sql)) {
                    $row_num = mysqli_num_rows($result);
                    if ($row_num > 0) { // 有資料
                        $rows = $result->fetch_all(MYSQLI_ASSOC);
                        $id   = $rows[0]['id'];
                    } else { // 無資料
                        $id = '';
                    }
                } else {
                    $id = '';
                }

                if ($id != '') {
                    $mailbody = '<html>
                    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
                    <head></head><body>';
                    // $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:16px;padding-bottom:-10px;">您的密碼為：'.$pass.'</h2>';

                    // $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:16px;padding-bottom:-10px;">修改密碼鏈結如下：</h2>';
                    // $mailbody .= '<pre style="font-family:\'微軟正黑體\';font-size:16px;padding-bottom:-10px;">' . $mail_message . '</pre>';
                    $mailbody .= '<a  href="http://ici-biot.com/ici/ap/ionic_app/mservice_AA21/index.html#/forget2/' . $user_email . '/' . $id . '"><button style="font-family:\'微軟正黑體\';font-size:16px;background-color: rgb(15,15,15);color: #FFF; width: 10em;height: 2em;" >重設密碼<span style="float: right;">→</span></button>';
                    $mailbody .= '</body></html>';

                    $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:16px;">本郵件是由「璞真榮華-住戶APP 」 02-2741-7335 系統自動寄發，請勿直接回覆。</p>';

                    $mail            = new PHPMailer();
                    $mail->SMTPDebug = 0; // Enable verbose debug output
                    $mail->isSMTP(); // Set mailer to use SMTP
                    $mail->CharSet    = 'utf-8';
                    $mail->Host       = 'smtp.gmail.com'; // Specify main and backup SMTP servers
                    $mail->SMTPAuth   = true; // Enable SMTP authentication
                    $mail->Username   = $inform_mail; // SMTP username
                    $mail->Password   = $inform_pass; // SMTP password
                    $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
                    $mail->Port       = 587;

                    $mail->setFrom('biottaiwan@gmail.com', 'ICI-BIOT'); //寄件的Gmail

                    $mail->Subject = '勤美璞真璞真榮華-忘記密碼';
                    $mail->IsHTML(true);
                    $mail->Body = $mailbody;
                    $mail->AddAddress($user_email);
                    $mail->Send();

                    $mysql->logAbnormalOperation('AA', '璞真榮華-忘記密碼', '發送新密碼成功', $other_information, '');
                    print_r(json_encode('連結已送出，請留意信箱，謝謝'));
                } else {
                    $mysql->logAbnormalOperation('AA', '璞真榮華-忘記密碼', '發送新密碼失敗', $other_information, '');
                    print_r(json_encode('系統有誤!請稍後再試'));
                }
            } else {
                $mysql->logAbnormalOperation('AA', '璞真榮華-忘記密碼', '系統有誤', $other_information, '');
                print_r(json_encode('系統有誤!請稍後再試'));
            }
        } catch (Exception $e) {
            // 寫入 Log
            $mysql->logAbnormalOperation('AA', '璞真榮華-忘記密碼', '信件寄出有誤', $other_information, '');
            print_r(json_encode('信件寄出有誤，請確認信箱!'));
        }
    } else {
        $mysql->logAbnormalOperation('AA', '璞真榮華-忘記密碼', '此信箱尚未註冊', $other_information, '');
        print_r(json_encode('此信箱尚未註冊'));
    }
} catch (Exception $e) {
    // 寫入 Log
    $mysql->logAbnormalOperation('AA', '璞真榮華-忘記密碼', '系統有誤', $other_information, '');
    print_r(json_encode('送出有誤，請確認信箱!'));
}

$mysqli->close();
