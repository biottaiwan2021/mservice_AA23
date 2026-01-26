import { Component } from '@angular/core';
import { IonicPage, LoadingController, NavController, NavParams } from 'ionic-angular';
import { NetworkProvider } from '../../providers/network/network';
import { MyApp } from '../../app/app.component';

/**
 * Generated class for the AdjustSecretPage page.
 *
 * See https://ionicframework.com/docs/components/#navigation for more info on
 * Ionic pages and navigation.
 */

@IonicPage({
  segment:'adjust-secret/:verify' // '設定新密碼'路徑
})
@Component({
  selector: 'page-adjust-secret',
  templateUrl: 'adjust-secret.html',
})
export class AdjustSecretPage {

  userEmail: string = '';
  newPW: string = '';
  confirmPW: string = '';

  constructor(
    public navCtrl: NavController, 
    public navParams: NavParams, 
    public loadingCtrl: LoadingController,
    public network: NetworkProvider,
  ) {
    this.userEmail = this.navParams.get('verify');
  }

  ionViewDidLoad() {
    console.log('ionViewDidLoad AdjustSecretPage');
    console.log(this.userEmail);
  }

  change() {
    if ((this.newPW === this.confirmPW) && this.newPW !== '' && this.confirmPW !== '') {
      let loading = this.loadingCtrl.create({
        spinner: 'hide',
        content: `<img src="assets/imgs/spinner.gif" />`,
      });
      let formdata = new FormData();
      formdata.append('verify', this.userEmail);
      formdata.append('password', this.newPW);
      loading.present();
      this.network.password_change(formdata).then(data => {
        setTimeout(() => {
          alert(data); // 三秒後顯示訊息
          loading.dismissAll();
          this.navCtrl.push(MyApp); // 回到登入頁面
        }, 3000);
      }).catch(err => {
        console.log(`error message: ${err.message}`);
        loading.dismissAll();
      })

    }else if(this.newPW === '' || this.confirmPW === '') {
      alert("兩個欄位皆不得空白!");
    }
    else {
      alert("密碼不一致，請重新輸入。");
    }
  }

}
