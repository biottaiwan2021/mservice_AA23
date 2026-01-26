import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams, LoadingController } from 'ionic-angular';
import { NetworkProvider } from '../../providers/network/network';
import { Observable } from 'rxjs/Observable';
import { HttpClient } from '@angular/common/http';

@IonicPage()
@Component({
  selector: 'page-register',
  templateUrl: 'register.html',
})
export class RegisterPage {
  case = '文林北路'
  address = ''
  floor = ''
  unit = '住戶'
  name = ''
  account = ''
  email = '' // 信箱驗證碼
  email_auth = '' // 信箱
  password = '' // 密碼
  phone = ''
  line = ''
  character = ['住戶','物管經理','業務主辦','業務主管','售服主辦','工務主辦','工務主管','機電主辦','機電主管','售服主管','建工部主管','副總經理','總經理','廠商']
  basic_data = []
  case_arr = []
  addr_arr = [] // 註冊地址選擇
  floor_arr = [] // 註冊樓層選擇

  count_second = 60
  count_check = false
  
  constructor(public navCtrl: NavController, public navParams: NavParams, public network: NetworkProvider,public loadingCtrl: LoadingController
    ,public http: HttpClient) {
      this.read_basic_data()
  }

  // 回到前一頁
  back(){
    this.navCtrl.pop()
  }

  // 註冊
  register(){
    var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    if(this.address=="" || this.floor=="" || this.name=="" || this.password=="" || this.email==""){
      alert("* 為必填欄位")
    }else if(!(regex.test(this.email))){
      alert("請輸入正確信箱格式!")
    }else{
      let loading = this.loadingCtrl.create({
        spinner: 'hide',
        content: `<img src="assets/imgs/spinner.gif" />`,
      });
      let formData = new FormData();
      formData.append('case',"AA23")
      formData.append('address',this.address)
      formData.append('floor',this.floor)
      formData.append('name',this.name)
      formData.append('password',this.password)
      formData.append('email',this.email)
      formData.append('phone',this.phone)
      formData.append('line',this.line)
      loading.present()
      this.network.register(formData).then(data => {
        console.log(data);
        loading.dismissAll()
        alert(data);
        if(data === "註冊成功!"){
          this.navCtrl.pop()
        }
      }).catch(error=>{
        alert("註冊失敗!")
        console.log(error)
        loading.dismissAll()
      })
    }
    
  }

  // 取得建物基本資料
  read_basic_data(){
    this.basic_data = []
    let data: Observable<any>;
    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_basic_data.php');
    data.subscribe(result => {
      result = JSON.stringify(result);
      result = JSON.parse(result);
      if(result === null){
        result = []
      }
      this.basic_data = result
      this.basic_data.forEach(element => {
        this.addr_arr.push(element['address'])
      });
    });
  }

  address_change(){
    console.log('aaa')
    this.floor_arr = [];
    this.basic_data.forEach(element => {
      if(element['address'] == this.address){
        for(let i = element['floorStart']; i <= element['floorFinish']; i++){
          this.floor_arr.push([i+'F','L'+('0'+i.toString()).substring(('0'+i.toString()).length - 2)])
        }
      }
    });
    this.floor = '';
  }

  // 註冊信箱驗證
  get_verify(){
    var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    if(this.email === ""){
      alert("請輸入信箱");
    }else if(!(regex.test(this.email))){
      alert("請輸入正確信箱格式!");
    }else{
      let loading = this.loadingCtrl.create({
        spinner: 'hide',
        content: `<img src="assets/imgs/spinner.gif" />`,
      });
      let formData = new FormData();
      formData.append('case', "AA23");
      formData.append('email', this.email);
      loading.present();
      this.network.get_vertify(formData).then(data => {
        loading.dismissAll();
        console.log("get_verify return data: ", data);
        if(data == '驗證信發送成功!'){
          this.count_second = 60;
          this.settime();
        }
        alert(data);
      }).catch(error=>{
        alert("發送失敗!");
        console.log(error);
        loading.dismissAll();
      })
    }
  }


  settime() {
		if (this.count_second == 0) {
      this.count_check = false
			return;
		} else {
      this.count_check = true
			this.count_second = this.count_second - 1
		}
		setTimeout(()=>this.settime(), 1000);
	}

}
