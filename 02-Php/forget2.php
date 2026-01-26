<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once("../../AA_include/inc_db.php"); 
include_once("../../PHPMailerAutoload.php");
include_once("../../AA_include/inc_Mail.php");

require_once "/var/www/html/vendor/autoload.php"; // Google
$client = new \Google_Client();//建立 client
$client->setApplicationName("mySheet");
$client->setScopes([\Google_Service_Sheets::SPREADSHEETS]);//使用 google sheets api
$client->setAccessType('offline');
$client->setAuthConfig('ici-biot-secret-key1.json');//這邊要設定的是你下載下來的金鑰檔
$sheets = new \Google_Service_Sheets($client);//以下是建立存取 google sheets 的範例

$mysqli = new mysqli($mydb_ip,$mydb_user,$mydb_pass,$mydb_db);
$mysqli->query("set names 'utf8';");

$email = strtolower(trim($_POST['email']));
$new_pass = $_POST['new_pass'];
$confirm_pass = $_POST['confirm_pass'];
$case_number = 'AA21';
$forget_id = $_POST['forget_id'];

$date = date("Y-m-d");
$time = date("H:i");
$number = 2;

if($new_pass == '' || $confirm_pass == '' || $email == ''){
    print_r(json_encode("輸入資訊不完整!"));
}else{
    if($new_pass != $confirm_pass){
        print_r(json_encode("確認密碼有誤!"));
    }else{
        $new_pass = md5($new_pass);
        $sql = "SELECT * FROM `AA01_user_forget` where `AA01_user_forget`.`id`='".$forget_id."' and `AA01_user_forget`.`user_change_date` = '' and `AA01_user_forget`.`user_email` = '".$email."' ORDER BY `AA01_user_forget`.`id` DESC limit 1";
        if($result = $mysqli->query($sql)){
            $row_num = mysqli_num_rows($result);
            if($row_num>0){
                $sql = "UPDATE `AA01_user_data` SET `user_password` = '".$new_pass."' WHERE `AA01_user_data`.`case_number` = '".$case_number."' and  `AA01_user_data`.`user_email` = '".$email."' ORDER BY `AA01_user_data`.`id` DESC limit 1;";
                if($mysqli->query($sql)){

                    $mail_message = '';
                    $spreadsheetId = '1AMtTKFmWp8DnvgXve6N-TtjM63SKWxij63N8U4lIMq4';//0103-住戶基本資料
                    $range = "同仁!A2:W";
                    $response = $sheets->spreadsheets_values->get($spreadsheetId,$range,['majorDimension' => 'ROWS']);
                    $values = $response->getValues();

                    for($i = 0;$i < count($values); $i++){
                        for($j = 0; $j < 23; $j++){
                            if(!isset($values[$i][$j])){
                                $values[$i][$j] = '';
                            }
                        }
                        if($values[$i][1] == 'AA21' && $values[$i][4] == $email){
                            $mail_message = $values[$i][22];
                        }
                    }

                    if($mail_message != ''){

                        $mailbody = '<html>
                        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
                        <head></head><body>';
                        // $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:16px;padding-bottom:-10px;">您的密碼為：'.$pass.'</h2>';

                        $mailbody .= '<pre style="font-family:\'微軟正黑體\';font-size:16px;">'.$mail_message.'</pre>';
                        $mailbody .= '<a  href="http://ici-biot.com/ici/ap/ionic_app/mservice_AA21/index.html#/login2"><button style="font-family:\'微軟正黑體\';font-size:16px;background-color: rgb(15,15,15);color: #FFF; width: 10em;height: 2em;" >立即登入<span style="float: right;">→</span></button></a>';

                        // $mailbody .= '<span style="font-family:\'微軟正黑體\';font-size:16px;margin-bottom:5px;">您於 '.$date.' '.$time.' 的操作如下:</span><br/>';
                        // $mailbody .= '<span style="font-family:\'微軟正黑體\';font-size:16px;margin-bottom:5px;">使用者密碼變更成功，下次登入請使用變更後的密碼。</span><br/>';
                        // $mailbody .= '<span style="font-family:\'微軟正黑體\';font-size:16px;margin-bottom:5px;">請確認是否有進行此次操作，若有任何疑慮請洽詢服務人員。</span><br/>';

                        $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:16px;">本郵件是由「璞真榮華-住戶APP 」 02-2741-7335 系統自動寄發，請勿直接回覆。</p>';
                                $mailbody .= '</body></html>';

                        $mail = new PHPMailer();
                        $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                        $mail->isSMTP();                                      // Set mailer to use SMTP
                        $mail->CharSet = "utf-8";
                        $mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
                        $mail->SMTPAuth = true;                               // Enable SMTP authentication
                        $mail->Username = $inform_mail;                 // SMTP username
                        $mail->Password = $inform_pass;                           // SMTP password
                        $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
                        $mail->Port = 587;          

                        $mail->setFrom("biottaiwan@gmail.com", "ICI-BIOT"); //寄件的Gmail

                        $mail->Subject   =  '勤美璞真榮華-密碼修改';
                        $mail->IsHTML(true);
                        $mail->Body = $mailbody;
                        $mail->AddAddress($email);
                        $mail->Send();
                    }

                    print_r(json_encode("密碼修改完成，謝謝",true));

                    $sql = "UPDATE `AA01_user_forget` SET `user_change_date` = '".$date."', `user_change_time` = '".$time."' WHERE `AA01_user_forget`.`id` = ".$forget_id.";";
                    $mysqli->query($sql);

                    $ip = $_SERVER['REMOTE_ADDR']; // 抓 IP
                    $myfile = fopen("./log/Forget2.txt", "a") or die("Unable to open file!");
                    $txt = $ip." {email:".$email.",new_password:".$new_pass.",forget_id:".$forget_id.",result:Success} ".$date." ".$time."\r\n";
                    fwrite($myfile, $txt);
                    fclose($myfile);
                }else{

                    print_r(json_encode("密碼修改失敗!",true));

                    $ip = $_SERVER['REMOTE_ADDR']; // 抓 IP
                    $myfile = fopen("./log/Forget2.txt", "a") or die("Unable to open file!");
                    $txt = $ip." {email:".$email.",new_password:".$new_pass.",forget_id:".$forget_id.",result:Fail,Sql:".$sql."} ".$date." ".$time."\r\n";
                    fwrite($myfile, $txt);
                    fclose($myfile);
                }

            }else{
                print_r(json_encode("此連結無效!",true));

                $ip = $_SERVER['REMOTE_ADDR']; // 抓 IP
                $myfile = fopen("./log/Forget2.txt", "a") or die("Unable to open file!");
                $txt = $ip." {email:".$email.",new_password:".$new_pass.",forget_id:".$forget_id.",result:Overtime} ".$date." ".$time."\r\n";
                fwrite($myfile, $txt);
                fclose($myfile);
            }
        }else{
            print_r(json_encode("此連結無效!",true));

            $ip = $_SERVER['REMOTE_ADDR']; // 抓 IP
            $myfile = fopen("./log/Forget2.txt", "a") or die("Unable to open file!");
            $txt = $ip." {email:".$email.",new_password:".$new_pass.",forget_id:".$forget_id.",result:Overtime} ".$date." ".$time."\r\n";
            fwrite($myfile, $txt);
            fclose($myfile);
        }
        
    }
}

?>
