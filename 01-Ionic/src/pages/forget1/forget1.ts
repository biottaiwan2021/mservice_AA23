import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams, LoadingController } from 'ionic-angular';
import { NetworkProvider } from '../../providers/network/network';

@IonicPage()
@Component({
  selector: 'page-forget1',
  templateUrl: 'forget1.html',
})
export class Forget1Page {

  email = ''
  constructor(public navCtrl: NavController, public navParams: NavParams,public loadingCtrl: LoadingController, public network: NetworkProvider) {
  }

  // 回到前一頁
  back() {
    this.navCtrl.pop()
  }
  // 送出忘記密碼表單
  forget1(){
    if(this.email !== ''){
      let loading = this.loadingCtrl.create({
        spinner: 'hide',
        content: `<img src="assets/imgs/spinner.gif" />`,
      });
      let formData = new FormData();
      formData.append('email',this.email)
      loading.present()
      this.network.forget1(formData).then(data => {
        loading.dismissAll()
        this.navCtrl.pop()
        alert(data)
      }).catch(error=>{
        console.log(error)
        loading.dismissAll()
      })
    }else{
      alert('請填寫信箱資訊!');
    }
  }

}
