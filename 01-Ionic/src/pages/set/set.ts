import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams, App, LoadingController } from 'ionic-angular';
import { Observable } from 'rxjs/Observable';
import { HttpClient } from '@angular/common/http';


@IonicPage()
@Component({
  selector: 'page-set',
  templateUrl: 'set.html',
})
export class SetPage {

  type_info = ["","",""];

  constructor(
    public navCtrl: NavController, 
    public navParams: NavParams,
    public app: App,
    public loadingCtrl: LoadingController,
    public http:HttpClient) {
      this.read_type_info()
  }

  ionViewDidEnter(){
    // console.log(window.localStorage.getItem('login_session_id'))
    console.log(`mservice: ${window.localStorage.getItem('login_session_id')}`)
    if(window.localStorage.getItem('login_session_id') != "mservice_AA23"){
      sessionStorage.clear()
      window.localStorage.clear()
      let nav = this.app.getRootNav()
      nav.setRoot('Login2Page',{'redirect':'true'});
    }
  }

  logout() {
    this.app.getRootNav().setRoot('Login2Page');
  }

  // 這裡的版次說明暫時沒有用到
  read_type_info(){
    this.type_info = ["","",""];
    let loading = this.loadingCtrl.create({
      spinner: 'hide',
      content: `<img src="assets/imgs/spinner.gif" />`,
    });
    loading.present()
    let data: Observable<any>;
    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA05/read_type_info.php');
    data.subscribe(result => {
        // this.items = result;
        result = JSON.stringify(result);
        result = JSON.parse(result);
        this.type_info = result;
        // console.log(this.type_info)
        loading.dismiss()
    },error=>{
      console.log(error)
      loading.dismiss()
    });
  }

  upload_version(){
    sessionStorage.clear()
    window.localStorage.clear()
    window.location.reload() // true
  }

}
