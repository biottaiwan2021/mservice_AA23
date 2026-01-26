import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams ,App } from 'ionic-angular';
import * as moment from "moment";
import { Observable } from 'rxjs/Observable';
import { HttpClient } from '@angular/common/http';
import { MaintainPage } from '../maintain/maintain';

@IonicPage()
@Component({
  selector: 'page-repairhistory',
  templateUrl: 'repairhistory.html',
})

export class RepairhistoryPage {
  all_data: any = []
  status = [] // 目前叫修案件進度
  date = ""
  imgUrl = [] // 顯示在細節頁面的照片
  imgUrl1 = []
  imgUrl2 = []
  count_number = -1
  file_array = []
  user: string = ''; // 登入者email
  isPJ:boolean = false; // 是否為璞真人員
  imageToPass = []; 
  
  constructor(public navCtrl: NavController, public navParams: NavParams, public http:HttpClient,public app: App) {

    var date = new Date().toISOString();
    this.date = moment(date).format('YYYY/MM/DD');

    // console.log(window.localStorage.getItem('email')); // 使用者登入帳號
    console.log(window.localStorage.getItem('password')); // 密碼(已加密)
    console.log(window.localStorage.getItem('name')); // 姓名
    console.log(window.localStorage.getItem('code'));
    // 判斷登入者是否為璞真人員
    this.user = window.localStorage.getItem('sendEmail');
    const domain1 = "@pj.com.tw";
    const domain2 = "@cmp.com.tw";
    let regex1 = new RegExp(domain1 + "$");
    let regex2 = new RegExp(domain2 + "$");
    if (regex1.test(this.user) || regex2.test(this.user)) {
      this.isPJ = true;
    }else {
      this.isPJ = false;
    }
    this.read_all_repair_data();
  }

  ionViewDidEnter(){
    if(window.localStorage.getItem('login_session_id') != "mservice_AA23"){
      sessionStorage.clear()
      window.localStorage.clear()
      let nav = this.app.getRootNav()
      nav.setRoot('Login2Page',{'redirect':'true'});
    } 
  }
  
  // 判斷叫修進度(璞真人員)
  sessionJudgePJ(repairRecord: any) { // repairRecord: 單筆叫修紀錄
    if (repairRecord['sales_AM_BH_account'] === '') {
      if (
        repairRecord['sales_CM_GM_account'] === '' ||
        repairRecord['sales_AM_apply_account'] === '' ||
        repairRecord['sales_AM_DM_account'] === '' ||
        repairRecord['sales_AM_FM_account'] === ''
      ) {
          if (parseInt(repairRecord['sales_AC_VE_cost']) > 500000) {
              if (
                repairRecord['sales_CM_GM_account'] == '' ||
                repairRecord['sales_AM_apply_account'] == '' ||
                repairRecord['sales_AM_DM_account'] == '' ||
                repairRecord['sales_AM_FM_account'] == ''
              ) {
                  if (repairRecord['sales_RA_SH_handle'] === '售服自行辦理') { // 自行辦理
                      if (
                        repairRecord['sales_AC_apply_account'] == '' ||
                        repairRecord['sales_AC_apply_supervisor_account'] == '' ||
                        repairRecord['sales_CM_apply_account'] == ''
                      ) {
                          if (repairRecord['sales_RA_SH_account'] == '') {
                              if (repairRecord['sales_DO_BE_account'] == '') {
                                  if (repairRecord['sales_DO_BH_account'] == '') {
                                      this.status.push('修繕申請');
                                  } else {
                                      this.status.push('修繕申請');
                                  }
                              } else {
                                  this.status.push('派修判斷');
                              }
                          } else {
                              this.status.push('修繕指派');
                          }
                      } else {
                          this.status.push('廠商聯繫');
                      }
                  } else {// 非自行辦理
                      if (
                        repairRecord['sales_AC_apply_account'] == '' ||
                        repairRecord['sales_AC_apply_supervisor_account'] == '' ||
                        repairRecord['sales_AC_SS_account'] == '' ||
                        repairRecord['sales_CM_apply_account'] == ''
                      ) {
                          if (repairRecord['sales_RA_SH_account'] == '') {
                              if (repairRecord['sales_DO_BE_account'] == '') {
                                  if (repairRecord['sales_DO_BH_account'] == '') {
                                      this.status.push('修繕申請');
                                  } else {
                                      this.status.push('修繕申請');
                                  }
                              } else {
                                  this.status.push('派修判斷');
                              }
                          } else {
                              this.status.push('修繕指派');
                          }
                      } else {
                          this.status.push('廠商聯繫');
                      }
                  }
              } else {
                  this.status.push('費用簽核');
              }
          } else if (parseInt(repairRecord['sales_AC_VE_cost']) < 500000 && parseInt(repairRecord['sales_AC_VE_cost']) > 0) {
              if (
                repairRecord['sales_CM_GM_account'] == '' ||
                repairRecord['sales_AM_apply_account'] == '' ||
                repairRecord['sales_AM_DM_account'] == ''
              ) {
                  if (repairRecord['sales_RA_SH_handle'] === '售服自行辦理') {
                      if (
                        repairRecord['sales_AC_apply_account'] == '' ||
                        repairRecord['sales_AC_apply_supervisor_account'] == '' ||
                        repairRecord['sales_CM_apply_account'] == ''
                      ) {
                          if (repairRecord['sales_RA_SH_account'] == '') {
                              if (repairRecord['sales_DO_BE_account'] == '') {
                                  if (repairRecord['sales_DO_BH_account'] == '') {
                                      this.status.push('修繕申請');
                                  } else {
                                      this.status.push('修繕申請');
                                  }
                              } else {
                                  this.status.push('派修判斷');
                              }
                          } else {
                              this.status.push('修繕指派');
                          }
                      } else {
                          this.status.push('廠商聯繫');
                      }
                  } else {
                      if (
                        repairRecord['sales_AC_apply_account'] == '' ||
                        repairRecord['sales_AC_apply_supervisor_account'] == '' ||
                        repairRecord['sales_AC_SS_account'] == '' ||
                        repairRecord['sales_CM_apply_account'] == ''
                      ) {
                          if (repairRecord['sales_RA_SH_account'] == '') {
                              if (repairRecord['sales_DO_BE_account'] == '') {
                                  if (repairRecord['sales_DO_BH_account'] == '') {
                                      this.status.push('修繕申請');
                                  } else {
                                      this.status.push('修繕申請');
                                  }
                              } else {
                                  this.status.push('派修判斷');
                              }
                          } else {
                              this.status.push('修繕指派');
                          }
                      } else {
                          this.status.push('廠商聯繫');
                      }
                  }
              } else {
                  this.status.push('費用簽核');
              }
          } else {
              if (repairRecord['sales_CM_GM_account'] == '' || repairRecord['sales_AM_apply_account'] == '') {
                  if (repairRecord['sales_RA_SH_handle'] === '售服自行辦理') {
                      if (
                        repairRecord['sales_AC_apply_account'] == '' ||
                        repairRecord['sales_AC_apply_supervisor_account'] == '' ||
                        repairRecord['sales_CM_apply_account'] == ''
                      ) {
                          if (repairRecord['sales_RA_SH_account'] == '') {
                              if (repairRecord['sales_DO_BE_account'] == '') {
                                  if (repairRecord['sales_DO_BH_account'] == '') {
                                      this.status.push('修繕申請');
                                  } else {
                                      this.status.push('修繕申請');
                                  }
                              } else {
                                  this.status.push('派修判斷');
                              }
                          } else {
                              this.status.push('修繕指派');
                          }
                      } else {
                          this.status.push('廠商聯繫');
                      }
                  } else {
                      if (
                        repairRecord['sales_AC_apply_account'] == '' ||
                        repairRecord['sales_AC_apply_supervisor_account'] == '' ||
                        repairRecord['sales_AC_SS_account'] == '' ||
                        repairRecord['sales_CM_apply_account'] == ''
                      ) {
                          if (repairRecord['sales_RA_SH_account'] == '') {
                              if (repairRecord['sales_DO_BE_account'] == '') {
                                  if (repairRecord['sales_DO_BH_account'] == '') {
                                      this.status.push('修繕申請');
                                  } else {
                                      this.status.push('修繕申請');
                                  }
                              } else {
                                  this.status.push('派修判斷');
                              }
                          } else {
                              this.status.push('修繕指派');
                          }
                      } else {
                          this.status.push('廠商聯繫');
                      }
                  }
              } else {
                  this.status.push('費用簽核');
              }
          }
      } else {
          this.status.push('修繕作業');
      }
    } else {
      this.status.push('結案留存');
    }
  }
  
  // 判斷修繕進度(一般)
  sessionJudgeNormal(repairRecord: any, index: number) {
    if(repairRecord['sales_FM_status'] !== '已完成') {
      if (repairRecord['sales_CM_status'] === '已完成' || repairRecord['sales_AC_status'] === '已完成') {
        this.status.push("修繕作業");
      }else if (repairRecord['sales_RA_status'] === '已完成' || repairRecord['sales_DO_status'] === '已完成') {
        this.status.push("廠商聯繫");
      }else if(repairRecord['sales_CR_status'] === '已完成') {
        this.status.push("申請成案");
      }else {
        this.status.push("none");
      }
      if(repairRecord['sales_DO_BH_type'] === "" && this.status[index] === "申請成案") {
        this.all_data[index]['sales_DO_BH_type'] = "尚未分類";
      }
      this.loadImageUrl(repairRecord['sales_id'],this.all_data[index]['sales_list_number_combine']);
      index += 1;

    }else if (repairRecord['sales_AM_BH'] === '確認完成') {
      var day1 = new Date(repairRecord['sales_AM_BH_date']).getTime()
      var day2 = new Date(this.date).getTime()
      var difference= day2-day1;
      var days = difference/(1000 * 3600 * 24)
      if(days < 14){
        this.status.push("已結案")
        if(repairRecord['sales_DO_BH_type'] === "" && this.status[index] === "申請成案"){
          this.all_data[index]['sales_DO_BH_type'] = "尚未分類"
        }
        this.loadImageUrl(repairRecord['sales_id'],this.all_data[index]['sales_list_number_combine'])
        index += 1;
      }
    }else {
      var day1 = new Date(repairRecord['sales_DO_BH_date']).getTime()
      var day2 = new Date(this.date).getTime()
      var difference= day2-day1;
      var days = difference/(1000 * 3600 * 24)
      if(days < 14){
        this.status.push("已結案");
        if(repairRecord['sales_DO_BH_type'] === "" && this.status[index] === "申請成案"){
          this.all_data[index]['sales_DO_BH_type'] = "尚未分類"
        }
        this.loadImageUrl(repairRecord['sales_id'],this.all_data[index]['sales_list_number_combine'])
        index += 1;
      }
    }
  }

  // 抓所有叫修進度(之前寫法)
  // read_all_repair_data() {
  //   let data: Observable<any>;
  //   this.all_data = [];
    
  //   data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA21/read_all_repair_data.php?email=' + window.localStorage.getItem('email') +'&case=AA21');
  //   data.subscribe(result => {
  //     result = JSON.stringify(result);
  //     result = JSON.parse(result);
      
  //     result.forEach((element: any, index: number) => {
  //       this.all_data.push(element); // all_data儲存每一筆叫修紀錄
  //       // 判斷叫修案件進度
  //       if (this.isPJ) { // 璞真人員: 7階段
  //         this.sessionJudgePJ(element);
  //       }else { // 非璞真人員: 4階段
  //         this.sessionJudgeNormal(element, index);
  //       }
  //     })

  //   }, error => {
  //     alert('讀取資料有誤!');
  //     console.log(error);
  //   })
  // }
  read_all_repair_data(){

    let data: Observable<any>;
    this.all_data = []

    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_all_repair_data.php?email=' + window.localStorage.getItem('email') +'&case=AA23');
    data.subscribe(result => {
        result = JSON.stringify(result);
        result = JSON.parse(result);
        let i = 0
        console.log(result)

        if (this.isPJ) {
          result.forEach(element => {
            if (element['sales_AM_BH_account'] === '') {
              if (
                element['sales_CM_GM_account'] === '' ||
                element['sales_AM_apply_account'] === '' ||
                element['sales_AM_DM_account'] === '' ||
                element['sales_AM_FM_account'] === ''
              ) {
                  if (parseInt(element['sales_AC_VE_cost']) > 500000) {
                      if (
                        element['sales_CM_GM_account'] == '' ||
                        element['sales_AM_apply_account'] == '' ||
                        element['sales_AM_DM_account'] == '' ||
                        element['sales_AM_FM_account'] == ''
                      ) {
                          if (element['sales_RA_SH_handle'] === '售服自行辦理') { // 自行辦理
                              if (
                                element['sales_AC_apply_account'] == '' ||
                                element['sales_AC_apply_supervisor_account'] == '' ||
                                element['sales_CM_apply_account'] == ''
                              ) {
                                  if (element['sales_RA_SH_account'] == '') {
                                      if (element['sales_DO_BE_account'] == '') {
                                          if (element['sales_DO_BH_account'] == '') {
                                              this.status.push('修繕申請');
                                          } else {
                                              this.status.push('修繕申請');
                                          }
                                      } else {
                                          this.status.push('派修判斷');
                                      }
                                  } else {
                                      this.status.push('修繕指派');
                                  }
                              } else {
                                  this.status.push('廠商聯繫');
                              }
                          } else {// 非自行辦理
                              if (
                                element['sales_AC_apply_account'] == '' ||
                                element['sales_AC_apply_supervisor_account'] == '' ||
                                element['sales_AC_SS_account'] == '' ||
                                element['sales_CM_apply_account'] == ''
                              ) {
                                  if (element['sales_RA_SH_account'] == '') {
                                      if (element['sales_DO_BE_account'] == '') {
                                          if (element['sales_DO_BH_account'] == '') {
                                              this.status.push('修繕申請');
                                          } else {
                                              this.status.push('修繕申請');
                                          }
                                      } else {
                                          this.status.push('派修判斷');
                                      }
                                  } else {
                                      this.status.push('修繕指派');
                                  }
                              } else {
                                  this.status.push('廠商聯繫');
                              }
                          }
                      } else {
                          this.status.push('費用簽核');
                      }
                  } else if (parseInt(element['sales_AC_VE_cost']) < 500000 && parseInt(element['sales_AC_VE_cost']) > 0) {
                      if (
                        element['sales_CM_GM_account'] == '' ||
                        element['sales_AM_apply_account'] == '' ||
                        element['sales_AM_DM_account'] == ''
                      ) {
                          if (element['sales_RA_SH_handle'] === '售服自行辦理') {
                              if (
                                element['sales_AC_apply_account'] == '' ||
                                element['sales_AC_apply_supervisor_account'] == '' ||
                                element['sales_CM_apply_account'] == ''
                              ) {
                                  if (element['sales_RA_SH_account'] == '') {
                                      if (element['sales_DO_BE_account'] == '') {
                                          if (element['sales_DO_BH_account'] == '') {
                                              this.status.push('修繕申請');
                                          } else {
                                              this.status.push('修繕申請');
                                          }
                                      } else {
                                          this.status.push('派修判斷');
                                      }
                                  } else {
                                      this.status.push('修繕指派');
                                  }
                              } else {
                                  this.status.push('廠商聯繫');
                              }
                          } else {
                              if (
                                element['sales_AC_apply_account'] == '' ||
                                element['sales_AC_apply_supervisor_account'] == '' ||
                                element['sales_AC_SS_account'] == '' ||
                                element['sales_CM_apply_account'] == ''
                              ) {
                                  if (element['sales_RA_SH_account'] == '') {
                                      if (element['sales_DO_BE_account'] == '') {
                                          if (element['sales_DO_BH_account'] == '') {
                                              this.status.push('修繕申請');
                                          } else {
                                              this.status.push('修繕申請');
                                          }
                                      } else {
                                          this.status.push('派修判斷');
                                      }
                                  } else {
                                      this.status.push('修繕指派');
                                  }
                              } else {
                                  this.status.push('廠商聯繫');
                              }
                          }
                      } else {
                          this.status.push('費用簽核');
                      }
                  } else {
                      if (element['sales_CM_GM_account'] == '' || element['sales_AM_apply_account'] == '') {
                          if (element['sales_RA_SH_handle'] === '售服自行辦理') {
                              if (
                                element['sales_AC_apply_account'] == '' ||
                                element['sales_AC_apply_supervisor_account'] == '' ||
                                element['sales_CM_apply_account'] == ''
                              ) {
                                  if (element['sales_RA_SH_account'] == '') {
                                      if (element['sales_DO_BE_account'] == '') {
                                          if (element['sales_DO_BH_account'] == '') {
                                              this.status.push('修繕申請');
                                          } else {
                                              this.status.push('修繕申請');
                                          }
                                      } else {
                                          this.status.push('派修判斷');
                                      }
                                  } else {
                                      this.status.push('修繕指派');
                                  }
                              } else {
                                  this.status.push('廠商聯繫');
                              }
                          } else {
                              if (
                                element['sales_AC_apply_account'] == '' ||
                                element['sales_AC_apply_supervisor_account'] == '' ||
                                element['sales_AC_SS_account'] == '' ||
                                element['sales_CM_apply_account'] == ''
                              ) {
                                  if (element['sales_RA_SH_account'] == '') {
                                      if (element['sales_DO_BE_account'] == '') {
                                          if (element['sales_DO_BH_account'] == '') {
                                              this.status.push('修繕申請');
                                          } else {
                                              this.status.push('修繕申請');
                                          }
                                      } else {
                                          this.status.push('派修判斷');
                                      }
                                  } else {
                                      this.status.push('修繕指派');
                                  }
                              } else {
                                  this.status.push('廠商聯繫');
                              }
                          }
                      } else {
                          this.status.push('費用簽核');
                      }
                  }
              } else {
                  this.status.push('修繕作業');
              } 
            } else {
              this.status.push('結案留存');
            }
            this.all_data.push(element)
            this.all_data[i]['sales_list_number_combine'] = element['sales_case_number']+'-'+element['sales_list_number']+'-'+element['sales_list_number2']
            if(element['sales_DO_BH_type'] == "" && this.status[i] == "申請成案"){
            this.all_data[i]['sales_DO_BH_type'] = "尚未分類"
            }
            this.loadImageUrl(element['sales_id'],this.all_data[i]['sales_list_number_combine'])
            i = i + 1
          })
        }else {
          result.forEach(element => {
            if( element['sales_FM_status'] != '已完成'){
              if(element['sales_CM_status']=='已完成' || element['sales_AC_status']=='已完成'){
                this.status.push("修繕作業")
              }else if(element['sales_RA_status']=='已完成' || element['sales_DO_status']=='已完成'){
                this.status.push("廠商聯繫")
              }else if(element['sales_CR_status']=='已完成'){
                this.status.push("申請成案")
              }else{
                this.status.push("none")
              }
              this.all_data.push(element)
              this.all_data[i]['sales_list_number_combine'] = element['sales_case_number']+'-'+element['sales_list_number']+'-'+element['sales_list_number2']
              if(element['sales_DO_BH_type'] == "" && this.status[i] == "申請成案"){
                this.all_data[i]['sales_DO_BH_type'] = "尚未分類"
              }
              this.loadImageUrl(element['sales_id'],this.all_data[i]['sales_list_number_combine'])
              i = i + 1
            }else if( element['sales_AM_BH']=='確認完成' ){
              var day1 = new Date(element['sales_AM_BH_date']).getTime()
              var day2 = new Date(this.date).getTime()
              var difference= day2-day1;
              var days = difference/(1000 * 3600 * 24)
              if(days < 14){
                this.status.push("已結案")
                this.all_data.push(element)
                this.all_data[i]['sales_list_number_combine'] = element['sales_case_number']+'-'+element['sales_list_number']+'-'+element['sales_list_number2']
                if(element['sales_DO_BH_type'] == "" && this.status[i] == "申請成案"){
                  this.all_data[i]['sales_DO_BH_type'] = "尚未分類"
                }
                this.loadImageUrl(element['sales_id'],this.all_data[i]['sales_list_number_combine'])
                i = i + 1
              }
            }else if( element['sales_AM_BH']=='確認完成' ){
              var day1 = new Date(element['sales_AM_BH_date']).getTime()
              var day2 = new Date(this.date).getTime()
              var difference= day2-day1;
              var days = difference/(1000 * 3600 * 24)
              if(days < 14){
                this.status.push("已結案")
                this.all_data.push(element)
                this.all_data[i]['sales_list_number_combine'] = element['sales_case_number']+'-'+element['sales_list_number']+'-'+element['sales_list_number2']
                if(element['sales_DO_BH_type'] == "" && this.status[i] == "申請成案"){
                  this.all_data[i]['sales_DO_BH_type'] = "尚未分類"
                }
                this.loadImageUrl(element['sales_id'],this.all_data[i]['sales_list_number_combine'])
                i = i + 1
              }
            }else{
              var day1 = new Date(element['sales_DO_BH_date']).getTime()
              var day2 = new Date(this.date).getTime()
              var difference= day2-day1;
              var days = difference/(1000 * 3600 * 24)
              if(days < 14){
                this.status.push("已結案")
                this.all_data.push(element)
                this.all_data[i]['sales_list_number_combine'] = element['sales_case_number']+'-'+element['sales_list_number']+'-'+element['sales_list_number2']
                if(element['sales_DO_BH_type'] == "" && this.status[i] == "申請成案"){
                  this.all_data[i]['sales_DO_BH_type'] = "尚未分類"
                }
                this.loadImageUrl(element['sales_id'],this.all_data[i]['sales_list_number_combine'])
                i = i + 1
              }
            }
          });
        }
          
        
          
        
        
    },error=>{
      console.log(error)
    });
  }

  
  // 抓叫修照片
  loadImageUrl(quick_id,list_number){
    let data: Observable<any>;
    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_image_url.php?id='+quick_id);
    data.subscribe(result => {
        result = JSON.stringify(result);
        result = JSON.parse(result);
        if(result==null){
          result = []
        }
        this.imgUrl[list_number] = result; 
        this.file_array[list_number] = [];
        this.imgUrl[list_number].forEach(element => {
          this.file_array[list_number].push(element['url'].split('.')[2])
        });
    });
  }

  // 切換至單筆叫修細節頁面
  repairprogress(id: string, index: number) {
    window.localStorage.setItem('sales_id',id)
    console.log(`status: ${this.status[index]}`);
    // 傳入目前叫修資料、叫修進度、登入者身分
    this.navCtrl.push('RepairprogressPage', {'info': this.all_data[index], 'status': this.status[index], 'isPJ': this.isPJ});
    // 叫修細節資料、叫修進度、人員判斷存入localStrage(防止使用者refresh資料不見)
    // sessionStorage.setItem('detailed_info', JSON.stringify(this.all_data[index]));
    // sessionStorage.setItem('status', this.status[index]);
    sessionStorage.setItem('isPJ', JSON.stringify(this.isPJ));
    
  }

  // 回到上一頁
  back() {
    this.navCtrl.push(MaintainPage);
  }


}
