import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams, LoadingController } from 'ionic-angular';
import { Observable } from 'rxjs/Observable';
import { HttpClient } from '@angular/common/http';
import { RegisterPage } from '../register/register'
import { Forget1Page } from '../forget1/forget1'

@IonicPage()
@Component({
  selector: 'page-login2',
  templateUrl: 'login2.html',
})
export class Login2Page {
  email = ''
  password = ''
  pet = 'puppies'
  splash = false
  email_data = []
  case = "文林北路"
  case_number = "AA23"
  number:any
  show_password = false
  notify = ""
  constructor(
    public navCtrl: NavController,
    public navParams: NavParams,
    public http:HttpClient,
    public loadingCtrl: LoadingController
  ) {
    window.localStorage.setItem('case',this.case)
    this.check_notify()
  }

  // 註冊
  register(){
    this.navCtrl.push(RegisterPage)
  }

  // 忘記密碼
  forget1(){
    this.navCtrl.push(Forget1Page)
  }

  // 登入
  login(){
    this.load_login_email()
  }

  load_login_email(){
    if(this.email == "" || this.password == ""){
      alert("帳號、密碼不得為空!")
    }else{
      
      let loading = this.loadingCtrl.create({
        spinner: 'hide',
        content: `<img src="assets/imgs/loading.gif" />`,
      });
      let data: Observable<any>;
      this.email_data = []
      loading.present()
      // data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA21/read_call_repair_email.php?case_number='+this.case_number+'&email='+this.email+'&password='+this.password);
      data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_call_repair_email.php?email='+this.email+'&password='+this.password);
      // console.log(`this email: ${this.email}`);
      // console.log(`this password: ${this.password}`)
      data.subscribe(result => {
        console.log(result)
          result = JSON.stringify(result);
          result = JSON.parse(result);
          if(result['name'] == undefined){
            alert(result)
            loading.dismiss()
          }else{
            window.localStorage.setItem('email',result['platform_account']); // 登入帳號
            window.localStorage.setItem('password',result['platform_password']); // 登入密碼
            window.localStorage.setItem('name',result['name']); // 姓名
            window.localStorage.setItem('character',result['character']); // 職稱
            window.localStorage.setItem('code',result['destination']); // 登入畫面url
            window.localStorage.setItem('login_session_id','mservice_AA23'); // 案件id
            window.localStorage.setItem('sendEmail', result['email']); // 電子郵件(以後用蘭判斷是否為璞真人員:@pj.com.tw)
            loading.dismiss()
            sessionStorage.setItem('login','true')
            this.navCtrl.push('MainPage')
          }
      },error=>{
        alert("系統有異常")
        console.log(error)
        loading.dismiss()
      });
    }
  }

  change_show(){
    if(this.show_password){
      this.show_password = false
    }else{
      this.show_password = true
    }
  }
  // 最上方跑馬燈通知
  check_notify(){
    this.notify = ""
    let data: Observable<any>;
    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/check_notify.php');
    data.subscribe(result => {
      console.log(result);
      
        result = JSON.stringify(result);
        result = JSON.parse(result);
        if(result != null || result != undefined){
          this.notify = result
        }
    },error=>{
      console.log(error)
    });
  }

}
