<?php
require_once '/var/www/config/AA/inc_origin.php';
require_once '/var/www/config/AA/inc_error.php';
require_once '/var/www/config/AA/inc_db.php';
require_once '/var/www/config/AA/inc_google.php';
require_once '/var/www/config/AA/inc_mailer.php';
require_once '/var/www/config/AA/RepairBuilding.php';
ini_set('memory_limit', '4096M');
$mysqli = new mysqli($mydb_ip, $mydb_user, $mydb_pass, $mydb_db);
$mysqli->query("set names 'utf8';");
$mail = new mailer();

$repairBuilding = new RepairBuilding($mysqli);

// 寫log
// require_once '/var/www/html/ici/ap/AA_include/load/vendor/autoload.php';
// use app\Config\Config;
// use app\MySQL;
// $config = new Config('biot');
// $mysql  = new MySQL($config);

$all_date = date('Y/m/d H:i');
$date     = date('Y/m/d');
$time     = date('H:i');
$year     = date('Y');
$month    = date('m');
$day      = date('d');
$date1    = date('Ymd');
$filePath = '/var/www/html/ici/ap/all-file/AA/mservice_AA22/images/'; // 璞真合和-儲存照片路徑

function sendMail(
    $mailbody,
    $subject,
    $email
) {
    try {
        global $mail;

        $mailInfo = array(
            'platform' => '璞真建設管理平台',
            'function' => '售服修繕-修繕申請',
            'name'     => '自動發送',
            'note'     => '',
            'mail'     => array(
                'head'    => $subject,
                'body'    => $mailbody,
                'subject' => $subject,
                'address' => $email,
            ),
        );

        if ($mail->Send($mailInfo)) {
            sleep(10);

            return true;
        }

        return false;
    } catch (Exception $e) {
        return false;
    }
}

try {

    $serial_number = '';

    $sales_case         = $_POST['case'];
    $sales_CR_address   = $_POST['option'];
    $sales_CR_household = '公設';
    $sales_CR_floor     = $_POST['a1'];
    $sales_CR_area      = $_POST['a2'];

    $sales_area_code = '';

    $sales_CR_contact       = $_POST['a3'];
    $sales_CR_contact_phone = $_POST['a4'];
    $sales_CR_description   = $_POST['a5'];
    $sales_DO_BH_equipment  = $_POST['a6'];
    $sales_CR_photo         = '';
    $sales_DO_BH_item       = '';
    $sales_CR_apply         = $_POST['ca_name2'];
    $sales_CR_account       = explode('@', $_POST['ca_name3'])[0];
    $sales_build_code = $repairBuilding->getBuildCode('AA22', $sales_CR_address) ?? 'A';

    $other_information = json_encode(array(
        'code'       => 'AA22', // 璞真合和
        'file_path' => __FILE__,
        'user_email' => '',
    ), JSON_UNESCAPED_UNICODE);

    if (strpos($sales_CR_floor, 'F') !== false) {
        $floor_code = explode('F', $sales_CR_floor)[0];
    } else {
        $floor_code = $sales_CR_floor;
    }

    $sql = 'SELECT * FROM `BIM_AA22`'; // 璞真合和
    if ($result = $mysqli->query($sql)) {
        $row_num = mysqli_num_rows($result);
        if ($row_num > 0) {
            $rows = $result->fetch_all(MYSQLI_ASSOC);
            $i    = 0;
            foreach ($rows as $row) {
                if ($sales_DO_BH_equipment == '其它') {
                    if ($row['AA_area'] == $sales_CR_area) {
                        $sales_CR_household = $row['AA_class'];
                    }
                } else {
                    if ($row['AA_area'] == $sales_CR_area && $row['AA_equip_name'] == $sales_DO_BH_equipment) {
                        $sales_CR_household = $row['AA_class'];
                        $sales_CR_photo     = $row['AA_item'];
                        $sales_DO_BH_item   = $row['AA_type'];
                    }
                }
                $i++;
            }
        }
    }

    $sql = "SELECT `AA_no1` FROM `AA_basic_case` WHERE `AA_platform_code` = 'AA22'"; // 璞真合和
    if ($result = $mysqli->query($sql)) {
        $row_num = mysqli_num_rows($result);
        if ($row_num > 0) {
            $rows              = $result->fetch_all(MYSQLI_ASSOC);
            $rows[0]['AA_no1'] = json_decode($rows[0]['AA_no1'], true);
            foreach ($rows[0]['AA_no1'] as $key => $value) {
                if ($value[5] == '公設') {
                    $value[5] = '00';
                }
                if (isset($value[6])) {
                    if ($sales_CR_address == $value[6]) {
                        if ($sales_CR_household == '公設') {
                            $sales_area_code = $value[5];
                        } else {
                            if ((int) $floor_code >= (int) $value[1] && (int) $floor_code <= (int) $value[2]) {
                                $sales_CR_household = $value[5] . '戶';
                                $sales_area_code    = $value[5];
                            } else {
                                $sales_area_code = $value[5];
                            }
                            break;
                        }
                    }
                }
            }
        }
    }

    if (strlen($floor_code) == 1) {
        $floor_code = 'L0' . $floor_code;
    } else if (strlen($floor_code) == 2) {
        $floor_code = 'L' . $floor_code;
    } else {
        $floor_code = $floor_code;
    }

    if ($sales_CR_household == '公設') {
        $area_code = 'PU';
    } else {
        $area_code = 'PR';
    }

    $sales_list_number = $sales_build_code . '-' . $floor_code . '-' . $sales_area_code . '-' . $area_code;

    $inform_email = $_POST['email']; // 通知主辦
    $reply_email  = $_POST['ca_name3'];
    $email_copy   = $_POST['email_copy'];

    $sql    = "select count(sales_case_number) from AA22_sales_platform where sales_list_number='" . $sales_list_number . "' and sales_case_number='" . $sales_case . "'";
    $result = $mysqli->query($sql);
    $number = 0;
    while ($row = $result->fetch_row()) {
        $number = sprintf('%03d', $row[0] + 1);
    }

    $sql = "insert into AA22_sales_platform(sales_case_number,sales_list_number,sales_CR_status,sales_CR_date,sales_CR_time,sales_CR_account,sales_CR_apply,sales_CR_address,sales_CR_contact,sales_CR_contact_phone,sales_CR_description,sales_CR_floor,sales_CR_household,sales_CR_area,sales_CR_photo,sales_DO_status,sales_DO_BH_date,sales_DO_BH_time,sales_DO_BH_account,sales_DO_BH,sales_DO_BH_dealwith,sales_DO_BH_type,sales_DO_BH_item,sales_DO_BH_equipment,sales_DO_BH_note,sales_DO_BH_super,sales_DO_BK_date,sales_DO_BK_time,sales_DO_BK_account,sales_DO_BK,sales_DO_BK_dealwith,sales_DO_BK_type,sales_DO_BK_item,sales_DO_BK_equipment,sales_DO_BK_note,sales_DO_BK_super,sales_DO_BE_date,sales_DO_BE_time,sales_DO_BE_account,sales_DO_BE,sales_DO_BE_confirm,sales_DO_BE_note,sales_RA_status,sales_RA_SH_date,sales_RA_SH_time,sales_RA_SH_account,sales_RA_SH,sales_RA_SH_handle,sales_RA_SH_note,sales_AC_status,sales_AC_apply_date,sales_AC_apply_time,sales_AC_apply_account,sales_AC_apply,sales_AC_apply_inform,sales_AC_apply_deadline,sales_AC_apply_file_upload,sales_AC_apply_company_name,sales_AC_apply_company_phone,sales_AC_apply_company_email,sales_AC_apply_supervisor_date,sales_AC_apply_supervisor_time,sales_AC_apply_supervisor_account,sales_AC_apply_supervisor,sales_AC_apply_supervisor_confirm,sales_AC_apply_supervisor_note,sales_AC_SS_date,sales_AC_SS_time,sales_AC_SS_account,sales_AC_SS,sales_AC_SS_confirm,sales_AC_SS_note,sales_AC_VE_date,sales_AC_VE_time,sales_AC_VE_account,sales_AC_VE,sales_AC_VE_contact,sales_AC_VE_contact_phone,sales_AC_VE_survey,sales_AC_VE_cost,sales_AC_VE_file_upload,sales_AC_VE_note,sales_CM_status,sales_CM_apply_date,sales_CM_apply_time,sales_CM_apply_account,sales_CM_apply,sales_CM_discuss_money,sales_CM_apply_supervisor,sales_CM_note,sales_CM_DM_date,sales_CM_DM_time,sales_CM_DM_account,sales_CM_DM,sales_CM_DM_confirm,sales_CM_DM_note,sales_CM_FM_date,sales_CM_FM_time,sales_CM_FM_account,sales_CM_FM,sales_CM_FM_confirm,sales_CM_FM_note,sales_CM_XM_date,sales_CM_XM_time,sales_CM_XM_account,sales_CM_XM,sales_CM_XM_confirm,sales_CM_XM_note,sales_CM_YM_date,sales_CM_YM_time,sales_CM_YM_account,sales_CM_YM,sales_CM_YM_confirm,sales_CM_YM_note,sales_CM_GM_date,sales_CM_GM_time,sales_CM_GM_account,sales_CM_GM,sales_CM_GM_confirm,sales_CM_GM_note,sales_CM_CH_date,sales_CM_CH_time,sales_CM_CH_account,sales_CM_CH,sales_CM_CH_confirm,sales_AM_status,sales_AM_VE_date,sales_AM_VE_time,sales_AM_VE_account,sales_AM_VE,sales_AM_VE_file_upload,sales_AM_VE_confirm,sales_AM_VE_note,sales_AM_apply_date,sales_AM_apply_time,sales_AM_apply_account,sales_AM_apply,sales_AM_apply_confirm,sales_AM_apply_note,sales_AM_DM_date,sales_AM_DM_time,sales_AM_DM_account,sales_AM_DM,sales_AM_DM_confirm,sales_AM_DM_note,sales_AM_FM_date,sales_AM_FM_time,sales_AM_FM_account,sales_AM_FM,sales_AM_FM_confirm,sales_AM_FM_note,sales_AM_BH_date,sales_AM_BH_time,sales_AM_BH_account,sales_AM_BH,sales_AM_BH_finish,sales_AM_BH_note,sales_FM_status,sales_FM_DM_date,sales_FM_DM_time,sales_FM_DM_account,sales_FM_DM,sales_FM_DM_finish,sales_FM_GM_date,sales_FM_GM_time,sales_FM_GM_account,sales_FM_GM,sales_FM_GM_finish,sales_CR_photo_time,sales_AM_photo,sales_AM_photo_time,sales_AR_photo,sales_AR_photo_time,sales_CASE_time,sales_VD_time,sales_SV_time,sales_RE_time,sales_CR,sales_AC,sales_CM,sales_AM,sales_AR,sales_RC,sales_AP,sales_CC,sales_list_number2) values ('" . $sales_case . "','" . $sales_list_number . "','已完成','" . $date . "','" . $time . "','" . $sales_CR_account . "','" . $sales_CR_apply . "','" . $sales_CR_address . "','" . $sales_CR_contact . "','" . $sales_CR_contact_phone . "','" . $sales_CR_description . "','" . $sales_CR_floor . "','" . $sales_CR_household . "','" . $sales_CR_area . "','" . $sales_CR_photo . "','','','','','','','','" . $sales_DO_BH_item . "','" . $sales_DO_BH_equipment . "','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','',1,0,0,0,0,0,'','','" . $number . "')";

    // 寄信除錯表
    $spreadsheetId      = '1lE-iDPi-geWJUAkP0uMj6Hte6eeltk8tqhsveFhJUV0'; // 寄信除錯表
    $expected_character = '業務主辦1'; // 預計 要給下一棒的角色 業務主辦1
    $expected_name      = '';
    $expected_email     = '';
    $range              = '璞真合和!A1:D100';
    // $range = '寄信紀錄!A1:A2500';
    $response = $sheets->spreadsheets_values->get($spreadsheetId, $range, ['majorDimension' => 'ROWS']);
    $values   = $response->getValues();

    $pre_number = 1;
    if (empty($values)) {
        print "No data found.\n";
    } else {
        foreach ($values as $row) {
            if ($expected_character == $row[0]) {
                $expected_name  = $row[2];
                $expected_email = $row[3];
            }
        }
    }

    // 獲取寄信對象的職稱
    $title = '';
    $range = '同仁!A2:E';
    $response = $sheets->spreadsheets_values->get($spreadsheetId, $range, ['majorDimension' => 'ROWS']);
    $values = $response->getValues();

    $pre_number = 1;
    if (empty($values)) {
        print "No data found.\n";
    }else {
        foreach ($values as $row) {
            if ($expected_name == $row[1]) {
                $title = $row[4];
            }
        }
    }

// 執行
    if ($mysqli->query($sql) === true) {
        $sql = "insert into AA_sales_platform_history(sales_case_number,sales_list_number,sales_CR_status,sales_CR_date,sales_CR_time,sales_CR_account,sales_CR_apply,sales_CR_address,sales_CR_contact,sales_CR_contact_phone,sales_CR_description,sales_CR_floor,sales_CR_household,sales_CR_area,sales_CR_photo,sales_DO_status,sales_DO_BH_date,sales_DO_BH_time,sales_DO_BH_account,sales_DO_BH,sales_DO_BH_dealwith,sales_DO_BH_type,sales_DO_BH_item,sales_DO_BH_equipment,sales_DO_BH_note,sales_DO_BH_super,sales_DO_BK_date,sales_DO_BK_time,sales_DO_BK_account,sales_DO_BK,sales_DO_BK_dealwith,sales_DO_BK_type,sales_DO_BK_item,sales_DO_BK_equipment,sales_DO_BK_note,sales_DO_BK_super,sales_DO_BE_date,sales_DO_BE_time,sales_DO_BE_account,sales_DO_BE,sales_DO_BE_confirm,sales_DO_BE_note,sales_RA_status,sales_RA_SH_date,sales_RA_SH_time,sales_RA_SH_account,sales_RA_SH,sales_RA_SH_handle,sales_RA_SH_note,sales_AC_status,sales_AC_apply_date,sales_AC_apply_time,sales_AC_apply_account,sales_AC_apply,sales_AC_apply_inform,sales_AC_apply_deadline,sales_AC_apply_file_upload,sales_AC_apply_company_name,sales_AC_apply_company_phone,sales_AC_apply_company_email,sales_AC_apply_supervisor_date,sales_AC_apply_supervisor_time,sales_AC_apply_supervisor_account,sales_AC_apply_supervisor,sales_AC_apply_supervisor_confirm,sales_AC_apply_supervisor_note,sales_AC_SS_date,sales_AC_SS_time,sales_AC_SS_account,sales_AC_SS,sales_AC_SS_confirm,sales_AC_SS_note,sales_AC_VE_date,sales_AC_VE_time,sales_AC_VE_account,sales_AC_VE,sales_AC_VE_contact,sales_AC_VE_contact_phone,sales_AC_VE_survey,sales_AC_VE_cost,sales_AC_VE_file_upload,sales_AC_VE_note,sales_CM_status,sales_CM_apply_date,sales_CM_apply_time,sales_CM_apply_account,sales_CM_apply,sales_CM_discuss_money,sales_CM_apply_supervisor,sales_CM_note,sales_CM_DM_date,sales_CM_DM_time,sales_CM_DM_account,sales_CM_DM,sales_CM_DM_confirm,sales_CM_DM_note,sales_CM_FM_date,sales_CM_FM_time,sales_CM_FM_account,sales_CM_FM,sales_CM_FM_confirm,sales_CM_FM_note,sales_CM_XM_date,sales_CM_XM_time,sales_CM_XM_account,sales_CM_XM,sales_CM_XM_confirm,sales_CM_XM_note,sales_CM_YM_date,sales_CM_YM_time,sales_CM_YM_account,sales_CM_YM,sales_CM_YM_confirm,sales_CM_YM_note,sales_CM_GM_date,sales_CM_GM_time,sales_CM_GM_account,sales_CM_GM,sales_CM_GM_confirm,sales_CM_GM_note,sales_CM_CH_date,sales_CM_CH_time,sales_CM_CH_account,sales_CM_CH,sales_CM_CH_confirm,sales_AM_status,sales_AM_VE_date,sales_AM_VE_time,sales_AM_VE_account,sales_AM_VE,sales_AM_VE_file_upload,sales_AM_VE_confirm,sales_AM_VE_note,sales_AM_apply_date,sales_AM_apply_time,sales_AM_apply_account,sales_AM_apply,sales_AM_apply_confirm,sales_AM_apply_note,sales_AM_DM_date,sales_AM_DM_time,sales_AM_DM_account,sales_AM_DM,sales_AM_DM_confirm,sales_AM_DM_note,sales_AM_FM_date,sales_AM_FM_time,sales_AM_FM_account,sales_AM_FM,sales_AM_FM_confirm,sales_AM_FM_note,sales_AM_BH_date,sales_AM_BH_time,sales_AM_BH_account,sales_AM_BH,sales_AM_BH_finish,sales_AM_BH_note,sales_FM_status,sales_FM_DM_date,sales_FM_DM_time,sales_FM_DM_account,sales_FM_DM,sales_FM_DM_finish,sales_FM_GM_date,sales_FM_GM_time,sales_FM_GM_account,sales_FM_GM,sales_FM_GM_finish,sales_CR_photo_time,sales_AM_photo,sales_AM_photo_time,sales_AR_photo,sales_AR_photo_time,sales_CASE_time,sales_VD_time,sales_SV_time,sales_RE_time,sales_CR,sales_AC,sales_CM,sales_AM,sales_AR,sales_RC,sales_AP,sales_CC,sales_list_number2) values ('" . $sales_case . "','" . $sales_list_number . "','已完成','" . $date . "','" . $time . "','" . $sales_CR_account . "','" . $sales_CR_apply . "','" . $sales_CR_address . "','" . $sales_CR_contact . "','" . $sales_CR_contact_phone . "','" . $sales_CR_description . "','" . $sales_CR_floor . "','" . $sales_CR_household . "','" . $sales_CR_area . "','" . $sales_CR_photo . "','','','','','','','','" . $sales_DO_BH_item . "','" . $sales_DO_BH_equipment . "','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','',1,0,0,0,0,0,'','','" . $number . "')";
        $mysqli->query($sql);

        // 最新一筆
        $sql    = 'select * from AA22_sales_platform order by sales_id DESC limit 1';
        $result = $mysqli->query($sql);
        $number = '';
        while ($row = $result->fetch_row()) {
            $number = $row[0];
        }

        // 儲存照片資料(新版，要對應AA平台的路徑和檔名)
        if (isset($_FILES['img_data'])) {
            for ($count = 0; $count < count($_FILES['img_data']['name']); $count++) {
                if ( ! empty($_FILES['img_data']['tmp_name'][$count])) {
                    move_uploaded_file($_FILES['img_data']['tmp_name'][$count], $filePath . $number . '_' . $sales_case . '_' . $_FILES['img_data']['name'][$count]);

                    // 寫入 Log
                    $ip     = $_SERVER['REMOTE_ADDR']; // 抓 IP
                    $myfile = fopen('log/callrepair_photo.txt', 'a') or die('Unable to open file!');
                    $txt    = $ip . ' ' . $sales_case . ' ' . $sales_CR_contact . ' 叫修照片：' . ' ' . $number . '_' . $_FILES['img_data']['name'][$count] . ' ' . $all_date . "\r\n";
                    fwrite($myfile, $txt);
                    fclose($myfile);
                }
            }
        }

        // 單號
        $arr    = array();
        $sql    = 'select sales_case_number,sales_list_number,sales_list_number2 from AA22_sales_platform order by sales_id DESC limit 1';
        $result = $mysqli->query($sql);

        while ($row = $result->fetch_row()) {
            $serial_number = $row[0] . '-' . $row[1] . '-' . $row[2];
        }

        // 寄信紀錄
        $sql = "INSERT INTO `AA_mail_check`
                (`id`, `case_name`, `sales_list_number`, `sales_state`, `send_name`, `send_mail`, `receive_name`, `receive_mail`, `expected_name`, `expected_mail`, `Cdate`, `Ctime`)
                VALUES
                (NULL, '璞真合和', '" . $serial_number . "', '修繕申請', '" . $sales_CR_apply . "', '" . $sales_CR_account . "', '" . $expected_name . "', '" . $inform_email . "', '" . $expected_name . "', '" . $expected_email . "', '" . $date . "', '" . $time . "');";
        if ( ! ($mysqli->query($sql))) {
            // 寫入 Log
            $ip     = $_SERVER['REMOTE_ADDR']; // 抓 IP
            $myfile = fopen('log/CheckMail.txt', 'a') or die('Unable to open file!');
            $txt    = $ip . ' ' . $sales_case . ' ' . $sales_CR_contact . ' 叫修單號：' . ' ' . $mysqli->error . ' ' . $all_date . "\r\n";
            fwrite($myfile, $txt);
            fclose($myfile);
        }

        $range    = '寄信紀錄!A1:A3000';
        $response = $sheets->spreadsheets_values->get($spreadsheetId, $range, ['majorDimension' => 'ROWS']);
        $values   = $response->getValues();

        $mail_number = 1;
        $pre_number  = 1;
        if (empty($values)) {
            print "No data found.\n";
        } else {
            foreach ($values as $row) {
                $mail_number++;
            }
        }

        $val = [['璞真合和', $serial_number, '修繕申請', $sales_CR_apply, $sales_CR_account, $expected_name, $inform_email, $expected_name, $expected_email, $date . ' ' . $time]];

        // 上傳 A-A
        $updateRange = '寄信紀錄!A' . $mail_number . ':J' . $mail_number;
        $updateBody  = new \Google_Service_Sheets_ValueRange([
            'range'          => $updateRange,
            'majorDimension' => 'ROWS',
            'values'         => $val,
        ]);

        $sheets->spreadsheets_values->update(
            $spreadsheetId,
            $updateRange,
            $updateBody,
            ['valueInputOption' => 'USER_ENTERED']
        );

        // 申請者
        $mailbody = '<html>
	        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
	        <head></head><body>';
        $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:20px;">親愛的住戶 您好：</h2>';
        $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:20px;">' . $_POST['reply_content'] . '</h2>';
        $mailbody .= '<br>';
        $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:12px;">璞真建設售服管理平台</p>';
        $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:12px;">本郵件由系統發送，請勿直接回覆</p>';

        // -----------導入這------------
        $addAddress[] = 'biottaiwan@gmail.com';
        $subject = '璞真合和-' . $sales_CR_floor . '-' . $sales_CR_household . '-住戶叫修申請';
        $body    = $mailbody;
        if ( ! sendMail($body, $subject, $addAddress)) {
            throw new Exception('寄信失敗1');
        }

        // 判斷 實際收信人、預計收信人 是否相同
        // 業務主辦
        $mailbody = '<html>
		<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
		<head></head><body>';
        $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:20px;">'  . $title . '您好：</h2>';
        $mailbody .= '<h3 style="font-family:\'微軟正黑體\';font-size:17px;">' . $sales_CR_contact . '(先生/小姐) 提出叫修<br>
			單號：' . $serial_number . '<br>
			修繕內容：' . $sales_CR_description . '</h3>';
        $mailbody .= '<h2 style="font-family:\'微軟正黑體\';font-size:20px;">請確認「修繕項目」，感謝您的協助。</h2>';
        $mailbody .= '<a href="https://ici-biot.com/ici/ap/ionic_app/AA_platform/#/reviewpage/' . $number . '*B54-AA05"><img src="https://ici-biot.com/ici/ap/ionic_app/mservice/image/river_animal.png" style="width:128px; height:128px" title="White flower" alt="Flower"></a>';
        $mailbody .= '<p style="font-family:\'微軟正黑體\';font-size:12px;">本郵件由系統發送，請勿直接回覆</p>';

        $addAddress[] = 'biottaiwan@gmail.com';

        $addAddress[] = $inform_email; // 這個之後要補上(寄給業務主辦)
        $subject      = '璞真合和-' . $sales_CR_floor . '-' . $sales_CR_household . '-修繕項目確認';
        $body         = $mailbody;
        if ( ! sendMail($body, $subject, $addAddress)) {
            throw new Exception('寄信失敗2');
        }

        print_r(json_encode('送出成功'));
    } else {
        // 寫入 Log
        $ip     = $_SERVER['REMOTE_ADDR']; // 抓 IP
        $myfile = fopen('log/callrepair.txt', 'a') or die('Unable to open file!');
        $txt    = $ip . ' ' . $sales_case . ' ' . $sales_CR_contact . ' 叫修單號：' . ' ' . $mysqli->error . ' ' . $all_date . "\r\n";
        fwrite($myfile, $txt);
        fclose($myfile);

        print_r(json_encode('送出失敗，請再試一次'));
    }
} catch (Exception $e) {
    print_r(json_encode($e->getmessage()));
}
$mysqli->close();
